<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\SectionGuesser;
use Drupal\partotheque\Titles;

/**
 * Changes the piece or the sections of several sheets at once.
 */
final class EditSheetsForm extends FormBase {

  use AutowireTrait;
  use SelectionTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Titles $titles,
  ) {}

  public function getFormId(): string {
    return 'partotheque_edit_sheets';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $sheets = $this->selection('update');
    if (!$sheets) {
      return $this->emptySelection();
    }
    $n = count($sheets);
    $form['#title'] = $n > 1 ? "Modifier $n partitions" : 'Modifier 1 partition';
    $form['list'] = [
      '#type' => 'details',
      '#title' => 'Partitions choisies',
      '#open' => $n <= 10,
      'names' => ['#theme' => 'item_list', '#items' => array_map(static fn($media) => $media->label(), array_values($sheets))],
    ];
    $form['piece'] = [
      '#type' => 'select',
      '#title' => 'Titre',
      '#options' => ['' => 'Ne pas changer'] + $this->titles->options(),
      '#default_value' => '',
    ];
    $form['new_title'] = [
      '#type' => 'textfield',
      '#title' => 'Nouveau titre',
      '#maxlength' => 255,
      '#states' => ['visible' => [':input[name="piece"]' => ['value' => 'new']]],
    ];
    $sections = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadTree('section') as $term) {
      $sections[$term->tid] = $term->name;
    }
    $form['sections'] = [
      '#type' => 'checkboxes',
      '#title' => 'Pupitres',
      '#options' => $sections,
      '#description' => 'Remplace les pupitres actuels. Rien de coché : les pupitres ne changent pas.',
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Enregistrer'],
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $choice = $form_state->getValue('piece');
    if ($choice === 'new' && SectionGuesser::key((string) $form_state->getValue('new_title')) === '') {
      $form_state->setErrorByName('new_title', 'Écrivez le nouveau titre.');
    }
    if ($choice === '' && !array_filter($form_state->getValue('sections') ?? [])) {
      $form_state->setErrorByName('piece', 'Choisissez un titre ou un pupitre.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $choice = (string) $form_state->getValue('piece');
    $sections = array_values(array_filter($form_state->getValue('sections')));
    $piece = ctype_digit($choice) ? $this->entityTypeManager->getStorage('node')->load($choice) : NULL;
    $sheets = $this->selection('update');
    foreach ($sheets as $media) {
      if ($choice !== '' && (!$piece || $piece->id() != $media->get('field_piece')->target_id)) {
        $piece = $this->titles->attach($media, $piece, (string) $form_state->getValue('new_title'));
      }
      if ($sections) {
        $media->set('field_sections', $sections);
      }
      $media->save();
    }
    $n = count($sheets);
    $this->messenger()->addStatus($n > 1 ? "$n partitions modifiées." : "$n partition modifiée.");
    if ($piece && !Concerts::visible($piece)) {
      $this->messenger()->addWarning(Concerts::warning([$piece->label()]));
    }
    $form_state->setRedirect('view.sheets.page');
  }

}
