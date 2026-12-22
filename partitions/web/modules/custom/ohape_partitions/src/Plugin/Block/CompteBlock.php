<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Url;

/**
 * Compte : voir, modifier, thème ; la déconnexion reste toujours visible.
 */
#[Block(id: 'ohape_compte', admin_label: new TranslatableMarkup('Compte OHAPE'))]
final class CompteBlock extends BlockBase {

  public function build(): array {
    $user = \Drupal::currentUser();
    $build = ['#cache' => ['contexts' => ['user'], 'tags' => ['user:' . $user->id()]]];
    if ($user->isAnonymous()) {
      return $build;
    }
    return $build + [
      '#type' => 'inline_template',
      '#template' => '<details class="compte"><summary>{{ nom }}</summary><div class="compte-menu">{{ voir }}{{ modifier }}<button type="button" class="theme-toggle" data-theme-toggle hidden></button></div></details>{{ sortir }}',
      '#context' => [
        'nom' => $user->getDisplayName(),
        'voir' => ['#type' => 'link', '#title' => 'Voir mon compte', '#url' => Url::fromRoute('entity.user.canonical', ['user' => $user->id()])],
        'modifier' => ['#type' => 'link', '#title' => 'Modifier mon compte', '#url' => Url::fromRoute('entity.user.edit_form', ['user' => $user->id()])],
        'sortir' => ['#type' => 'link', '#title' => 'Se déconnecter', '#url' => Url::fromRoute('user.logout')],
      ],
    ];
  }

}
