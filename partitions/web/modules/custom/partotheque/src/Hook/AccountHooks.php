<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Form\AccountsActionForm;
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
    $variables['attachment_before'] = [
      '#type' => 'inline_template',
      '#template' => '<form id="accounts" class="zip" method="get" action="{{ url }}">{% for key, label in actions %}<button type="submit" name="action" value="{{ key }}" class="button {{ key == "delete" ? "button--danger" : "button--secondary" }}" data-accounts-button="{{ label }}">{{ label }}</button>{% endfor %}<span data-accounts-note role="status"></span></form>',
      '#context' => [
        'url' => Url::fromRoute('partotheque.accounts_action')->toString(),
        'actions' => AccountsActionForm::ACTIONS,
      ],
      '#attached' => ['library' => ['partotheque/accounts']],
    ];
  }

  private function manages(): bool {
    return $this->currentUser->hasPermission('administer users');
  }

}
