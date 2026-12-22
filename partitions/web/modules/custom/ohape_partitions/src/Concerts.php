<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Liste, recherche et création des concerts.
 */
final class Concerts {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly TimeInterface $time,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * Du plus ancien au plus récent : id => [nom, date AAAA-MM-JJ].
   */
  public function all(): array {
    $list = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadByProperties(['vid' => 'concert', 'status' => 1]) as $id => $term) {
      $list[$id] = [(string) $term->label(), (string) $term->get('field_date')->value];
    }
    uasort($list, static fn($a, $b) => $a[1] <=> $b[1]);
    return $list;
  }

  /**
   * Du plus récent au plus ancien : id => « Nom (JJ/MM/AAAA) ».
   */
  public function options(): array {
    return array_map(
      static fn($c) => $c[1] ? $c[0] . ' (' . implode('/', array_reverse(explode('-', $c[1]))) . ')' : $c[0],
      array_reverse($this->all(), TRUE),
    );
  }

  /**
   * Prochain concert, jour même compris.
   */
  public function next(): ?string {
    $today = $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d');
    foreach ($this->all() as $id => [, $date]) {
      if ($date >= $today) {
        return (string) $id;
      }
    }
    return NULL;
  }

  /**
   * Concert de ce nom à cette date, créé s'il n'existe pas.
   */
  public function findOrCreate(string $name, string $date): string {
    foreach ($this->all() as $id => [$label, $day]) {
      if ($day === $date && PupitreGuesser::key($label) === PupitreGuesser::key($name)) {
        return (string) $id;
      }
    }
    $term = $this->entityTypeManager->getStorage('taxonomy_term')->create(['vid' => 'concert', 'name' => $name, 'field_date' => $date]);
    $term->save();
    return (string) $term->id();
  }

}
