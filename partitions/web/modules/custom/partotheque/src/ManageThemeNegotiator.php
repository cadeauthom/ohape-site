<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Theme\ThemeNegotiatorInterface;

/**
 * Keeps the partothèque theme on the common manage pages.
 */
final class ManageThemeNegotiator implements ThemeNegotiatorInterface {

  private const ROUTES = [
    'partotheque.upload',
    'partotheque.import',
    // Same page as "edit_form": a sheet has no page of its own.
    'entity.media.canonical',
    'entity.media.edit_form',
    'entity.media.delete_form',
    'user.admin_create',
    'entity.user.edit_form',
    'entity.user.cancel_form',
  ];

  public function applies(RouteMatchInterface $route_match): bool {
    $route = (string) $route_match->getRouteName();
    if (in_array($route, self::ROUTES, TRUE)) {
      return TRUE;
    }
    return match ($route) {
      'node.add' => $route_match->getRawParameter('node_type') === 'piece',
      'entity.node.edit_form', 'entity.node.delete_form' => $route_match->getParameter('node')?->bundle() === 'piece',
      'entity.taxonomy_term.add_form' => $route_match->getRawParameter('taxonomy_vocabulary') === 'concert',
      'entity.taxonomy_term.edit_form', 'entity.taxonomy_term.delete_form' => $route_match->getParameter('taxonomy_term')?->bundle() === 'concert',
      default => FALSE,
    };
  }

  public function determineActiveTheme(RouteMatchInterface $route_match): string {
    return 'partotheque_theme';
  }

}
