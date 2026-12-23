<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\ohape_partitions\Controller\ZipController;

/**
 * Partitions cochées dans la liste, transmises dans l'adresse (?ids[]=…).
 */
trait SelectionTrait {

  /**
   * Celles sur lesquelles la personne a ce droit.
   *
   * @return \Drupal\media\MediaInterface[]
   */
  private function selection(string $droit): array {
    $ids = $this->getRequest()->query->all()['ids'] ?? [];
    $ids = is_array($ids) ? array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id))) : [];
    if (!$ids || count($ids) > ZipController::MAX) {
      return [];
    }
    return array_filter(
      $this->entityTypeManager->getStorage('media')->loadMultiple($ids),
      static fn($media) => $media->bundle() === 'partition' && $media->access($droit),
    );
  }

  private function selectionVide(): array {
    return ['vide' => ['#markup' => '<p>Aucune partition choisie : cochez-en dans la liste (' . ZipController::MAX . ' au maximum).</p>']];
  }

}
