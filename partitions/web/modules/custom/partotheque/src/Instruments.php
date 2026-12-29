<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\State\StateInterface;
use Drupal\taxonomy\TermInterface;

/**
 * Pupitres et instruments, y compris ceux ajoutés par l'administrateur.
 *
 * Dans chaque pupitre : sa clé fixe (field_cle), les instruments ajoutés par
 * pupitres.yml (field_instruments, réécrit à chaque alignement) et ceux
 * ajoutés sur le site (field_alias_site, jamais touché par l'alignement).
 *
 * Un nom ajouté sur le site passe avant les noms par défaut (code et
 * fichier). « -orgue » neutralise un nom par défaut : l'instrument est
 * repéré (le titre est bien coupé) mais le pupitre reste à choisir.
 */
final class Instruments {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly StateInterface $state,
  ) {}

  /**
   * Pupitre de chaque instrument, d'après le fichier des pupitres.
   *
   * @return array<string, string>
   */
  public function carte(): array {
    return (array) $this->state->get(PupitresFichier::ETAT_CARTE, []);
  }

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
    return PupitreGuesser::parse($filename, $this->ajouts(), $this->carte());
  }

  /**
   * Mots ajoutés, par clé de pupitre ('' : neutralisés).
   *
   * Les mots du site remplacent ceux du fichier qui s'écrivent pareil.
   *
   * @return array<string, string[]>
   */
  public function ajouts(): array {
    $fichier = $site = [];
    $pris = [];
    foreach ($this->pupitres() as $pupitre) {
      $cle = (string) $pupitre->get('field_cle')->value;
      if ($cle === '') {
        continue;
      }
      $fichier[$cle] = self::liste((string) $pupitre->get('field_instruments')->value);
      foreach (self::site($pupitre) as $mot) {
        $neutre = str_starts_with($mot, '-');
        $mot = ltrim($mot, '- ');
        $site[$neutre ? '' : $cle][] = $mot;
        $pris[PupitreGuesser::mot($mot)] = TRUE;
      }
    }
    foreach ($fichier as $cle => $mots) {
      $fichier[$cle] = array_values(array_filter($mots, static fn($mot) => !isset($pris[PupitreGuesser::mot($mot)])));
    }
    $ajouts = $fichier;
    foreach ($site as $cle => $mots) {
      $ajouts[$cle] = [...($ajouts[$cle] ?? []), ...$mots];
    }
    return array_filter($ajouts);
  }

  /**
   * Tous les noms reconnus : id => ['nom', 'cle', 'base', 'ajouts', 'site'].
   *
   * « defaut » : noms par défaut (ajouts du fichier puis noms du code), un par
   * case ; « site » : texte des noms personnalisés (« -nom » : neutralisé).
   */
  public function reconnus(): array {
    $base = [];
    foreach ($this->carte() as $instrument => $cle) {
      $base[$cle][] = PupitreGuesser::INSTRUMENTS[$instrument] ?? '';
    }
    $noms = [];
    foreach ($this->pupitres() as $id => $pupitre) {
      $cle = (string) $pupitre->get('field_cle')->value;
      $noms[$id] = [
        'nom' => (string) $pupitre->label(),
        'cle' => $cle,
        'base' => implode(', ', array_filter($base[$cle] ?? [])),
        'ajouts' => implode(', ', self::liste((string) $pupitre->get('field_instruments')->value)),
        'site' => implode(', ', self::site($pupitre)),
      ];
      $noms[$id]['defaut'] = array_values(array_unique([...self::liste($noms[$id]['ajouts']), ...self::liste($noms[$id]['base'])]));
    }
    return $noms;
  }

  /**
   * Instruments ajoutés sur le site, sans ceux que pupitres.yml a repris depuis.
   *
   * Les neutralisés gardent leur « - ».
   *
   * @return string[]
   */
  public static function site(TermInterface $pupitre): array {
    $fichier = array_map(PupitreGuesser::mot(...), self::liste((string) $pupitre->get('field_instruments')->value));
    return array_values(array_filter(
      self::liste((string) $pupitre->get('field_alias_site')->value),
      static fn($mot) => str_starts_with($mot, '-') || !in_array(PupitreGuesser::mot($mot), $fichier, TRUE),
    ));
  }

  /**
   * « Accordéon, bandonéon » → [Accordéon, bandonéon].
   */
  public static function liste(string $texte): array {
    return array_values(array_filter(array_map(trim(...), preg_split('/[,;\n]+/', $texte)), static fn($mot) => $mot !== ''));
  }

}
