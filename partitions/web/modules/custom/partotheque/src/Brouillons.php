<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\file\FileInterface;
use Drupal\media\MediaInterface;

/**
 * Transforme un PDF envoyé en partition « à valider ».
 */
final class Brouillons {

  public const DOSSIER = 'private://partitions';

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Titres $titres,
    private readonly AccountInterface $currentUser,
    private readonly Instruments $instruments,
    private readonly FileSystemInterface $fileSystem,
  ) {}

  /**
   * Partitions à valider : non publiées, ou sans pupitre.
   *
   * @return int[]
   */
  public function ids(): array {
    $query = $this->entityTypeManager->getStorage('media')->getQuery()->accessCheck(FALSE)->condition('bundle', 'partition')->sort('mid');
    $query->condition($query->orConditionGroup()->condition('status', 0)->notExists('field_pupitres'));
    return array_map(intval(...), array_values($query->execute()));
  }

  public function nombre(): int {
    return count($this->ids());
  }

  public function creer(FileInterface $file): MediaInterface {
    $read = $this->instruments->lire($file->getFilename());
    $oeuvre = $this->titres->find($read['titre']);
    $media = $this->entityTypeManager->getStorage('media')->create([
      'bundle' => 'partition',
      'status' => 0,
      'name' => $file->getFilename(),
      'uid' => $this->currentUser->id(),
      'field_media_document' => $file,
      'field_oeuvre' => $oeuvre,
      'field_titre_propose' => $oeuvre ? NULL : mb_substr(PupitreGuesser::titrePropose($read['titre']), 0, 255),
    ]);
    $media->save();
    return $media;
  }

  /**
   * Relit les partitions sans pupitre, après l'ajout d'un instrument.
   *
   * @return int
   *   Nombre de partitions reconnues.
   */
  public function relire(): int {
    $storage = $this->entityTypeManager->getStorage('media');
    $n = 0;
    foreach ($storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'partition')->notExists('field_pupitres')->execute()) as $media) {
      $read = $this->instruments->lire((string) $media->label());
      if (!$read['pupitres']) {
        continue;
      }
      if (!$media->isPublished() && $media->get('field_oeuvre')->isEmpty()) {
        // L'instrument inconnu était resté dans le titre.
        $oeuvre = $this->titres->find($read['titre']);
        $media->set('field_oeuvre', $oeuvre)
          ->set('field_titre_propose', $oeuvre ? NULL : mb_substr(PupitreGuesser::titrePropose($read['titre']), 0, 255));
      }
      // Le pupitre est déduit à l'enregistrement.
      $media->save();
      $n++;
    }
    return $n;
  }

  /**
   * PDF du dossier inconnus de la base.
   *
   * @return string[]
   */
  public function orphelins(): array {
    if (!is_dir(self::DOSSIER)) {
      return [];
    }
    $uris = array_keys($this->fileSystem->scanDirectory(self::DOSSIER, '/\.pdf$/i'));
    $connus = [];
    foreach ($this->entityTypeManager->getStorage('file')->getAggregateQuery()->accessCheck(FALSE)
      ->condition('uri', self::DOSSIER . '/', 'STARTS_WITH')->groupBy('uri')->execute() as $row) {
      $connus[$row['uri']] = TRUE;
    }
    $uris = array_filter($uris, static fn($uri) => !isset($connus[$uri]));
    sort($uris, SORT_NATURAL | SORT_FLAG_CASE);
    return $uris;
  }

  /**
   * Ce qui empêche d'ajouter ce fichier, ou NULL.
   */
  public function probleme(string $uri): ?string {
    return match (TRUE) {
      !mb_check_encoding($uri, 'UTF-8') => 'nom illisible, à renommer sans accents',
      self::enCours($uri) => 'envoi en cours, réessayez dans un instant',
      !self::pdf($uri) => 'ce n’est pas un PDF',
      $this->existe(basename($uri), $uri) => 'déjà dans la partothèque',
      default => NULL,
    };
  }

  /**
   * Ajoute un PDF déjà présent dans le dossier.
   */
  public function adopter(string $uri): MediaInterface {
    $file = $this->entityTypeManager->getStorage('file')->create(['uri' => $uri, 'status' => 1, 'uid' => $this->currentUser->id()]);
    $file->save();
    return $this->creer($file);
  }

  /**
   * Fichier récent sans la marque de fin d'un PDF : FileZilla n'a pas fini.
   */
  private static function enCours(string $uri): bool {
    clearstatcache(TRUE, $uri);
    return filemtime($uri) > time() - 60
      && !str_contains((string) file_get_contents($uri, FALSE, NULL, max(0, filesize($uri) - 2048)), '%%EOF');
  }

  /**
   * La norme tolère quelques octets avant l'en-tête.
   */
  public static function pdf(string $path): bool {
    return str_contains((string) file_get_contents($path, FALSE, NULL, 0, 1024), '%PDF-');
  }

  /**
   * Vrai si le même fichier (nom et contenu) est déjà dans la partothèque.
   */
  public function existe(string $name, string $path): bool {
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
