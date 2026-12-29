<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Config\ConfigEvents;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Sections aligned with the sections file after every configuration import.
 *
 * Covers installation from the repository configuration (the installer's
 * cache rebuild runs before the vocabulary is created) and "Import all"
 * during a deployment.
 */
final class SectionsImport implements EventSubscriberInterface {

  public function __construct(private readonly SectionsFile $sectionsFile) {}

  public static function getSubscribedEvents(): array {
    return [ConfigEvents::IMPORT => 'import'];
  }

  public function import(): void {
    $this->sectionsFile->sync();
  }

}
