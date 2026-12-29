<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Component\Utility\Crypt;
use Drupal\Core\Database\Connection;
use Drupal\Core\File\FileSystemInterface;

/**
 * Liens de partage : un zip de partitions téléchargeable sans compte.
 *
 * Le zip est fabriqué une fois, à la création, et gardé dans
 * private://partage (jamais servi directement par Drupal). Le lien vaut
 * jusqu'à sa date de fin ou son nombre de téléchargements, puis le cron
 * efface le lien et son zip. On ne garde ni qui télécharge ni quand.
 */
final class Partages {

  public const TABLE = 'partotheque_partages';

  public const DOSSIER = 'private://partage';

  public const JOURS_MAX = 15;

  public const JOURS_DEFAUT = 8;

  public const TELECHARGEMENTS_MAX = 1000;

  /**
   * Place totale des zips de partage : 3 Go (l'hébergement est partagé avec le reste du site).
   */
  public const PLACE_MAX = 3221225472;

  public function __construct(
    private readonly Connection $database,
    private readonly FileSystemInterface $fileSystem,
    private readonly TimeInterface $time,
    private readonly Zip $zip,
    private readonly Telechargements $telechargements,
  ) {}

  /**
   * Fabrique le zip et enregistre le lien.
   *
   * @return array{0: ?string, 1: ?string}
   *   Jeton du lien, ou message d'erreur.
   */
  public function creer(array $ids, string $libelle, int $jours, int $max): array {
    $dossier = self::DOSSIER;
    if (!$this->fileSystem->prepareDirectory($dossier, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS)) {
      return [NULL, 'Le dossier des liens de partage ne peut pas être créé.'];
    }
    $occupe = $this->place();
    if ($occupe >= self::PLACE_MAX) {
      return [NULL, 'Les liens de partage occupent déjà toute la place prévue (3 Go) : supprimez-en dans « Liens de partage ».'];
    }
    $jeton = Crypt::randomBytesBase64(32);
    $uri = self::DOSSIER . '/' . $jeton . '.zip';
    $chemin = $this->fileSystem->realpath($dossier) . '/' . $jeton . '.zip';
    [$mis, $taille, $erreur] = $this->zip->construire($ids, $chemin);
    if ($erreur) {
      if (is_file($chemin)) {
        unlink($chemin);
      }
      return [NULL, $erreur];
    }
    if ($occupe + $taille > self::PLACE_MAX) {
      unlink($chemin);
      return [NULL, 'Ce zip dépasserait la place prévue pour les liens de partage (3 Go) : supprimez des liens dans « Liens de partage » ou partagez moins de partitions.'];
    }
    $maintenant = $this->time->getRequestTime();
    $this->database->insert(self::TABLE)->fields([
      'jeton' => $jeton,
      'libelle' => mb_substr(trim($libelle), 0, 255),
      'fichier' => $uri,
      'partitions' => implode(',', $mis),
      'nombre' => count($mis),
      'taille' => $taille,
      'cree' => $maintenant,
      'expire' => $maintenant + max(1, min(self::JOURS_MAX, $jours)) * 86400,
      'max' => max(1, min(self::TELECHARGEMENTS_MAX, $max)),
      'telechargements' => 0,
    ])->execute();
    return [$jeton, NULL];
  }

  /**
   * Tous les liens, du plus récent au plus ancien.
   *
   * @return object[]
   */
  public function tous(): array {
    return $this->database->select(self::TABLE, 'p')->fields('p')->orderBy('id', 'DESC')->execute()->fetchAllAssoc('id');
  }

  /**
   * Le lien s'il est encore valable.
   */
  public function valable(string $jeton): ?object {
    if (!preg_match('/^[A-Za-z0-9_-]{43}$/', $jeton)) {
      return NULL;
    }
    $lien = $this->database->select(self::TABLE, 'p')->fields('p')->condition('jeton', $jeton)->execute()->fetchObject();
    // La base compare sans tenir compte des majuscules : on revérifie à l'octet près.
    return $lien && hash_equals((string) $lien->jeton, $jeton) && $this->ouvert($lien) ? $lien : NULL;
  }

