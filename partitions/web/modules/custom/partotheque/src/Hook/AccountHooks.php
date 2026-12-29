<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Form\AccountsActionForm;
use Drupal\partotheque\Sortable;
use Drupal\user\UserDataInterface;
use Drupal\user\UserInterface;

/**
 * Musicians page: checkboxes and actions on several accounts; date of the
 * last login link sent, shown while the account has never logged in.
 */
final class AccountHooks {

  /**
   * Emails that carry a login link (account created, password reset).
   */
  private const LINK_MAILS = ['user_register_admin_created', 'user_register_no_approval_required', 'user_password_reset'];

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly UserDataInterface $userData,
    private readonly TimeInterface $time,
    private readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  #[Hook('mail_alter')]
  public function mailAlter(array $message): void {
    $account = $message['params']['account'] ?? NULL;
    if (in_array($message['id'], self::LINK_MAILS, TRUE) && $account instanceof UserInterface && $account->id()) {
      $this->userData->set('partotheque', (int) $account->id(), 'link_sent', $this->time->getRequestTime());
      Cache::invalidateTags(['user:' . $account->id(), 'user_list']);
    }
  }

  #[Hook('preprocess_views_view_field')]
  public function preprocessField(array &$variables): void {
    $view = $variables['view'];
    if ($view->id() !== 'musicians' || $variables['field']->field !== array_key_first($view->field) || !$this->manages()) {
      return;
    }
    $account = $variables['row']->_entity;
    $variables['output'] = [
      '#type' => 'inline_template',
      '#template' => '<input type="checkbox" form="accounts" name="ids[]" value="{{ id }}" aria-label="Sélectionner {{ name }}">{{ content }}',
      '#context' => ['id' => $account->id(), 'name' => $account->getDisplayName(), 'content' => $variables['output']],
    ];
  }

  #[Hook('preprocess_views_view')]
  public function preprocessView(array &$variables): void {
    if ($variables['view']->id() !== 'musicians' || !$variables['view']->result || !$this->manages()) {
      return;
    }
    $roles = [];
    foreach ($this->entityTypeManager->getStorage('user_role')->loadMultiple() as $id => $role) {
      if (!in_array($id, ['anonymous', 'authenticated'], TRUE)) {
        $roles[$id] = $role->label();
      }
    }
    $sections = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadTree('section') as $term) {
      $sections[$term->tid] = $term->name;
    }
    // Filters and search in the browser (accounts.js): the whole list is
    // on the page, a few dozen to a few hundred accounts.
    $variables['attachment_before']['filters'] = [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<div class="views-exposed-form list-filters" data-account-filters>
  <div class="form-item"><label for="account-search">Rechercher</label><input type="search" id="account-search" data-filter-search placeholder="Prénom, nom, identifiant, email" size="30"></div>
  <div class="form-item"><label for="account-role">Rôle</label><select id="account-role" data-filter="role"><option value="">Tous</option>{% for id, label in roles %}<option value="{{ id }}">{{ label }}</option>{% endfor %}</select></div>
  <div class="form-item"><label for="account-section">Pupitre</label><select id="account-section" data-filter="section"><option value="">Tous</option>{% for id, label in sections %}<option value="{{ id }}">{{ label }}</option>{% endfor %}<option value="none">Aucun</option></select></div>
  <div class="form-item"><label for="account-login">Connexion</label><select id="account-login" data-filter="login"><option value="">Tous</option><option value="1">Déjà connecté</option><option value="0">Jamais connecté</option></select></div>
  <p class="description" data-filter-count role="status"></p>
</div>
TWIG,
      '#context' => ['roles' => $roles, 'sections' => $sections],
    ];
    $variables['attachment_before']['actions'] = [
      '#type' => 'inline_template',
      '#template' => '<form id="accounts" class="zip" method="get" action="{{ url }}">{% for key, label in actions %}<button type="submit" name="action" value="{{ key }}" class="button {{ key == "delete" ? "button--danger" : "button--secondary" }}" data-accounts-button="{{ label }}">{{ label }}</button>{% endfor %}<span data-accounts-note role="status"></span></form>',
      '#context' => [
        'url' => Url::fromRoute('partotheque.accounts_action')->toString(),
        'actions' => AccountsActionForm::ACTIONS,
      ],
      '#attached' => ['library' => ['partotheque/accounts']],
    ];
  }

  /**
   * Sortable columns; data read by the filters on each row.
   */
  #[Hook('preprocess_views_view_table')]
  public function preprocessTable(array &$variables): void {
    $view = $variables['view'];
    if ($view->id() !== 'musicians' || !$variables['rows']) {
      return;
    }
    $weights = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadTree('section') as $term) {
      $weights[$term->tid] = (int) $term->weight;
    }
    $values = [];
    foreach ($view->result as $i => $row) {
      /** @var \Drupal\user\UserInterface $account */
      $account = $row->_entity;
      $section = (int) $account->get('field_section')->target_id;
      $values[$i] = [
        'field_section' => $weights[$section] ?? 9999,
        'login' => (int) $account->getLastLoginTime(),
      ];
      if (isset($variables['rows'][$i])) {
        Sortable::rowAttributes($variables['rows'][$i], [
          'data-role' => implode(' ', $account->getRoles(TRUE)),
          'data-section' => $section ?: 'none',
          'data-login' => $account->getLastLoginTime() ? '1' : '0',
          'data-search' => mb_strtolower(implode(' ', [
            $account->get('field_first_name')->value, $account->get('field_last_name')->value, $account->getAccountName(), $account->getEmail(),
          ])),
        ]);
      }
    }
    Sortable::table($variables, [
      'field_first_name' => 'text',
      'field_last_name' => 'text',
      'field_section' => 'number',
      'roles_target_id' => 'text',
      'status' => 'text',
      'login' => 'number',
    ], $values);
  }

  private function manages(): bool {
    return $this->currentUser->hasPermission('administer users');
  }

}
