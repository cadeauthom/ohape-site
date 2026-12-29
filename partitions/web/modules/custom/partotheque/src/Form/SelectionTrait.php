<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\partotheque\Controller\ZipController;

/**
 * Sheets checked in the list, passed in the URL (?ids[]=…).
 */
trait SelectionTrait {

  /**
   * Those on which the user has this access right.
   *
   * @return \Drupal\media\MediaInterface[]
   */
  private function selection(string $operation): array {
    $ids = $this->getRequest()->query->all()['ids'] ?? [];
    $ids = is_array($ids) ? array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id))) : [];
    if (!$ids || count($ids) > ZipController::MAX) {
      return [];
    }
    return array_filter(
      $this->entityTypeManager->getStorage('media')->loadMultiple($ids),
      static fn($media) => $media->bundle() === 'sheet' && $media->access($operation),
    );
  }

  private function emptySelection(): array {
    return ['empty' => ['#markup' => '<p>Aucune partition choisie : cochez-en dans la liste (' . ZipController::MAX . ' au maximum).</p>']];
  }

}
