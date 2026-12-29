<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\partotheque\Controller\ZipController;
use Drupal\partotheque\Partages;

/**
 * Ménage régulier des zips.
 */
final class CronHooks {

  public function __construct(
    private readonly FileSystemInterface $fileSystem,
    private readonly TimeInterface $time,
    private readonly Partages $partages,
  ) {}

  #[Hook('cron')]
  public function cron(): void {
    // Zips des musiciens restés dans le dossier temporaire (PHP arrêté en
    // plein envoi) : normalement effacés à la fin de la requête.
    $temp = $this->fileSystem->realpath('temporary://');
    if ($temp && is_dir($temp)) {
      foreach (glob($temp . '/' . ZipController::PREFIXE . '*') ?: [] as $chemin) {
        if (is_file($chemin) && filemtime($chemin) < $this->time->getRequestTime() - 3600) {
          unlink($chemin);
        }
      }
    }
    // Liens de partage expirés ou épuisés, et zips sans lien.
    $this->partages->nettoyer();
    $this->partages->orphelins();
  }

}
