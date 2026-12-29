<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * "Musician" view (default) or "edit" mode for archivists and the administrator.
 *
 * In musician view, they see the browsing pages (sheet list, concerts, zip)
 * as a musician does: hidden pieces, disabled concerts and sheets awaiting
 * validation disappear, as do the edit links. Manage pages are always in edit
 * mode. Switching to edit mode is kept in the session, until logout.
 */
final class ViewMode {

  private const KEY = 'partotheque_edit_mode';

  /**
   * Pages where the musician view applies.
   */
  public const BROWSING = ['view.sheets.page', 'partotheque.programs', 'partotheque.zip'];

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly RequestStack $requestStack,
    private readonly RouteMatchInterface $routeMatch,
  ) {}

  /**
   * Can manage sheets (archivist, administrator).
   */
  public static function isManager(AccountInterface $account): bool {
    return $account->hasPermission('edit any sheet media');
  }

  /**
   * Manages sheets and is not in musician view.
   *
   * The musician view only applies to the logged-in person.
   */
  public function editing(?AccountInterface $account = NULL): bool {
    $account ??= $this->currentUser;
    if (!self::isManager($account)) {
      return FALSE;
    }
    return $account->id() !== $this->currentUser->id() || !$this->musicianView();
  }

  /**
   * Musician view in effect on this page (for a manager).
   */
  public function musicianView(): bool {
    return $this->browsing() && !$this->editChoice();
  }

  /**
   * Browsing page: the view choice has an effect there.
   */
  public function browsing(): bool {
    return in_array($this->routeMatch->getRouteName(), self::BROWSING, TRUE);
  }

  /**
   * Edit mode chosen in this session.
   */
  public function editChoice(): bool {
    return (bool) $this->requestStack->getCurrentRequest()?->getSession()?->get(self::KEY, FALSE);
  }

  public function choose(bool $musician): void {
    $session = $this->requestStack->getCurrentRequest()?->getSession();
    if ($musician) {
      $session?->remove(self::KEY);
    }
    else {
      $session?->set(self::KEY, TRUE);
    }
  }

}
