<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\partotheque\Controller\ZipController;
use Drupal\partotheque\Shares;

/**
 * Regular cleanup of zips.
 */
final class CronHooks {

  public function __construct(
    private readonly FileSystemInterface $fileSystem,
    private readonly TimeInterface $time,
    private readonly Shares $shares,
  ) {}

  #[Hook('cron')]
  public function cron(): void {
    // Musicians' zips left in the temporary folder (PHP stopped in the
    // middle of sending): normally deleted at the end of the request.
    $temp = $this->fileSystem->realpath('temporary://');
    if ($temp && is_dir($temp)) {
      foreach (glob($temp . '/' . ZipController::PREFIX . '*') ?: [] as $path) {
        if (is_file($path) && filemtime($path) < $this->time->getRequestTime() - 3600) {
          unlink($path);
        }
      }
    }
    // Expired or used-up share links, and zips without a link.
    $this->shares->cleanup();
    $this->shares->orphans();
  }

}
