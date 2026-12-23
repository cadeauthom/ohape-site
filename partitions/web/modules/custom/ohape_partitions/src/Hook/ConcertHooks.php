<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Component\Utility\Html;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\ohape_partitions\Concerts;
use Drupal\ohape_partitions\ConcertsBatch;
use Drupal\ohape_partitions\Titres;

/**
 * Formulaires d'un concert : programme, activation, suppression.
 */
final class ConcertHooks {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Concerts $concerts,
    private readonly Titres $titres,
    private readonly AccountInterface $currentUser,
  ) {}

  /**
   * Concert : nom, date, activé, programme.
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
    $chosen = $id ? array_keys($this->concerts->programme($id)) : [];
    $titles = array_map(static fn($oeuvre) => Html::escape((string) $oeuvre->label()), $this->titres->oeuvres());
    uasort($titles, 'strnatcasecmp');
    $form['field_date']['widget'][0]['value']['#description'] = 'Laissez vide pour un programme permanent, comme les cérémonies.';
    $form['programme'] = [
      '#type' => 'checkboxes',
      '#title' => 'Programme',
      // Les œuvres déjà choisies d'abord.
      '#options' => array_intersect_key($titles, array_flip($chosen)) + $titles,
      '#default_value' => $chosen,
      '#description' => $titles ? 'Cochez les œuvres jouées. Une œuvre peut être au programme de plusieurs concerts.' : 'Aucune œuvre pour le moment : elles apparaissent ici après validation des partitions.',
      '#attributes' => ['class' => ['programme']],
      '#attached' => ['library' => ['ohape_partitions/programme']],
      '#weight' => 10,
    ];
    $form['actions']['submit']['#submit'][] = [self::class, 'saveProgramme'];
  }

  public static function saveProgramme(array $form, FormStateInterface $form_state): void {
    $concerts = \Drupal::service(Concerts::class);
    $id = $form_state->getFormObject()->getEntity()->id();
    $values = $form_state->getValue('programme') ?: [];
    foreach (\Drupal::entityTypeManager()->getStorage('node')->loadMultiple(array_keys($values)) as $nid => $oeuvre) {
      $concerts->programmer($oeuvre, $id, (bool) $values[$nid]);
    }
    $form_state->setRedirect('ohape_partitions.concerts');
  }

  /**
   * Suppression : le concert seul, ou avec son programme et les PDF.
   */
  #[Hook('form_taxonomy_term_concert_delete_form_alter')]
  public function deleteForm(array &$form, FormStateInterface $form_state): void {
    $concert = $form_state->getFormObject()->getEntity();
    $delete = $keep = [];
    $count = 0;
    foreach ($this->concerts->programme($concert->id()) as $oeuvre) {
      $others = array_filter($oeuvre->get('field_concerts')->referencedEntities(), static fn($c) => $c->id() !== $concert->id());
      if ($others) {
        $keep[] = $oeuvre->label() . ' (aussi au programme de : ' . implode(', ', array_map(static fn($c) => $c->label(), $others)) . ')';
        continue;
      }
      $n = count($this->concerts->partitions($oeuvre->id()));
      $count += $n;
      $delete[] = $oeuvre->label() . ' (' . ($n > 1 ? "$n partitions" : "$n partition") . ')';
    }
    $form['#title'] = 'Supprimer le concert « ' . $concert->label() . ' » ?';
    $form['description'] = ['#markup' => '<p>Cette action est définitive. Pour seulement cacher le concert aux musiciens, désactivez-le.</p>'];
    if ($delete && $this->currentUser->hasPermission('delete any oeuvre content') && $this->currentUser->hasPermission('delete any partition media')) {
      $form['programme'] = [
        '#type' => 'radios',
        '#title' => 'Que faire du programme ?',
        '#options' => [
          'garder' => 'Garder les œuvres et leurs partitions',
          'supprimer' => 'Supprimer aussi le programme : ' . (count($delete) > 1 ? count($delete) . ' œuvres' : '1 œuvre') . ' et ' . ($count > 1 ? "$count partitions (PDF)" : "$count partition (PDF)"),
        ],
        '#default_value' => 'garder',
      ];
      $form['programme']['garder']['#description'] = 'Les musiciens ne les verront plus, sauf au programme d’un autre concert activé.';
      $form['liste'] = [
        '#type' => 'inline_template',
        '#template' => '<details open><summary>Seront supprimées si vous supprimez le programme</summary><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul></details>',
        '#context' => ['oeuvres' => $delete],
      ];
    }
    if ($keep) {
      $form['gardees'] = [
        '#type' => 'inline_template',
        '#template' => '<p>Toujours gardées, car jouées à un autre concert :</p><ul>{% for t in oeuvres %}<li>{{ t }}</li>{% endfor %}</ul>',
        '#context' => ['oeuvres' => $keep],
      ];
    }
    $form['actions']['#weight'] = 100;
    $form['actions']['submit']['#submit'] = [[self::class, 'delete']];
    if (isset($form['actions']['cancel']['#url'])) {
      $form['actions']['cancel']['#url'] = Url::fromRoute('ohape_partitions.concerts');
    }
  }

  public static function delete(array $form, FormStateInterface $form_state): void {
    $concert = $form_state->getFormObject()->getEntity();
    batch_set(ConcertsBatch::suppression((int) $concert->id(), $form_state->getValue('programme') === 'supprimer'));
    $form_state->setRedirect('ohape_partitions.concerts');
  }

}
