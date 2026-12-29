<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Form\ComptesActionForm;

/**
 * Page Musiciens : cases à cocher et actions sur plusieurs comptes.
 */
final class ComptesHooks {

  public function __construct(
    private readonly AccountInterface $currentUser,
  ) {}

  #[Hook('preprocess_views_view_field')]
  public function preprocessField(array &$variables): void {
    $view = $variables['view'];
    if ($view->id() !== 'musiciens' || $variables['field']->field !== array_key_first($view->field) || !$this->gere()) {
      return;
    }
    $account = $variables['row']->_entity;
    $variables['output'] = [
      '#type' => 'inline_template',
      '#template' => '<input type="checkbox" form="comptes" name="ids[]" value="{{ id }}" aria-label="Sélectionner {{ nom }}">{{ contenu }}',
      '#context' => ['id' => $account->id(), 'nom' => $account->getDisplayName(), 'contenu' => $variables['output']],
    ];
  }

  #[Hook('preprocess_views_view')]
  public function preprocessView(array &$variables): void {
    if ($variables['view']->id() !== 'musiciens' || !$variables['view']->result || !$this->gere()) {
      return;
    }
    $variables['attachment_before'] = [
      '#type' => 'inline_template',
      '#template' => '<form id="comptes" class="barre barre--comptes" method="get" action="{{ url }}"><label>Pour les comptes cochés <select name="action">{% for cle, libelle in actions %}<option value="{{ cle }}">{{ libelle }}</option>{% endfor %}</select></label><input type="submit" class="button--secondary" value="Appliquer" data-comptes-bouton><span data-comptes-note role="status"></span></form>',
      '#context' => [
        'url' => Url::fromRoute('partotheque.comptes_action')->toString(),
        'actions' => ComptesActionForm::ACTIONS,
      ],
      '#attached' => ['library' => ['partotheque/comptes']],
    ];
  }

  private function gere(): bool {
    return $this->currentUser->hasPermission('administer users');
  }

}
