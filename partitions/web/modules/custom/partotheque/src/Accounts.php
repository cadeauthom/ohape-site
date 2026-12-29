<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Password\PasswordGeneratorInterface;
use Drupal\user\UserInterface;

/**
 * Account creation: reading a list, automatic usernames.
 */
final class Accounts {

  private const MAIL = '/[^\s<>;,"\'|]+@[^\s<>;,"\'|]+/u';

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly PasswordGeneratorInterface $passwordGenerator,
  ) {}

  /**
   * Reads « first name last name email », one person per line.
   *
   * @return array<int, array{first_name: string, last_name: string, mail: string}>
   */
  public static function read(string $text): array {
    $people = [];
    $swap = FALSE;
    $columns = NULL;
    foreach (preg_split('/\R/u', $text) as $i => $line) {
      $raw = str_replace('"', '', trim($line, " \u{FEFF}"));
      $line = trim($line, " \t\u{FEFF}");
      if ($line === '') {
        continue;
      }
      $mail = preg_match(self::MAIL, $line, $match) ? mb_strtolower($match[0]) : '';
      if ($mail === '' && !$people && preg_match('/\b(e-?mail|courriel|pr[ée]nom)\b/iu', $line)) {
        // Spreadsheet header row: it gives the column order.
        $swap = (bool) preg_match('/(?<!\pL)nom(?!\pL).*pr[ée]nom/iu', $line);
        $columns = self::columns($raw);
        continue;
      }
      $rest = $mail === '' ? $line : str_replace($match[0], '', $line);
      $rest = str_replace(['<', '>', '"'], '', $rest);
      $cells = array_values(array_filter(array_map(trim(...), preg_split('/[\t;,|]/u', $rest)), static fn($cell) => $cell !== ''));
      $values = array_map(trim(...), preg_split('/[\t;,|]/u', $raw));
      if ($columns && count($values) > max($columns)) {
        $firstName = $values[$columns['first_name']];
        $lastName = $values[$columns['last_name']];
      }
      elseif (count($cells) >= 2) {
        [$firstName, $lastName] = $cells;
        if ($swap || (self::allCaps($firstName) && !self::allCaps($lastName))) {
          [$firstName, $lastName] = [$lastName, $firstName];
        }
      }
      else {
        $words = preg_split('/\s+/u', $cells[0] ?? '', -1, PREG_SPLIT_NO_EMPTY);
        $upper = array_filter($words, self::allCaps(...));
        if ($upper && count($upper) < count($words)) {
          // « DUPONT Marie Claire » or « Marie Claire DUPONT ».
          $firstName = implode(' ', array_diff_key($words, $upper));
          $lastName = implode(' ', $upper);
        }
        else {
          if ($swap && count($words) > 1) {
            array_unshift($words, array_pop($words));
          }
          $firstName = (string) array_shift($words);
          $lastName = implode(' ', $words);
        }
      }
      $people[] = ['first_name' => self::properName($firstName), 'last_name' => self::properName($lastName), 'mail' => $mail];
    }
    return $people;
  }

  /**
   * Position of the « prénom » and « nom » columns in the header row.
   */
  private static function columns(string $header): ?array {
    $columns = [];
    foreach (preg_split('/[\t;,|]/u', $header) as $i => $title) {
      $key = self::ascii($title);
      if (preg_match('/^prenoms?$/', $key)) {
        $columns['first_name'] ??= $i;
      }
      elseif (preg_match('/^noms?(-de-famille)?$/', $key)) {
        $columns['last_name'] ??= $i;
      }
    }
    return count($columns) === 2 ? $columns : NULL;
  }

  /**
   * Excel (.xlsx) or LibreOffice (.ods) spreadsheet: first sheet, one line
   * per row, columns separated by tabs. NULL if it is not one.
   */
  public static function spreadsheet(string $path): ?string {
    $zip = new \ZipArchive();
    if ($zip->open($path, \ZipArchive::RDONLY) !== TRUE) {
      return NULL;
    }
    try {
      // At most 20 MB uncompressed per part: a booby-trapped file does not fill the memory.
      $read = static function (string $name) use ($zip): ?string {
        $stat = $zip->statName($name);
        return $stat && $stat['size'] <= 20971520 ? ($zip->getFromName($name) ?: NULL) : NULL;
      };
      if (($xml = $read('content.xml')) !== NULL) {
        return self::ods($xml);
      }
      if (($sheet = $read('xl/worksheets/sheet1.xml')) !== NULL) {
        return self::xlsx($sheet, (string) $read('xl/sharedStrings.xml'));
      }
      return NULL;
    }
    finally {
      $zip->close();
    }
  }

  /**
   * XML document without DOCTYPE (hence without entities) nor network access.
   */
  private static function xml(string $xml, array $namespaces): ?\DOMXPath {
    $dom = new \DOMDocument();
    if (!$dom->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING) || $dom->doctype) {
      return NULL;
    }
    $xpath = new \DOMXPath($dom);
    foreach ($namespaces as $prefix => $uri) {
      $xpath->registerNamespace($prefix, $uri);
    }
    return $xpath;
  }

  private static function xlsx(string $sheet, string $sharedStrings): ?string {
    $ns = ['m' => 'http://schemas.openxmlformats.org/spreadsheetml/2006/main'];
    $strings = [];
    if ($sharedStrings !== '' && $xpath = self::xml($sharedStrings, $ns)) {
      foreach ($xpath->query('/m:sst/m:si') as $si) {
        $text = '';
        foreach ($xpath->query('.//m:t[not(ancestor::m:rPh)]', $si) as $t) {
          $text .= $t->textContent;
        }
        $strings[] = trim($text);
      }
    }
    if (!$xpath = self::xml($sheet, $ns)) {
      return NULL;
    }
    $lines = [];
    foreach ($xpath->query('//m:sheetData/m:row') as $row) {
      $cells = [];
      $next = 0;
      foreach ($xpath->query('m:c', $row) as $c) {
        // Column from the reference (« C3 »): empty cells are missing.
        $col = $next;
        if (preg_match('/^([A-Z]{1,3})\d/', $c->getAttribute('r'), $m)) {
          $col = 0;
          foreach (str_split($m[1]) as $letter) {
            $col = $col * 26 + ord($letter) - 64;
          }
          $col--;
        }
        if ($col > 1000) {
          break;
        }
        $v = $xpath->query('m:v', $c)->item(0)?->textContent ?? '';
        $cells[$col] = trim(match ($c->getAttribute('t')) {
          's' => $strings[(int) $v] ?? '',
          'inlineStr' => $xpath->query('m:is', $c)->item(0)?->textContent ?? '',
          default => $v,
        });
        $next = $col + 1;
      }
      $cells = array_filter($cells, static fn($value) => $value !== '');
      if ($cells) {
        $lines[] = implode("\t", array_replace(array_fill(0, max(array_keys($cells)) + 1, ''), $cells));
      }
    }
    return implode("\n", $lines);
  }

  private static function ods(string $xml): ?string {
    $xpath = self::xml($xml, [
      'table' => 'urn:oasis:names:tc:opendocument:xmlns:table:1.0',
      'text' => 'urn:oasis:names:tc:opendocument:xmlns:text:1.0',
    ]);
    if (!$xpath) {
      return NULL;
    }
    $lines = [];
    foreach ($xpath->query('(//table:table)[1]//table:table-row') as $row) {
      $cells = [];
      foreach ($xpath->query('table:table-cell|table:covered-table-cell', $row) as $cell) {
        $paragraphs = [];
        foreach ($xpath->query('text:p', $cell) as $p) {
          $paragraphs[] = $p->textContent;
        }
        $text = trim(implode(' ', $paragraphs));
        // Repeated cells: at most 20 (empty cells at the end of a row have thousands).
        $times = min(20, max(1, (int) $cell->getAttributeNS('urn:oasis:names:tc:opendocument:xmlns:table:1.0', 'number-columns-repeated')));
        array_push($cells, ...array_fill(0, $times, $text));
      }
      while ($cells && end($cells) === '') {
        array_pop($cells);
      }
      if ($cells) {
        $lines[] = implode("\t", $cells);
      }
    }
    return implode("\n", $lines);
  }

  /**
   * Text of a file saved by a spreadsheet, converted to UTF-8.
   */
  public static function text(string $content): string {
    return match (TRUE) {
      str_starts_with($content, "\xFF\xFE") => mb_convert_encoding(substr($content, 2), 'UTF-8', 'UTF-16LE'),
      str_starts_with($content, "\xFE\xFF") => mb_convert_encoding(substr($content, 2), 'UTF-8', 'UTF-16BE'),
      // French Excel saves its CSV files in Windows-1252.
      !mb_check_encoding($content, 'UTF-8') => mb_convert_encoding($content, 'UTF-8', 'Windows-1252'),
      default => $content,
    };
  }

  /**
   * Firstname, firstnamel, firstnamela, firstnamelastname: the first free one, else a number.
   *
   * @param string[] $taken
   *   Usernames already taken, lowercase.
   */
  public static function username(string $firstName, string $lastName, array $taken): string {
    $base = trim(self::ascii($firstName), '-');
    $letters = str_replace('-', '', self::ascii($lastName));
    if ($base === '') {
      [$base, $letters] = [$letters, ''];
    }
    if ($base === '') {
      return '';
    }
    $base = substr($base, 0, 30);
    foreach ([0, 1, 2, 28] as $length) {
      $name = $base . substr($letters, 0, $length);
      if (!in_array($name, $taken, TRUE)) {
        return $name;
      }
    }
    for ($n = 2; in_array($base . $n, $taken, TRUE); $n++);
    return $base . $n;
  }

  /**
   * @return string[]
   */
  public function usernames(): array {
    return array_values($this->existing('name'));
  }

  /**
   * Emails of existing accounts: uid => email.
   */
  public function emails(): array {
    return $this->existing('mail');
  }

  public function create(string $firstName, string $lastName, string $mail, string $username): UserInterface {
    $account = $this->entityTypeManager->getStorage('user')->create([
      'name' => $username,
      'mail' => $mail,
      'field_first_name' => $firstName,
      'field_last_name' => $lastName,
      // Known to nobody: everyone chooses their own with the link received.
      'pass' => $this->passwordGenerator->generate(32),
      'status' => 1,
      'roles' => ['musician'],
    ]);
    $account->save();
    return $account;
  }

  /**
   * Active accounts that have never logged in.
   *
   * @return int[]
   */
  public function neverLoggedIn(): array {
    return array_map(intval(...), array_values($this->entityTypeManager->getStorage('user')->getQuery()->accessCheck(FALSE)
      ->condition('uid', 1, '>')->condition('status', 1)->condition('login', 0)->exists('mail')->sort('name')->execute()));
  }

  public function name(int $uid): string {
    return (string) $this->entityTypeManager->getStorage('user')->load($uid)?->getAccountName();
  }

  private function existing(string $field): array {
    $storage = $this->entityTypeManager->getStorage('user');
    $values = [];
    foreach ($storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)->condition('uid', 0, '>')->execute()) as $user) {
      $values[(int) $user->id()] = mb_strtolower((string) $user->get($field)->value);
    }
    return $values;
  }

  private static function allCaps(string $text): bool {
    return mb_strlen($text) > 1 && preg_match('/\p{Lu}/u', $text) && mb_strtoupper($text) === $text;
  }

  /**
   * « DUPONT » and « dupont » become « Dupont »; « McCoy » stays as is.
   */
  private static function properName(string $text): string {
    return self::allCaps($text) || mb_strtolower($text) === $text
      ? mb_convert_case(mb_strtolower($text), MB_CASE_TITLE_SIMPLE)
      : $text;
  }

  private static function ascii(string $text): string {
    $text = strtr(mb_strtolower($text), ['œ' => 'oe', 'æ' => 'ae', 'ß' => 'ss', 'ø' => 'o', 'ł' => 'l']);
    $text = preg_replace('/\p{Mn}+/u', '', \Normalizer::normalize($text, \Normalizer::FORM_D) ?: $text);
    return trim(preg_replace(['/[\'’]+/u', '/[^a-z0-9]+/'], ['', '-'], $text), '-');
  }

}
