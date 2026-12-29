<?php

declare(strict_types=1);

namespace Drupal\partotheque\Routing;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Short addresses for the account pages: /login, /password, /reset/…
 *
 * The links sent by email (login link, password reset) use these addresses.
 */
final class RouteSubscriber extends RouteSubscriberBase {

  /**
   * Core user route name => new path.
   */
  private const PATHS = [
    'user.login' => '/login',
    'user.logout' => '/logout',
    'user.logout.confirm' => '/logout/confirm',
    'user.pass' => '/password',
    'user.reset' => '/reset/{uid}/{timestamp}/{hash}',
    'user.reset.login' => '/reset/{uid}/{timestamp}/{hash}/login',
    'user.reset.form' => '/reset/{uid}',
    'user.page' => '/account',
    'user.edit' => '/account/edit',
  ];

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection): void {
    foreach (self::PATHS as $name => $path) {
      $collection->get($name)?->setPath($path);
    }
  }

}
