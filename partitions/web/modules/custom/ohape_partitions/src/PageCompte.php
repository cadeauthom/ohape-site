<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Url;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Remplace la page « Voir » d'un compte par sa page de modification.
 */
final class PageCompte implements EventSubscriberInterface {

  public function __construct(private readonly RouteMatchInterface $routeMatch) {}

  public static function getSubscribedEvents(): array {
    // Juste après le routage.
    return [KernelEvents::REQUEST => ['redirect', 30]];
  }

  public function redirect(RequestEvent $event): void {
    if (!$event->isMainRequest() || $this->routeMatch->getRouteName() !== 'entity.user.canonical') {
      return;
    }
    $account = $this->routeMatch->getParameter('user');
    if ($account?->access('update')) {
      $event->setResponse(new RedirectResponse(Url::fromRoute('entity.user.edit_form', ['user' => $account->id()])->toString()));
    }
  }

}
