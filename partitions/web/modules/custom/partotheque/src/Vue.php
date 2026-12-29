<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Vue « musicien » (par défaut) ou « édition » des archivistes et de l'administrateur.
 *
 * En vue musicien, ils voient les pages de consultation (liste des partitions,
 * concerts, zip) comme un musicien : œuvres cachées, concerts désactivés et
 * partitions à valider disparaissent, ainsi que les liens de modification.
 * Les pages de gestion restent toujours en édition. Le passage en édition est
 * gardé dans la session, jusqu'à la déconnexion.
 */
final class Vue {

  private const CLE = 'partotheque_vue_edition';

  /**
   * Pages où la vue musicien s'applique.
   */
  public const CONSULTATION = ['view.partitions.page', 'partotheque.concerts', 'partotheque.zip'];

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly RequestStack $requestStack,
    private readonly RouteMatchInterface $routeMatch,
  ) {}

  /**
   * Peut gérer les partitions (archiviste, administrateur).
   */
  public static function gestionnaire(AccountInterface $account): bool {
    return $account->hasPermission('edit any partition media');
  }

  /**
   * Gère les partitions et n'est pas en vue musicien.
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
   * Vue musicien en vigueur sur cette page (pour un gestionnaire).
   */
  public function musicien(): bool {
    return $this->consultation() && !$this->choixEdition();
  }

  /**
   * Page de consultation : le choix de vue y a un effet.
   */
  public function consultation(): bool {
    return in_array($this->routeMatch->getRouteName(), self::CONSULTATION, TRUE);
  }

  /**
   * Passage en édition choisi dans cette session.
   */
  public function choixEdition(): bool {
    return (bool) $this->requestStack->getCurrentRequest()?->getSession()?->get(self::CLE, FALSE);
  }

  public function choisir(bool $musicien): void {
    $session = $this->requestStack->getCurrentRequest()?->getSession();
    if ($musicien) {
      $session?->remove(self::CLE);
    }
    else {
      $session?->set(self::CLE, TRUE);
    }
  }

}
