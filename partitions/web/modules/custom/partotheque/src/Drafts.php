<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\file\FileInterface;
use Drupal\media\MediaInterface;

/**
 * Turns an uploaded PDF into a sheet "to validate".
 */
final class Drafts {

  public const FOLDER = 'private://sheets';

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Titles $titles,
    private readonly AccountInterface $currentUser,
    private readonly Sections $sections,
    private readonly FileSystemInterface $fileSystem,
  ) {}

  /**
   * Sheets to validate: unpublished, or without a section.
   *
   * @return int[]
   */
  public function ids(): array {
    $query = $this->entityTypeManager->getStorage('media')->getQuery()->accessCheck(FALSE)->condition('bundle', 'sheet')->sort('mid');
    $query->condition($query->orConditionGroup()->condition('status', 0)->notExists('field_sections'));
    return array_map(intval(...), array_values($query->execute()));
  }

  public function count(): int {
    return count($this->ids());
  }

  public function create(FileInterface $file): MediaInterface {
    $read = $this->sections->read($file->getFilename());
    $piece = $this->titles->find($read['title']);
    $media = $this->entityTypeManager->getStorage('media')->create([
      'bundle' => 'sheet',
      'status' => 0,
      'name' => $file->getFilename(),
      'uid' => $this->currentUser->id(),
      'field_media_document' => $file,
      'field_piece' => $piece,
      'field_proposed_title' => $piece ? NULL : mb_substr(SectionGuesser::proposedTitle($read['title']), 0, 255),
    ]);
    $media->save();
    return $media;
  }

  /**
   * Rereads the sheets without a section, after an instrument was added.
   *
   * @return int
   *   Number of recognized sheets.
   */
  public function reread(): int {
    $storage = $this->entityTypeManager->getStorage('media');
    $n = 0;
    foreach ($storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'sheet')->notExists('field_sections')->execute()) as $media) {
      $read = $this->sections->read((string) $media->label());
      if (!$read['sections']) {
        continue;
      }
      if (!$media->isPublished() && $media->get('field_piece')->isEmpty()) {
        // The unknown instrument had stayed in the title.
        $piece = $this->titles->find($read['title']);
        $media->set('field_piece', $piece)
          ->set('field_proposed_title', $piece ? NULL : mb_substr(SectionGuesser::proposedTitle($read['title']), 0, 255));
      }
      // The section is deduced on save.
      $media->save();
      $n++;
    }
    return $n;
  }

  /**
   * PDFs of the folder unknown to the database.
   *
   * @return string[]
   */
  public function orphans(): array {
    if (!is_dir(self::FOLDER)) {
      return [];
    }
    $uris = array_keys($this->fileSystem->scanDirectory(self::FOLDER, '/\.pdf$/i'));
    $known = [];
    foreach ($this->entityTypeManager->getStorage('file')->getAggregateQuery()->accessCheck(FALSE)
      ->condition('uri', self::FOLDER . '/', 'STARTS_WITH')->groupBy('uri')->execute() as $row) {
      $known[$row['uri']] = TRUE;
    }
    $uris = array_filter($uris, static fn($uri) => !isset($known[$uri]));
    sort($uris, SORT_NATURAL | SORT_FLAG_CASE);
    return $uris;
  }

  /**
   * What prevents adding this file, or NULL.
   */
  public function problem(string $uri): ?string {
    return match (TRUE) {
      !mb_check_encoding($uri, 'UTF-8') => 'nom illisible, à renommer sans accents',
      self::inProgress($uri) => 'envoi en cours, réessayez dans un instant',
      !self::pdf($uri) => 'ce n’est pas un PDF',
      $this->exists(basename($uri), $uri) => 'déjà dans la partothèque',
      default => NULL,
    };
  }

  /**
   * Adds a PDF already present in the folder.
   */
  public function adopt(string $uri): MediaInterface {
    $file = $this->entityTypeManager->getStorage('file')->create(['uri' => $uri, 'status' => 1, 'uid' => $this->currentUser->id()]);
    $file->save();
    return $this->create($file);
  }

  /**
   * Recent file without a PDF end marker: FileZilla has not finished.
   */
  private static function inProgress(string $uri): bool {
    clearstatcache(TRUE, $uri);
    return filemtime($uri) > time() - 60
      && !str_contains((string) file_get_contents($uri, FALSE, NULL, max(0, filesize($uri) - 2048)), '%%EOF');
  }

  /**
   * The standard tolerates a few bytes before the header.
   */
  public static function pdf(string $path): bool {
    return str_contains((string) file_get_contents($path, FALSE, NULL, 0, 1024), '%PDF-');
  }

  /**
   * TRUE if the same file (name and content) is already in the library.
   */
  public function exists(string $name, string $path): bool {
    $storage = $this->entityTypeManager->getStorage('file');
    $ids = $storage->getQuery()->accessCheck(FALSE)
      ->condition('filename', $name)->condition('filesize', filesize($path))->condition('status', 1)->execute();
    foreach ($storage->loadMultiple($ids) as $file) {
      if (is_file($file->getFileUri()) && hash_file('sha256', $file->getFileUri()) === hash_file('sha256', $path)) {
        return TRUE;
      }
    }
    return FALSE;
  }

}
