<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\Core\Url;

/**
 * Liens « Compte » et « Se déconnecter ».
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
      '#template' => '{{ compte }}{{ sortir }}',
      '#context' => [
        'compte' => ['#type' => 'link', '#title' => 'Compte', '#url' => Url::fromRoute('entity.user.edit_form', ['user' => $user->id()], ['set_active_class' => TRUE])],
        'sortir' => ['#type' => 'link', '#title' => 'Se déconnecter', '#url' => Url::fromRoute('user.logout')],
      ],
    ];
  }

}
