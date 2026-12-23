<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\file\FileInterface;
use Drupal\media\MediaInterface;

/**
 * Transforme un PDF envoyé en partition « à valider ».
 */
final class Brouillons {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Titres $titres,
    private readonly AccountInterface $currentUser,
    private readonly Instruments $instruments,
  ) {}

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