  /**
   * Place occupée par les zips, en octets.
   */
  public function place(): int {
    return (int) array_sum($this->database->select(self::TABLE, 'p')->fields('p', ['taille'])->execute()->fetchCol());
  }

  /**
   * Nouvelle date de fin : maintenant + $jours (15 au plus).
   */
  public function prolonger(array $ids, int $jours): int {
    if (!$ids) {
      return 0;
    }
    return (int) $this->database->update(self::TABLE)
      ->fields(['expire' => $this->time->getRequestTime() + max(1, min(self::JOURS_MAX, $jours)) * 86400])
      ->condition('id', $ids, 'IN')
      ->execute();
  }

  /**
   * Supprime les liens qui contiennent l'une de ces partitions (partition retirée du site).
   */
  public function retirerPartitions(array $mids): int {
    $mids = array_flip(array_map(strval(...), $mids));
    $ids = [];
    foreach ($this->database->select(self::TABLE, 'p')->fields('p', ['id', 'partitions'])->execute()->fetchAllKeyed() as $id => $liste) {
      if (array_intersect_key(array_flip(explode(',', (string) $liste)), $mids)) {
        $ids[] = $id;
      }
    }
    return $this->supprimer($ids);
  }

  public function ouvert(object $lien): bool {
    return $lien->expire > $this->time->getRequestTime() && $lien->telechargements < $lien->max;
  }

  /**
   * Compte un téléchargement ; FALSE si le lien vient d'être épuisé.
   *
   * Une seule requête : deux clics simultanés ne dépassent pas le maximum.
   */
  public function consommer(object $lien): bool {
    $n = $this->database->update(self::TABLE)
      ->expression('telechargements', 'telechargements + 1')
      ->condition('id', $lien->id)
      ->condition('telechargements', $lien->max, '<')
      ->condition('expire', $this->time->getRequestTime(), '>')
      ->execute();
    if (!$n) {
      return FALSE;
    }
    $this->telechargements->ajouter(array_filter(explode(',', (string) $lien->partitions)));
    return TRUE;
  }

  public function chemin(object $lien): ?string {
    $chemin = $this->fileSystem->realpath($lien->fichier);
    return $chemin && is_file($chemin) ? $chemin : NULL;
  }

  /**
   * Supprime ces liens et leurs zips.
   */
  public function supprimer(array $ids): int {
    if (!$ids) {
      return 0;
    }
    $liens = $this->database->select(self::TABLE, 'p')->fields('p', ['id', 'fichier'])->condition('id', $ids, 'IN')->execute()->fetchAllKeyed();
    foreach ($liens as $uri) {
      if (str_starts_with($uri, self::DOSSIER . '/')) {
        $this->fileSystem->delete($uri);
      }
    }
    if ($liens) {
      $this->database->delete(self::TABLE)->condition('id', array_keys($liens), 'IN')->execute();
    }
    return count($liens);
  }

  /**
   * Supprime les liens expirés ou épuisés.
   */
  public function nettoyer(): int {
    $ids = array_keys(array_filter($this->tous(), fn($lien) => !$this->ouvert($lien)));
    return $this->supprimer($ids);
  }

  /**
   * Zips du dossier sans lien (lien supprimé à la main dans la base, envoi interrompu…).
   */
  public function orphelins(): void {
    $dossier = $this->fileSystem->realpath(self::DOSSIER);
    if (!$dossier || !is_dir($dossier)) {
      return;
    }
    $connus = array_flip($this->database->select(self::TABLE, 'p')->fields('p', ['fichier'])->execute()->fetchCol());
    foreach (glob($dossier . '/*.zip') ?: [] as $chemin) {
      // Une heure de marge : un zip en cours de fabrication n'a pas encore de lien.
      if (!isset($connus[self::DOSSIER . '/' . basename($chemin)]) && filemtime($chemin) < $this->time->getRequestTime() - 3600) {
        unlink($chemin);
      }
    }
  }

}
