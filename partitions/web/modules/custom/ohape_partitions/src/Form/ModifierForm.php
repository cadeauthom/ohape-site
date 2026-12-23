<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\ohape_partitions\Concerts;
use Drupal\ohape_partitions\PupitreGuesser;
use Drupal\ohape_partitions\Titres;

/**
 * Change l'œuvre ou les pupitres de plusieurs partitions à la fois.
 */
final class ModifierForm extends FormBase {

  use AutowireTrait;
  use SelectionTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Titres $titres,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_modifier';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $partitions = $this->selection('update');
    if (!$partitions) {
      return $this->selectionVide();
    }
    $n = count($partitions);
    $form['#title'] = $n > 1 ? "Modifier $n partitions" : 'Modifier 1 partition';
    $form['liste'] = [
      '#type' => 'details',
      '#title' => 'Partitions choisies',
      '#open' => $n <= 10,
      'noms' => ['#theme' => 'item_list', '#items' => array_map(static fn($media) => $media->label(), array_values($partitions))],
    ];
    $form['oeuvre'] = [
      '#type' => 'select',
      '#title' => 'Titre',
      '#options' => ['' => 'Ne pas changer'] + $this->titres->options(),
      '#default_value' => '',
    ];
    $form['nouveau_titre'] = [
      '#type' => 'textfield',
      '#title' => 'Nouveau titre',
      '#maxlength' => 255,
      '#states' => ['visible' => [':input[name="oeuvre"]' => ['value' => 'nouveau']]],
    ];
    $pupitres = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadTree('pupitre') as $term) {
      $pupitres[$term->tid] = $term->name;
    }
    $form['pupitres'] = [
      '#type' => 'checkboxes',
      '#title' => 'Pupitres',
      '#options' => $pupitres,
      '#description' => 'Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.',
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Enregistrer'],
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $choix = $form_state->getValue('oeuvre');
    if ($choix === 'nouveau' && PupitreGuesser::key((string) $form_state->getValue('nouveau_titre')) === '') {
      $form_state->setErrorByName('nouveau_titre', 'Écrivez le nouveau titre.');
    }
    if ($choix === '' && !array_filter($form_state->getValue('pupitres') ?? [])) {
      $form_state->setErrorByName('oeuvre', 'Choisissez un titre ou un pupitre.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $choix = (string) $form_state->getValue('oeuvre');
    $pupitres = array_values(array_filter($form_state->getValue('pupitres')));
    $oeuvre = ctype_digit($choix) ? $this->entityTypeManager->getStorage('node')->load($choix) : NULL;
    $partitions = $this->selection('update');
    foreach ($partitions as $media) {
      if ($choix !== '' && (!$oeuvre || $oeuvre->id() != $media->get('field_oeuvre')->target_id)) {
        $oeuvre = $this->titres->rattacher($media, $oeuvre, (string) $form_state->getValue('nouveau_titre'));
      }
      if ($pupitres) {
        $media->set('field_pupitres', $pupitres);
      }
      $media->save();
    }
    $n = count($partitions);
    $this->messenger()->addStatus($n > 1 ? "$n partitions modifiées." : "$n partition modifiée.");
    if ($oeuvre && !Concerts::visible($oeuvre)) {
      $this->messenger()->addWarning(Concerts::avertissement([$oeuvre->label()]));
    }
    $form_state->setRedirect('view.partitions.page');
  }

}
