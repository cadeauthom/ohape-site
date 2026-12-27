<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Entity\EntityTypeManagerInterface;

/**
 * Pupitres et instruments, y compris ceux ajoutés par l'administrateur.
 *
 * Les ajouts sont dans le pupitre (field_instruments, séparés par des virgules),
 * sa clé fixe dans field_cle.
 */
final class Instruments {

  public function __construct(private readonly EntityTypeManagerInterface $entityTypeManager) {}

  /**
   * @return \Drupal\taxonomy\TermInterface[]
   */
  public function pupitres(): array {
    $storage = $this->entityTypeManager->getStorage('taxonomy_term');
    return $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('vid', 'pupitre')->sort('weight')->sort('name')->execute());
  }

  /**
   * Titre et pupitres lus dans un nom de fichier (pupitres : clés).
   */
  public function lire(string $filename): array {
    $ajouts = [];
    foreach ($this->pupitres() as $pupitre) {
      $cle = (string) $pupitre->get('field_cle')->value;
      if ($cle !== '') {
        $ajouts[$cle] = self::liste((string) $pupitre->get('field_instruments')->value);
      }
    }
    return PupitreGuesser::parse($filename, array_filter($ajouts));
  }

  /**
   * Tous les noms reconnus : id => ['nom', 'cle', 'base', 'ajouts'].
   */
  public function reconnus(): array {
    $noms = [];
    foreach ($this->pupitres() as $id => $pupitre) {
      $noms[$id] = [
        'nom' => (string) $pupitre->label(),
        'cle' => (string) $pupitre->get('field_cle')->value,
        'base' => PupitreGuesser::BASE[(string) $pupitre->get('field_cle')->value] ?? '',
        'ajouts' => implode(', ', self::liste((string) $pupitre->get('field_instruments')->value)),
      ];
    }
    return $noms;
  }

  /**
   * « Accordéon, bandonéon » → [Accordéon, bandonéon].
   */
  public static function liste(string $texte): array {
    return array_values(array_filter(array_map(trim(...), preg_split('/[,;\n]+/', $texte)), static fn($mot) => $mot !== ''));
  }

}
