<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Database\Connection;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Event\ResponseEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Counts the downloads of each sheet, without knowing by whom or when.
 */
final class Downloads implements EventSubscriberInterface {

  private const TABLE = 'partotheque_downloads';

  public function __construct(
    private readonly Connection $database,
    private readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  public static function getSubscribedEvents(): array {
    return [KernelEvents::RESPONSE => 'pdfOpened'];
  }

  /**
   * A PDF is sent: +1.
   */
  public function pdfOpened(ResponseEvent $event): void {
    $request = $event->getRequest();
    $response = $event->getResponse();
    // A PDF reader sometimes requests the rest in chunks (Range): same click.
    if (!$response instanceof BinaryFileResponse || !$request->isMethod('GET') || $request->headers->has('Range')) {
      return;
    }
    $uri = $response->getFile()->getPathname();
    if (!str_starts_with($uri, 'private://')) {
      return;
    }
    $this->add($this->entityTypeManager->getStorage('media')->getQuery()
      ->accessCheck(FALSE)
      ->condition('bundle', 'sheet')
      ->condition('status', 1)
      ->condition('field_media_document.entity.uri', $uri)
      ->execute());
  }

  /**
   * Adds a download to each of these sheets.
   */
  public function add(array $ids): void {
    foreach ($ids as $id) {
      $this->database->merge(self::TABLE)
        ->key('mid', $id)
        ->insertFields(['mid' => $id, 'count' => 1])
        ->expression('count', 'count + 1')
        ->execute();
    }
  }

  public function forget(int|string $id): void {
    $this->database->delete(self::TABLE)->condition('mid', $id)->execute();
  }

}
