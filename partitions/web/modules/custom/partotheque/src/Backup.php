<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\EmailValidatorInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Database\Connection;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Password\PasswordGeneratorInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Data export and import, to rebuild a site without SSH access.
 *
 * Exported: custom instrument names, concerts, pieces, sheets (not the PDFs),
 * accounts (no password, no last access or login date), download counts.
 * Not exported: share links (temporary).
 *
 * The import only adds what is missing: importing the same file twice
 * creates nothing the second time.
 */
final class Backup {

  public const FORMAT = 'partotheque';
  public const VERSION = 1;

  public const ROLES = ['administrator', 'archivist', 'musician', 'sharer'];

  /**
   * Expected fields of each list: name => type.
   *
   * Types: string (not empty), ?string, int, ?int, bool, list (of strings),
   * ints, ?date (YYYY-MM-DD), ?time (ISO 8601), path (relative PDF path).
   */
  private const FIELDS = [
    'sections' => ['key' => 'string', 'name' => 'string', 'custom_names' => 'list'],
    'concerts' => ['id' => 'int', 'name' => 'string', 'date' => '?date', 'active' => 'bool', 'weight' => 'int'],
    'pieces' => ['id' => 'int', 'title' => 'string', 'concerts' => 'ints', 'visible' => 'bool', 'file_names' => 'list'],
    'sheets' => [
      'id' => 'int', 'file' => 'string', 'path' => 'path', 'published' => 'bool', 'piece' => '?int',
      'sections' => 'list', 'proposed_title' => '?string', 'created' => '?time', 'downloads' => 'int',
    ],
    'users' => [
      'username' => 'string', 'email' => '?string', 'active' => 'bool', 'roles' => 'list',
      'first_name' => '?string', 'last_name' => '?string', 'section' => '?string', 'created' => '?time',
    ],
  ];

