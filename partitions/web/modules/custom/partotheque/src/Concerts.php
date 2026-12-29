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
 * Concerts, their program and what they make visible.
 */
final class Concerts {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly TimeInterface $time,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * Oldest to newest: id => [name, date YYYY-MM-DD or empty if permanent, active].
   */
  public function all(): array {
    $list = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadByProperties(['vid' => 'concert', 'status' => 1]) as $id => $term) {
      $list[$id] = [(string) $term->label(), (string) $term->get('field_date')->value, self::isActive($term)];
    }
    uasort($list, static fn($a, $b) => $a[1] <=> $b[1]);
    return $list;
  }

  /**
   * Newest to oldest: id => "Name (DD/MM/YYYY)".
   */
  public function options(bool $all): array {
    $options = [];
    foreach (array_reverse($this->all(), TRUE) as $id => [$name, $date, $active]) {
      if ($all || $active) {
        $options[$id] = $name . ($date ? ' (' . implode('/', array_reverse(explode('-', $date))) . ')' : ' (permanent)') . ($active ? '' : ' – désactivé');
      }
    }
    return $options;
  }

  /**
   * Next active concert, same day included.
   */
  public function next(): ?string {
    $today = $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d');
    foreach ($this->all() as $id => [, $date, $active]) {
      if ($active && $date >= $today) {
        return (string) $id;
      }
    }
    return NULL;
  }

  public static function isActive(TermInterface $concert): bool {
    return $concert->get('field_active')->isEmpty() || (bool) $concert->get('field_active')->value;
  }

  /**
   * Musicians see the pieces on the program of an active concert, and those
   * made visible separately (field_visible).
   */
  public static function visible(?NodeInterface $piece): bool {
    return self::visibleAlone($piece) || self::onProgram($piece);
  }

  /**
   * Made visible even without a concert.
   */
  public static function visibleAlone(?NodeInterface $piece): bool {
    return (bool) ($piece?->hasField('field_visible') && $piece->get('field_visible')->value);
  }

  /**
   * On the program of an active concert.
   */
  public static function onProgram(?NodeInterface $piece): bool {
    foreach ($piece?->get('field_concerts')->referencedEntities() ?? [] as $concert) {
      if (self::isActive($concert)) {
        return TRUE;
      }
    }
    return FALSE;
  }

  /**
   * These pieces are on the program of no active concert.
   */
  public static function warning(array $titles): MarkupInterface {
    return Markup::create('Pas encore visible par les musiciens : ' . Html::escape(implode(', ', $titles))
      . '. Pour cela, <a href="' . Url::fromRoute('partotheque.programs')->toString() . '">ajoutez-le au programme d’un concert activé ou rendez-le visible</a>.');
  }

  /**
   * Pieces on a concert's program, by title.
   *
   * @return \Drupal\node\NodeInterface[]
   */
  public function program(int|string $concert): array {
    $storage = $this->entityTypeManager->getStorage('node');
    return $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('type', 'piece')->condition('field_concerts', $concert)->sort('title')->execute());
  }

  /**
   * Pieces on no concert's program.
   *
   * @return \Drupal\node\NodeInterface[]
   */
  public function withoutConcert(): array {
    $storage = $this->entityTypeManager->getStorage('node');
    return $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('type', 'piece')->notExists('field_concerts')->execute());
  }

  /**
   * Pieces made visible that are on no active concert's program.
   *
   * @return \Drupal\node\NodeInterface[]
   */
  public function visibleWithoutConcert(): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $pieces = $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('type', 'piece')->condition('field_visible', 1)->execute());
    return array_filter($pieces, static fn($piece) => !self::onProgram($piece));
  }

  /**
   * Sheets of a piece, including those awaiting validation.
   *
   * @return int[]
   */
  public function sheets(int|string $piece): array {
    return array_values($this->entityTypeManager->getStorage('media')->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'sheet')->condition('field_piece', $piece)->execute());
  }

  /**
   * TRUE if this section has a published sheet in this concert and this piece.
   */
  public function playedBy(int|string $section, mixed $concert, mixed $piece): bool {
    $query = $this->entityTypeManager->getStorage('media')->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'sheet')->condition('status', 1)->condition('field_sections', $section);
    if (is_scalar($concert) && ctype_digit((string) $concert)) {
      $query->condition('field_piece.entity:node.field_concerts', $concert);
    }
    if (is_scalar($piece) && ctype_digit((string) $piece)) {
      $query->condition('field_piece', $piece);
    }
    return (bool) $query->range(0, 1)->execute();
  }

  /**
   * Titles of the pieces that would have nothing left without these sheets.
   */
  public function emptiedBy(array $sheets): array {
    $titles = [];
    foreach ($this->entityTypeManager->getStorage('media')->loadMultiple($sheets) as $media) {
      $piece = $media->get('field_piece')->entity;
      if ($piece && !isset($titles[$piece->id()]) && !array_diff($this->sheets($piece->id()), $sheets)) {
        $titles[$piece->id()] = (string) $piece->label();
      }
    }
    return array_values($titles);
  }

  /**
   * Adds the piece to the concert's program, or removes it.
   */
  public function schedule(NodeInterface $piece, int|string $concert, bool $present): void {
    $ids = array_column($piece->get('field_concerts')->getValue(), 'target_id');
    if (in_array($concert, $ids) !== $present) {
      $ids = $present ? [...$ids, $concert] : array_values(array_filter($ids, static fn($id) => $id != $concert));
      $piece->set('field_concerts', $ids)->save();
    }
  }

}
