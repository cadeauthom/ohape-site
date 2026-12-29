<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Batch\BatchBuilder;

/**
 * Deletes a concert in steps: a program can have 500 PDFs.
 *
 * The concert goes last: if interrupted, it can be started again.
 */
final class ConcertsBatch {

  private const BATCH = 25;

  public static function batchDelete(int $concert, bool $program): array {
    $batch = (new BatchBuilder())->setTitle('Suppression du concert')->setFinishCallback([self::class, 'finished']);
    foreach (\Drupal::service(Concerts::class)->program($concert) as $id => $piece) {
      $batch->addOperation([self::class, 'piece'], [(int) $id, $concert, $program]);
    }
    $batch->addOperation([self::class, 'concert'], [$concert]);
    return $batch->toArray();
  }

  public static function piece(int $id, int $concert, bool $delete, &$context): void {
    $entities = \Drupal::entityTypeManager();
    $concerts = \Drupal::service(Concerts::class);
    $piece = $entities->getStorage('node')->load($id);
    if (!$piece) {
      return;
    }
    $others = array_filter($piece->get('field_concerts')->referencedEntities(), static fn($c) => (int) $c->id() !== $concert);
    if (!$delete || $others) {
      $concerts->schedule($piece, $concert, FALSE);
      return;
    }
    $ids = $concerts->sheets($id);
    $context['sandbox']['total'] ??= count($ids);
    $batch = array_slice($ids, 0, self::BATCH);
    $media = $entities->getStorage('media');
    // The PDF goes with its sheet.
    $media->delete($media->loadMultiple($batch));
    $context['results']['sheets'] = ($context['results']['sheets'] ?? 0) + count($batch);
    if (count($ids) > count($batch)) {
      $context['finished'] = 1 - (count($ids) - count($batch)) / ($context['sandbox']['total'] + 1);
      return;
    }
    // Already gone with its last sheet, if it had any.
    $entities->getStorage('node')->load($id)?->delete();
    $context['results']['pieces'] = ($context['results']['pieces'] ?? 0) + 1;
  }

  public static function concert(int $id, &$context): void {
    $concert = \Drupal::entityTypeManager()->getStorage('taxonomy_term')->load($id);
    if ($concert) {
      $context['results']['concert'] = $concert->label();
      $concert->delete();
    }
  }

  public static function finished(bool $success, array $results): void {
    if (!$success || !isset($results['concert'])) {
      \Drupal::messenger()->addError('La suppression s’est arrêtée en route. Recommencez pour la terminer.');
      return;
    }
    $n = $results['pieces'] ?? 0;
    $p = $results['sheets'] ?? 0;
    \Drupal::messenger()->addStatus('Concert « ' . $results['concert'] . ' » supprimé'
      . ($n ? ', avec ' . ($n > 1 ? "$n œuvres" : '1 œuvre') . ' et ' . ($p > 1 ? "$p partitions" : "$p partition") : '') . '.');
  }

}
