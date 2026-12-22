<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\File\Event\FileUploadSanitizeNameEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Retient le nom des fichiers envoyés, avant dédoublonnage par Drupal.
 */
final class UploadedNames implements EventSubscriberInterface {

  private ?string $last = NULL;

  public static function getSubscribedEvents(): array {
    // Après les nettoyages de sécurité du cœur.
    return [FileUploadSanitizeNameEvent::class => ['remember', -1000]];
  }

  public function remember(FileUploadSanitizeNameEvent $event): void {
    $this->last = $event->getFilename();
  }

  /**
   * « Tuba.pdf » pour « Tuba_0.pdf » si c'est bien le fichier envoyé.
   */
  public function original(string $stored): string {
    if ($this->last === NULL) {
      return $stored;
    }
    $stem = preg_quote(pathinfo($this->last, PATHINFO_FILENAME), '/');
    $ext = preg_quote(pathinfo($this->last, PATHINFO_EXTENSION), '/');
    return preg_match("/^{$stem}_\\d+\\.{$ext}$/u", $stored) ? $this->last : $stored;
  }

}
