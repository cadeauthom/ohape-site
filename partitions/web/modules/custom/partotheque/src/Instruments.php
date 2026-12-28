<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\taxonomy\TermInterface;

/**
 * Pupitres et instruments, y compris ceux ajoutés par l'administrateur.
 *
 * Dans chaque pupitre : sa clé fixe (field_cle), les instruments ajoutés par
 * pupitres.yml (field_instruments, réécrit à chaque alignement) et ceux
 * ajoutés sur le site (field_alias_site, jamais touché par l'alignement).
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
        $ajouts[$cle] = [...self::liste((string) $pupitre->get('field_instruments')->value), ...self::site($pupitre)];
      }
    }
    return PupitreGuesser::parse($filename, array_filter($ajouts));
  }

  /**
   * Tous les noms reconnus : id => ['nom', 'cle', 'base', 'ajouts', 'site'].
   */
  public function reconnus(): array {
    $noms = [];
    foreach ($this->pupitres() as $id => $pupitre) {
      $noms[$id] = [
        'nom' => (string) $pupitre->label(),
        'cle' => (string) $pupitre->get('field_cle')->value,
        'base' => PupitreGuesser::BASE[(string) $pupitre->get('field_cle')->value] ?? '',
        'ajouts' => implode(', ', self::liste((string) $pupitre->get('field_instruments')->value)),
        'site' => implode(', ', self::site($pupitre)),
      ];
    }
    return $noms;
  }

  /**
   * Instruments ajoutés sur le site, sans ceux que pupitres.yml a repris depuis.
   *
   * @return string[]
   */
  public static function site(TermInterface $pupitre): array {
    $fichier = array_map(PupitreGuesser::mot(...), self::liste((string) $pupitre->get('field_instruments')->value));
    return array_values(array_filter(
      self::liste((string) $pupitre->get('field_alias_site')->value),
      static fn($mot) => !in_array(PupitreGuesser::mot($mot), $fichier, TRUE),
    ));
  }

  /**
   * « Accordéon, bandonéon » → [Accordéon, bandonéon].
   */
  public static function liste(string $texte): array {
    return array_values(array_filter(array_map(trim(...), preg_split('/[,;\n]+/', $texte)), static fn($mot) => $mot !== ''));
  }

}
