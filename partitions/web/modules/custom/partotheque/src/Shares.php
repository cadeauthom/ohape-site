<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\Crypt;
use Drupal\Core\Database\Connection;
use Drupal\Core\File\FileSystemInterface;

/**
 * Share links: a zip of sheets downloadable without an account.
 *
 * The zip is built once, at creation, and kept in private://shares (never
 * served directly by Drupal). The link is valid until its expiry date or its
 * number of downloads, then cron deletes the link and its zip. Neither who
 * downloads nor when is kept.
 */
final class Shares {

  public const TABLE = 'partotheque_shares';

  public const FOLDER = 'private://shares';

  public const DAYS_MAX = 15;

  public const DAYS_DEFAULT = 8;

  public const DOWNLOADS_MAX = 1000;

  public const DOWNLOADS_DEFAULT = 2;

  /**
   * Total space for share zips without a 'share_space_gb' setting: 1 GB.
   */
  public const SPACE_DEFAULT_GB = 1;

  public function __construct(
    private readonly Connection $database,
    private readonly FileSystemInterface $fileSystem,
    private readonly TimeInterface $time,
    private readonly Zip $zip,
    private readonly Downloads $downloads,
  ) {}

  /**
   * Builds the zip and saves the link.
   *
   * @return array{0: ?string, 1: ?string}
   *   Link token, or error message.
   */
  public function create(array $ids, string $label, int $days, int $max): array {
    $folder = self::FOLDER;
    if (!$this->fileSystem->prepareDirectory($folder, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS)) {
      return [NULL, 'Le dossier des liens de partage ne peut pas être créé.'];
    }
    $used = $this->usedSpace();
    $space = self::maxSpace();
    if ($used >= $space) {
      return [NULL, 'Les liens de partage occupent déjà toute la place prévue (' . self::gigabytes($space) . ') : supprimez-en dans « Partages ».'];
    }
    $token = Crypt::randomBytesBase64(32);
    $uri = self::FOLDER . '/' . $token . '.zip';
    $path = $this->fileSystem->realpath($folder) . '/' . $token . '.zip';
    [$added, $size, $error] = $this->zip->build($ids, $path);
    if ($error) {
      if (is_file($path)) {
        unlink($path);
      }
      return [NULL, $error];
    }
    if ($used + $size > $space) {
      unlink($path);
      return [NULL, 'Ce zip dépasserait la place prévue pour les liens de partage (' . self::gigabytes($space) . ') : supprimez des liens dans « Partages » ou partagez moins de partitions.'];
    }
    $now = $this->time->getRequestTime();
    $this->database->insert(self::TABLE)->fields([
      'token' => $token,
      'label' => mb_substr(trim($label), 0, 255),
      'file' => $uri,
      'sheets' => implode(',', $added),
      'count' => count($added),
      'size' => $size,
      'created' => $now,
      'expires' => $this->expiry($days),
      'max' => max(1, min(self::DOWNLOADS_MAX, $max)),
      'downloads' => 0,
    ])->execute();
    return [$token, NULL];
  }

  /**
   * All links, newest first.
   *
   * @return object[]
   */
  public function all(): array {
    return $this->database->select(self::TABLE, 's')->fields('s')->orderBy('id', 'DESC')->execute()->fetchAllAssoc('id');
  }

  /**
   * The link if it is still valid.
   */
  public function valid(string $token): ?object {
    if (!preg_match('/^[A-Za-z0-9_-]{43}$/', $token)) {
      return NULL;
    }
    $link = $this->database->select(self::TABLE, 's')->fields('s')->condition('token', $token)->execute()->fetchObject();
    // The database compares case-insensitively: check again byte for byte.
    return $link && hash_equals((string) $link->token, $token) && $this->isOpen($link) ? $link : NULL;
  }

  /**
   * Space used by the zips, in bytes.
   */
  public function usedSpace(): int {
    return (int) array_sum($this->database->select(self::TABLE, 's')->fields('s', ['size'])->execute()->fetchCol());
  }

  /**
   * Space allowed for the zips, in bytes ('share_space_gb' setting, in GB).
   */
  public static function maxSpace(): int {
    $gb = Identity::number('share_space_gb');
    return (int) round(($gb > 0 ? $gb : self::SPACE_DEFAULT_GB) * 1073741824);
  }

  /**
   * « 1 Go », « 2,5 Go ».
   */
  public static function gigabytes(int $bytes): string {
    return str_replace('.', ',', (string) round($bytes / 1073741824, 2)) . ' Go';
  }

