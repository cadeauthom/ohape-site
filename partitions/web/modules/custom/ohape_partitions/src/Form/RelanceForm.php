<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\ohape_partitions\Comptes;
use Drupal\ohape_partitions\ComptesBatch;

/**
 * Envoie le lien de première connexion à ceux qui ne sont jamais venus.
 */
final class RelanceForm extends FormBase {

  use AutowireTrait;

  public function __construct(protected Comptes $comptes) {}

  public function getFormId(): string {
    return 'ohape_partitions_relance';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $options = [];
    foreach ($this->comptes->jamaisConnectes() as $uid) {
      $options[$uid] = $this->comptes->nom($uid) . ' (' . $this->comptes->emails()[$uid] . ')';
    }
    if (!$options) {
      return ['vide' => ['#markup' => '<p>Tous les comptes actifs se sont déjà connectés.</p>']];
    }
    $form['comptes'] = [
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
    batch_set(ComptesBatch::envoi(array_map(intval(...), array_values(array_filter($form_state->getValue('comptes'))))));
    $form_state->setRedirect('view.musiciens.page');
  }

}
