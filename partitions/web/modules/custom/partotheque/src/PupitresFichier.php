<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\State\StateInterface;
use Symfony\Component\Yaml\Yaml;

/**
 * Pupitres, et instruments qui y vont, lus dans le fichier des pupitres.
 *
 * Le fichier (pupitres/harmonie.yml, orchestre-symphonique.yml, brass-band.yml
 * ou celui de l'orchestre) est choisi à l'installation et reste la seule
 * source : les termes du vocabulaire « Pupitre » sont alignés dessus à chaque
 * vidage des caches. Chaque pupitre a une clé fixe (field_cle), un nom affiché
 * libre, les instruments qui y vont et des noms ajoutés.
 */
final class PupitresFichier {

  /**
   * Pupitre de chaque instrument, gardé à l'alignement (fichier valide).
   */
  public const ETAT_CARTE = 'partotheque.carte';

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Instruments $instruments,
    private readonly Brouillons $brouillons,
    private readonly MessengerInterface $messenger,
    private readonly StateInterface $state,
  ) {}

  /**
   * Liste choisie dans settings.local.php, sinon l'harmonie.
   */
  public static function chemin(): string {
    return Identite::pupitres() ?? dirname(__DIR__) . '/pupitres/harmonie.yml';
  }

  /**
   * Listes fournies avec le module : nom => chemin.
   *
   * @return array<string, string>
   */
  public static function fournis(): array {
    $listes = [];
    foreach (glob(dirname(__DIR__) . '/pupitres/*.yml') ?: [] as $chemin) {
      $listes[basename($chemin, '.yml')] = $chemin;
    }
    return $listes;
  }

  /**
   * Lit le fichier, dans son ordre : clé => [nom, instruments, ajouts].
   *
   * @return array<string, array{nom: string, instruments: string[], ajouts: string[]}>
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
        throw new \UnexpectedValueException("« $cle » : il manque « nom: », « instruments: » et « ajouts: » en dessous (avec deux espaces devant).");
      }
      foreach (['instruments', 'ajouts'] as $champ) {
        if (!is_array($valeurs[$champ] ?? [])) {
          throw new \UnexpectedValueException("« $cle » : « $champ » doit être une liste entre crochets, par ex. [tambour, tambourin].");
        }
      }
      $liste[$cle] = [
        'nom' => trim((string) ($valeurs['nom'] ?? '')),
        'instruments' => self::mots($valeurs['instruments'] ?? []),
        'ajouts' => self::mots($valeurs['ajouts'] ?? []),
      ];
    }
    return $liste;
  }

  /**
   * @return string[]
   */
  private static function mots(array $liste): array {
    return array_values(array_filter(array_map(static fn($mot) => trim((string) $mot), $liste), static fn($mot) => $mot !== ''));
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
   * Pupitre de chaque instrument (pour PupitreGuesser::parse).
   *
   * @return array<string, string>
   */
  public static function carte(array $liste): array {
    $carte = [];
    foreach ($liste as $cle => ['instruments' => $instruments]) {
      foreach ($instruments as $instrument) {
        $carte[$instrument] = $cle;
      }
    }
    return $carte;
  }

  /**
   * Erreurs de la liste.
   *
   * @param array<string, array{nom: string, instruments: string[], ajouts: string[]}> $liste
   *
   * @return string[]
   */
  public static function erreurs(array $liste): array {
    $erreurs = [];
    $noms = $places = [];
    foreach ($liste as $cle => ['nom' => $nom, 'instruments' => $instruments]) {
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
      foreach ($instruments as $instrument) {
        if (!isset(PupitreGuesser::INSTRUMENTS[$instrument])) {
          $erreurs[] = "$cle : l’instrument « $instrument » n’existe pas (clés possibles : " . implode(', ', array_keys(PupitreGuesser::INSTRUMENTS)) . ').';
        }
        elseif (isset($places[$instrument])) {
          $erreurs[] = "L’instrument « $instrument » est dans deux pupitres ({$places[$instrument]} et $cle).";
        }
        $places[$instrument] = $cle;
      }
    }
    if (array_key_last($liste) !== PupitreGuesser::AUTRE) {
      $erreurs[] = 'Le pupitre « ' . PupitreGuesser::AUTRE . ' » (fourre-tout) est obligatoire et doit être le dernier.';
    }
    $carte = self::carte($liste);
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
        if ($deja = self::dejaReconnu($mot, $carte)) {
          $erreurs[] = "$cle : « $mot » est déjà reconnu dans " . implode(', ', $deja) . '.';
        }
      }
    }
    return $erreurs;
  }

  /**
   * Pupitres où ce nom va déjà, sauf le fourre-tout « other ».
   *
   * Un instrument que la liste ne range nulle part, ou dans « other »,
   * peut être ajouté ailleurs : les ajouts passent avant.
   *
   * @return string[]
   */
  public static function dejaReconnu(string $mot, array $carte): array {
    return array_values(array_diff(PupitreGuesser::parse($mot, [], $carte)['pupitres'], [PupitreGuesser::AUTRE]));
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

    $carte = self::carte($liste);
    $relire = $this->state->get(self::ETAT_CARTE) !== $carte;
    $this->state->set(self::ETAT_CARTE, $carte);
    $poids = 0;
    foreach ($liste as $cle => ['nom' => $nom, 'ajouts' => $ajouts]) {
      $terme = $parCle[$cle] ?? $parNom[$nom] ?? $storage->create(['vid' => 'pupitre']);
      unset($parCle[$cle], $parNom[$nom]);
      $texte = implode(', ', $ajouts) ?: NULL;
      $avant = $terme->get('field_instruments')->value ?: NULL;
      if ($terme->isNew() || $terme->get('field_cle')->value !== $cle || $terme->label() !== $nom || $terme->getWeight() !== $poids || $avant !== $texte) {
        $relire = $relire || $avant !== $texte;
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

    if ($relire) {
      $this->brouillons->relire();
    }
  }

  private function compte(string $type, string $champ, int|string $id): int {
    return (int) $this->entityTypeManager->getStorage($type)->getQuery()->accessCheck(FALSE)->condition($champ, $id)->count()->execute();
  }

}
