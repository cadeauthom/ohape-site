<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Accounts;
use Drupal\partotheque\AccountsBatch;

/**
 * Sends the first-login link to those who have never come.
 */
final class ResendForm extends FormBase {

  use AutowireTrait;

  public function __construct(protected Accounts $accounts) {}

  public function getFormId(): string {
    return 'partotheque_resend';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $options = [];
    foreach ($this->accounts->neverLoggedIn() as $uid) {
      $options[$uid] = $this->accounts->name($uid) . ' (' . $this->accounts->emails()[$uid] . ')';
    }
    if (!$options) {
      return ['empty' => ['#markup' => '<p>Tous les comptes actifs se sont déjà connectés.</p>']];
    }
    $form['accounts'] = [
      '#type' => 'checkboxes',
      '#title' => 'Comptes jamais connectés',
      '#options' => $options,
      '#default_value' => array_keys($options),
      '#required' => TRUE,
      '#description' => 'Chacun reçoit un email avec un nouveau lien, valable 7 jours, pour choisir son mot de passe.',
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Envoyer les emails'],
    ];
    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    batch_set(AccountsBatch::batchSend(array_map(intval(...), array_values(array_filter($form_state->getValue('accounts'))))));
    $form_state->setRedirect('view.musicians.page');
  }

}
