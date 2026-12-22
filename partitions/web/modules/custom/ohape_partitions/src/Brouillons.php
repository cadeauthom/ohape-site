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
    private readonly Concerts $concerts,
    private readonly AccountInterface $currentUser,
  ) {}

  public function creer(FileInterface $file): MediaInterface {
    $read = PupitreGuesser::parse($file->getFilename());
    $oeuvre = $this->titres->find($read['titre']);
    $ids = $this->entityTypeManager->getStorage('taxonomy_term')->getQuery()->accessCheck(FALSE)
      ->condition('vid', 'pupitre')->condition('name', $read['pupitres'], 'IN')->sort('weight')->execute();
    $media = $this->entityTypeManager->getStorage('media')->create([
      'bundle' => 'partition',
      'status' => 0,
      'name' => $read['partie'] ?: PupitreGuesser::label($file->getFilename()),
      'uid' => $this->currentUser->id(),
      'field_media_document' => $file,
      'field_pupitres' => array_values($ids),
      'field_oeuvre' => $oeuvre,
      'field_titre_propose' => $oeuvre ? NULL : mb_substr(PupitreGuesser::titrePropose($read['titre']), 0, 255),
      // Une œuvre connue a déjà ses concerts : on n'en ajoute pas d'office.
      'field_concert_propose' => $oeuvre ? NULL : $this->concerts->next(),
    ]);
    $media->save();
    return $media;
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
