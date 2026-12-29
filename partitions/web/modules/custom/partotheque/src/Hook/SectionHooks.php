<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\partotheque\SectionsFile;

/**
 * Sections aligned with the sections file on every cache rebuild.
 *
 * Covers installation, /update.php and "Clear all caches": useful in
 * production, where there is no drush.
 */
final class SectionHooks {

  public function __construct(private readonly SectionsFile $sectionsFile) {}

  #[Hook('rebuild')]
  public function rebuild(): void {
    $this->sectionsFile->sync();
  }

}
