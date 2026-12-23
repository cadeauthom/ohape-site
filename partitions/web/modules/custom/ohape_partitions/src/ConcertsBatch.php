<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Batch\BatchBuilder;

/**
 * Suppression d'un concert par étapes : un programme peut avoir 500 PDF.
 *
 * Le concert part en dernier : en cas d'arrêt, on peut recommencer.
 */
final class ConcertsBatch {

  private const LOT = 25;

  public static function suppression(int $concert, bool $programme): array {
    $batch = (new BatchBuilder())->setTitle('Suppression du concert')->setFinishCallback([self::class, 'finished']);
    foreach (\Drupal::service(Concerts::class)->programme($concert) as $id => $oeuvre) {
      $batch->addOperation([self::class, 'oeuvre'], [(int) $id, $concert, $programme]);
    }
    $batch->addOperation([self::class, 'concert'], [$concert]);
    return $batch->toArray();
  }

  public static function oeuvre(int $id, int $concert, bool $delete, &$context): void {
    $entities = \Drupal::entityTypeManager();
    $concerts = \Drupal::service(Concerts::class);
    $oeuvre = $entities->getStorage('node')->load($id);
    if (!$oeuvre) {
      return;
    }
    $others = array_filter($oeuvre->get('field_concerts')->referencedEntities(), static fn($c) => (int) $c->id() !== $concert);
    if (!$delete || $others) {
      $concerts->programmer($oeuvre, $concert, FALSE);
      return;
    }
    $ids = $concerts->partitions($id);
    $context['sandbox']['total'] ??= count($ids);
    $lot = array_slice($ids, 0, self::LOT);
    $media = $entities->getStorage('media');
    // Le PDF part avec sa partition.
    $media->delete($media->loadMultiple($lot));
    $context['results']['partitions'] = ($context['results']['partitions'] ?? 0) + count($lot);
    if (count($ids) > count($lot)) {
      $context['finished'] = 1 - (count($ids) - count($lot)) / ($context['sandbox']['total'] + 1);
      return;
    }
    // Déjà partie avec sa dernière partition, si elle en avait.
    $entities->getStorage('node')->load($id)?->delete();
    $context['results']['oeuvres'] = ($context['results']['oeuvres'] ?? 0) + 1;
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
    $n = $results['oeuvres'] ?? 0;
    $p = $results['partitions'] ?? 0;
    \Drupal::messenger()->addStatus('Concert « ' . $results['concert'] . ' » supprimé'
      . ($n ? ', avec ' . ($n > 1 ? "$n œuvres" : '1 œuvre') . ' et ' . ($p > 1 ? "$p partitions" : "$p partition") : '') . '.');
  }

}
