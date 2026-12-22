<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\file\FileInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\media\MediaInterface;
use Drupal\ohape_partitions\PupitreGuesser;
use Drupal\ohape_partitions\UploadedNames;

/**
 * Pré-remplit les partitions à l'enregistrement.
 */
final class PartitionHooks {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly UploadedNames $uploadedNames,
  ) {}

  /**
   * Garde le nom envoyé quand deux fichiers portent le même.
   */
  #[Hook('file_presave')]
  public function filePresave(FileInterface $file): void {
    if ($file->isNew()) {
      $file->setFilename($this->uploadedNames->original((string) $file->getFilename()));
    }
  }

  /**
   * Complète le libellé et les pupitres, sans écraser une saisie.
   */
  #[Hook('media_presave')]
  public function mediaPresave(MediaInterface $media): void {
    if ($media->bundle() !== 'partition') {
      return;
    }
    $file = $media->get('field_media_document')->entity;
    if (!$file) {
      return;
    }
    $filename = $file->getFilename();

    if ($media->isNew() && in_array($media->label(), [NULL, '', $filename], TRUE)) {
      $media->setName(PupitreGuesser::label($filename));
    }

    if ($media->get('field_pupitres')->isEmpty()) {
      $ids = $this->entityTypeManager->getStorage('taxonomy_term')->getQuery()
        ->accessCheck(FALSE)
        ->condition('vid', 'pupitre')
        ->condition('name', PupitreGuesser::guess($filename), 'IN')
        ->sort('weight')
        ->execute();
      $media->set('field_pupitres', array_values($ids));
    }
  }

  /**
   * Une partition à valider n'est lisible que par ceux qui valident.
   */
  #[Hook('media_access')]
  public function mediaAccess(MediaInterface $media, string $operation, AccountInterface $account): AccessResultInterface {
    if ($operation === 'view' && $media->bundle() === 'partition' && !$media->isPublished()) {
      return AccessResult::allowedIfHasPermission($account, 'edit any partition media')->addCacheableDependency($media);
    }
    return AccessResult::neutral();
  }

}
