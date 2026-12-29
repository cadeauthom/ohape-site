<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileSystemInterface;

/**
 * Builds a zip of sheets: one folder per piece, the PDF name as is.
 *
 * Used by the musicians' download and by share links.
 */
final class Zip {

  public const MAX = 200;

  public const MAX_BYTES = 300 * 1024 * 1024;

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly FileSystemInterface $fileSystem,
  ) {}

  /**
   * Sheet ids received from a form (digits only, no duplicates).
   *
   * @return string[]
   */
  public static function ids(mixed $ids): array {
    return is_array($ids) ? array_values(array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id)))) : [];
  }

  /**
   * Writes the zip to $target (real path).
   *
   * Only published sheets that the logged-in person can open.
   *
   * @return array{0: int[], 1: int, 2: ?string}
   *   Ids of the sheets put in the zip, total size of the PDFs, error.
   */
  public function build(array $ids, string $target): array {
    if (count($ids) > self::MAX) {
      return [[], 0, 'Un zip contient au maximum ' . self::MAX . ' partitions. Choisissez un concert ou un pupitre.'];
    }
    $files = [];
    $size = 0;
    foreach ($this->entityTypeManager->getStorage('media')->loadMultiple($ids) as $media) {
      // Same check as for opening the PDF alone.
      if ($media->bundle() !== 'sheet' || !$media->isPublished() || !$media->access('view')) {
        continue;
      }
      $path = $this->fileSystem->realpath((string) $media->get('field_media_document')->entity?->getFileUri());
      // All the PDFs at the top of the zip (no folder per piece); the title
      // is put in front of a file name that does not contain it.
      $title = $this->safeName((string) $media->get('field_piece')->entity?->label());
      $base = $this->safeName(preg_replace('/\.pdf$/i', '', (string) $media->label())) ?: 'Partition';
      if ($title !== '' && !str_contains(SectionGuesser::word($base), SectionGuesser::word($title))) {
        $base = $title . ' - ' . $base;
      }
      if (!$path || !is_file($path)) {
        return [[], 0, 'Le fichier de « ' . $base . ' » est introuvable. Prévenez l’archiviste.'];
      }
      $name = $base;
      for ($i = 2; isset($files[mb_strtolower($name)]); $i++) {
        $name = "$base ($i)";
      }
      $files[mb_strtolower($name)] = [$path, "$name.pdf", (int) $media->id()];
      $size += filesize($path);
    }
    if (!$files) {
      return [[], 0, 'Aucune partition à télécharger.'];
    }
    if ($size > self::MAX_BYTES) {
      return [[], 0, 'Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.'];
    }
    $zip = new \ZipArchive();
    $ok = $zip->open($target, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE;
    foreach ($files as [$path, $name]) {
      // A PDF is already compressed.
      $ok = $ok && $zip->addFile($path, $name, 0, 0, \ZipArchive::FL_ENC_UTF_8)
        && $zip->setCompressionName($name, \ZipArchive::CM_STORE);
    }
    if (!$ok || !$zip->close()) {
      return [[], 0, 'Le zip n’a pas pu être créé. Réessayez avec moins de partitions.'];
    }
    return [array_column($files, 2), $size, NULL];
  }

  /**
   * Name accepted by Windows, macOS and Linux.
   */
  private function safeName(string $name): string {
    $name = preg_replace('/[\\\\\/:*?"<>|\x00-\x1f]+/u', ' ', $name);
    return trim(mb_substr(trim(preg_replace('/\s+/u', ' ', $name)), 0, 100), ' .');
  }

}
