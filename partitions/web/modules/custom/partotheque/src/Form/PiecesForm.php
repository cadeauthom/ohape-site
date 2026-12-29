<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\Titles;

/**
 * All pieces, with several edited at once: add to a concert or remove from
 * it, make visible or hide.
 */
final class PiecesForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected Concerts $concerts,
    protected Titles $titles,
  ) {}

  public function getFormId(): string {
    return 'partotheque_pieces';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $pieces = $this->titles->pieces();
    if (!$pieces) {
      return $form;
    }
    $form['#attributes']['class'][] = 'pieces';
    $form['#attached']['library'][] = 'partotheque/sort';
    $form['title'] = ['#markup' => '<h2 id="pieces">Toutes les œuvres (' . count($pieces) . ')</h2>'];

    // One row of buttons, like the bar of the sheet list.
    $button = static fn(string $action, string $label, string $type = 'secondary') => [
      '#type' => 'submit',
      '#value' => $label,
      '#name' => $action,
      '#button_type' => $type,
      '#attributes' => ['data-pieces-button' => $label],
    ];
    $form['bar'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['zip', 'action-bar--pieces']],
      'concert' => [
        '#type' => 'select',
        '#title' => 'Concert',
        '#options' => $this->concerts->options(TRUE),
        '#empty_option' => '– Concert –',
      ],
      'add' => $button('add', 'Ajouter au concert'),
      'remove' => $button('remove', 'Retirer du concert'),
      'visible' => $button('visible', 'Rendre visible sans concert'),
      'hide' => $button('hide', 'Cacher'),
      'note' => ['#markup' => '<span data-pieces-note role="status"></span>'],
    ];
    $form['#attached']['library'][] = 'partotheque/pieces';

    $options = [];
    foreach ($pieces as $id => $piece) {
      $dates = $names = [];
      foreach ($piece->get('field_concerts')->referencedEntities() as $concert) {
        $dates[$concert->id()] = (string) $concert->get('field_date')->value;
        $names[$concert->id()] = (string) $concert->label() . (Concerts::isActive($concert) ? '' : ' (désactivé)');
      }
      // Newest to oldest.
      arsort($dates);
      $state = match (TRUE) {
        Concerts::visibleAlone($piece) => 'Visible',
        Concerts::onProgram($piece) => 'Visible (concert)',
        default => 'Cachée',
      };
      $options[$id] = [
        'title' => ['data' => [
          '#type' => 'link',
          '#title' => (string) $piece->label(),
          '#url' => Url::fromRoute('view.sheets.page', [], ['query' => ['title' => $id, 'concert' => 'All']]),
        ]],
        'concerts' => implode(', ', array_replace($dates, $names)) ?: '–',
        'state' => ['data' => ['#markup' => $state], 'class' => [$state === 'Cachée' ? 'is-masked' : 'visible']],
        'edit' => ['data' => [
          '#type' => 'link',
          '#title' => 'Modifier',
          '#url' => $piece->toUrl('edit-form', ['query' => ['destination' => Url::fromRoute('partotheque.programs')->toString()]]),
          '#attributes' => ['aria-label' => 'Modifier ' . $piece->label()],
        ]],
      ];
    }
    uasort($options, static fn($a, $b) => strnatcasecmp((string) $a['title']['data']['#title'], (string) $b['title']['data']['#title']));
    $form['pieces'] = [
      '#type' => 'tableselect',
      '#header' => [
        'title' => ['data' => 'Titre', 'data-sort' => '', 'aria-sort' => 'ascending'],
        'concerts' => ['data' => 'Concerts', 'data-sort' => ''],
        'state' => ['data' => 'Pour les musiciens', 'data-sort' => ''],
        'edit' => 'Action',
      ],
      '#options' => $options,
      '#js_select' => TRUE,
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (!array_filter((array) $form_state->getValue('pieces'))) {
      $form_state->setErrorByName('pieces', 'Cochez au moins une œuvre.');
    }
    $action = self::action($form_state);
    if ($action === '') {
      $form_state->setErrorByName('pieces', 'Choisissez quoi faire des œuvres cochées.');
    }
    elseif (in_array($action, ['add', 'remove'], TRUE) && (string) $form_state->getValue('concert') === '') {
      $form_state->setErrorByName('concert', 'Choisissez le concert.');
    }
  }

  private static function action(FormStateInterface $form_state): string {
    $action = (string) ($form_state->getTriggeringElement()['#name'] ?? '');
    return in_array($action, ['add', 'remove', 'visible', 'hide'], TRUE) ? $action : '';
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $action = self::action($form_state);
    $concert = (string) $form_state->getValue('concert');
    $ids = array_keys(array_filter((array) $form_state->getValue('pieces')));
    $pieces = $this->titles->pieces();
    $n = 0;
    foreach ($ids as $id) {
      $piece = $pieces[$id] ?? NULL;
      if (!$piece) {
        continue;
      }
      if (in_array($action, ['add', 'remove'], TRUE)) {
        $this->concerts->schedule($piece, $concert, $action === 'add');
      }
      elseif (Concerts::visibleAlone($piece) !== ($action === 'visible')) {
        $piece->set('field_visible', $action === 'visible')->save();
      }
      $n++;
    }
    $what = match ($action) {
      'add' => 'ajoutée(s) au concert',
      'remove' => 'retirée(s) du concert',
      'visible' => 'rendue(s) visible(s)',
      default => 'cachée(s)',
    };
    $this->messenger()->addStatus("$n œuvre(s) $what.");
    if ($action === 'hide') {
      $still = array_filter(array_map(static fn($id) => $pieces[$id] ?? NULL, $ids), Concerts::onProgram(...));
      if ($still) {
        $this->messenger()->addWarning('Toujours visibles car au programme d’un concert activé : '
          . implode(', ', array_map(static fn($piece) => (string) $piece->label(), $still)) . '. Retirez-les du concert pour les cacher.');
      }
    }
  }

}
