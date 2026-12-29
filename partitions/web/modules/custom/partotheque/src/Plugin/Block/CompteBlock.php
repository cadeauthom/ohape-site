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
use Drupal\partotheque\Vue;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Liens « Compte » et « Se déconnecter » ; vue musicien ou édition.
 */
#[Block(id: 'partotheque_compte', admin_label: new TranslatableMarkup('Compte'))]
final class CompteBlock extends BlockBase implements ContainerFactoryPluginInterface {

  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    protected readonly AccountInterface $currentUser,
    protected readonly Vue $vue,
    protected readonly RedirectDestinationInterface $destination,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): static {
    return new static($configuration, $plugin_id, $plugin_definition, $container->get('current_user'), $container->get(Vue::class), $container->get('redirect.destination'));
  }

  public function build(): array {
    $user = $this->currentUser;
    $build = ['#cache' => ['contexts' => ['user', 'partotheque_vue', 'url'], 'tags' => ['user:' . $user->id()]]];
    if ($user->isAnonymous()) {
      return $build;
    }
    $vue = NULL;
    // Le choix de vue n'a d'effet que sur les pages de consultation.
    if (Vue::gestionnaire($user) && $this->vue->consultation()) {
      $musicien = $this->vue->musicien();
      $vue = [
        '#type' => 'link',
        '#title' => $musicien ? 'Passer en édition' : 'Édition : revenir à la vue musicien',
        // Retour sur la même page.
        '#url' => Url::fromRoute('partotheque.vue', ['mode' => $musicien ? 'edition' : 'musicien'], ['query' => $this->destination->getAsArray()]),
        '#attributes' => [
          'class' => $musicien ? ['vue'] : ['vue', 'vue--edition'],
          'title' => $musicien ? 'Vous voyez la liste comme un musicien. En édition : œuvres cachées, partitions à valider, liens Modifier.' : 'Vous voyez tout, avec les liens de modification',
        ],
      ];
    }
    return $build + [
      '#type' => 'inline_template',
      '#template' => '{{ vue }}{{ compte }}{{ sortir }}',
      '#context' => [
        'vue' => $vue,
        'compte' => ['#type' => 'link', '#title' => 'Compte', '#url' => Url::fromRoute('entity.user.edit_form', ['user' => $user->id()], ['set_active_class' => TRUE])],
        'sortir' => ['#type' => 'link', '#title' => 'Se déconnecter', '#url' => Url::fromRoute('user.logout')],
      ],
    ];
  }

}
