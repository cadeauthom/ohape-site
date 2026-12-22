<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\ohape_partitions\PupitreGuesser;
use Drupal\ohape_partitions\Titres;

/**
 * Envoi de PDF en deux étapes : les fichiers, puis les titres proposés.
 */
final class EnvoiForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    // Ni private ni readonly : le formulaire est sérialisé entre les étapes.
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Titres $titres,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_envoi';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#tree'] = TRUE;
    return $form_state->get('groupes') === NULL
      ? $this->stepFiles($form)
      : $this->stepTitles($form, $form_state);
  }

  private function stepFiles(array $form): array {
    $form['fichiers'] = [
      '#type' => 'managed_file',
      '#title' => 'Fichiers PDF',
      '#multiple' => TRUE,
      '#required' => TRUE,
      '#upload_location' => 'private://partitions',
      '#upload_validators' => ['FileExtension' => ['extensions' => 'pdf']],
      '#description' => 'Jusqu’à ' . ini_get('max_file_uploads') . ' fichiers à la fois. Le titre et l’instrument sont lus dans le nom, par exemple « Marche slave - Clarinette 1.pdf ». Vous pourrez corriger à l’étape suivante.',
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Continuer', '#submit' => ['::readNames']],
    ];
    return $form;
  }

  /**
   * Regroupe les fichiers par titre.
   */
  public function readNames(array &$form, FormStateInterface $form_state): void {
    $id = (string) $this->getRequest()->query->get('oeuvre', '');
    $forced = ctype_digit($id) ? $this->entityTypeManager->getStorage('node')->load($id) : NULL;
    if ($forced && ($forced->bundle() !== 'oeuvre' || !$forced->access('view'))) {
      $forced = NULL;
    }
    $groups = [];
    foreach ($this->entityTypeManager->getStorage('file')->loadMultiple($form_state->getValue('fichiers')) as $file) {
      $read = PupitreGuesser::parse($file->getFilename());
      $oeuvre = $forced ?? $this->titres->find($read['titre']);
      $key = $oeuvre ? 'o' . $oeuvre->id() : 't' . PupitreGuesser::key($read['titre']);
      $groups[$key]['titre'] ??= $oeuvre ? $oeuvre->label() : $read['titre'];
      $groups[$key]['connue'] = (bool) $oeuvre;
      $groups[$key]['noms'][$read['titre']] = $read['titre'];
      $groups[$key]['fichiers'][$file->id()] = $read + ['nom' => $file->getFilename()];
    }
    $form_state->set('groupes', array_values($groups))->setRebuild();
  }

  private function stepTitles(array $form, FormStateInterface $form_state): array {
    $terms = $this->entityTypeManager->getStorage('taxonomy_term');
    $pupitres = [];
    foreach ($terms->loadTree('pupitre', 0, NULL, FALSE) as $term) {
      $pupitres[$term->tid] = $term->name;
    }
    $form['titres'] = [
      '#type' => 'inline_template',
      '#template' => '<datalist id="titres-connus">{% for t in titres %}<option value="{{ t }}"></option>{% endfor %}</datalist>',
      '#context' => ['titres' => array_map(static fn($o) => $o->label(), $this->titres->oeuvres())],
    ];
    foreach ($form_state->get('groupes') as $i => $group) {
      $form['groupes'][$i] = ['#type' => 'fieldset', '#title' => $this->formatPlural(count($group['fichiers']), '1 fichier', '@count fichiers')];
      $form['groupes'][$i]['titre'] = [
        '#type' => 'textfield',
        '#title' => 'Titre de l’œuvre',
        '#default_value' => $group['titre'],
        '#required' => TRUE,
        '#maxlength' => 255,
        '#attributes' => ['list' => 'titres-connus', 'autocomplete' => 'off'],
        '#description' => match (TRUE) {
          $group['connue'] => 'Œuvre déjà enregistrée.',
          $group['titre'] !== '' => 'Titre lu dans le nom des fichiers. Corrigez-le ou choisissez une œuvre existante : ce choix sera retenu pour les prochains envois.',
          default => 'Aucun titre dans le nom des fichiers : indiquez-le.',
        },
      ];
      $form['groupes'][$i]['fichiers'] = ['#type' => 'table', '#header' => ['Fichier', 'Partie', 'Pupitre']];
      foreach ($group['fichiers'] as $fid => $read) {
        $form['groupes'][$i]['fichiers'][$fid] = [
          'nom' => ['#plain_text' => $read['nom']],
          'partie' => [
            '#type' => 'textfield', '#title' => 'Partie', '#title_display' => 'invisible',
            '#default_value' => $read['partie'] ?: PupitreGuesser::label($read['nom']), '#required' => TRUE, '#maxlength' => 255,
          ],
          'pupitre' => [
            '#type' => 'select', '#title' => 'Pupitre', '#title_display' => 'invisible',
            '#options' => ['' => implode(' + ', $read['pupitres'])] + array_diff($pupitres, count($read['pupitres']) === 1 ? $read['pupitres'] : []),
          ],
        ];
      }
    }
    $concerts = [];
    foreach ($terms->loadByProperties(['vid' => 'concert']) as $id => $term) {
      $concerts[$id] = [$term->label(), (string) $term->get('field_date')->value];
    }
    uasort($concerts, static fn($a, $b) => $b[1] <=> $a[1]);
    $form['concert'] = [
      '#type' => 'select',
      '#title' => 'Ajouter ces œuvres à un concert (facultatif)',
      '#options' => ['' => 'Aucun'] + array_map(static fn($c) => $c[1] ? $c[0] . ' (' . implode('/', array_reverse(explode('-', $c[1]))) . ')' : $c[0], $concerts),
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Enregistrer les partitions'],
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    foreach ($form_state->getValue('groupes') ?? [] as $i => $group) {
      if ($group['titre'] !== '' && PupitreGuesser::key($group['titre']) === '') {
        $form_state->setErrorByName("groupes][$i][titre", 'Le titre doit contenir au moins une lettre ou un chiffre.');
      }
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $nodes = $this->entityTypeManager->getStorage('node');
    $files = $this->entityTypeManager->getStorage('file');
    $media = $this->entityTypeManager->getStorage('media');
    $terms = $this->entityTypeManager->getStorage('taxonomy_term');
    $concert = $form_state->getValue('concert');
    $count = 0;
    foreach ($form_state->get('groupes') as $i => $group) {
      $values = $form_state->getValue(['groupes', $i]);
      $title = trim($values['titre']);
      $oeuvre = $this->titres->find($title) ?? $nodes->create(['type' => 'oeuvre', 'title' => $title, 'uid' => $this->currentUser()->id()]);
      if ($concert && !in_array($concert, array_column($oeuvre->get('field_concerts')->getValue(), 'target_id'))) {
        $oeuvre->get('field_concerts')->appendItem($concert);
      }
      $this->titres->remember($oeuvre, $group['noms']);
      $oeuvre->save();
      foreach ($group['fichiers'] as $fid => $read) {
        if (!$file = $files->load($fid)) {
          continue;
        }
        $row = $values['fichiers'][$fid];
        $ids = $row['pupitre'] ? [$row['pupitre']] : $terms->getQuery()->accessCheck(FALSE)
          ->condition('vid', 'pupitre')->condition('name', $read['pupitres'], 'IN')->sort('weight')->execute();
        $media->create([
          'bundle' => 'partition',
          'name' => trim($row['partie']),
          'uid' => $this->currentUser()->id(),
          'field_media_document' => $file,
          'field_oeuvre' => $oeuvre,
          'field_pupitres' => array_values($ids),
        ])->save();
        $count++;
      }
    }
    $this->messenger()->addStatus($this->formatPlural($count, '1 partition ajoutée.', '@count partitions ajoutées.'));
    $form_state->setRedirect('view.partitions.page', [], ['query' => ['concert' => 'All', 'titre' => $oeuvre->id()]]);
  }

}
