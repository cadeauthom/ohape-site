<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Url;
use Drupal\partotheque\ViewMode;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Switches to the "musician" view or back to "edit" mode.
 */
final class ViewModeController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(private readonly ViewMode $viewMode) {}

  public function choose(string $mode): RedirectResponse {
    $this->viewMode->choose($mode === 'musician');
    // Back to the page the link came from (destination parameter).
    return new RedirectResponse(Url::fromRoute('view.sheets.page')->toString());
  }

}
