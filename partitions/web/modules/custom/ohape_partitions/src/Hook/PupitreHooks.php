<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\ohape_partitions\PupitresFichier;

/**
 * Pupitres alignés sur pupitres.yml à chaque vidage des caches.
 *
 * Couvre l'installation, /update.php et « Vider les caches » : utile en
 * production, où il n'y a pas de drush.
 */
final class PupitreHooks {

  public function __construct(private readonly PupitresFichier $fichier) {}

  #[Hook('rebuild')]
  public function rebuild(): void {
    $this->fichier->synchroniser();
  }

}
