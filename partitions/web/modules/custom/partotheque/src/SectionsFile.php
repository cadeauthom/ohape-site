<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\State\StateInterface;
use Symfony\Component\Yaml\Yaml;

/**
 * Sections, and the instruments that go into them, read from the sections file.
 *
 * The file (sections/wind-band.yml, symphony-orchestra.yml, brass-band.yml
 * or the orchestra's own) is chosen at installation and stays the only
 * source: the terms of the "Section" vocabulary are aligned with it on every
 * cache rebuild. Each section has a fixed key (field_key), a free display
 * name, the instruments that go into it and extra names.
 */
final class SectionsFile {

  /**
   * Section of each instrument, kept on alignment (valid file).
   */
  public const STATE_MAP = 'partotheque.section_map';

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Sections $sections,
    private readonly Drafts $drafts,
    private readonly MessengerInterface $messenger,
    private readonly StateInterface $state,
  ) {}

  /**
   * List chosen in settings.local.php, otherwise the wind band.
   */
  public static function path(): string {
    return Identity::sections() ?? dirname(__DIR__) . '/sections/wind-band.yml';
  }

  /**
   * Lists bundled with the module: name => path.
   *
   * @return array<string, string>
   */
  public static function bundled(): array {
    $lists = [];
    foreach (glob(dirname(__DIR__) . '/sections/*.yml') ?: [] as $path) {
      $lists[basename($path, '.yml')] = $path;
    }
    return $lists;
  }

  /**
   * Reads the file, in its order: key => [name, instruments, extra].
   *
   * @return array<string, array{name: string, instruments: string[], extra: string[]}>
   */
  public static function read(?string $path = NULL): array {
    $path ??= self::path();
    if (!is_file($path)) {
      throw new \UnexpectedValueException("fichier introuvable : $path");
    }
    $data = Yaml::parseFile($path);
    if (!is_array($data)) {
      throw new \UnexpectedValueException('le fichier est vide ou mal écrit.');
    }
    $list = [];
    foreach ($data as $key => $values) {
      $key = trim((string) $key);
      if (!is_array($values)) {
        throw new \UnexpectedValueException("« $key » : il manque « name: », « instruments: » et « extra: » en dessous (avec deux espaces devant).");
      }
      foreach (['instruments', 'extra'] as $field) {
        if (!is_array($values[$field] ?? [])) {
          throw new \UnexpectedValueException("« $key » : « $field » doit être une liste entre crochets, par ex. [tambour, tambourin].");
        }
      }
      $list[$key] = [
        'name' => trim((string) ($values['name'] ?? '')),
        'instruments' => self::words($values['instruments'] ?? []),
        'extra' => self::words($values['extra'] ?? []),
      ];
    }
    return $list;
  }

  /**
   * @return string[]
   */
  private static function words(array $list): array {
    return array_values(array_filter(array_map(static fn($word) => trim((string) $word), $list), static fn($word) => $word !== ''));
  }

  /**
   * Added instruments, by section key (for SectionGuesser::parse).
   *
   * @return array<string, string[]>
   */
  public static function extras(array $list): array {
    return array_filter(array_map(static fn($section) => $section['extra'], $list));
  }

  /**
   * Section of each instrument (for SectionGuesser::parse).
   *
   * @return array<string, string>
   */
  public static function map(array $list): array {
    $map = [];
    foreach ($list as $key => ['instruments' => $instruments]) {
      foreach ($instruments as $instrument) {
        $map[$instrument] = $key;
      }
    }
    return $map;
  }

  /**
   * Errors in the list.
   *
   * @param array<string, array{name: string, instruments: string[], extra: string[]}> $list
   *
   * @return string[]
   */
  public static function errors(array $list): array {
    $errors = [];
    $names = $places = [];
    foreach ($list as $key => ['name' => $name, 'instruments' => $instruments]) {
      if (!preg_match('/^[a-z][a-z0-9_]*$/', $key)) {
        $errors[] = "La clé « $key » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.";
      }
      $simple = SectionGuesser::key($name);
      if ($simple === '') {
        $errors[] = "Le pupitre « $key » n’a pas de nom (ligne « name: »).";
      }
      elseif (isset($names[$simple])) {
        $errors[] = "Le nom « $name » est donné à deux pupitres ({$names[$simple]} et $key).";
      }
      $names[$simple] = $key;
      foreach ($instruments as $instrument) {
        if (!isset(SectionGuesser::INSTRUMENTS[$instrument])) {
          $errors[] = "$key : l’instrument « $instrument » n’existe pas (clés possibles : " . implode(', ', array_keys(SectionGuesser::INSTRUMENTS)) . ').';
        }
        elseif (isset($places[$instrument])) {
          $errors[] = "L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $key).";
        }
        $places[$instrument] = $key;
      }
    }
    if (array_key_last($list) !== SectionGuesser::OTHER) {
      $errors[] = 'Le pupitre « ' . SectionGuesser::OTHER . ' » (fourre-tout) est obligatoire et doit être le dernier.';
    }
    $map = self::map($list);
    $words = [];
    foreach ($list as $key => ['extra' => $extra]) {
      foreach ($extra as $word) {
        $simple = SectionGuesser::word($word);
        if (strlen($simple) < 2) {
          $errors[] = "$key : « $word » est trop court pour être reconnu.";
          continue;
        }
        if (isset($words[$simple])) {
          $errors[] = "$key : « $word » est écrit deux fois ({$words[$simple]} et $key).";
        }
        $words[$simple] = $key;
        if ($known = self::alreadyKnown($word, $map)) {
          $errors[] = "$key : « $word » est déjà reconnu dans " . implode(', ', $known) . '.';
        }
      }
    }
    return $errors;
  }

  /**
   * Sections this name already goes into, except the catch-all "other".
   *
   * An instrument the list puts nowhere, or in "other", may be added
   * elsewhere: extra names take precedence.
   *
   * @return string[]
   */
  public static function alreadyKnown(string $word, array $map): array {
    return array_values(array_diff(SectionGuesser::parse($word, [], $map)['sections'], [SectionGuesser::OTHER]));
  }

  /**
   * Aligns the "Section" terms with the file.
   *
   * A file with errors changes nothing (warning message).
   */
  public function sync(): void {
    $storage = $this->entityTypeManager->getStorage('taxonomy_term');
    $field = $this->entityTypeManager->getStorage('field_config')->load('taxonomy_term.section.field_key');
    if (!$field) {
      // Code deployed, configuration not imported yet.
      $this->messenger->addWarning('Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.');
      return;
    }
    try {
      $list = self::read();
    }
    catch (\Throwable $e) {
      $this->messenger->addWarning('Liste des pupitres illisible, pupitres inchangés : ' . $e->getMessage());
      return;
    }
    if ($errors = self::errors($list)) {
      $this->messenger->addWarning('La liste des pupitres contient des erreurs, pupitres inchangés : ' . implode(' ', $errors));
      return;
    }

    // Existing terms, by key; old ones (without a key) by name.
    $byKey = $byName = [];
    foreach ($this->sections->sections() as $term) {
      $key = (string) $term->get('field_key')->value;
      if ($key !== '') {
        $byKey[$key] = $term;
      }
      else {
        $byName[(string) $term->label()] = $term;
      }
    }

    $map = self::map($list);
    $reread = $this->state->get(self::STATE_MAP) !== $map;
    $this->state->set(self::STATE_MAP, $map);
    $weight = 0;
    foreach ($list as $key => ['name' => $name, 'extra' => $extra]) {
      $term = $byKey[$key] ?? $byName[$name] ?? $storage->create(['vid' => 'section']);
      unset($byKey[$key], $byName[$name]);
      $text = implode(', ', $extra) ?: NULL;
      $before = $term->get('field_file_aliases')->value ?: NULL;
      if ($term->isNew() || $term->get('field_key')->value !== $key || $term->label() !== $name || $term->getWeight() !== $weight || $before !== $text) {
        $reread = $reread || $before !== $text;
        $term->set('field_key', $key);
        $term->setName($name);
        $term->setWeight($weight);
        $term->set('field_file_aliases', $text);
        $term->save();
      }
      $weight++;
    }

    // Sections missing from the file: deleted if unused.
    foreach ([...array_values($byKey), ...array_values($byName)] as $term) {
      $name = (string) $term->label();
      $sheets = $this->count('media', 'field_sections', $term->id());
      $musicians = $this->count('user', 'field_section', $term->id());
      if (!$sheets && !$musicians) {
        $term->delete();
        continue;
      }
      $this->messenger->addWarning("Le pupitre « $name » n’est plus dans la liste des pupitres mais il est gardé : $sheets partition(s), $musicians musicien(s). Les reclasser, puis vider les caches.");
      if ($term->getWeight() !== $weight) {
        $term->setWeight($weight)->save();
      }
      $weight++;
    }

    if ($reread) {
      $this->drafts->reread();
    }
  }

  private function count(string $type, string $field, int|string $id): int {
    return (int) $this->entityTypeManager->getStorage($type)->getQuery()->accessCheck(FALSE)->condition($field, $id)->count()->execute();
  }

}
