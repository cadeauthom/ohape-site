<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\AccountsBatch;
use Drupal\user\AccountCancellation;

/**
 * Confirmation of an action on the accounts checked in the Musicians page.
 */
final class AccountsActionForm extends ConfirmFormBase {

  use AutowireTrait;

  public const ACTIONS = [
    'link' => 'Envoyer le lien de connexion',
    'block' => 'Bloquer',
    'unblock' => 'Débloquer',
    'delete' => 'Supprimer',
  ];

  private const MAX = 200;

  public function __construct(
    protected readonly EntityTypeManagerInterface $entityTypeManager,
    protected readonly AccountInterface $currentUser,
    protected readonly AccountCancellation $accountCancellation,
  ) {}

  public function getFormId(): string {
    return 'partotheque_accounts_action';
  }

  private function action(): string {
    $action = $this->getRequest()->query->getString('action');
    return isset(self::ACTIONS[$action]) ? $action : '';
  }

  /**
   * Checked accounts the action applies to, and those set aside with the reason.
   *
   * @return array{0: \Drupal\user\UserInterface[], 1: string[]}
   */
  private function accounts(): array {
    $ids = $this->getRequest()->query->all()['ids'] ?? [];
    $ids = is_array($ids) ? array_slice(array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id) && $id !== '0')), 0, self::MAX) : [];
    $kept = $excluded = [];
    foreach ($this->entityTypeManager->getStorage('user')->loadMultiple($ids) as $account) {
      $name = $account->getDisplayName();
      $reason = match (TRUE) {
        // The first administrator account can be neither blocked nor deleted.
        (int) $account->id() === 1 && in_array($this->action(), ['block', 'delete'], TRUE) => 'compte principal de l’administrateur',
        $account->id() === $this->currentUser->id() && in_array($this->action(), ['block', 'delete'], TRUE) => 'votre propre compte',
        $this->action() === 'link' && $account->isBlocked() => 'compte bloqué',
        $this->action() === 'link' && !$account->getEmail() => 'pas d’adresse email',
        $this->action() === 'block' && $account->isBlocked() => 'déjà bloqué',
        $this->action() === 'unblock' && $account->isActive() => 'déjà actif',
        default => NULL,
      };
      if ($reason) {
        $excluded[] = "$name ($reason)";
      }
      else {
        $kept[$account->id()] = $account;
      }
    }
    uasort($kept, static fn($a, $b) => strnatcasecmp($a->getDisplayName(), $b->getDisplayName()));
    return [$kept, $excluded];
  }

  public function getQuestion() {
    $n = count($this->accounts()[0]);
    return match ($this->action()) {
      'link' => "Envoyer le lien de connexion à $n compte(s) ?",
      'block' => "Bloquer $n compte(s) ?",
      'unblock' => "Débloquer $n compte(s) ?",
      'delete' => "Supprimer $n compte(s) ?",
      default => 'Action inconnue',
    };
  }

  public function getDescription() {
    return match ($this->action()) {
      'link' => 'Chacun reçoit un email avec un lien valable 7 jours pour se connecter et choisir son mot de passe. Son mot de passe actuel reste valable tant qu’il n’en choisit pas un autre.',
      'block' => 'Ces personnes ne peuvent plus se connecter, dès maintenant. Leur compte est gardé : vous pourrez le débloquer.',
      'unblock' => 'Ces personnes peuvent de nouveau se connecter, avec leur mot de passe habituel.',
      'delete' => 'Les comptes et les données personnelles (prénom, nom, email, pupitre) sont effacés définitivement. Pour seulement couper l’accès, bloquez plutôt.',
      default => '',
    };
  }

  public function getConfirmText() {
    return self::ACTIONS[$this->action()] ?? 'Confirmer';
  }

  public function getCancelUrl(): Url {
    return Url::fromRoute('view.musicians.page');
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    [$kept, $excluded] = $this->accounts();
    if (!$this->action() || !$kept) {
      return [
        'empty' => ['#markup' => '<p>' . ($excluded ? 'Aucun des comptes cochés n’est concerné : ' . implode(', ', $excluded) . '.' : 'Aucun compte choisi : cochez-en dans la liste des musiciens.') . '</p>'],
        'back' => ['#type' => 'link', '#title' => 'Revenir à la liste', '#url' => $this->getCancelUrl()],
      ];
    }
    $form = parent::buildForm($form, $form_state);
    $form['accounts'] = [
      '#theme' => 'item_list',
      '#items' => array_map(static fn($account) => $account->getDisplayName() . ($account->getEmail() ? ' (' . $account->getEmail() . ')' : ''), array_values($kept)),
      '#weight' => -5,
    ];
    if ($excluded) {
      $form['excluded'] = [
        '#markup' => '<p class="description">Non concernés : ' . implode(', ', $excluded) . '.</p>',
        '#weight' => -4,
      ];
    }
    if ($this->action() === 'delete') {
      $form['actions']['submit']['#button_type'] = 'danger';
    }
    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    [$kept] = $this->accounts();
    $uids = array_map(intval(...), array_keys($kept));
    $form_state->setRedirectUrl($this->getCancelUrl());
    switch ($this->action()) {
      case 'link':
        batch_set(AccountsBatch::batchSend($uids));
        return;

      case 'block':
      case 'unblock':
        foreach ($kept as $account) {
          $this->action() === 'block' ? $account->block() : $account->activate();
          $account->save();
        }
        $this->messenger()->addStatus(count($kept) . ' compte(s) ' . ($this->action() === 'block' ? 'bloqué(s).' : 'débloqué(s).'));
        return;

      case 'delete':
        // Like Drupal's « Supprimer le compte »: what the person created
        // (sheets, pieces) is kept and reassigned to « Anonyme ».
        foreach ($uids as $uid) {
          $this->accountCancellation->cancel([], $uid, 'user_cancel_reassign');
        }
        return;
    }
  }

}
