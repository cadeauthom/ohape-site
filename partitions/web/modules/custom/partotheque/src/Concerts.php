<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Render\MarkupInterface;
use Drupal\Component\Utility\Html;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Render\Markup;
use Drupal\Core\Url;
use Drupal\node\NodeInterface;
use Drupal\taxonomy\TermInterface;

/**
 * Concerts, leur programme et ce qu'ils rendent visible.
 */
final class Concerts {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly TimeInterface $time,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * Du plus ancien au plus récent : id => [nom, date AAAA-MM-JJ ou vide si permanent, activé].
   */
  public function all(): array {
    $list = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadByProperties(['vid' => 'concert', 'status' => 1]) as $id => $term) {
      $list[$id] = [(string) $term->label(), (string) $term->get('field_date')->value, self::actif($term)];
    }
    uasort($list, static fn($a, $b) => $a[1] <=> $b[1]);
    return $list;
  }

  /**
   * Du plus récent au plus ancien : id => « Nom (JJ/MM/AAAA) ».
   */
  public function options(bool $all): array {
    $options = [];
    foreach (array_reverse($this->all(), TRUE) as $id => [$name, $date, $actif]) {
      if ($all || $actif) {
        $options[$id] = $name . ($date ? ' (' . implode('/', array_reverse(explode('-', $date))) . ')' : ' (permanent)') . ($actif ? '' : ' – désactivé');
      }
    }
    return $options;
  }

  /**
   * Prochain concert activé, jour même compris.
   */
  public function next(): ?string {
    $today = $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d');
    foreach ($this->all() as $id => [, $date, $actif]) {
      if ($actif && $date >= $today) {
        return (string) $id;
      }
    }
    return NULL;
  }

  public static function actif(TermInterface $concert): bool {
    return $concert->get('field_actif')->isEmpty() || (bool) $concert->get('field_actif')->value;
  }

  /**
   * Les musiciens voient les œuvres au programme d'un concert activé, et
   * celles rendues visibles à part (field_visible).
   */
  public static function visible(?NodeInterface $oeuvre): bool {
    return self::visibleSeule($oeuvre) || self::auProgramme($oeuvre);
  }

  /**
   * Rendue visible même sans concert.
   */
  public static function visibleSeule(?NodeInterface $oeuvre): bool {
    return (bool) ($oeuvre?->hasField('field_visible') && $oeuvre->get('field_visible')->value);
  }

  /**
   * Au programme d'un concert activé.
   */
  public static function auProgramme(?NodeInterface $oeuvre): bool {
    foreach ($oeuvre?->get('field_concerts')->referencedEntities() ?? [] as $concert) {
      if (self::actif($concert)) {
        return TRUE;
      }
    }
    return FALSE;
  }

  /**
   * Ces œuvres ne sont au programme d'aucun concert activé.
   */
  public static function avertissement(array $titres): MarkupInterface {
    return Markup::create('Pas encore visible par les musiciens : ' . Html::escape(implode(', ', $titres))
      . '. Pour cela, <a href="' . Url::fromRoute('partotheque.concerts')->toString() . '">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.');
  }

  /**
   * Œuvres au programme d'un concert, par titre.
   *
   * @return \Drupal\node\NodeInterface[]
   */
  public function programme(int|string $concert): array {
    $storage = $this->entityTypeManager->getStorage('node');
    return $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('type', 'oeuvre')->condition('field_concerts', $concert)->sort('title')->execute());
  }

  /**
   * Œuvres au programme d'aucun concert.
   *
   * @return \Drupal\node\NodeInterface[]
   */
  public function sansConcert(): array {
    $storage = $this->entityTypeManager->getStorage('node');
    return $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('type', 'oeuvre')->notExists('field_concerts')->execute());
  }

  /**
   * Œuvres rendues visibles qui ne sont au programme d'aucun concert activé.
   *
   * @return \Drupal\node\NodeInterface[]
   */
  public function visiblesSansConcert(): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $oeuvres = $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('type', 'oeuvre')->condition('field_visible', 1)->execute());
    return array_filter($oeuvres, static fn($oeuvre) => !self::auProgramme($oeuvre));
  }

  /**
   * Partitions d'une œuvre, à valider comprises.
   *
   * @return int[]
   */
  public function partitions(int|string $oeuvre): array {
    return array_values($this->entityTypeManager->getStorage('media')->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'partition')->condition('field_oeuvre', $oeuvre)->execute());
  }

  /**
   * Vrai si ce pupitre a une partition publiée dans ce concert et cette œuvre.
   */
  public function jouePar(int|string $pupitre, mixed $concert, mixed $oeuvre): bool {
    $query = $this->entityTypeManager->getStorage('media')->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'partition')->condition('status', 1)->condition('field_pupitres', $pupitre);
    if (is_scalar($concert) && ctype_digit((string) $concert)) {
      $query->condition('field_oeuvre.entity:node.field_concerts', $concert);
    }
    if (is_scalar($oeuvre) && ctype_digit((string) $oeuvre)) {
      $query->condition('field_oeuvre', $oeuvre);
    }
    return (bool) $query->range(0, 1)->execute();
  }

  /**
   * Titres des œuvres qui n'auraient plus rien sans ces partitions.
   */
  public function videsSans(array $partitions): array {
    $titres = [];
    foreach ($this->entityTypeManager->getStorage('media')->loadMultiple($partitions) as $media) {
      $oeuvre = $media->get('field_oeuvre')->entity;
      if ($oeuvre && !isset($titres[$oeuvre->id()]) && !array_diff($this->partitions($oeuvre->id()), $partitions)) {
        $titres[$oeuvre->id()] = (string) $oeuvre->label();
      }
    }
    return array_values($titres);
  }

  /**
   * Ajoute l'œuvre au programme du concert, ou l'en retire.
   */
  public function programmer(NodeInterface $oeuvre, int|string $concert, bool $present): void {
    $ids = array_column($oeuvre->get('field_concerts')->getValue(), 'target_id');
    if (in_array($concert, $ids) !== $present) {
      $ids = $present ? [...$ids, $concert] : array_values(array_filter($ids, static fn($id) => $id != $concert));
      $oeuvre->set('field_concerts', $ids)->save();
    }
  }

}