  /**
   * Names of the lists in error messages.
   */
  private const LABELS = [
    'sections' => 'pupitre',
    'concerts' => 'concert',
    'pieces' => 'œuvre',
    'sheets' => 'partition',
    'users' => 'compte',
  ];

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Connection $database,
    private readonly ConfigFactoryInterface $configFactory,
    private readonly TimeInterface $time,
    private readonly AccountInterface $currentUser,
    private readonly PasswordGeneratorInterface $passwordGenerator,
    private readonly EmailValidatorInterface $emailValidator,
  ) {}

  /**
   * All the data, ready to be encoded in JSON.
   */
  public function export(): array {
    $terms = $this->entityTypeManager->getStorage('taxonomy_term');
    $sections = [];
    $sectionKeys = [];
    $list = $terms->loadByProperties(['vid' => 'section']);
    uasort($list, static fn($a, $b) => $a->getWeight() <=> $b->getWeight());
    foreach ($list as $id => $term) {
      $key = (string) $term->get('field_key')->value;
      $sectionKeys[$id] = $key;
      $sections[] = [
        'key' => $key,
        'name' => (string) $term->label(),
        'custom_names' => Sections::splitList((string) $term->get('field_site_aliases')->value),
      ];
    }

    $concerts = [];
    foreach ($terms->loadByProperties(['vid' => 'concert']) as $id => $term) {
      $concerts[] = [
        'id' => (int) $id,
        'name' => (string) $term->label(),
        'date' => $term->get('field_date')->value ?: NULL,
        'active' => (bool) $term->get('field_active')->value,
        'weight' => (int) $term->getWeight(),
      ];
    }

    $nodes = $this->entityTypeManager->getStorage('node');
    $pieces = [];
    foreach ($nodes->loadMultiple($nodes->getQuery()->accessCheck(FALSE)->condition('type', 'piece')->sort('nid')->execute()) as $id => $piece) {
      $pieces[] = [
        'id' => (int) $id,
        'title' => (string) $piece->label(),
        'concerts' => array_map(intval(...), array_column($piece->get('field_concerts')->getValue(), 'target_id')),
        'visible' => (bool) $piece->get('field_visible')->value,
        'file_names' => array_values(array_column($piece->get('field_file_names')->getValue(), 'value')),
      ];
    }

    $downloads = $this->database->select('partotheque_downloads', 'd')->fields('d', ['mid', 'count'])->execute()->fetchAllKeyed();
    $media = $this->entityTypeManager->getStorage('media');
    $sheets = [];
    $ids = $media->getQuery()->accessCheck(FALSE)->condition('bundle', 'sheet')->sort('mid')->execute();
    foreach (array_chunk($ids, 100) as $chunk) {
      foreach ($media->loadMultiple($chunk) as $id => $sheet) {
        $file = $sheet->get('field_media_document')->entity;
        if (!$file) {
          continue;
        }
        $uri = $file->getFileUri();
        $prefix = Drafts::FOLDER . '/';
        $sheets[] = [
          'id' => (int) $id,
          'file' => (string) $file->getFilename(),
          'path' => str_starts_with($uri, $prefix) ? substr($uri, strlen($prefix)) : basename($uri),
          'published' => $sheet->isPublished(),
          'piece' => $sheet->get('field_piece')->target_id ? (int) $sheet->get('field_piece')->target_id : NULL,
          'sections' => array_values(array_filter(array_map(
            static fn($item) => $sectionKeys[$item['target_id']] ?? NULL,
            $sheet->get('field_sections')->getValue(),
          ))),
          'proposed_title' => $sheet->get('field_proposed_title')->value ?: NULL,
          'created' => date('c', (int) $sheet->getCreatedTime()),
          'downloads' => (int) ($downloads[$id] ?? 0),
        ];
      }
      $media->resetCache($chunk);
    }

    $users = [];
    $storage = $this->entityTypeManager->getStorage('user');
    foreach ($storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)->condition('uid', 0, '>')->sort('uid')->execute()) as $account) {
      $section = $account->get('field_section')->target_id;
      $users[] = [
        'username' => (string) $account->getAccountName(),
        'email' => $account->getEmail() ?: NULL,
        'active' => $account->isActive(),
        'roles' => array_values(array_intersect($account->getRoles(TRUE), self::ROLES)),
        'first_name' => $account->get('field_first_name')->value ?: NULL,
        'last_name' => $account->get('field_last_name')->value ?: NULL,
        'section' => $section ? ($sectionKeys[$section] ?? NULL) : NULL,
        'created' => date('c', (int) $account->getCreatedTime()),
      ];
    }

    return [
      'format' => self::FORMAT,
      'version' => self::VERSION,
      'exported' => date('c', $this->time->getRequestTime()),
      'site' => (string) $this->configFactory->get('system.site')->get('name'),
      'sections' => $sections,
      'concerts' => $concerts,
      'pieces' => $pieces,
      'sheets' => $sheets,
      'users' => $users,
    ];
  }

  /**
   * Checks a file and keeps only the expected fields.
   *
   * @return array|string
   *   The data, or the error to display.
   */
  public static function check(string $json): array|string {
    try {
      $data = json_decode($json, TRUE, 32, JSON_THROW_ON_ERROR);
    }
    catch (\JsonException) {
      return 'Ce fichier n’est pas un export de la partothèque (JSON illisible).';
    }
    if (!is_array($data) || ($data['format'] ?? NULL) !== self::FORMAT || !is_int($data['version'] ?? NULL)) {
      return 'Ce fichier n’est pas un export de la partothèque.';
    }
    if ($data['version'] !== self::VERSION) {
      return $data['version'] > self::VERSION
        ? 'Ce fichier vient d’une version plus récente de la partothèque : mettez d’abord le site à jour.'
        : 'Version du fichier inconnue (' . $data['version'] . ').';
    }
    $clean = [
      'exported' => is_string($data['exported'] ?? NULL) ? $data['exported'] : '',
      'site' => is_string($data['site'] ?? NULL) ? $data['site'] : '',
    ];
    foreach (self::FIELDS as $list => $fields) {
      if (!isset($data[$list]) || !is_array($data[$list]) || !array_is_list($data[$list])) {
        return 'Fichier incomplet : la liste « ' . $list . ' » manque.';
      }
      $clean[$list] = [];
      foreach ($data[$list] as $i => $entry) {
        if (!is_array($entry)) {
          return 'Fichier incorrect : ' . self::LABELS[$list] . ' n° ' . ($i + 1) . '.';
        }
        $row = [];
        foreach ($fields as $name => $type) {
          try {
            $row[$name] = self::value($entry[$name] ?? NULL, $type);
          }
          catch (\UnexpectedValueException) {
            return 'Fichier incorrect : ' . self::LABELS[$list] . ' n° ' . ($i + 1) . ', valeur « ' . $name . ' ».';
          }
        }
        $clean[$list][] = $row;
      }
    }
    return $clean;
  }

  /**
   * Value of the expected type.
   *
   * @throws \UnexpectedValueException
   */
  private static function value(mixed $value, string $type): mixed {
    if ($value === NULL || $value === '') {
      return str_starts_with($type, '?') ? NULL : throw new \UnexpectedValueException();
    }
    $invalid = static fn() => throw new \UnexpectedValueException();
    $type = ltrim($type, '?');
    $text = static fn($v) => is_string($v) && mb_check_encoding($v, 'UTF-8') && !preg_match('/[\x00-\x1F\x7F]/', $v) && mb_strlen($v) <= 255;
    return match ($type) {
      'string' => $text($value) && trim($value) !== '' ? trim($value) : $invalid(),
      'int' => is_int($value) && $value >= 0 ? $value : $invalid(),
      'bool' => is_bool($value) ? $value : $invalid(),
      'list' => is_array($value) && array_is_list($value) && count(array_filter($value, $text)) === count($value)
        ? array_values(array_filter(array_map(trim(...), $value), static fn($v) => $v !== ''))
        : $invalid(),
      'ints' => is_array($value) && array_is_list($value) && count(array_filter($value, is_int(...))) === count($value) ? $value : $invalid(),
      'date' => is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) ? $value : $invalid(),
      'time' => is_string($value) && strtotime($value) !== FALSE ? $value : $invalid(),
      // Relative to private://sheets/, without going up.
      'path' => $text($value) && preg_match('/\.pdf$/i', $value) && !str_starts_with($value, '/')
        && !str_contains($value, '\\') && !in_array('..', explode('/', $value), TRUE) && !str_contains($value, '//') ? $value : $invalid(),
      default => $invalid(),
    };
  }

  /**
   * What the import will do, without changing anything.
   */
  public function plan(array $data): array {
    $plan = [];
    $keys = $this->sectionIds();
    $plan['sections'] = ['known' => 0, 'unknown' => [], 'names' => 0];
    foreach ($data['sections'] as $section) {
      if (!isset($keys[$section['key']])) {
        $plan['sections']['unknown'][] = $section['name'];
        continue;
      }
      $plan['sections']['known']++;
      $plan['sections']['names'] += count($this->newNames($keys[$section['key']], $section['custom_names']));
    }

    $plan['concerts'] = ['create' => 0, 'existing' => 0];
    $seen = [];
    foreach ($data['concerts'] as $concert) {
      $id = self::concertKey($concert['name'], $concert['date']);
      $exists = isset($seen[$id]) || $this->findConcert($concert['name'], $concert['date']);
      $plan['concerts'][$exists ? 'existing' : 'create']++;
      $seen[$id] = TRUE;
    }

    $plan['pieces'] = ['create' => 0, 'existing' => 0];
    $titles = $this->pieceIndex();
    foreach ($data['pieces'] as $piece) {
      $key = SectionGuesser::key($piece['title']);
      $plan['pieces'][isset($titles[$key]) ? 'existing' : 'create']++;
      $titles[$key] = TRUE;
    }

    $plan['users'] = ['create' => 0, 'existing' => 0];
    [$names, $mails] = $this->accountIndex();
    foreach ($data['users'] as $user) {
      $exists = isset($names[mb_strtolower($user['username'])]) || ($user['email'] !== NULL && isset($mails[mb_strtolower($user['email'])]));
      $plan['users'][$exists ? 'existing' : 'create']++;
      $names[mb_strtolower($user['username'])] = TRUE;
      if ($user['email'] !== NULL) {
        $mails[mb_strtolower($user['email'])] = TRUE;
      }
    }

    $plan['sheets'] = ['create' => 0, 'existing' => 0, 'missing' => []];
    $used = $this->usedUris();
    foreach ($data['sheets'] as $sheet) {
      $uri = Drafts::FOLDER . '/' . $sheet['path'];
      if (isset($used[$uri])) {
        $plan['sheets']['existing']++;
      }
      elseif (!is_file($uri)) {
        $plan['sheets']['missing'][] = $sheet['path'];
      }
      else {
        $plan['sheets']['create']++;
        $used[$uri] = TRUE;
      }
    }
    return $plan;
  }

  /**
   * Adds the custom instrument names. Returns the number of sections changed.
   */
  public function importSections(array $sections): int {
    $keys = $this->sectionIds();
    $terms = $this->entityTypeManager->getStorage('taxonomy_term');
    $n = 0;
    foreach ($sections as $section) {
      if (!isset($keys[$section['key']]) || !$new = $this->newNames($keys[$section['key']], $section['custom_names'])) {
        continue;
      }
      $term = $terms->load($keys[$section['key']]);
      $words = [...Sections::splitList((string) $term->get('field_site_aliases')->value), ...$new];
      $term->set('field_site_aliases', implode(', ', $words))->save();
      $n++;
    }
    return $n;
  }

  /**
   * Finds or creates a concert. Returns [new id, created].
   */
  public function importConcert(array $concert): array {
    if ($id = $this->findConcert($concert['name'], $concert['date'])) {
      return [$id, FALSE];
    }
    $term = $this->entityTypeManager->getStorage('taxonomy_term')->create([
      'vid' => 'concert',
      'name' => $concert['name'],
      'field_date' => $concert['date'],
      'field_active' => $concert['active'],
      'weight' => $concert['weight'],
    ]);
    $term->save();
    return [(int) $term->id(), TRUE];
  }

  /**
   * Finds (same title) or creates a piece, and adds its concerts.
   *
   * @param array<int, int> $concerts
   *   Old concert id => new id.
   * @param array<string, int> $index
   *   Title key => piece id, completed with the created piece.
   *
   * @return array
   *   [new id, created].
   */
  public function importPiece(array $piece, array $concerts, array &$index): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $targets = array_values(array_unique(array_filter(array_map(static fn($id) => $concerts[$id] ?? NULL, $piece['concerts']))));
    $key = SectionGuesser::key($piece['title']);
    if (isset($index[$key]) && $node = $storage->load($index[$key])) {
      $current = array_map(intval(...), array_column($node->get('field_concerts')->getValue(), 'target_id'));
      if ($missing = array_diff($targets, $current)) {
        foreach ($missing as $id) {
          $node->get('field_concerts')->appendItem($id);
        }
        $node->save();
      }
      return [(int) $node->id(), FALSE];
    }
    $node = $storage->create([
      'type' => 'piece',
      'title' => $piece['title'],
      'uid' => $this->currentUser->id(),
      'status' => 1,
      'field_concerts' => $targets,
      'field_visible' => $piece['visible'],
      'field_file_names' => $piece['file_names'],
    ]);
    $node->save();
    $index[$key] = (int) $node->id();
    return [(int) $node->id(), TRUE];
  }

  /**
   * Creates an account without a known password, unless the username or email is taken.
   */
  public function importUser(array $user): bool {
    [$names, $mails] = $this->accountIndex();
    if (isset($names[mb_strtolower($user['username'])]) || ($user['email'] !== NULL && isset($mails[mb_strtolower($user['email'])]))) {
      return FALSE;
    }
    $sections = $this->sectionIds();
    $mail = $user['email'] !== NULL && $this->emailValidator->isValid($user['email']) ? $user['email'] : NULL;
    $account = $this->entityTypeManager->getStorage('user')->create([
      'name' => $user['username'],
      'mail' => $mail,
      'init' => $mail,
      // Known to nobody: send the login links from the Musicians page.
      'pass' => $this->passwordGenerator->generate(32),
      'status' => $user['active'],
      'roles' => array_values(array_intersect($user['roles'], self::ROLES)),
      'field_first_name' => $user['first_name'],
      'field_last_name' => $user['last_name'],
      'field_section' => $user['section'] !== NULL ? ($sections[$user['section']] ?? NULL) : NULL,
      'created' => $user['created'] !== NULL ? strtotime($user['created']) : $this->time->getRequestTime(),
    ]);
    $account->save();
    return TRUE;
  }

  /**
   * Creates a sheet whose PDF is in the folder.
   *
   * @param array<int, int> $pieces
   *   Old piece id => new id.
   *
   * @return string
   *   'created', 'existing' or 'missing'.
   */
  public function importSheet(array $sheet, array $pieces): string {
    $uri = Drafts::FOLDER . '/' . $sheet['path'];
    if ($this->usedUris($uri)) {
      return 'existing';
    }
    if (!is_file($uri)) {
      return 'missing';
    }
    $files = $this->entityTypeManager->getStorage('file');
    $file = current($files->loadByProperties(['uri' => $uri])) ?: NULL;
    if (!$file) {
      $file = $files->create(['uri' => $uri, 'filename' => $sheet['file'], 'status' => 1, 'uid' => $this->currentUser->id()]);
      $file->save();
    }
    $sections = $this->sectionIds();
    $media = $this->entityTypeManager->getStorage('media')->create([
      'bundle' => 'sheet',
      'status' => $sheet['published'],
      'name' => $file->getFilename(),
      'uid' => $this->currentUser->id(),
      'field_media_document' => $file,
      'field_piece' => $sheet['piece'] !== NULL ? ($pieces[$sheet['piece']] ?? NULL) : NULL,
      // Saved as is: the guessing on save only fills empty sections.
      'field_sections' => array_values(array_filter(array_map(static fn($key) => $sections[$key] ?? NULL, $sheet['sections']))),
      'field_proposed_title' => $sheet['proposed_title'],
      'created' => $sheet['created'] !== NULL ? strtotime($sheet['created']) : $this->time->getRequestTime(),
    ]);
    $media->save();
    if ($sheet['downloads'] > 0) {
      $this->database->merge('partotheque_downloads')->key('mid', $media->id())->fields(['count' => $sheet['downloads']])->execute();
    }
    return 'created';
  }

  /**
   * Title key => piece id, for the pieces of the site.
   *
   * @return array<string, int>
   */
  public function pieceIndex(): array {
    $index = [];
    $query = $this->database->select('node_field_data', 'n')->fields('n', ['nid', 'title'])->condition('type', 'piece')->orderBy('nid');
    foreach ($query->execute() as $row) {
      $index[SectionGuesser::key((string) $row->title)] ??= (int) $row->nid;
    }
    return $index;
  }

  /**
   * Section key => term id.
   *
   * @return array<string, int>
   */
  private function sectionIds(): array {
    $ids = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadByProperties(['vid' => 'section']) as $id => $term) {
      $ids[(string) $term->get('field_key')->value] = (int) $id;
    }
    return $ids;
  }

  /**
   * Custom names that the section does not have yet.
   */
  private function newNames(int $id, array $names): array {
    $term = $this->entityTypeManager->getStorage('taxonomy_term')->load($id);
    $current = array_map(mb_strtolower(...), Sections::splitList((string) $term?->get('field_site_aliases')->value));
    $new = [];
    foreach ($names as $name) {
      if (!in_array(mb_strtolower($name), $current, TRUE)) {
        $new[] = $name;
        $current[] = mb_strtolower($name);
      }
    }
    return $new;
  }

  private static function concertKey(string $name, ?string $date): string {
    return mb_strtolower(trim($name)) . '|' . $date;
  }

  /**
   * Concert with this name and date (or permanent).
   */
  private function findConcert(string $name, ?string $date): ?int {
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadByProperties(['vid' => 'concert', 'name' => $name]) as $id => $term) {
      if (self::concertKey((string) $term->label(), $term->get('field_date')->value ?: NULL) === self::concertKey($name, $date)) {
        return (int) $id;
      }
    }
    return NULL;
  }

  /**
   * Usernames and emails of the accounts, lowercase, as keys.
   */
  private function accountIndex(): array {
    $names = [];
    $mails = [];
    foreach ($this->database->select('users_field_data', 'u')->fields('u', ['name', 'mail'])->condition('uid', 0, '>')->execute() as $row) {
      $names[mb_strtolower((string) $row->name)] = TRUE;
      if ((string) $row->mail !== '') {
        $mails[mb_strtolower((string) $row->mail)] = TRUE;
      }
    }
    return [$names, $mails];
  }

  /**
   * URIs of the files used by a sheet (only this one if given), as keys.
   */
  private function usedUris(?string $uri = NULL): array {
    $query = $this->database->select('media__field_media_document', 'd');
    $query->join('file_managed', 'f', 'f.fid = d.field_media_document_target_id');
    $query->fields('f', ['uri'])->condition('d.bundle', 'sheet');
    if ($uri !== NULL) {
      $query->condition('f.uri', $uri);
    }
    return array_fill_keys($query->execute()->fetchCol(), TRUE);
  }

}
