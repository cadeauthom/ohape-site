<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\Titres;

/**
 * Toutes les œuvres, avec modification de plusieurs à la fois : ajouter à un
 * concert ou en retirer, rendre visible ou cacher.
 */
final class OeuvresForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected Concerts $concerts,
    protected Titres $titres,
  ) {}

  public function getFormId(): string {
    return 'partotheque_oeuvres';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $oeuvres = $this->titres->oeuvres();
    if (!$oeuvres) {
      return $form;
    }
    $form['#attributes']['class'][] = 'oeuvres';
    $form['#attached']['library'][] = 'partotheque/tri';
    $form['titre'] = ['#markup' => '<h2 id="oeuvres">Toutes les œuvres (' . count($oeuvres) . ')</h2>'];

    // Une ligne de boutons, comme la barre de la liste des partitions.
    $bouton = static fn(string $action, string $libelle, string $type = 'secondary') => [
      '#type' => 'submit',
      '#value' => $libelle,
      '#name' => $action,
      '#button_type' => $type,
      '#attributes' => ['data-oeuvres-bouton' => $libelle],
    ];
    $form['barre'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['zip', 'barre--oeuvres']],
      'concert' => [
        '#type' => 'select',
        '#title' => 'Concert',
        '#options' => $this->concerts->options(TRUE),
        '#empty_option' => '– Concert –',
      ],
      'ajouter' => $bouton('ajouter', 'Ajouter au concert'),
      'retirer' => $bouton('retirer', 'Retirer du concert'),
      'visible' => $bouton('visible', 'Rendre visible sans concert'),
      'cacher' => $bouton('cacher', 'Cacher'),
      'note' => ['#markup' => '<span data-oeuvres-note role="status"></span>'],
    ];
    $form['#attached']['library'][] = 'partotheque/oeuvres';

    $options = [];
    foreach ($oeuvres as $id => $oeuvre) {
      $dates = $noms = [];
      foreach ($oeuvre->get('field_concerts')->referencedEntities() as $concert) {
        $dates[$concert->id()] = (string) $concert->get('field_date')->value;
        $noms[$concert->id()] = (string) $concert->label() . (Concerts::actif($concert) ? '' : ' (désactivé)');
      }
      // Du plus récent au plus ancien.
      arsort($dates);
      $etat = match (TRUE) {
        Concerts::visibleSeule($oeuvre) => 'Visible',
        Concerts::auProgramme($oeuvre) => 'Visible (concert)',
        default => 'Cachée',
      };
      $options[$id] = [
        'titre' => ['data' => [
          '#type' => 'link',
          '#title' => (string) $oeuvre->label(),
          '#url' => Url::fromRoute('view.partitions.page', [], ['query' => ['titre' => $id, 'concert' => 'All']]),
        ]],
        'concerts' => implode(', ', array_replace($dates, $noms)) ?: '–',
        'etat' => ['data' => ['#markup' => $etat], 'class' => [$etat === 'Cachée' ? 'cachee' : 'visible']],
        'modifier' => ['data' => [
          '#type' => 'link',
          '#title' => 'Modifier',
          '#url' => $oeuvre->toUrl('edit-form', ['query' => ['destination' => Url::fromRoute('partotheque.concerts')->toString()]]),
          '#attributes' => ['aria-label' => 'Modifier ' . $oeuvre->label()],
        ]],
      ];
    }
    uasort($options, static fn($a, $b) => strnatcasecmp((string) $a['titre']['data']['#title'], (string) $b['titre']['data']['#title']));
    $form['oeuvres'] = [
      '#type' => 'tableselect',
      '#header' => [
        'titre' => ['data' => 'Titre', 'data-tri' => '', 'aria-sort' => 'ascending'],
        'concerts' => ['data' => 'Concerts', 'data-tri' => ''],
        'etat' => ['data' => 'Pour les musiciens', 'data-tri' => ''],
        'modifier' => 'Action',
      ],
      '#options' => $options,
      '#js_select' => TRUE,
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (!array_filter((array) $form_state->getValue('oeuvres'))) {
      $form_state->setErrorByName('oeuvres', 'Cochez au moins une œuvre.');
    }
    $action = self::action($form_state);
    if ($action === '') {
      $form_state->setErrorByName('oeuvres', 'Choisissez quoi faire des œuvres cochées.');
    }
    elseif (in_array($action, ['ajouter', 'retirer'], TRUE) && (string) $form_state->getValue('concert') === '') {
      $form_state->setErrorByName('concert', 'Choisissez le concert.');
    }
  }

  private static function action(FormStateInterface $form_state): string {
    $action = (string) ($form_state->getTriggeringElement()['#name'] ?? '');
    return in_array($action, ['ajouter', 'retirer', 'visible', 'cacher'], TRUE) ? $action : '';
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $action = self::action($form_state);
    $concert = (string) $form_state->getValue('concert');
    $ids = array_keys(array_filter((array) $form_state->getValue('oeuvres')));
    $oeuvres = $this->titres->oeuvres();
    $n = 0;
    foreach ($ids as $id) {
      $oeuvre = $oeuvres[$id] ?? NULL;
      if (!$oeuvre) {
        continue;
      }
      if (in_array($action, ['ajouter', 'retirer'], TRUE)) {
        $this->concerts->programmer($oeuvre, $concert, $action === 'ajouter');
      }
      elseif (Concerts::visibleSeule($oeuvre) !== ($action === 'visible')) {
        $oeuvre->set('field_visible', $action === 'visible')->save();
      }
      $n++;
    }
    $quoi = match ($action) {
      'ajouter' => 'ajoutée(s) au concert',
      'retirer' => 'retirée(s) du concert',
      'visible' => 'rendue(s) visible(s)',
      default => 'cachée(s)',
    };
    $this->messenger()->addStatus("$n œuvre(s) $quoi.");
    if ($action === 'cacher') {
      $encore = array_filter(array_map(static fn($id) => $oeuvres[$id] ?? NULL, $ids), Concerts::auProgramme(...));
      if ($encore) {
        $this->messenger()->addWarning('Toujours visibles car au programme d’un concert activé : '
          . implode(', ', array_map(static fn($oeuvre) => (string) $oeuvre->label(), $encore)) . '. Retirez-les du concert pour les cacher.');
      }
    }
  }

}
