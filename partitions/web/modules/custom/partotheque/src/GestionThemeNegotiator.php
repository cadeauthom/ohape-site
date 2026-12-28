<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Theme\ThemeNegotiatorInterface;

/**
 * Garde le thème de la partothèque sur les pages de gestion courantes.
 */
final class GestionThemeNegotiator implements ThemeNegotiatorInterface {

  private const ROUTES = [
    'partotheque.envoi',
    'partotheque.valider',
    // Même page que « edit_form » : une partition n'a pas de page à elle.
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
      'node.add' => $route_match->getRawParameter('node_type') === 'oeuvre',
      'entity.node.edit_form', 'entity.node.delete_form' => $route_match->getParameter('node')?->bundle() === 'oeuvre',
      'entity.taxonomy_term.add_form' => $route_match->getRawParameter('taxonomy_vocabulary') === 'concert',
      'entity.taxonomy_term.edit_form', 'entity.taxonomy_term.delete_form' => $route_match->getParameter('taxonomy_term')?->bundle() === 'concert',
      default => FALSE,
    };
  }

  public function determineActiveTheme(RouteMatchInterface $route_match): string {
    return 'partotheque_theme';
  }

}