  /**
   * Expiry: midnight at the end of the day today + $days (15 at most).
   */
  public function expiry(int $days): int {
    $days = max(1, min(self::DAYS_MAX, $days));
    return (new \DateTimeImmutable('@' . $this->time->getRequestTime()))
      ->setTimezone(new \DateTimeZone(date_default_timezone_get()))
      ->setTime(0, 0)
      ->modify('+' . ($days + 1) . ' days')
      ->getTimestamp();
  }

  /**
   * Last valid day (expiry is at midnight, at the start of the next day).
   */
  public static function lastDay(object|int $link): int {
    return (is_object($link) ? (int) $link->expires : $link) - 1;
  }

  /**
   * New expiry date, counted from today.
   */
  public function extend(array $ids, int $days): int {
    if (!$ids) {
      return 0;
    }
    return (int) $this->database->update(self::TABLE)
      ->fields(['expires' => $this->expiry($days)])
      ->condition('id', $ids, 'IN')
      ->execute();
  }

  /**
   * $n more downloads from now on (reopens a used-up link).
   */
  public function allow(array $ids, int $n): int {
    if (!$ids) {
      return 0;
    }
    $n = max(1, min(self::DOWNLOADS_MAX, $n));
    return (int) $this->database->update(self::TABLE)
      ->expression('max', 'downloads + :n', [':n' => $n])
      ->condition('id', $ids, 'IN')
      ->execute();
  }

  /**
   * Deletes the links containing one of these sheets (sheet removed from the site).
   */
  public function removeSheets(array $mids): int {
    $mids = array_flip(array_map(strval(...), $mids));
    $ids = [];
    foreach ($this->database->select(self::TABLE, 's')->fields('s', ['id', 'sheets'])->execute()->fetchAllKeyed() as $id => $list) {
      if (array_intersect_key(array_flip(explode(',', (string) $list)), $mids)) {
        $ids[] = $id;
      }
    }
    return $this->delete($ids);
  }

  public function isOpen(object $link): bool {
    return $link->expires > $this->time->getRequestTime() && $link->downloads < $link->max;
  }

  /**
   * Counts a download; FALSE if the link has just been used up.
   *
   * A single query: two simultaneous clicks do not exceed the maximum.
   */
  public function consume(object $link): bool {
    $n = $this->database->update(self::TABLE)
      ->expression('downloads', 'downloads + 1')
      ->condition('id', $link->id)
      ->condition('downloads', $link->max, '<')
      ->condition('expires', $this->time->getRequestTime(), '>')
      ->execute();
    if (!$n) {
      return FALSE;
    }
    $this->downloads->add(array_filter(explode(',', (string) $link->sheets)));
    return TRUE;
  }

  public function path(object $link): ?string {
    $path = $this->fileSystem->realpath($link->file);
    return $path && is_file($path) ? $path : NULL;
  }

  /**
   * Deletes these links and their zips.
   */
  public function delete(array $ids): int {
    if (!$ids) {
      return 0;
    }
    $links = $this->database->select(self::TABLE, 's')->fields('s', ['id', 'file'])->condition('id', $ids, 'IN')->execute()->fetchAllKeyed();
    foreach ($links as $uri) {
      if (str_starts_with($uri, self::FOLDER . '/')) {
        $this->fileSystem->delete($uri);
      }
    }
    if ($links) {
      $this->database->delete(self::TABLE)->condition('id', array_keys($links), 'IN')->execute();
    }
    return count($links);
  }

  /**
   * Deletes expired or used-up links.
   */
  public function cleanup(): int {
    $ids = array_keys(array_filter($this->all(), fn($link) => !$this->isOpen($link)));
    return $this->delete($ids);
  }

  /**
   * Zips in the folder without a link (link deleted by hand in the database, interrupted upload…).
   */
  public function orphans(): void {
    $folder = $this->fileSystem->realpath(self::FOLDER);
    if (!$folder || !is_dir($folder)) {
      return;
    }
    $known = array_flip($this->database->select(self::TABLE, 's')->fields('s', ['file'])->execute()->fetchCol());
    foreach (glob($folder . '/*.zip') ?: [] as $path) {
      // One hour of margin: a zip being built has no link yet.
      if (!isset($known[self::FOLDER . '/' . basename($path)]) && filemtime($path) < $this->time->getRequestTime() - 3600) {
        unlink($path);
      }
    }
  }

}
