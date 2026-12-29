<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\ComptesBatch;
use Drupal\user\AccountCancellation;

/**
 * Confirmation d'une action sur les comptes cochés dans la page Musiciens.
 */
final class ComptesActionForm extends ConfirmFormBase {

  use AutowireTrait;

  public const ACTIONS = [
    'lien' => 'Envoyer le lien de connexion',
    'bloquer' => 'Bloquer',
    'debloquer' => 'Débloquer',
    'supprimer' => 'Supprimer',
  ];

  private const MAX = 200;

  public function __construct(
    protected readonly EntityTypeManagerInterface $entityTypeManager,
    protected readonly AccountInterface $currentUser,
    protected readonly AccountCancellation $accountCancellation,
  ) {}

  public function getFormId(): string {
    return 'partotheque_comptes_action';
  }

  private function action(): string {
    $action = $this->getRequest()->query->getString('action');
    return isset(self::ACTIONS[$action]) ? $action : '';
  }

  /**
   * Comptes cochés auxquels l'action s'applique, et ceux écartés avec la raison.
   *
   * @return array{0: \Drupal\user\UserInterface[], 1: string[]}
   */
  private function comptes(): array {
    $ids = $this->getRequest()->query->all()['ids'] ?? [];
    $ids = is_array($ids) ? array_slice(array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id) && $id !== '0')), 0, self::MAX) : [];
    $retenus = $ecartes = [];
    foreach ($this->entityTypeManager->getStorage('user')->loadMultiple($ids) as $account) {
      $nom = $account->getDisplayName();
      $raison = match (TRUE) {
        // Le premier compte administrateur ne se bloque ni ne se supprime.
        (int) $account->id() === 1 && in_array($this->action(), ['bloquer', 'supprimer'], TRUE) => 'compte principal de l’administrateur',
        $account->id() === $this->currentUser->id() && in_array($this->action(), ['bloquer', 'supprimer'], TRUE) => 'votre propre compte',
        $this->action() === 'lien' && $account->isBlocked() => 'compte bloqué',
        $this->action() === 'lien' && !$account->getEmail() => 'pas d’adresse email',
        $this->action() === 'bloquer' && $account->isBlocked() => 'déjà bloqué',
        $this->action() === 'debloquer' && $account->isActive() => 'déjà actif',
        default => NULL,
      };
      if ($raison) {
        $ecartes[] = "$nom ($raison)";
      }
      else {
        $retenus[$account->id()] = $account;
      }
    }
    uasort($retenus, static fn($a, $b) => strnatcasecmp($a->getDisplayName(), $b->getDisplayName()));
    return [$retenus, $ecartes];
  }

  public function getQuestion() {
    $n = count($this->comptes()[0]);
    return match ($this->action()) {
      'lien' => "Envoyer le lien de connexion à $n compte(s) ?",
      'bloquer' => "Bloquer $n compte(s) ?",
      'debloquer' => "Débloquer $n compte(s) ?",
      'supprimer' => "Supprimer $n compte(s) ?",
      default => 'Action inconnue',
    };
  }

  public function getDescription() {
    return match ($this->action()) {
      'lien' => 'Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.',
      'bloquer' => 'Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.',
      'debloquer' => 'Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.',
      'supprimer' => 'Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.',
      default => '',
    };
  }

  public function getConfirmText() {
    return self::ACTIONS[$this->action()] ?? 'Confirmer';
  }

  public function getCancelUrl(): Url {
    return Url::fromRoute('view.musiciens.page');
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    [$retenus, $ecartes] = $this->comptes();
    if (!$this->action() || !$retenus) {
      return [
        'vide' => ['#markup' => '<p>' . ($ecartes ? 'Aucun des comptes cochés n’est concerné : ' . implode(', ', $ecartes) . '.' : 'Aucun compte choisi : cochez-en dans la liste des musiciens.') . '</p>'],
        'retour' => ['#type' => 'link', '#title' => 'Revenir à la liste', '#url' => $this->getCancelUrl()],
      ];
    }
    $form = parent::buildForm($form, $form_state);
    $form['comptes'] = [
      '#theme' => 'item_list',
      '#items' => array_map(static fn($account) => $account->getDisplayName() . ($account->getEmail() ? ' (' . $account->getEmail() . ')' : ''), array_values($retenus)),
      '#weight' => -5,
    ];
    if ($ecartes) {
      $form['ecartes'] = [
        '#markup' => '<p class="description">Non concernés : ' . implode(', ', $ecartes) . '.</p>',
        '#weight' => -4,
      ];
    }
    if ($this->action() === 'supprimer') {
      $form['actions']['submit']['#button_type'] = 'danger';
    }
    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    [$retenus] = $this->comptes();
    $uids = array_map(intval(...), array_keys($retenus));
    $form_state->setRedirectUrl($this->getCancelUrl());
    switch ($this->action()) {
      case 'lien':
        batch_set(ComptesBatch::envoi($uids));
        return;

      case 'bloquer':
      case 'debloquer':
        foreach ($retenus as $account) {
          $this->action() === 'bloquer' ? $account->block() : $account->activate();
          $account->save();
        }
        $this->messenger()->addStatus(count($retenus) . ' compte(s) ' . ($this->action() === 'bloquer' ? 'bloqué(s).' : 'débloqué(s).'));
        return;

      case 'supprimer':
        // Comme « Supprimer le compte » de Drupal : ce que la personne a
        // créé (partitions, œuvres) est gardé et rattaché à « Anonyme ».
        foreach ($uids as $uid) {
          $this->accountCancellation->cancel([], $uid, 'user_cancel_reassign');
        }
        return;
    }
  }

}
