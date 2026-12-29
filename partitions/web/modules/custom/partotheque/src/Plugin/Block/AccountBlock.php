<?php

declare(strict_types=1);

namespace Drupal\partotheque\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Routing\RedirectDestinationInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Url;
use Drupal\partotheque\ViewMode;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * « Compte » and « Se déconnecter » links; musician view or edit mode.
 */
#[Block(id: 'partotheque_account', admin_label: new TranslatableMarkup('Compte'))]
final class AccountBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected readonly AccountInterface $currentUser,
    protected readonly ViewMode $viewMode,
    protected readonly RedirectDestinationInterface $destination,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static($configuration, $plugin_id, $plugin_definition, $container->get('current_user'), $container->get(ViewMode::class), $container->get('redirect.destination'));
  }

  public function build(): array {
    $user = $this->currentUser;
    $build = ['#cache' => ['contexts' => ['user', 'partotheque_view_mode', 'url'], 'tags' => ['user:' . $user->id()]]];
    if ($user->isAnonymous()) {
      return $build;
    }
    $switch = NULL;
    // The view choice only has an effect on browsing pages.
    if (ViewMode::isManager($user) && $this->viewMode->browsing()) {
      $musician = $this->viewMode->musicianView();
      $switch = [
        '#type' => 'link',
        '#title' => $musician ? 'Passer en édition' : 'Édition : revenir à la vue musicien',
        // Back to the same page.
        '#url' => Url::fromRoute('partotheque.view_mode', ['mode' => $musician ? 'edit' : 'musician'], ['query' => $this->destination->getAsArray()]),
        '#attributes' => [
          'class' => $musician ? ['view-mode'] : ['view-mode', 'view-mode--edit'],
          'title' => $musician ? 'Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.' : 'Vous voyez tout, avec les liens de modification',
        ],
      ];
    }
    return $build + [
      '#type' => 'inline_template',
      '#template' => '{{ view_mode }}{{ account }}{{ logout }}',
      '#context' => [
        'view_mode' => $switch,
        'account' => ['#type' => 'link', '#title' => 'Compte', '#url' => Url::fromRoute('entity.user.edit_form', ['user' => $user->id()], ['set_active_class' => TRUE])],
        'logout' => ['#type' => 'link', '#title' => 'Se déconnecter', '#url' => Url::fromRoute('user.logout')],
      ],
    ];
  }

}
