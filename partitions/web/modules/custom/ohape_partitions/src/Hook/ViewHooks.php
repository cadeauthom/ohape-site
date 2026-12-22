<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Link;
use Drupal\media\MediaInterface;
use Drupal\ohape_partitions\PupitreGuesser;
use Drupal\views\Plugin\views\query\QueryPluginBase;
use Drupal\views\ViewExecutable;

/**
 * Valeurs par défaut, tri et liens des listes de partitions.
 */
final class ViewHooks {

  private const VIEWS = ['partitions', 'partitions_gestion'];

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly TimeInterface $time,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  /**
   * Sans choix : prochain concert (musiciens) ou pupitre « Autre » (gestion).
   */
  #[Hook('views_pre_view')]
  public function preView(ViewExecutable $view): void {
    $input = $view->getExposedInput();
    if ($view->id() === 'partitions' && !isset($input['concert'])) {
      $input['concert'] = $this->nextConcert() ?? 'All';
      $view->setExposedInput($input);
    }
    elseif ($view->id() === 'partitions_gestion' && !isset($input['pupitre'])) {
      $terms = $this->entityTypeManager->getStorage('taxonomy_term')
        ->loadByProperties(['vid' => 'pupitre', 'name' => PupitreGuesser::AUTRE]);
      $input['pupitre'] = $terms ? (string) key($terms) : 'All';
      $view->setExposedInput($input);
    }
  }

  /**
   * Trie par œuvre, puis ordre du premier pupitre, puis libellé.
   *
   * Fait ici et non en SQL : une partition à plusieurs pupitres
   * apparaîtrait sinon plusieurs fois.
   */
  #[Hook('views_post_execute')]
  public function postExecute(ViewExecutable $view): void {
    if (!in_array($view->id(), self::VIEWS, TRUE)) {
      return;
    }
    $keys = [];
    foreach ($view->result as $i => $row) {
      $media = $row->_entity;
      $weights = array_map(
        static fn($term) => (int) $term->getWeight(),
        $media->get('field_pupitres')->referencedEntities(),
      );
      $keys[$i] = [
        (string) $media->get('field_oeuvre')->entity?->label(),
        (int) $media->get('field_oeuvre')->target_id,
        $weights ? min($weights) : PHP_INT_MAX,
        (string) $media->label(),
      ];
    }
    uksort($view->result, static fn($a, $b) => strnatcasecmp($keys[$a][0], $keys[$b][0])
      ?: $keys[$a][1] <=> $keys[$b][1]
      ?: $keys[$a][2] <=> $keys[$b][2]
      ?: strnatcasecmp($keys[$a][3], $keys[$b][3]));
    $view->result = array_values($view->result);
    foreach ($view->result as $i => $row) {
      $row->index = $i;
    }
  }

  /**
   * Le libellé ouvre directement le PDF.
   */
  #[Hook('preprocess_views_view_field')]
  public function preprocessField(array &$variables): void {
    if ($variables['view']->id() === 'musiciens' && $variables['field']->field === 'login' && !$variables['row']->_entity->getLastLoginTime()) {
      $variables['output'] = 'Jamais';
      return;
    }
    if (!in_array($variables['view']->id(), self::VIEWS, TRUE) || $variables['field']->field !== 'name') {
      return;
    }
    $media = $variables['row']->_entity;
    if ($media instanceof MediaInterface && $file = $media->get('field_media_document')->entity) {
      $variables['output'] = Link::fromTextAndUrl($media->label(), \Drupal::service('file_url_generator')->generate($file->getFileUri()))->toRenderable();
    }
  }

  /**
   * Concerts du plus récent au plus ancien, avec leur date.
   */
  #[Hook('form_views_exposed_form_alter')]
  public function exposedForm(array &$form, FormStateInterface $form_state): void {
    if (!in_array($form_state->get('view')?->id(), self::VIEWS, TRUE) || !isset($form['concert'])) {
      return;
    }
    $options = ['All' => 'Tous les concerts'];
    foreach (array_reverse($this->concerts(), TRUE) as $id => [$label, $date]) {
      $options[$id] = $date ? $label . ' (' . $this->dateFormatter->format(strtotime($date . ' 12:00'), 'custom', 'd/m/Y') . ')' : $label;
    }
    $form['concert']['#options'] = $options;
    $form['concert']['#weight'] = -3;
    $form['pupitre']['#weight'] = -1;

    $input = $form_state->getUserInput();
    $titles = $this->titles($input['concert'] ?? 'All');
    $chosen = $input['titre'] ?? 'All';
    if ($chosen !== 'All' && !isset($titles[$chosen])) {
      // Lien direct vers une œuvre hors du concert choisi, ou titre inconnu.
      $titles += array_intersect_key($this->titles('All'), [$chosen => 1]);
    }
    if (!isset($titles[$chosen])) {
      $input['titre'] = 'All';
      $form_state->setUserInput($input);
    }
    $form['titre'] = [
      '#type' => 'select',
      '#title' => 'Titre',
      '#options' => ['All' => 'Tous les titres'] + $titles,
      '#default_value' => 'All',
      '#weight' => -2,
    ];
    $form['#attributes']['data-filtre-auto'] = '';
    $form['#attached']['library'][] = 'ohape_partitions/filtres';
    if (isset($form['pupitre']['#options']['All'])) {
      $form['pupitre']['#options']['All'] = 'Tous les pupitres';
    }
  }

  /**
   * Filtre par titre.
   */
  #[Hook('views_query_alter')]
  public function queryAlter(ViewExecutable $view, QueryPluginBase $query): void {
    $id = (string) ($view->getExposedInput()['titre'] ?? 'All');
    if (in_array($view->id(), self::VIEWS, TRUE) && ctype_digit($id) && isset($this->titles('All')[$id])) {
      $query->addWhere(1, 'media__field_oeuvre.field_oeuvre_target_id', $id);
    }
  }

  /**
   * Titres des œuvres, éventuellement d'un seul concert : id => titre.
   */
  private function titles(mixed $concert): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $query = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'oeuvre');
    if (is_scalar($concert) && ctype_digit((string) $concert)) {
      $query->condition('field_concerts', $concert);
    }
    $titles = array_map(static fn($node) => (string) $node->label(), $storage->loadMultiple($query->execute()));
    uasort($titles, 'strnatcasecmp');
    return $titles;
  }

  /**
   * Identifiant du prochain concert, jour même compris.
   */
  private function nextConcert(): ?string {
    $today = $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d');
    foreach ($this->concerts() as $id => [, $date]) {
      if ($date >= $today) {
        return (string) $id;
      }
    }
    return NULL;
  }

  /**
   * Concerts triés par date croissante : id => [nom, date].
   */
  private function concerts(): array {
    $list = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadByProperties(['vid' => 'concert', 'status' => 1]) as $id => $term) {
      $list[$id] = [$term->label(), (string) $term->get('field_date')->value];
    }
    uasort($list, static fn($a, $b) => $a[1] <=> $b[1]);
    return $list;
  }

}
