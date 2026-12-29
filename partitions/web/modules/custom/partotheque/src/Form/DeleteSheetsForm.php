<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Concerts;

/**
 * Confirms the deletion of the sheets chosen in the list (?ids[]=…).
 */
final class DeleteSheetsForm extends ConfirmFormBase {

  use AutowireTrait;
  use SelectionTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Concerts $concerts,
  ) {}

  public function getFormId(): string {
    return 'partotheque_delete_sheets';
  }

  public function getQuestion(): string {
    $n = count($this->selection('delete'));
    return $n > 1 ? "Supprimer ces $n partitions ?" : 'Supprimer cette partition ?';
  }

  public function getDescription(): string {
    return 'Les fichiers PDF seront effacés. Cette action est définitive.';
  }

  public function getConfirmText(): string {
    return 'Supprimer';
  }

  public function getCancelText(): string {
    return 'Annuler';
  }

  public function getCancelUrl(): Url {
    return Url::fromRoute('view.sheets.page');
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $sheets = $this->selection('delete');
    if (!$sheets) {
      return $this->emptySelection();
    }
    $form = parent::buildForm($form, $form_state);
    $form['list'] = [
      '#theme' => 'item_list',
      '#items' => array_map(static fn($media) => $media->label(), array_values($sheets)),
      '#weight' => -10,
    ];
    $form['pieces'] = [
      '#type' => 'inline_template',
      '#template' => '{% if titles %}<p><strong>{{ titles|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titles|join(", ") }}.</p>{% endif %}',
      '#context' => ['titles' => $this->concerts->emptiedBy(array_keys($sheets))],
      '#weight' => -9,
    ];
    $form['actions']['submit']['#attributes']['class'][] = 'button--danger';
    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $sheets = $this->selection('delete');
    $titles = $this->concerts->emptiedBy(array_keys($sheets));
    $this->entityTypeManager->getStorage('media')->delete($sheets);
    $n = count($sheets);
    $this->messenger()->addStatus(($n > 1 ? "$n partitions supprimées." : "$n partition supprimée.")
      . ($titles ? (count($titles) > 1 ? ' Œuvres supprimées : ' : ' Œuvre supprimée : ') . implode(', ', $titles) . '.' : ''));
    $form_state->setRedirectUrl($this->getCancelUrl());
  }

}
