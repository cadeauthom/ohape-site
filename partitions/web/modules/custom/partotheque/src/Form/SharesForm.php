<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\Core\Url;
use Drupal\partotheque\Shares;

/**
 * Share links: list, link copy, deletion.
 */
final class SharesForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected readonly Shares $shares,
    protected readonly DateFormatterInterface $dateFormatter,
    protected readonly TimeInterface $time,
    protected readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  public function getFormId(): string {
    return 'partotheque_shares';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'shares';
    $form['#cache']['max-age'] = 0;
    $form['help'] = [
      '#markup' => '<p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a href="' . Url::fromRoute('view.sheets.page')->toString() . '">Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour, ' . Shares::DAYS_MAX . ' jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>',
    ];
    $links = $this->shares->all();
    if (!$links) {
      $form['empty'] = ['#markup' => '<p>Aucun lien de partage.</p>'];
      return $form;
    }

    $options = [];
    $total = 0;
    foreach ($links as $id => $link) {
      $open = $this->shares->isOpen($link);
      $url = Url::fromRoute('partotheque.share', ['token' => $link->token], ['absolute' => TRUE])->toString();
      $total += (int) $link->size;
      $options[$id] = [
        '#attributes' => ['id' => 'link-' . substr($link->token, 0, 8), 'class' => [$open ? 'open' : 'closed']],
        // data-sort-value: what sort.js compares, when the text is not enough.
        'label' => ['data' => $this->content($link), 'data-sort-value' => (string) $link->label],
        'size' => ['data' => ByteSizeMarkup::create((int) $link->size), 'data-sort-value' => (int) $link->size],
        'created' => ['data' => $this->dateFormatter->format((int) $link->created, 'custom', 'd/m/Y'), 'data-sort-value' => (int) $link->created],
        'expires' => ['data' => $this->dateFormatter->format(Shares::lastDay($link), 'custom', 'd/m/Y'), 'data-sort-value' => Shares::lastDay($link)],
        'downloads' => ['data' => $link->downloads . ' / ' . $link->max, 'data-sort-value' => (int) $link->downloads],
        'link' => ['data' => $open ? [
          '#type' => 'inline_template',
          '#template' => '<span class="copy"><input type="text" readonly value="{{ url }}" aria-label="Lien pour {{ name }}" data-copy><button type="button" class="button button--small" data-copy-button>Copier</button></span>',
          '#context' => ['url' => $url, 'name' => $link->label ?: 'ce partage'],
        ] : ['#markup' => $link->downloads >= $link->max ? 'Épuisé' : 'Expiré']],
      ];
    }
    // An action bar stuck at the top, as on the Musicians and Sheets pages:
    // the buttons are enabled only when links are checked.
    $button = static fn(string $name, string $label, string $type = 'secondary') => [
      '#type' => 'submit',
      '#value' => $label,
      '#name' => $name,
      '#button_type' => $type,
      '#attributes' => ['data-shares-button' => $label],
    ];
    $number = static fn(string $title, int $default, int $max) => [
      '#type' => 'number',
      '#title' => $title,
      '#default_value' => $default,
      '#min' => 1,
      '#max' => $max,
      '#size' => 4,
    ];
    $form['action_bar'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['action-bar', 'action-bar--shares']],
      'days' => $number('Jours', Shares::DAYS_DEFAULT, Shares::DAYS_MAX),
      'extend' => ['#submit' => ['::extend']] + $button('extend', 'Prolonger'),
      'more' => $number('Téléchargements', Shares::DOWNLOADS_DEFAULT, Shares::DOWNLOADS_MAX),
      'allow' => ['#submit' => ['::allow']] + $button('allow', 'Autoriser'),
      'delete' => $button('delete', 'Supprimer', 'danger'),
      'note' => ['#markup' => '<span data-shares-note role="status"></span>'],
    ];
    $form['links'] = [
      '#type' => 'tableselect',
      // Header classes: column widths (CSS, fixed-layout table).
      '#header' => [
        'label' => ['data' => 'Pour qui, partitions', 'class' => ['col-who'], 'data-sort' => 'text'],
        'size' => ['data' => 'Taille', 'class' => ['col-size'], 'data-sort' => 'number'],
        'created' => ['data' => 'Créé le', 'class' => ['col-created'], 'data-sort' => 'number'],
        'expires' => ['data' => 'Valable jusqu’au', 'class' => ['col-expires'], 'data-sort' => 'number'],
        'downloads' => ['data' => 'Téléchargements', 'class' => ['col-downloads'], 'data-sort' => 'number'],
        'link' => ['data' => 'Lien', 'class' => ['col-link']],
      ],
      '#options' => $options,
      '#js_select' => TRUE,
      '#prefix' => '<div class="table-scroll">',
      '#suffix' => '</div>',
    ];
    $form['space'] = [
      '#markup' => '<p class="description">Place occupée par les zips : ' . ByteSizeMarkup::create($total) . ' sur ' . Shares::gigabytes(Shares::maxSpace()) . '.</p>',
    ];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['cleanup'] = [
      '#type' => 'submit',
      '#value' => 'Supprimer les liens expirés ou épuisés',
      '#name' => 'cleanup',
      '#limit_validation_errors' => [],
      '#submit' => ['::cleanup'],
    ];
    $form['#attached']['library'][] = 'partotheque/shares';
    $form['#attached']['library'][] = 'partotheque/sort';
    return $form;
  }

  /**
   * For whom, then the names of the link's PDFs, without links to them.
   */
  private function content(object $link): array {
    $ids = array_filter(explode(',', (string) $link->sheets));
    $names = [];
    foreach ($this->entityTypeManager->getStorage('media')->loadMultiple($ids) as $media) {
      $names[] = (string) $media->label();
    }
    natcasesort($names);
    return [
      '#type' => 'inline_template',
      '#template' => '<strong>{{ label }}</strong><details><summary>{{ n }} partition(s)</summary><ul>{% for name in names %}<li>{{ name }}</li>{% endfor %}</ul></details>',
      '#context' => ['label' => $link->label !== '' ? $link->label : '–', 'n' => $link->count, 'names' => $names],
    ];
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $button = $form_state->getTriggeringElement()['#name'] ?? '';
    if (in_array($button, ['delete', 'extend', 'allow'], TRUE) && !array_filter((array) $form_state->getValue('links'))) {
      $form_state->setErrorByName('links', 'Cochez au moins un lien.');
    }
    $days = (int) $form_state->getValue('days');
    if ($button === 'extend' && ($days < 1 || $days > Shares::DAYS_MAX)) {
      $form_state->setErrorByName('days', 'Entre 1 et ' . Shares::DAYS_MAX . ' jours.');
    }
    $more = (int) $form_state->getValue('more');
    if ($button === 'allow' && ($more < 1 || $more > Shares::DOWNLOADS_MAX)) {
      $form_state->setErrorByName('more', 'Entre 1 et ' . Shares::DOWNLOADS_MAX . ' téléchargements.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $n = $this->shares->delete(array_keys(array_filter((array) $form_state->getValue('links'))));
    $this->messenger()->addStatus("$n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.");
  }

  public function extend(array &$form, FormStateInterface $form_state): void {
    $days = (int) $form_state->getValue('days');
    $n = $this->shares->extend(array_keys(array_filter((array) $form_state->getValue('links'))), $days);
    $end = $this->dateFormatter->format(Shares::lastDay($this->shares->expiry($days)), 'custom', 'd/m/Y');
    $this->messenger()->addStatus("$n lien(s) valable(s) jusqu’au $end inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.");
  }

  public function allow(array &$form, FormStateInterface $form_state): void {
    $more = (int) $form_state->getValue('more');
    $n = $this->shares->allow(array_keys(array_filter((array) $form_state->getValue('links'))), $more);
    $this->messenger()->addStatus("$n lien(s) : encore $more téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.");
  }

  public function cleanup(array &$form, FormStateInterface $form_state): void {
    $n = $this->shares->cleanup();
    $this->messenger()->addStatus("$n lien(s) expiré(s) ou épuisé(s) supprimé(s).");
  }

}
