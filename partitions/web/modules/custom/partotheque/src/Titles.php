<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\media\MediaInterface;
use Drupal\node\NodeInterface;

/**
 * Links the titles read from file names to the pieces.
 *
 * The link is stored in the piece (field_file_names).
 */
final class Titles {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly AccountInterface $currentUser,
    private readonly Sections $sections,
  ) {}

  /**
   * @return \Drupal\node\NodeInterface[]
   */
  public function pieces(): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $ids = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'piece')->sort('title')->execute();
    return $storage->loadMultiple($ids);
  }

  /**
   * Choice of a piece in a list: existing, or "new".
   */
  public function options(): array {
    $options = array_map(static fn($piece) => (string) $piece->label(), $this->pieces());
    return array_filter(['Œuvres existantes' => $options]) + ['new' => '+ Nouveau titre…'];
  }

  /**
   * Piece with this title, otherwise the one this name was already associated with.
   */
  public function find(string $title): ?NodeInterface {
    $key = SectionGuesser::key($title);
    if ($key === '') {
      return NULL;
    }
    $alias = NULL;
    foreach ($this->pieces() as $piece) {
      if (SectionGuesser::key((string) $piece->label()) === $key) {
        return $piece;
      }
      foreach ($piece->get('field_file_names') as $item) {
        if (SectionGuesser::key((string) $item->value) === $key) {
          $alias = $piece;
        }
      }
    }
    return $alias;
  }

  /**
   * Files the sheet under the chosen piece, otherwise under the one with this title, created if needed.
   */
  public function attach(MediaInterface $media, ?NodeInterface $piece, string $title): NodeInterface {
    $piece ??= $this->find($title)
      ?? $this->entityTypeManager->getStorage('node')->create(['type' => 'piece', 'title' => trim($title), 'uid' => $this->currentUser->id()]);
    $names = $piece->get('field_file_names')->getValue();
    if ($file = $media->get('field_media_document')->entity) {
      $this->remember($piece, [$this->sections->read($file->getFilename())['title']]);
    }
    if ($piece->isNew() || $piece->get('field_file_names')->getValue() !== $names) {
      $piece->save();
    }
    $media->set('field_piece', $piece)->set('field_proposed_title', NULL);
    return $piece;
  }

  /**
   * Remembers the names read from the files; the last choice wins.
   */
  public function remember(NodeInterface $piece, array $names): void {
    foreach ($names as $name) {
      $key = SectionGuesser::key($name);
      if ($key === '' || $key === SectionGuesser::key((string) $piece->label())) {
        continue;
      }
      foreach ($this->pieces() as $other) {
        $kept = array_filter(array_column($other->get('field_file_names')->getValue(), 'value'),
          static fn($value) => SectionGuesser::key($value) !== $key);
        if ($other->id() !== $piece->id() && count($kept) !== $other->get('field_file_names')->count()) {
          $other->set('field_file_names', array_values($kept))->save();
        }
      }
      $values = array_column($piece->get('field_file_names')->getValue(), 'value');
      if (!in_array($key, array_map(SectionGuesser::key(...), $values), TRUE)) {
        $piece->get('field_file_names')->appendItem(mb_substr($name, 0, 255));
      }
    }
  }

}
