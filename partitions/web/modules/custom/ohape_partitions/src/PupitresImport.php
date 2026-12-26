<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Config\ConfigEvents;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Pupitres alignés sur pupitres.yml après chaque import de configuration.
 *
 * Couvre l'installation depuis la configuration du dépôt (le vidage des
 * caches de l'installeur passe avant la création du vocabulaire) et
 * « Importer tout » lors d'un déploiement.
 */
final class PupitresImport implements EventSubscriberInterface {

  public function __construct(private readonly PupitresFichier $fichier) {}

  public static function getSubscribedEvents(): array {
    return [ConfigEvents::IMPORT => 'importer'];
  }

  public function importer(): void {
    $this->fichier->synchroniser();
  }

}
