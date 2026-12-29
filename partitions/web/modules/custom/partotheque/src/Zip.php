<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileSystemInterface;

/**
 * Fabrique un zip de partitions : un dossier par œuvre, le nom du PDF tel quel.
 *
 * Utilisé par le téléchargement des musiciens et par les liens de partage.
 */
final class Zip {

  public const MAX = 200;

  public const MAX_OCTETS = 300 * 1024 * 1024;

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly FileSystemInterface $fileSystem,
  ) {}

  /**
   * Ids de partitions reçus d'un formulaire (chiffres seulement, sans doublon).
   *
   * @return string[]
   */
  public static function ids(mixed $ids): array {
    return is_array($ids) ? array_values(array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id)))) : [];
  }

  /**
   * Écrit le zip dans $chemin (chemin réel).
   *
   * Seulement les partitions publiées que la personne connectée peut ouvrir.
   *
   * @return array{0: int[], 1: int, 2: ?string}
   *   Ids des partitions mises dans le zip, taille totale des PDF, erreur.
   */
  public function construire(array $ids, string $chemin): array {
    if (count($ids) > self::MAX) {
      return [[], 0, 'Un zip contient au maximum ' . self::MAX . ' partitions. Choisissez un concert ou un pupitre.'];
    }
    $files = [];
    $size = 0;
    foreach ($this->entityTypeManager->getStorage('media')->loadMultiple($ids) as $media) {
      // Même contrôle que pour ouvrir le PDF seul.
      if ($media->bundle() !== 'partition' || !$media->isPublished() || !$media->access('view')) {
        continue;
      }
      $path = $this->fileSystem->realpath((string) $media->get('field_media_document')->entity?->getFileUri());
      $folder = $this->nom((string) $media->get('field_oeuvre')->entity?->label()) ?: 'Sans titre';
      $base = $folder . '/' . ($this->nom(preg_replace('/\.pdf$/i', '', (string) $media->label())) ?: 'Partition');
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
    if ($size > self::MAX_OCTETS) {
      return [[], 0, 'Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.'];
    }
    $zip = new \ZipArchive();
    $ok = $zip->open($chemin, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE;
    foreach ($files as [$path, $name]) {
      // Un PDF est déjà compressé.
      $ok = $ok && $zip->addFile($path, $name, 0, 0, \ZipArchive::FL_ENC_UTF_8)
        && $zip->setCompressionName($name, \ZipArchive::CM_STORE);
    }
    if (!$ok || !$zip->close()) {
      return [[], 0, 'Le zip n’a pas pu être créé. Réessayez avec moins de partitions.'];
    }
    return [array_column($files, 2), $size, NULL];
  }

  /**
   * Nom accepté par Windows, macOS et Linux.
   */
  private function nom(string $name): string {
    $name = preg_replace('/[\\\\\/:*?"<>|\x00-\x1f]+/u', ' ', $name);
    return trim(mb_substr(trim(preg_replace('/\s+/u', ' ', $name)), 0, 100), ' .');
  }

}
