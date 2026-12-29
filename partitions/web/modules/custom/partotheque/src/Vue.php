<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Session\AccountInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Vue « édition » ou « musicien » des archivistes et de l'administrateur.
 *
 * En vue musicien, ils voient les listes comme un musicien : œuvres cachées,
 * concerts désactivés et partitions à valider disparaissent, ainsi que les
 * liens de modification. Le choix est gardé dans la session.
 */
final class Vue {

  private const CLE = 'partotheque_vue_musicien';

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly RequestStack $requestStack,
  ) {}

  /**
   * Peut gérer les partitions (archiviste, administrateur).
   */
  public static function gestionnaire(AccountInterface $account): bool {
    return $account->hasPermission('edit any partition media');
  }

  /**
   * Gère les partitions et n'a pas choisi la vue musicien.
   *
   * La vue musicien ne vaut que pour la personne connectée.
   */
  public function edition(?AccountInterface $account = NULL): bool {
    $account ??= $this->currentUser;
    if (!self::gestionnaire($account)) {
      return FALSE;
    }
    return $account->id() !== $this->currentUser->id() || !$this->musicien();
  }

  /**
   * Vue musicien choisie (par un gestionnaire).
   */
  public function musicien(): bool {
    $session = $this->requestStack->getCurrentRequest()?->getSession();
    return (bool) $session?->get(self::CLE, FALSE);
  }

  public function choisir(bool $musicien): void {
    $session = $this->requestStack->getCurrentRequest()?->getSession();
    if ($musicien) {
      $session?->set(self::CLE, TRUE);
    }
    else {
      $session?->remove(self::CLE);
    }
  }

}
