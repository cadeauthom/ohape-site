<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\media\MediaInterface;
use Drupal\node\NodeInterface;

/**
 * Fait le lien entre les titres lus dans les fichiers et les œuvres.
 *
 * Le lien est enregistré dans l'œuvre (field_noms_fichiers).
 */
final class Titres {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly AccountInterface $currentUser,
    private readonly Instruments $instruments,
  ) {}

  /**
   * @return \Drupal\node\NodeInterface[]
   */
  public function oeuvres(): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $ids = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'oeuvre')->sort('title')->execute();
    return $storage->loadMultiple($ids);
  }

  /**
   * Choix d'une œuvre dans une liste : existante, ou « nouveau ».
   */
  public function options(): array {
    $options = array_map(static fn($oeuvre) => (string) $oeuvre->label(), $this->oeuvres());
    return array_filter(['Œuvres existantes' => $options]) + ['nouveau' => '+ Nouveau titre…'];
  }

  /**
   * Œuvre portant ce titre, sinon celle à qui ce nom a déjà été associé.
   */
  public function find(string $title): ?NodeInterface {
    $key = PupitreGuesser::key($title);
    if ($key === '') {
      return NULL;
    }
    $alias = NULL;
    foreach ($this->oeuvres() as $oeuvre) {
      if (PupitreGuesser::key((string) $oeuvre->label()) === $key) {
        return $oeuvre;
      }
      foreach ($oeuvre->get('field_noms_fichiers') as $item) {
        if (PupitreGuesser::key((string) $item->value) === $key) {
          $alias = $oeuvre;
        }
      }
    }
    return $alias;
  }

  /**
   * Range la partition dans l'œuvre choisie, sinon dans celle de ce titre, créée au besoin.
   */
  public function rattacher(MediaInterface $media, ?NodeInterface $oeuvre, string $title): NodeInterface {
    $oeuvre ??= $this->find($title)
      ?? $this->entityTypeManager->getStorage('node')->create(['type' => 'oeuvre', 'title' => trim($title), 'uid' => $this->currentUser->id()]);
    $noms = $oeuvre->get('field_noms_fichiers')->getValue();
    if ($file = $media->get('field_media_document')->entity) {
      $this->remember($oeuvre, [$this->instruments->lire($file->getFilename())['titre']]);
    }
    if ($oeuvre->isNew() || $oeuvre->get('field_noms_fichiers')->getValue() !== $noms) {
      $oeuvre->save();
    }
    $media->set('field_oeuvre', $oeuvre)->set('field_titre_propose', NULL);
    return $oeuvre;
  }

  /**
   * Retient les noms lus dans les fichiers ; le dernier choix l'emporte.
   */
  public function remember(NodeInterface $oeuvre, array $names): void {
    foreach ($names as $name) {
      $key = PupitreGuesser::key($name);
      if ($key === '' || $key === PupitreGuesser::key((string) $oeuvre->label())) {
        continue;
      }
      foreach ($this->oeuvres() as $other) {
        $kept = array_filter(array_column($other->get('field_noms_fichiers')->getValue(), 'value'),
          static fn($value) => PupitreGuesser::key($value) !== $key);
        if ($other->id() !== $oeuvre->id() && count($kept) !== $other->get('field_noms_fichiers')->count()) {
          $other->set('field_noms_fichiers', array_values($kept))->save();
        }
      }
      $values = array_column($oeuvre->get('field_noms_fichiers')->getValue(), 'value');
      if (!in_array($key, array_map(PupitreGuesser::key(...), $values), TRUE)) {
        $oeuvre->get('field_noms_fichiers')->appendItem(mb_substr($name, 0, 255));
      }
    }
  }

}
