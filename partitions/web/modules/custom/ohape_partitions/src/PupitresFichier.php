<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Symfony\Component\Yaml\Yaml;

/**
 * Pupitres et instruments ajoutés, lus dans pupitres.yml.
 *
 * Le fichier est la seule source : les termes du vocabulaire « Pupitre »
 * sont alignés dessus à chaque vidage des caches. Chaque pupitre a une clé
 * fixe (field_cle) et un nom affiché libre.
 */
final class PupitresFichier {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Instruments $instruments,
    private readonly Brouillons $brouillons,
    private readonly MessengerInterface $messenger,
  ) {}

  /**
   * Liste propre à l'orchestre (settings.local.php), sinon celle du module.
   */
  public static function chemin(): string {
    return Identite::pupitres() ?? dirname(__DIR__) . '/pupitres.yml';
  }

  /**
   * Lit le fichier, dans son ordre : clé => ['nom' => …, 'ajouts' => […]].
   *
   * @return array<string, array{nom: string, ajouts: string[]}>
   */
  public static function lire(?string $chemin = NULL): array {
    $chemin ??= self::chemin();
    if (!is_file($chemin)) {
      throw new \UnexpectedValueException("fichier introuvable : $chemin");
    }
    $data = Yaml::parseFile($chemin);
    if (!is_array($data)) {
      throw new \UnexpectedValueException('le fichier est vide ou mal écrit.');
    }
    $liste = [];
    foreach ($data as $cle => $valeurs) {
      $cle = trim((string) $cle);
      if (!is_array($valeurs)) {
        throw new \UnexpectedValueException("« $cle » : il manque « nom: » et « ajouts: » en dessous (avec deux espaces devant).");
      }
      $ajouts = $valeurs['ajouts'] ?? [];
      if (!is_array($ajouts)) {
        throw new \UnexpectedValueException("« $cle » : « ajouts » doit être une liste entre crochets, par ex. [tambour, tambourin].");
      }
      $liste[$cle] = [
        'nom' => trim((string) ($valeurs['nom'] ?? '')),
        'ajouts' => array_values(array_filter(array_map(static fn($mot) => trim((string) $mot), $ajouts), static fn($mot) => $mot !== '')),
      ];
    }
    return $liste;
  }

  /**
   * Instruments ajoutés, par clé de pupitre (pour PupitreGuesser::parse).
   *
   * @return array<string, string[]>
   */
  public static function ajouts(array $liste): array {
    return array_filter(array_map(static fn($pupitre) => $pupitre['ajouts'], $liste));
  }

  /**
   * Erreurs de la liste.
   *
   * @param array<string, array{nom: string, ajouts: string[]}> $liste
   *
   * @return string[]
   */
  public static function erreurs(array $liste): array {
    $erreurs = [];
    $noms = [];
    foreach ($liste as $cle => ['nom' => $nom]) {
      if (!preg_match('/^[a-z][a-z0-9_]*$/', $cle)) {
        $erreurs[] = "La clé « $cle » doit être en minuscules sans accent (lettres, chiffres, _), commencer par une lettre.";
      }
      $simple = PupitreGuesser::key($nom);
      if ($simple === '') {
        $erreurs[] = "Le pupitre « $cle » n’a pas de nom (ligne « nom: »).";
      }
      elseif (isset($noms[$simple])) {
        $erreurs[] = "Le nom « $nom » est donné à deux pupitres ({$noms[$simple]} et $cle).";
      }
      $noms[$simple] = $cle;
    }
    foreach (array_keys(PupitreGuesser::BASE) as $base) {
      if (!array_key_exists($base, $liste)) {
        $erreurs[] = "Le pupitre « $base » est reconnu d’office : il doit rester dans la liste, avec cette clé exacte.";
      }
    }
    if (array_slice(array_keys($liste), -2) !== [PupitreGuesser::CONDUCTEUR, PupitreGuesser::AUTRE]) {
      $erreurs[] = PupitreGuesser::CONDUCTEUR . ' puis ' . PupitreGuesser::AUTRE . ' doivent être les deux derniers pupitres.';
    }
    $mots = [];
    foreach ($liste as $cle => ['ajouts' => $ajouts]) {
      foreach ($ajouts as $mot) {
        $simple = PupitreGuesser::mot($mot);
        if (strlen($simple) < 2) {
          $erreurs[] = "$cle : « $mot » est trop court pour être reconnu.";
          continue;
        }
        if (isset($mots[$simple])) {
          $erreurs[] = "$cle : « $mot » est écrit deux fois ({$mots[$simple]} et $cle).";
        }
        $mots[$simple] = $cle;
        // « other » est un fourre-tout : on peut en sortir la harpe.
        $deja = array_diff(PupitreGuesser::parse($mot)['pupitres'], [PupitreGuesser::AUTRE]);
        if ($deja) {
          $erreurs[] = "$cle : « $mot » est déjà reconnu dans " . implode(', ', $deja) . '.';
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
    $storage = $this->entityTypeManager->getStorage('taxonomy_term');
    $champs = $this->entityTypeManager->getStorage('field_config')->load('taxonomy_term.pupitre.field_cle');
    if (!$champs) {
      // Code déployé, configuration pas encore importée.
      $this->messenger->addWarning('Pupitres inchangés : importer la configuration (champ « Clé » manquant), puis vider les caches.');
      return;
    }
    try {
      $liste = self::lire();
    }
    catch (\Throwable $e) {
      $this->messenger->addWarning('Liste des pupitres illisible, pupitres inchangés : ' . $e->getMessage());
      return;
    }
    if ($erreurs = self::erreurs($liste)) {
      $this->messenger->addWarning('La liste des pupitres contient des erreurs, pupitres inchangés : ' . implode(' ', $erreurs));
      return;
    }

    // Termes existants, par clé ; les anciens (sans clé) par nom.
    $parCle = $parNom = [];
    foreach ($this->instruments->pupitres() as $terme) {
      $cle = (string) $terme->get('field_cle')->value;
      if ($cle !== '') {
        $parCle[$cle] = $terme;
      }
      else {
        $parNom[(string) $terme->label()] = $terme;
      }
    }

    $ajoutsChanges = FALSE;
    $poids = 0;
    foreach ($liste as $cle => ['nom' => $nom, 'ajouts' => $ajouts]) {
      $terme = $parCle[$cle] ?? $parNom[$nom] ?? $storage->create(['vid' => 'pupitre']);
      unset($parCle[$cle], $parNom[$nom]);
      $texte = implode(', ', $ajouts) ?: NULL;
      $avant = $terme->get('field_instruments')->value ?: NULL;
      if ($terme->isNew() || $terme->get('field_cle')->value !== $cle || $terme->label() !== $nom || $terme->getWeight() !== $poids || $avant !== $texte) {
        $ajoutsChanges = $ajoutsChanges || $avant !== $texte;
        $terme->set('field_cle', $cle);
        $terme->setName($nom);
        $terme->setWeight($poids);
        $terme->set('field_instruments', $texte);
        $terme->save();
      }
      $poids++;
    }

    // Pupitres absents du fichier : supprimés s'ils ne servent à rien.
    foreach ([...array_values($parCle), ...array_values($parNom)] as $terme) {
      $nom = (string) $terme->label();
      $partitions = $this->compte('media', 'field_pupitres', $terme->id());
      $musiciens = $this->compte('user', 'field_pupitre', $terme->id());
      if (!$partitions && !$musiciens) {
        $terme->delete();
        continue;
      }
      $this->messenger->addWarning("Le pupitre « $nom » n’est plus dans la liste des pupitres mais il est gardé : $partitions partition(s), $musiciens musicien(s). Les reclasser, puis vider les caches.");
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
