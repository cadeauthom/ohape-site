<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Vue;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Passe en vue « musicien » ou revient en vue « édition ».
 */
final class VueController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(private readonly Vue $vue) {}

  public function choisir(string $mode): RedirectResponse {
    $this->vue->choisir($mode === 'musicien');
    // Retour à la page d'où vient le lien (paramètre destination).
    return new RedirectResponse(Url::fromRoute('view.partitions.page')->toString());
  }

}
