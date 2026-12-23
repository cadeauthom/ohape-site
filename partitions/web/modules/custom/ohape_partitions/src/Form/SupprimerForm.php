<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\ohape_partitions\Concerts;
use Drupal\ohape_partitions\Controller\ZipController;

/**
 * Confirme la suppression des partitions choisies dans la liste (?ids[]=…).
 */
final class SupprimerForm extends ConfirmFormBase {

  use AutowireTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Concerts $concerts,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_supprimer';
  }

  public function getQuestion(): string {
    $n = count($this->partitions());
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
    return Url::fromRoute('view.partitions.page');
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $partitions = $this->partitions();
    if (!$partitions) {
      return ['vide' => ['#markup' => '<p>Aucune partition à supprimer : cochez-en dans la liste (' . ZipController::MAX . ' au maximum).</p>']];
    }
    $form = parent::buildForm($form, $form_state);
    $form['liste'] = [
      '#theme' => 'item_list',
      '#items' => array_map(static fn($media) => $media->label(), array_values($partitions)),
      '#weight' => -10,
    ];
    $form['oeuvres'] = [
      '#type' => 'inline_template',
      '#template' => '{% if titres %}<p><strong>{{ titres|length > 1 ? "Ces œuvres n’auront plus de partition et seront supprimées aussi" : "Cette œuvre n’aura plus de partition et sera supprimée aussi" }} :</strong> {{ titres|join(", ") }}.</p>{% endif %}',
      '#context' => ['titres' => $this->concerts->videsSans(array_keys($partitions))],
      '#weight' => -9,
    ];
    $form['actions']['submit']['#attributes']['class'][] = 'button--danger';
    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $partitions = $this->partitions();
    $titres = $this->concerts->videsSans(array_keys($partitions));
    $this->entityTypeManager->getStorage('media')->delete($partitions);
    $n = count($partitions);
    $this->messenger()->addStatus(($n > 1 ? "$n partitions supprimées." : "$n partition supprimée.")
      . ($titres ? (count($titres) > 1 ? ' Œuvres supprimées : ' : ' Œuvre supprimée : ') . implode(', ', $titres) . '.' : ''));
    $form_state->setRedirectUrl($this->getCancelUrl());
  }

  /**
   * @return \Drupal\media\MediaInterface[]
   */
  private function partitions(): array {
    $ids = $this->getRequest()->query->all()['ids'] ?? [];
    $ids = is_array($ids) ? array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id))) : [];
    if (!$ids || count($ids) > ZipController::MAX) {
      return [];
    }
    return array_filter(
      $this->entityTypeManager->getStorage('media')->loadMultiple($ids),
      static fn($media) => $media->bundle() === 'partition' && $media->access('delete'),
    );
  }

}
