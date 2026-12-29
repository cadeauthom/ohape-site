<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Block\BlockPluginInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\Markup;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Brouillons;

/**
 * Menu de gestion : onglet de la page ouverte en surbrillance, pastille des
 * nouveaux PDF ; titre de page masqué quand il répète l'onglet.
 */
final class MenuHooks {

  /**
   * Pages rattachées à un onglet : route de la page => route de l'onglet.
   * Les autres le sont par leur adresse (/gestion/musiciens/importer → Musiciens).
   */
  private const RATTACHEES = [
    'entity.media.edit_form' => 'view.partitions.page',
    'entity.media.delete_form' => 'view.partitions.page',
    'partotheque.modifier' => 'view.partitions.page',
    'partotheque.supprimer' => 'view.partitions.page',
    'entity.node.edit_form' => 'partotheque.concerts',
    'entity.node.delete_form' => 'partotheque.concerts',
    'entity.taxonomy_term.add_form' => 'partotheque.concerts',
    'entity.taxonomy_term.edit_form' => 'partotheque.concerts',
    'entity.taxonomy_term.delete_form' => 'partotheque.concerts',
    'partotheque.dossier' => 'partotheque.valider',
    'user.admin_create' => 'view.musiciens.page',
  ];

  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
    private readonly AccountInterface $currentUser,
    private readonly Brouillons $brouillons,
  ) {}

  #[Hook('preprocess_menu')]
  public function preprocessMenu(array &$variables): void {
    if (($variables['menu_name'] ?? '') !== 'main') {
      return;
    }
    $actif = $this->onglet($variables['items']);
    foreach ($variables['items'] as $key => &$item) {
      /** @var \Drupal\Core\Url $url */
      $url = $item['url'];
      $route = $url->isRouted() ? $url->getRouteName() : '';
      if ($key === $actif) {
        $attributes = $url->getOption('attributes') ?? [];
        $attributes['class'][] = 'is-active';
        $attributes['aria-current'] = 'page';
        $url->setOption('attributes', $attributes);
      }
      if ($route === 'partotheque.valider' && $n = $this->brouillons->nombre()) {
        $item['title'] = Markup::create(htmlspecialchars((string) $item['title']) . ' <span class="pastille" title="' . $n . ' partition(s) à valider">' . $n . '</span>');
      }
    }
  }

  /**
   * Le menu dépend de la page ouverte et des partitions à valider.
   */
  #[Hook('block_build_system_menu_block_alter')]
  public function menuBuildAlter(array &$build, BlockPluginInterface $block): void {
    if ($block->getDerivativeId() === 'main') {
      $build['#cache']['contexts'][] = 'url.path';
      $build['#cache']['contexts'][] = 'user';
      $build['#cache']['tags'][] = 'media_list:partition';
      // Rôles modifiés : le compte est enregistré, son menu est refait.
      $build['#cache']['tags'][] = 'user:' . $this->currentUser->id();
    }
  }

  /**
   * Le titre répète l'onglet ouvert : gardé pour les lecteurs d'écran seulement.
   */
  #[Hook('preprocess_page_title')]
  public function preprocessPageTitle(array &$variables): void {
    $routes = ['view.partitions.page', 'partotheque.concerts', 'partotheque.valider', 'view.musiciens.page', 'partotheque.partages', 'partotheque.instruments', 'partotheque.aide'];
    if (in_array($this->routeMatch->getRouteName(), $routes, TRUE)) {
      $variables['title_attributes']['class'][] = 'visually-hidden';
    }
  }

  /**
   * Clé de l'onglet de la page ouverte.
   */
  private function onglet(array $items): ?string {
    $route = (string) $this->routeMatch->getRouteName();
    // Le compte d'un autre : gestion des musiciens ; le sien : lien « Compte » du bandeau.
    if ($route === 'entity.user.edit_form') {
      $route = (int) $this->routeMatch->getRawParameter('user') === (int) $this->currentUser->id() ? '' : 'view.musiciens.page';
    }
    $route = self::RATTACHEES[$route] ?? $route;
    $chemin = Url::fromRoute('<current>')->toString();
    $meilleur = NULL;
    $longueur = 0;
    foreach ($items as $key => $item) {
      $url = $item['url'];
      if (!$url->isRouted()) {
        continue;
      }
      if ($url->getRouteName() === $route) {
        return $key;
      }
      // Sous-page : l'adresse de l'onglet le plus long qui la commence.
      $lien = rtrim($url->toString(), '/');
      if ($lien !== '' && str_starts_with($chemin, $lien . '/') && strlen($lien) > $longueur) {
        [$meilleur, $longueur] = [$key, strlen($lien)];
      }
    }
    return $meilleur;
  }

}
