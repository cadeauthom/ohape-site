<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Block\BlockPluginInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\Markup;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Drafts;

/**
 * Manage menu: tab of the open page highlighted, badge for new PDFs; page
 * title hidden when it repeats the tab.
 */
final class MenuHooks {

  /**
   * Pages attached to a tab: page route => tab route.
   * The others are attached by their address (/manage/musicians/import → Musicians).
   */
  private const ATTACHED = [
    'entity.media.edit_form' => 'view.sheets.page',
    'entity.media.delete_form' => 'view.sheets.page',
    'partotheque.edit_sheets' => 'view.sheets.page',
    'partotheque.delete_sheets' => 'view.sheets.page',
    'entity.node.edit_form' => 'partotheque.programs',
    'entity.node.delete_form' => 'partotheque.programs',
    'entity.taxonomy_term.add_form' => 'partotheque.programs',
    'entity.taxonomy_term.edit_form' => 'partotheque.programs',
    'entity.taxonomy_term.delete_form' => 'partotheque.programs',
    'partotheque.folder' => 'partotheque.import',
    'user.admin_create' => 'view.musicians.page',
  ];

  public function __construct(
    private readonly RouteMatchInterface $routeMatch,
    private readonly AccountInterface $currentUser,
    private readonly Drafts $drafts,
  ) {}

  #[Hook('preprocess_menu')]
  public function preprocessMenu(array &$variables): void {
    if (($variables['menu_name'] ?? '') !== 'main') {
      return;
    }
    $active = $this->tab($variables['items']);
    foreach ($variables['items'] as $key => &$item) {
      /** @var \Drupal\Core\Url $url */
      $url = $item['url'];
      $route = $url->isRouted() ? $url->getRouteName() : '';
      if ($key === $active) {
        $attributes = $url->getOption('attributes') ?? [];
        $attributes['class'][] = 'is-active';
        $attributes['aria-current'] = 'page';
        $url->setOption('attributes', $attributes);
      }
      // The label keeps the width of its bold version (CSS .tab::after): the
      // open tab, in bold, does not push the following ones.
      $label = htmlspecialchars((string) $item['title']);
      $html = '<span class="tab" data-label="' . $label . '">' . $label . '</span>';
      if ($route === 'partotheque.import' && $n = $this->drafts->count()) {
        $html .= ' <span class="badge" title="' . $n . ' partition(s) à valider">' . $n . '</span>';
      }
      $item['title'] = Markup::create($html);
    }
  }

  /**
   * The menu depends on the open page and on the sheets awaiting validation.
   */
  #[Hook('block_build_system_menu_block_alter')]
  public function menuBuildAlter(array &$build, BlockPluginInterface $block): void {
    if ($block->getDerivativeId() === 'main') {
      $build['#cache']['contexts'][] = 'url.path';
      $build['#cache']['contexts'][] = 'user';
      $build['#cache']['tags'][] = 'media_list:sheet';
      // Roles changed: the account is saved, its menu is rebuilt.
      $build['#cache']['tags'][] = 'user:' . $this->currentUser->id();
    }
  }

  /**
   * The title repeats the open tab: kept for screen readers only.
   */
  #[Hook('preprocess_page_title')]
  public function preprocessPageTitle(array &$variables): void {
    $routes = ['view.sheets.page', 'partotheque.programs', 'partotheque.import', 'view.musicians.page', 'partotheque.shares', 'partotheque.sections'];
    if (in_array($this->routeMatch->getRouteName(), $routes, TRUE)) {
      $variables['title_attributes']['class'][] = 'visually-hidden';
    }
  }

  /**
   * Key of the open page's tab.
   */
  private function tab(array $items): ?string {
    $route = (string) $this->routeMatch->getRouteName();
    // Someone else's account: musicians management; one's own: "Compte" link in the header.
    if ($route === 'entity.user.edit_form') {
      $route = (int) $this->routeMatch->getRawParameter('user') === (int) $this->currentUser->id() ? '' : 'view.musicians.page';
    }
    $route = self::ATTACHED[$route] ?? $route;
    $path = Url::fromRoute('<current>')->toString();
    $best = NULL;
    $length = 0;
    foreach ($items as $key => $item) {
      $url = $item['url'];
      if (!$url->isRouted()) {
        continue;
      }
      if ($url->getRouteName() === $route) {
        return $key;
      }
      // Subpage: the address of the longest tab that it starts with.
      $link = rtrim($url->toString(), '/');
      if ($link !== '' && str_starts_with($path, $link . '/') && strlen($link) > $length) {
        [$best, $length] = [$key, strlen($link)];
      }
    }
    return $best;
  }

}
