<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Password\PasswordGeneratorInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Comptes;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\MotDePasse;
use Drupal\partotheque\PupitreGuesser;
use Drupal\partotheque\Titres;
use Drupal\user\NotificationHandler;

/**
 * Réduit les formulaires de gestion aux champs utiles.
 */
final class FormHooks {

  /**
   * Du plus élevé au plus simple : libellé, droits.
   */
  private const ROLES = [
    'administrateur' => ['Administrateur', 'Gère tout, y compris les comptes.'],
    'archiviste' => ['Archiviste', 'Consulte les partitions, les envoie et gère les œuvres et les concerts.'],
    'musicien' => ['Musicien', 'Consulte et télécharge les partitions.'],
  ];

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly PasswordGeneratorInterface $passwordGenerator,
    private readonly Titres $titres,
  ) {}

  /**
   * Œuvre : titre et concerts.
   */
  #[Hook('form_node_oeuvre_form_alter')]
  public function oeuvreForm(array &$form): void {
    $this->hide($form, ['menu', 'advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $this->hide($form, ['field_noms_fichiers']);
    $form['actions']['submit']['#value'] = 'Enregistrer';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToOeuvres'];
  }

  #[Hook('form_node_oeuvre_edit_form_alter')]
  public function oeuvreEditForm(array &$form): void {
    $this->hide($form, ['menu', 'advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToOeuvres'];
  }

  public static function goToOeuvres(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('partotheque.concerts', [], ['fragment' => 'oeuvres']);
  }

  /**
   * Partition seule : fichier, œuvre, pupitres.
   */
  #[Hook('form_media_partition_edit_form_alter')]
  public function partitionForm(array &$form, FormStateInterface $form_state): void {
    $this->hide($form, ['advanced', 'revision', 'revision_information', 'revision_log_message', 'status']);
    // Le nom est celui du fichier.
    $this->hide($form, ['name']);

    // Mêmes règles que « À valider » : une œuvre existante, ou un nouveau titre.
    $this->hide($form, ['field_oeuvre']);
    $media = $form_state->getFormObject()->getEntity();
    $form['oeuvre'] = [
      '#type' => 'select',
      '#title' => 'Titre',
      '#options' => $this->titres->options(),
      '#default_value' => $media->get('field_oeuvre')->entity?->id() ?? 'nouveau',
      '#description' => 'Change l’œuvre de cette partition seulement. Pour renommer l’œuvre, passez par la page Programmes.',
      '#weight' => 2,
    ];
    $form['nouveau_titre'] = [
      '#type' => 'textfield',
      '#title' => 'Nouveau titre',
      '#maxlength' => 255,
      '#default_value' => $media->get('field_titre_propose')->value,
      '#states' => ['visible' => [':input[name="oeuvre"]' => ['value' => 'nouveau']]],
      '#weight' => 2.1,
    ];
    $form['#validate'][] = [self::class, 'checkTitre'];
    // Entre la lecture du formulaire et l'enregistrement.
    array_splice($form['actions']['submit']['#submit'], 1, 0, [[self::class, 'rattacher']]);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToPartitions'];
  }

  public static function checkTitre(array $form, FormStateInterface $form_state): void {
    if ($form_state->getValue('oeuvre') === 'nouveau' && PupitreGuesser::key((string) $form_state->getValue('nouveau_titre')) === '') {
      $form_state->setErrorByName('nouveau_titre', 'Écrivez le nouveau titre.');
    }
  }

  public static function rattacher(array $form, FormStateInterface $form_state): void {
    $media = $form_state->getFormObject()->getEntity();
    $choix = $form_state->getValue('oeuvre');
    if ($choix == $media->get('field_oeuvre')->target_id) {
      return;
    }
    $oeuvre = $choix === 'nouveau' ? NULL : \Drupal::entityTypeManager()->getStorage('node')->load($choix);
    $oeuvre = \Drupal::service(Titres::class)->rattacher($media, $oeuvre, (string) $form_state->getValue('nouveau_titre'));
    if (!Concerts::visible($oeuvre)) {
      \Drupal::messenger()->addWarning(Concerts::avertissement([$oeuvre->label()]));
    }
  }

  public static function goToPartitions(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.partitions.page', [], ['query' => ['concert' => 'All', 'pupitre' => 'All', 'titre' => $form_state->getFormObject()->getEntity()->get('field_oeuvre')->target_id ?? 'All']]);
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
    $form['account']['name']['#description'] = 'Laissez vide pour utiliser le prénom : « marie ». S’il est déjà pris, ce sera « mariem », puis « mariema », puis « mariemartin ».';
    $form['account']['name']['#required'] = FALSE;
    $form['account']['name']['#element_validate'][] = [self::class, 'fillName'];
    $form['account']['name']['#weight'] = -10;
    $form['account']['mail']['#title'] = 'Adresse email';
    $form['account']['mail']['#description'] = '';
    $form['account']['mail']['#required'] = TRUE;
    $form['account']['mail']['#weight'] = -9;
    $form['account']['status']['#access'] = FALSE;
    $this->roleUnique($form, 'musicien');
    $form['account']['notify']['#title'] = 'Envoyer un email avec un lien pour choisir son mot de passe';
    $form['account']['notify']['#default_value'] = TRUE;
    $this->hide($form, ['language']);
    $form['actions']['submit']['#value'] = 'Créer le compte';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToMusiciens'];
  }

  /**
   * Identifiant automatique, avant les contrôles de Drupal.
   */
  public static function fillName(array $element, FormStateInterface $form_state): void {
    if (trim((string) $form_state->getValue('name')) === '') {
      $name = Comptes::identifiant(
        (string) $form_state->getValue(['field_prenom', 0, 'value']),
        (string) $form_state->getValue(['field_nom', 0, 'value']),
        \Drupal::service(Comptes::class)->identifiants(),
      );
      if ($name === '') {
        $form_state->setError($element, 'Indiquez un prénom ou un identifiant.');
      }
      $form_state->setValueForElement($element, $name);
    }
  }

  public static function goToMusiciens(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.musiciens.page');
  }

  /**
   * Après la connexion : les partitions, pas le compte.
   */
  #[Hook('form_user_login_form_alter')]
  public function loginForm(array &$form): void {
    $form['#submit'][] = [self::class, 'goToListe'];
  }

  public static function goToListe(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.partitions.page');
  }

  /**
   * Pas d'onglets « Voir » ou « Versions » : la page « Modifier » contient tout.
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
    $form['account']['pass']['#description'] = MotDePasse::regles();
    $form['#validate'][] = [self::class, 'checkPassword'];
    $account = $form_state->getFormObject()->getEntity();
    // Un ancien compte à plusieurs rôles garde le plus élevé.
    $this->roleUnique($form, array_values(array_intersect(array_keys(self::ROLES), $account->getRoles()))[0] ?? NULL, $account->hasRole('partage'));
    $this->ordre($form);
    if ($account->id() == $this->currentUser->id()) {
      // L'identifiant n'est affiché qu'une fois : pas en titre de page.
      $form['#title'] = 'Mon compte';
      if (empty($form['account']['name']['#access'])) {
        $form['account']['identifiant'] = [
          '#type' => 'item',
          '#title' => 'Identifiant',
          '#plain_text' => $account->getAccountName(),
          '#weight' => -10,
        ];
      }
      // Choix gardé dans le navigateur (theme.js), pas dans le compte.
      $form['apparence'] = [
        '#type' => 'inline_template',
        '#template' => '<div class="form-item theme-choix" hidden><label for="theme-choix">Thème</label><select id="theme-choix" data-theme-select><option value="auto">Auto (comme l’appareil)</option><option value="light">Clair</option><option value="dark">Sombre</option></select></div>',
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
   * Ordre du compte : identifiant ; cadre email et mot de passe (le mot de
   * passe actuel ne sert qu'à ce cadre) ; statut et rôle ; prénom, nom, pupitre.
   */
  private function ordre(array &$form): void {
    // L'affichage du formulaire repose les poids après les « alter ».
    $form['#after_build'][] = [self::class, 'ordreApres'];
    $account = &$form['account'];
    if (isset($account['name'])) {
      $account['name']['#title'] = 'Identifiant';
      $account['name']['#weight'] = -10;
      $account['name']['#description'] = 'Caractères autorisés : a-z A-Z 0-9 à-ÿ . - \' _ @ + et l’espace.';
    }
    $account['mail']['#title'] = 'Adresse email';
    $poids = ['current_pass' => -5, 'mail' => -4, 'pass' => -3];
    $cadre = [];
    foreach ($poids as $cle => $p) {
      if (isset($account[$cle])) {
        $account[$cle]['#weight'] = $p;
        if ($account[$cle]['#access'] ?? TRUE) {
          $cadre[] = $cle;
        }
      }
    }
    if (isset($account['pass'])) {
      $account['pass']['#after_build'][] = [self::class, 'nouveauMotDePasse'];
    }
    if (isset($account['current_pass'])) {
      $account['current_pass']['#description'] = 'Oublié ? <a href="' . Url::fromRoute('user.pass')->toString() . '">Recevoir un lien par email</a>.';
    }
    if ($cadre) {
      $titre = in_array('pass', $cadre, TRUE) ? 'Email et mot de passe' : 'Email';
      $intro = in_array('current_pass', $cadre, TRUE) ? '<p class="description">Votre mot de passe actuel est demandé pour changer ces champs.</p>' : '';
      // Pas de <fieldset> : le filtre des #prefix ne le laisse pas passer.
      $account[$cadre[0]]['#prefix'] = '<div class="cadre" role="group" aria-labelledby="cadre-titre"><p class="cadre-titre" id="cadre-titre">' . $titre . '</p>' . $intro . ($account[$cadre[0]]['#prefix'] ?? '');
      $dernier = end($cadre);
      $account[$dernier]['#suffix'] = ($account[$dernier]['#suffix'] ?? '') . '</div>';
    }
  }

  /**
   * « Nouveau mot de passe » et message de concordance plus clair.
   */
  public static function nouveauMotDePasse(array $element): array {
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
   * Compte d'abord, puis prénom, nom et pupitre.
   */
  public static function ordreApres(array $form): array {
    $form['account']['#weight'] = -50;
    foreach (['field_prenom' => -40, 'field_nom' => -39, 'field_pupitre' => -38] as $champ => $poids) {
      if (isset($form[$champ])) {
        $form[$champ]['#weight'] = $poids;
      }
    }
    $form['#sorted'] = FALSE;
    return $form;
  }

  /**
   * Refuse un nouveau mot de passe trop faible ; vide = inchangé.
   */
  public static function checkPassword(array $form, FormStateInterface $form_state): void {
    $pass = $form_state->getValue('pass');
    if (!is_string($pass) || $pass === '') {
      return;
    }
    $account = $form_state->getFormObject()->getEntity();
    $erreur = MotDePasse::erreur($pass, [
      (string) ($form_state->getValue(['field_prenom', 0, 'value']) ?? $account->get('field_prenom')->value),
      (string) ($form_state->getValue(['field_nom', 0, 'value']) ?? $account->get('field_nom')->value),
      (string) ($form_state->getValue('name') ?: $account->getAccountName()),
    ]);
    if ($erreur) {
      $form_state->setErrorByName('pass', $erreur);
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
   * Un seul rôle par compte : chacun comprend les droits du précédent.
   *
   * Plus, pour un musicien, le rôle « partage » (créer des liens de partage),
   * que l'archiviste et l'administrateur ont déjà.
   */
  private function roleUnique(array &$form, ?string $default, bool $partage = FALSE): void {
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
    $form['account']['partage'] = [
      '#type' => 'checkbox',
      '#title' => 'Peut créer des liens de partage',
      '#default_value' => $partage,
      '#access' => $form['account']['roles']['#access'],
      '#weight' => ($form['account']['roles']['#weight'] ?? 0) + 0.1,
      '#states' => ['visible' => [':input[name="roles"]' => ['value' => 'musicien']]],
    ];
  }

  /**
   * Drupal attend une liste de rôles.
   */
  public static function roleValue(array $element, FormStateInterface $form_state): void {
    $role = $form_state->getValue('roles');
    if (is_string($role) && $role !== '') {
      $roles = [$role => $role];
      if ($role === 'musicien' && $form_state->getValue('partage')) {
        $roles['partage'] = 'partage';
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
