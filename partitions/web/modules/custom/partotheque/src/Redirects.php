<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Url;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Replaces Drupal's "View" pages with the useful pages.
 *
 * Piece or section: the sheet list, filtered.
 * Concert: the programs page.
 * Account: its edit page.
 */
final class Redirects implements EventSubscriberInterface {

  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
  ) {}

  public static function getSubscribedEvents(): array {
    // Just after routing, which has already checked access.
    return [KernelEvents::REQUEST => ['redirect', 30]];
  }

  public function redirect(RequestEvent $event): void {
    if (!$event->isMainRequest()) {
      return;
    }
    $url = match ($this->routeMatch->getRouteName()) {
      'entity.user.canonical' => $this->account(),
      'entity.node.canonical' => $this->sheets('title', $this->routeMatch->getParameter('node')?->id()),
      'entity.taxonomy_term.canonical' => $this->term(),
      default => NULL,
    };
    if ($url) {
      $event->setResponse(new RedirectResponse($url->toString()));
    }
  }

  private function account(): ?Url {
    $account = $this->routeMatch->getParameter('user');
    return $account?->access('update') ? Url::fromRoute('entity.user.edit_form', ['user' => $account->id()]) : NULL;
  }

  private function term(): Url {
    $term = $this->routeMatch->getParameter('taxonomy_term');
    if ($term->bundle() === 'section') {
      return $this->sheets('section', $term->id());
    }
    return Url::fromRoute('partotheque.programs', [], ['fragment' => 'concert-' . $term->id()]);
  }

  private function sheets(string $filter, int|string|null $id): Url {
    return Url::fromRoute('view.sheets.page', [], ['query' => [$filter => $id] + ['concert' => 'All', 'title' => 'All']]);
  }

}
