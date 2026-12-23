<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Remplace les pages « Voir » de Drupal par les pages utiles.
 *
 * Œuvre ou pupitre : la liste des partitions, filtrée.
 * Concert : sa date et son programme.
 * Compte : sa page de modification.
 */
final class Redirections implements EventSubscriberInterface {

  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
    private readonly AccountInterface $currentUser,
  ) {}

  public static function getSubscribedEvents(): array {
    // Juste après le routage, qui a déjà contrôlé les droits.
    return [KernelEvents::REQUEST => ['redirect', 30]];
  }

  public function redirect(RequestEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }
    $url = match ($this->routeMatch->getRouteName()) {
      'entity.user.canonical' => $this->compte(),
      'entity.node.canonical' => $this->partitions('titre', $this->routeMatch->getParameter('node')?->id()),
      'entity.taxonomy_term.canonical' => $this->terme(),
      default => NULL,
    };
    if ($url) {
      $event->setResponse(new RedirectResponse($url->toString()));
    }
  }

  private function compte(): ?Url {
    $account = $this->routeMatch->getParameter('user');
    return $account?->access('update') ? Url::fromRoute('entity.user.edit_form', ['user' => $account->id()]) : NULL;
  }

  private function terme(): Url {
    $term = $this->routeMatch->getParameter('taxonomy_term');
    if ($term->bundle() === 'pupitre') {
      return $this->partitions('pupitre', $term->id());
    }
    // Un concert désactivé n'est pas dans la liste des musiciens.
    return Concerts::actif($term) || $this->currentUser->hasPermission('edit any partition media')
      ? Url::fromRoute('ohape_partitions.concert', ['taxonomy_term' => $term->id()])
      : Url::fromRoute('view.partitions.page');
  }

  private function partitions(string $filter, int|string|null $id): Url {
    return Url::fromRoute('view.partitions.page', [], ['query' => [$filter => $id] + ['concert' => 'All', 'titre' => 'All', 'pupitre' => 'All']]);
  }

}
