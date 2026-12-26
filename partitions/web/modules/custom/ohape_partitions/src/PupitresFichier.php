<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Symfony\Component\Yaml\Yaml;

/**
 * Pupitres et instruments ajoutés, lus dans pupitres.yml (versionné).
 *
 * Le fichier est la seule source : les termes du vocabulaire « Pupitre »
 * sont alignés dessus à chaque vidage des caches.
 */
final class PupitresFichier {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Instruments $instruments,
    private readonly Brouillons $brouillons,
    private readonly MessengerInterface $messenger,
  ) {}

  public static function chemin(): string {
    return dirname(__DIR__) . '/pupitres.yml';
  }

  /**
   * Lit le fichier : nom du pupitre => noms ajoutés, dans l'ordre du fichier.
   *
   * @return array<string, string[]>
   */
  public static function lire(?string $chemin = NULL): array {
    $data = Yaml::parseFile($chemin ?? self::chemin());
    if (!is_array($data)) {
      throw new \UnexpectedValueException('pupitres.yml est vide ou mal écrit.');
    }
    $liste = [];
    foreach ($data as $nom => $valeurs) {
      $ajouts = $valeurs['ajouts'] ?? [];
      if (!is_array($ajouts)) {
        throw new \UnexpectedValueException("« $nom » : « ajouts » doit être une liste entre crochets, par ex. [tambour, tambourin].");
      }
      $liste[trim((string) $nom)] = array_values(array_filter(array_map(static fn($mot) => trim((string) $mot), $ajouts), static fn($mot) => $mot !== ''));
    }
    return $liste;
  }

  /**
   * Erreurs de la liste (mêmes règles que l'ancien formulaire Instruments).
   *
   * @param array<string, string[]> $liste
   *
   * @return string[]
   */
  public static function erreurs(array $liste): array {
    $erreurs = [];
    $noms = [];
    foreach (array_keys($liste) as $nom) {
      $cle = PupitreGuesser::key($nom);
      if ($cle === '') {
        $erreurs[] = 'Un pupitre n’a pas de nom.';
      }
      elseif (isset($noms[$cle])) {
        $erreurs[] = "Le pupitre « $nom » est écrit deux fois.";
      }
      $noms[$cle] = TRUE;
    }
    foreach (array_keys(PupitreGuesser::BASE) as $base) {
      if (!array_key_exists($base, $liste)) {
        $erreurs[] = "Le pupitre « $base » est reconnu d’office : il doit rester dans la liste, sous ce nom exact.";
      }
    }
    $fin = array_slice(array_keys($liste), -2);
    if ($fin !== ['Conducteur', PupitreGuesser::AUTRE]) {
      $erreurs[] = 'Conducteur puis Autre doivent être les deux derniers pupitres.';
    }
    $mots = [];
    foreach ($liste as $nom => $ajouts) {
      foreach ($ajouts as $mot) {
        $simple = PupitreGuesser::mot($mot);
        if (strlen($simple) < 2) {
          $erreurs[] = "$nom : « $mot » est trop court pour être reconnu.";
          continue;
        }
        if (isset($mots[$simple])) {
          $erreurs[] = "$nom : « $mot » est écrit deux fois ({$mots[$simple]} et $nom).";
        }
        $mots[$simple] = $nom;
        // « Autre » est un fourre-tout : on peut en sortir la harpe.
        $deja = array_diff(PupitreGuesser::parse($mot)['pupitres'], [PupitreGuesser::AUTRE]);
        if ($deja) {
          $erreurs[] = "$nom : « $mot » est déjà reconnu dans " . implode(', ', $deja) . '.';
        }
      }
    }
    return $erreurs;
  }

  /**
   * Aligne les termes « Pupitre » sur le fichier.
   *
   * Un fichier en erreur ne change rien (message d'avertissement).
   */
  public function synchroniser(): void {
    try {
      $liste = self::lire();
    }
    catch (\Throwable $e) {
      $this->messenger->addWarning('pupitres.yml illisible, pupitres inchangés : ' . $e->getMessage());
      return;
    }
    if ($erreurs = self::erreurs($liste)) {
      $this->messenger->addWarning('pupitres.yml contient des erreurs, pupitres inchangés : ' . implode(' ', $erreurs));
      return;
    }

    $storage = $this->entityTypeManager->getStorage('taxonomy_term');
    $existants = [];
    foreach ($this->instruments->pupitres() as $terme) {
      $existants[(string) $terme->label()] = $terme;
    }

    $ajoutsChanges = FALSE;
    $poids = 0;
    foreach ($liste as $nom => $ajouts) {
      $terme = $existants[$nom] ?? $storage->create(['vid' => 'pupitre', 'name' => $nom]);
      unset($existants[$nom]);
      $texte = implode(', ', $ajouts) ?: NULL;
      $avant = $terme->get('field_instruments')->value ?: NULL;
      if ($terme->isNew() || $terme->getWeight() !== $poids || $avant !== $texte) {
        $ajoutsChanges = $ajoutsChanges || $avant !== $texte;
        $terme->setWeight($poids);
        $terme->set('field_instruments', $texte);
        $terme->save();
      }
      $poids++;
    }

    // Pupitres absents du fichier : supprimés s'ils ne servent à rien.
    foreach ($existants as $nom => $terme) {
      $partitions = $this->compte('media', 'field_pupitres', $terme->id());
      $musiciens = $this->compte('user', 'field_pupitre', $terme->id());
      if (!$partitions && !$musiciens) {
        $terme->delete();
        continue;
      }
      $this->messenger->addWarning("Le pupitre « $nom » n’est plus dans pupitres.yml mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.");
      if ($terme->getWeight() !== $poids) {
        $terme->setWeight($poids)->save();
      }
      $poids++;
    }

    if ($ajoutsChanges) {
      $this->brouillons->relire();
    }
  }

  private function compte(string $type, string $champ, int|string $id): int {
    return (int) $this->entityTypeManager->getStorage($type)->getQuery()->accessCheck(FALSE)->condition($champ, $id)->count()->execute();
  }

}
