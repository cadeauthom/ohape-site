<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Password\PasswordGeneratorInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\user\NotificationHandler;

/**
 * Réduit les formulaires de gestion aux champs utiles.
 */
final class FormHooks {

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly PasswordGeneratorInterface $passwordGenerator,
  ) {}

  /**
   * Œuvre : création puis envoi des PDF.
   */
  #[Hook('form_node_oeuvre_form_alter')]
  public function oeuvreForm(array &$form): void {
    $this->hide($form, ['advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $this->hide($form, ['field_noms_fichiers']);
    $form['actions']['submit']['#value'] = 'Enregistrer et envoyer les PDF';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToUpload'];
  }

  #[Hook('form_node_oeuvre_edit_form_alter')]
  public function oeuvreEditForm(array &$form): void {
    $this->hide($form, ['advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToOeuvres'];
  }

  public static function goToUpload(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('ohape_partitions.envoi', [], ['query' => ['oeuvre' => $form_state->getFormObject()->getEntity()->id()]]);
  }

  public static function goToOeuvres(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.oeuvres.page');
  }

  /**
   * Concert : nom et date.
   */
  #[Hook('form_taxonomy_term_concert_form_alter')]
  public function concertForm(array &$form): void {
    $this->hide($form, ['relations', 'advanced', 'revision', 'revision_information', 'revision_log_message', 'status']);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToConcerts'];
    if (isset($form['actions']['overview'])) {
      $form['actions']['overview']['#access'] = FALSE;
    }
  }

  public static function goToConcerts(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.concerts.page');
  }

  /**
   * Partition seule : fichier, libellé, œuvre, pupitres.
   */
  #[Hook('form_media_partition_edit_form_alter')]
  public function partitionForm(array &$form): void {
    $this->hide($form, ['advanced', 'revision', 'revision_information', 'revision_log_message', 'status']);
    $form['name']['widget'][0]['value']['#title'] = 'Libellé';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToVerifier'];
  }

  public static function goToVerifier(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.partitions_gestion.page');
  }

  /**
   * Nouveau compte : pas de mot de passe à saisir, un lien part par email.
   */
  #[Hook('form_user_register_form_alter')]
  public function newUserForm(array &$form): void {
    if (empty($form['administer_users']['#value'])) {
      return;
    }
    $form['account']['pass'] = [
      '#type' => 'value',
      '#value' => $this->passwordGenerator->generate(32),
    ];
    $form['account']['name']['#title'] = 'Identifiant';
    $form['account']['name']['#description'] = 'Pour se connecter, par exemple « prenom.nom ».';
    $form['account']['name']['#weight'] = -10;
    $form['account']['mail']['#title'] = 'Adresse email';
    $form['account']['mail']['#description'] = '';
    $form['account']['mail']['#required'] = TRUE;
    $form['account']['mail']['#weight'] = -9;
    $form['account']['status']['#access'] = FALSE;
    $form['account']['roles']['#default_value'] = ['musicien'];
    $form['account']['roles']['authenticated']['#access'] = FALSE;
    $form['account']['notify']['#title'] = 'Envoyer un email avec un lien pour choisir son mot de passe';
    $form['account']['notify']['#default_value'] = TRUE;
    $this->hide($form, ['language']);
    $form['actions']['submit']['#value'] = 'Créer le compte';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToMusiciens'];
  }

  public static function goToMusiciens(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.musiciens.page');
  }

  #[Hook('form_user_form_alter')]
  public function userForm(array &$form, FormStateInterface $form_state): void {
    $this->hide($form, ['language']);
    $form['account']['mail']['#description'] = '';
    if (isset($form['account']['roles']['authenticated'])) {
      $form['account']['roles']['authenticated']['#access'] = FALSE;
    }
    $account = $form_state->getFormObject()->getEntity();
    if ($this->currentUser->hasPermission('administer users') && $account->id() != $this->currentUser->id()) {
      $form['account']['pass']['#access'] = FALSE;
      $form['actions']['reset'] = [
        '#type' => 'submit',
        '#value' => 'Envoyer un email pour changer le mot de passe',
        '#submit' => [[self::class, 'sendReset']],
        '#limit_validation_errors' => [],
        '#access' => $account->isActive() && $account->getEmail(),
        '#attributes' => ['class' => ['button--secondary']],
        '#weight' => 6,
      ];
    }
  }

  public static function sendReset(array $form, FormStateInterface $form_state): void {
    $account = $form_state->getFormObject()->getEntity();
    if (\Drupal::service(NotificationHandler::class)->sendPasswordReset($account)) {
      \Drupal::messenger()->addStatus('Email envoyé à ' . $account->getEmail() . '. Le lien est valable 7 jours.');
    }
    else {
      \Drupal::messenger()->addError('L’email n’a pas pu être envoyé.');
    }
  }

  private function hide(array &$form, array $keys): void {
    foreach ($keys as $key) {
      if (isset($form[$key])) {
        $form[$key]['#access'] = FALSE;
      }
    }
  }

}
