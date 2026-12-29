<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Component\Utility\Html;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\ConcertsBatch;
use Drupal\partotheque\Titles;

/**
 * Concert forms: program, activation, deletion.
 */
final class ConcertHooks {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Concerts $concerts,
    private readonly Titles $titles,
    private readonly AccountInterface $currentUser,
  ) {}

  /**
   * Concert: name, date, active, program.
   */
  #[Hook('form_taxonomy_term_concert_form_alter')]
  public function concertForm(array &$form, FormStateInterface $form_state): void {
    foreach (['relations', 'advanced', 'revision', 'revision_information', 'revision_log_message', 'status', 'path'] as $key) {
      if (isset($form[$key])) {
        $form[$key]['#access'] = FALSE;
      }
    }
    if (isset($form['actions']['overview'])) {
      $form['actions']['overview']['#access'] = FALSE;
    }

    $id = $form_state->getFormObject()->getEntity()->id();
    $form['#title'] = $id ? 'Modifier le concert' : 'Ajouter un concert';
    $chosen = $id ? array_keys($this->concerts->program($id)) : [];
    $titles = array_map(static fn($piece) => Html::escape((string) $piece->label()), $this->titles->pieces());
    uasort($titles, 'strnatcasecmp');
    $form['field_date']['widget'][0]['value']['#description'] = 'Laissez vide pour un programme permanent, comme les cérémonies.';
    $form['program'] = [
      '#type' => 'checkboxes',
      '#title' => 'Programme',
      // Pieces already chosen first.
      '#options' => array_intersect_key($titles, array_flip($chosen)) + $titles,
      '#default_value' => $chosen,
      '#description' => $titles ? 'Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.' : 'Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.',
      '#attributes' => ['class' => ['program']],
      '#attached' => ['library' => ['partotheque/program']],
      '#weight' => 10,
    ];
    $form['actions']['submit']['#submit'][] = [self::class, 'saveProgram'];
  }

  public static function saveProgram(array $form, FormStateInterface $form_state): void {
    $concerts = \Drupal::service(Concerts::class);
    $id = $form_state->getFormObject()->getEntity()->id();
    $values = $form_state->getValue('program') ?: [];
    foreach (\Drupal::entityTypeManager()->getStorage('node')->loadMultiple(array_keys($values)) as $nid => $piece) {
      $concerts->schedule($piece, $id, (bool) $values[$nid]);
    }
    $form_state->setRedirect('partotheque.programs');
  }

  /**
   * Deletion: the concert alone, or with its program and the PDFs.
   */
  #[Hook('form_taxonomy_term_concert_delete_form_alter')]
  public function deleteForm(array &$form, FormStateInterface $form_state): void {
    $concert = $form_state->getFormObject()->getEntity();
    $delete = $keep = [];
    $count = 0;
    foreach ($this->concerts->program($concert->id()) as $piece) {
      $others = array_filter($piece->get('field_concerts')->referencedEntities(), static fn($c) => $c->id() !== $concert->id());
      if ($others) {
        $keep[] = $piece->label() . ' (aussi au programme de : ' . implode(', ', array_map(static fn($c) => $c->label(), $others)) . ')';
        continue;
      }
      $n = count($this->concerts->sheets($piece->id()));
      $count += $n;
      $delete[] = $piece->label() . ' (' . ($n > 1 ? "$n partitions" : "$n partition") . ')';
    }
    $form['#title'] = 'Supprimer le concert « ' . $concert->label() . ' » ?';
    $form['description'] = ['#markup' => '<p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>'];
    if ($delete && $this->currentUser->hasPermission('delete any piece content') && $this->currentUser->hasPermission('delete any sheet media')) {
      $form['program'] = [
        '#type' => 'radios',
        '#title' => 'Que faire du programme ?',
        '#options' => [
          'keep' => 'Garder les œuvres et leurs partitions',
          'delete' => 'Supprimer aussi le programme : ' . (count($delete) > 1 ? count($delete) . ' œuvres' : '1 œuvre') . ' et ' . ($count > 1 ? "$count partitions (PDF)" : "$count partition (PDF)"),
        ],
        '#default_value' => 'keep',
      ];
      $form['program']['keep']['#description'] = 'Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.';
      $form['list'] = [
        '#type' => 'inline_template',
        '#template' => '<details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in pieces %}<li>{{ t }}</li>{% endfor %}</ul></details>',
        '#context' => ['pieces' => $delete],
      ];
    }
    if ($keep) {
      $form['kept'] = [
        '#type' => 'inline_template',
        '#template' => '<p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in pieces %}<li>{{ t }}</li>{% endfor %}</ul>',
        '#context' => ['pieces' => $keep],
      ];
    }
    $form['actions']['#weight'] = 100;
    $form['actions']['submit']['#submit'] = [[self::class, 'delete']];
    if (isset($form['actions']['cancel']['#url'])) {
      $form['actions']['cancel']['#url'] = Url::fromRoute('partotheque.programs');
    }
  }

  public static function delete(array $form, FormStateInterface $form_state): void {
    $concert = $form_state->getFormObject()->getEntity();
    batch_set(ConcertsBatch::batchDelete((int) $concert->id(), $form_state->getValue('program') === 'delete'));
    $form_state->setRedirect('partotheque.programs');
  }

}
