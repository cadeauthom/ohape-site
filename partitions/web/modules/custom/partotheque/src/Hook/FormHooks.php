<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Password\PasswordGeneratorInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Accounts;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\PasswordRules;
use Drupal\partotheque\SectionGuesser;
use Drupal\partotheque\Titles;
use Drupal\user\NotificationHandler;

/**
 * Reduces the management forms to the useful fields.
 */
final class FormHooks {

  /**
   * From highest to simplest: label, permissions.
   */
  private const ROLES = [
    'administrator' => ['Administrateur', 'Gère tout, y compris les comptes.'],
    'archivist' => ['Archiviste', 'Consulte les partitions, les envoie et gère les œuvres et les concerts.'],
    'musician' => ['Musicien', 'Consulte et télécharge les partitions.'],
  ];

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly PasswordGeneratorInterface $passwordGenerator,
    private readonly Titles $titles,
  ) {}

  /**
   * Piece: title and concerts.
   */
  #[Hook('form_node_piece_form_alter')]
  public function pieceForm(array &$form): void {
    $this->hide($form, ['menu', 'advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $this->hide($form, ['field_file_names']);
    $form['actions']['submit']['#value'] = 'Enregistrer';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToPieces'];
  }

  #[Hook('form_node_piece_edit_form_alter')]
  public function pieceEditForm(array &$form): void {
    $this->hide($form, ['menu', 'advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToPieces'];
  }

  public static function goToPieces(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('partotheque.programs', [], ['fragment' => 'pieces']);
  }

  /**
   * Single sheet: file, piece, sections.
   */
  #[Hook('form_media_sheet_edit_form_alter')]
  public function sheetForm(array &$form, FormStateInterface $form_state): void {
    $this->hide($form, ['advanced', 'revision', 'revision_information', 'revision_log_message', 'status']);
    // The name is the file's.
    $this->hide($form, ['name']);

    // Same rules as « Import »: an existing piece, or a new title.
    $this->hide($form, ['field_piece']);
    $media = $form_state->getFormObject()->getEntity();
    $form['piece'] = [
      '#type' => 'select',
      '#title' => 'Titre',
      '#options' => $this->titles->options(),
      '#default_value' => $media->get('field_piece')->entity?->id() ?? 'new',
      '#description' => 'Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Programmes.',
      '#weight' => 2,
    ];
    $form['new_title'] = [
      '#type' => 'textfield',
      '#title' => 'Nouveau titre',
      '#maxlength' => 255,
      '#default_value' => $media->get('field_proposed_title')->value,
      '#states' => ['visible' => [':input[name="piece"]' => ['value' => 'new']]],
      '#weight' => 2.1,
    ];
    $form['#validate'][] = [self::class, 'checkTitle'];
    // Between reading the form and saving.
    array_splice($form['actions']['submit']['#submit'], 1, 0, [[self::class, 'attach']]);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToSheets'];
  }

  public static function checkTitle(array $form, FormStateInterface $form_state): void {
    if ($form_state->getValue('piece') === 'new' && SectionGuesser::key((string) $form_state->getValue('new_title')) === '') {
      $form_state->setErrorByName('new_title', 'Écrivez le nouveau titre.');
    }
  }

  public static function attach(array $form, FormStateInterface $form_state): void {
    $media = $form_state->getFormObject()->getEntity();
    $choice = $form_state->getValue('piece');
    if ($choice == $media->get('field_piece')->target_id) {
      return;
    }
    $piece = $choice === 'new' ? NULL : \Drupal::entityTypeManager()->getStorage('node')->load($choice);
    $piece = \Drupal::service(Titles::class)->attach($media, $piece, (string) $form_state->getValue('new_title'));
    if (!Concerts::visible($piece)) {
      \Drupal::messenger()->addWarning(Concerts::warning([$piece->label()]));
    }
  }

  public static function goToSheets(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.sheets.page', [], ['query' => ['concert' => 'All', 'section' => 'All', 'title' => $form_state->getFormObject()->getEntity()->get('field_piece')->target_id ?? 'All']]);
  }

  /**
   * New account: no password to type, a link is sent by email.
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
    $form['account']['name']['#description'] = 'Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».';
    $form['account']['name']['#required'] = FALSE;
    $form['account']['name']['#element_validate'][] = [self::class, 'fillName'];
    $form['account']['name']['#weight'] = -10;
    $form['account']['mail']['#title'] = 'Adresse email';
    $form['account']['mail']['#description'] = '';
    $form['account']['mail']['#required'] = TRUE;
    $form['account']['mail']['#weight'] = -9;
    $form['account']['status']['#access'] = FALSE;
    $this->singleRole($form, 'musician');
    $form['account']['notify']['#title'] = 'Envoyer un email avec un lien pour choisir son mot de passe';
    $form['account']['notify']['#default_value'] = TRUE;
    $this->hide($form, ['language']);
    $form['actions']['submit']['#value'] = 'Créer le compte';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToMusicians'];
  }

  /**
   * Automatic username, before Drupal's checks.
   */
  public static function fillName(array $element, FormStateInterface $form_state): void {
    if (trim((string) $form_state->getValue('name')) === '') {
      $name = Accounts::username(
        (string) $form_state->getValue(['field_first_name', 0, 'value']),
        (string) $form_state->getValue(['field_last_name', 0, 'value']),
        \Drupal::service(Accounts::class)->usernames(),
      );
      if ($name === '') {
        $form_state->setError($element, 'Indiquez un prénom ou un identifiant.');
      }
      $form_state->setValueForElement($element, $name);
    }
  }

  public static function goToMusicians(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.musicians.page');
  }

  /**
   * After login: the sheets, not the account.
   */
  #[Hook('form_user_login_form_alter')]
  public function loginForm(array &$form): void {
    $form['#submit'][] = [self::class, 'goToList'];
  }

  public static function goToList(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.sheets.page');
  }

  /**
   * No « Voir » or « Versions » tabs: the « Modifier » page contains everything.
   */
  #[Hook('local_tasks_alter')]
  public function localTasks(array &$tasks): void {
    unset(
      $tasks['entity.user.canonical'],
      $tasks['entity.taxonomy_term.canonical'],
      $tasks['entity.taxonomy_term.delete_form'],
      $tasks['entity.taxonomy_term.version_history'],
      $tasks['entity.node.canonical'],
      $tasks['entity.node.delete_form'],
      $tasks['entity.node.version_history'],
    );
  }

  #[Hook('form_user_form_alter')]
  public function userForm(array &$form, FormStateInterface $form_state): void {
    $this->hide($form, ['language']);
    $form['account']['mail']['#description'] = '';
    $form['account']['pass']['#description'] = PasswordRules::rules();
    $form['#validate'][] = [self::class, 'checkPassword'];
    $account = $form_state->getFormObject()->getEntity();
    // An old account with several roles keeps the highest.
    $this->singleRole($form, array_values(array_intersect(array_keys(self::ROLES), $account->getRoles()))[0] ?? NULL, $account->hasRole('sharer'));
    $this->order($form);
    if ($account->id() == $this->currentUser->id()) {
      // The username is displayed only once: not as page title.
      $form['#title'] = 'Mon compte';
      if (empty($form['account']['name']['#access'])) {
        $form['account']['username'] = [
          '#type' => 'item',
          '#title' => 'Identifiant',
          '#plain_text' => $account->getAccountName(),
          '#weight' => -10,
        ];
      }
      // Choice kept in the browser (theme.js), not in the account.
      $form['appearance'] = [
        '#type' => 'inline_template',
        '#template' => '<div class="form-item theme-choice" hidden><label for="theme-choice">Thème</label><select id="theme-choice" data-theme-select><option value="auto">Auto (comme l’appareil)</option><option value="light">Clair</option><option value="dark">Sombre</option></select></div>',
        '#weight' => 50,
      ];
    }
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

  /**
   * Account order: username; email and password frame (the current
   * password only serves this frame); status and role; first name, last name, section.
   */
  private function order(array &$form): void {
    // Rendering the form resets the weights after the « alter » hooks.
    $form['#after_build'][] = [self::class, 'orderAfterBuild'];
    $account = &$form['account'];
    if (isset($account['name'])) {
      $account['name']['#title'] = 'Identifiant';
      $account['name']['#weight'] = -10;
      $account['name']['#description'] = 'Caractères autorisés : a-z A-Z 0-9 à-ÿ . - \' _ @ + et l’espace.';
    }
    $account['mail']['#title'] = 'Adresse email';
    $weights = ['current_pass' => -5, 'mail' => -4, 'pass' => -3];
    $frame = [];
    foreach ($weights as $key => $weight) {
      if (isset($account[$key])) {
        $account[$key]['#weight'] = $weight;
        if ($account[$key]['#access'] ?? TRUE) {
          $frame[] = $key;
        }
      }
    }
    if (isset($account['pass'])) {
      $account['pass']['#after_build'][] = [self::class, 'newPassword'];
    }
    if (isset($account['current_pass'])) {
      $account['current_pass']['#description'] = 'Oublié ? <a href="' . Url::fromRoute('user.pass')->toString() . '">Recevoir un lien par email</a>.';
    }
    if ($frame) {
      $title = in_array('pass', $frame, TRUE) ? 'Email et mot de passe' : 'Email';
      $intro = in_array('current_pass', $frame, TRUE) ? '<p class="description">Votre mot de passe actuel est demandé pour changer ces champs.</p>' : '';
      // No <fieldset>: the #prefix filter does not let it through.
      $account[$frame[0]]['#prefix'] = '<div class="frame" role="group" aria-labelledby="frame-title"><p class="frame-title" id="frame-title">' . $title . '</p>' . $intro . ($account[$frame[0]]['#prefix'] ?? '');
      $last = end($frame);
      $account[$last]['#suffix'] = ($account[$last]['#suffix'] ?? '') . '</div>';
    }
  }

  /**
   * « Nouveau mot de passe » and a clearer match message.
   */
  public static function newPassword(array $element): array {
    if (isset($element['pass1'], $element['pass2'])) {
      $element['pass1']['#title'] = 'Nouveau mot de passe';
      $element['pass2']['#title'] = 'Confirmer le nouveau mot de passe';
    }
    $element['#attached']['drupalSettings']['password']['confirmTitle'] = '';
    $element['#attached']['drupalSettings']['password']['confirmSuccess'] = 'Les deux mots de passe sont identiques.';
    $element['#attached']['drupalSettings']['password']['confirmFailure'] = 'Les deux mots de passe sont différents.';
    return $element;
  }

  /**
   * Account first, then first name, last name and section.
   */
  public static function orderAfterBuild(array $form): array {
    $form['account']['#weight'] = -50;
    foreach (['field_first_name' => -40, 'field_last_name' => -39, 'field_section' => -38] as $field => $weight) {
      if (isset($form[$field])) {
        $form[$field]['#weight'] = $weight;
      }
    }
    $form['#sorted'] = FALSE;
    return $form;
  }

  /**
   * Refuses a too weak new password; empty = unchanged.
   */
  public static function checkPassword(array $form, FormStateInterface $form_state): void {
    $pass = $form_state->getValue('pass');
    if (!is_string($pass) || $pass === '') {
      return;
    }
    $account = $form_state->getFormObject()->getEntity();
    $error = PasswordRules::error($pass, [
      (string) ($form_state->getValue(['field_first_name', 0, 'value']) ?? $account->get('field_first_name')->value),
      (string) ($form_state->getValue(['field_last_name', 0, 'value']) ?? $account->get('field_last_name')->value),
      (string) ($form_state->getValue('name') ?: $account->getAccountName()),
    ]);
    if ($error) {
      $form_state->setErrorByName('pass', $error);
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

  /**
   * A single role per account: each includes the permissions of the previous one.
   *
   * Plus, for a musician, the « sharer » role (create share links),
   * which the archivist and the administrator already have.
   */
  private function singleRole(array &$form, ?string $default, bool $share = FALSE): void {
    if (!isset($form['account']['roles'])) {
      return;
    }
    $form['account']['roles'] = [
      '#type' => 'select',
      '#title' => 'Rôle',
      '#options' => array_map(static fn($role) => $role[0], array_reverse(self::ROLES)),
      '#default_value' => $default,
      '#required' => TRUE,
      '#access' => $form['account']['roles']['#access'] ?? TRUE,
      '#element_validate' => [[self::class, 'roleValue']],
    ];
    $form['account']['share'] = [
      '#type' => 'checkbox',
      '#title' => 'Peut créer des liens de partage',
      '#default_value' => $share,
      '#access' => $form['account']['roles']['#access'],
      '#weight' => ($form['account']['roles']['#weight'] ?? 0) + 0.1,
      '#states' => ['visible' => [':input[name="roles"]' => ['value' => 'musician']]],
    ];
  }

  /**
   * Drupal expects a list of roles.
   */
  public static function roleValue(array $element, FormStateInterface $form_state): void {
    $role = $form_state->getValue('roles');
    if (is_string($role) && $role !== '') {
      $roles = [$role => $role];
      if ($role === 'musician' && $form_state->getValue('share')) {
        $roles['sharer'] = 'sharer';
      }
      $form_state->setValue('roles', $roles);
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
