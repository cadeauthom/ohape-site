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
 * Compte les téléchargements de chaque partition, sans savoir par qui ni quand.
 */
final class Telechargements implements EventSubscriberInterface {

  private const TABLE = 'partotheque_telechargements';

  public function __construct(
    private readonly Connection $database,
    private readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  public static function getSubscribedEvents(): array {
    return [KernelEvents::RESPONSE => 'pdfOuvert'];
  }

  /**
   * Un PDF est envoyé : +1.
   */
  public function pdfOuvert(ResponseEvent $event): void {
    $request = $event->getRequest();
    $response = $event->getResponse();
    // Un lecteur de PDF redemande parfois la suite par morceaux (Range) : même clic.
    if (!$response instanceof BinaryFileResponse || !$request->isMethod('GET') || $request->headers->has('Range')) {
      return;
    }
    $uri = $response->getFile()->getPathname();
    if (!str_starts_with($uri, 'private://')) {
      return;
    }
    $this->ajouter($this->entityTypeManager->getStorage('media')->getQuery()
      ->accessCheck(FALSE)
      ->condition('bundle', 'partition')
      ->condition('status', 1)
      ->condition('field_media_document.entity.uri', $uri)
      ->execute());
  }

  /**
   * Ajoute un téléchargement à chacune de ces partitions.
   */
  public function ajouter(array $ids): void {
    foreach ($ids as $id) {
      $this->database->merge(self::TABLE)
        ->key('mid', $id)
        ->insertFields(['mid' => $id, 'nombre' => 1])
        ->expression('nombre', 'nombre + 1')
        ->execute();
    }
  }

  public function oublier(int|string $id): void {
    $this->database->delete(self::TABLE)->condition('mid', $id)->execute();
  }

}
