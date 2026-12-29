<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\file\FileInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\media\MediaInterface;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\Sections;
use Drupal\partotheque\UploadedNames;
use Drupal\partotheque\ViewMode;

/**
 * Prefills sheets on save.
 */
final class SheetHooks {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly UploadedNames $uploadedNames,
    private readonly Sections $sections,
    private readonly ViewMode $viewMode,
  ) {}

  /**
   * Keeps the uploaded name when two files have the same one.
   */
  #[Hook('file_presave')]
  public function filePresave(FileInterface $file): void {
    if ($file->isNew()) {
      $file->setFilename($this->uploadedNames->original((string) $file->getFilename()));
    }
  }

  /**
   * File name as is; sections guessed if not chosen.
   *
   * Not recognized: stays empty, to be completed in "Import".
   */
  #[Hook('media_presave')]
  public function mediaPresave(MediaInterface $media): void {
    if ($media->bundle() !== 'sheet') {
      return;
    }
    $file = $media->get('field_media_document')->entity;
    if (!$file) {
      return;
    }
    $filename = $file->getFilename();

    $media->setName($filename);

    $keys = $this->sections->read($filename)['sections'];
    if ($keys && $media->get('field_sections')->isEmpty()) {
      $ids = $this->entityTypeManager->getStorage('taxonomy_term')->getQuery()
        ->accessCheck(FALSE)
        ->condition('vid', 'section')
        ->condition('field_key', $keys, 'IN')
        ->sort('weight')
        ->execute();
      $media->set('field_sections', array_values($ids));
    }
  }

  /**
   * A musician only reads validated sheets of a visible piece.
   *
   * An archivist in musician view is treated as a musician.
   */
  #[Hook('media_access')]
  public function mediaAccess(MediaInterface $media, string $operation, AccountInterface $account): AccessResultInterface {
    if ($operation !== 'view' || $media->bundle() !== 'sheet') {
      return AccessResult::neutral();
    }
    $manager = AccessResult::allowedIf($this->viewMode->editing($account))
      ->cachePerPermissions()->addCacheContexts(['partotheque_view_mode'])->addCacheableDependency($media);
    if ($manager->isAllowed()) {
      return $manager;
    }
    if (!$media->isPublished()) {
      return ViewMode::isManager($account) ? AccessResult::forbidden()->addCacheableDependency($manager) : $manager;
    }
    $piece = $media->get('field_piece')->entity;
    $result = AccessResult::forbiddenIf(!Concerts::visible($piece))->addCacheableDependency($manager);
    foreach ([$piece, ...($piece?->get('field_concerts')->referencedEntities() ?? [])] as $entity) {
      if ($entity) {
        $result->addCacheableDependency($entity);
      }
    }
    return $result;
  }

}
