<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\File\Event\FileUploadSanitizeNameEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Remembers the name of uploaded files, before Drupal deduplicates them.
 */
final class UploadedNames implements EventSubscriberInterface {

  private ?string $last = NULL;

  public static function getSubscribedEvents(): array {
    // After core's security sanitizing.
    return [FileUploadSanitizeNameEvent::class => ['remember', -1000]];
  }

  public function remember(FileUploadSanitizeNameEvent $event): void {
    $this->last = $event->getFilename();
  }

  /**
   * "Tuba.pdf" for "Tuba_0.pdf" if it really is the uploaded file.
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
