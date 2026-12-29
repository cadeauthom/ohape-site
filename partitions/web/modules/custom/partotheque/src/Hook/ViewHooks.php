<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Access\CsrfTokenGenerator;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Link;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Template\Attribute;
use Drupal\Core\Url;
use Drupal\media\MediaInterface;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\Sortable;
use Drupal\partotheque\Controller\ZipController;
use Drupal\partotheque\ViewMode;
use Drupal\user\UserDataInterface;
use Drupal\views\Plugin\views\query\QueryPluginBase;
use Drupal\views\ViewExecutable;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Defaults, sorting and links of the sheet lists.
 */
final class ViewHooks {

  private const VIEWS = ['sheets'];

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Concerts $concerts,
    private readonly AccountInterface $currentUser,
    #[Autowire(service: 'csrf_token')]
    private readonly CsrfTokenGenerator $csrfToken,
    private readonly ViewMode $viewMode,
    private readonly UserDataInterface $userData,
  ) {}

  /**
   * Download count, available as a list column.
   */
  #[Hook('views_data')]
  public function viewsData(): array {
    return [
      'partotheque_downloads' => [
        'table' => [
          'group' => 'Partition',
          'join' => ['media_field_data' => ['left_field' => 'mid', 'field' => 'mid']],
        ],
        'count' => [
          'title' => 'Téléchargements',
          'help' => 'Nombre de fois où le PDF a été téléchargé.',
          'field' => ['id' => 'numeric'],
        ],
      ],
    ];
  }

  /**
   * Without a choice: next concert, and the person's section.
   *
   * If this section has nothing to play here, all sections rather than an empty list.
   */
  #[Hook('views_pre_view')]
  public function preView(ViewExecutable $view): void {
    $input = $view->getExposedInput();
    if ($view->id() !== 'sheets') {
      return;
    }
    // The list depends on the date and the person.
    $view->element['#cache']['max-age'] = 0;
    $input += ['concert' => $this->concerts->next() ?? 'All'];
    if (!isset($input['section'])) {
      $section = $this->section();
      $input['section'] = $section && $this->concerts->playedBy($section, $input['concert'], $input['title'] ?? 'All') ? $section : 'All';
    }
    $view->setExposedInput($input);
    // Column useful to those who manage sheets, not to musicians.
    if (!$this->manages()) {
      $view->removeHandler($view->current_display, 'field', 'downloads');
      // Archivist in musician view: no "Modifier" link.
      $view->removeHandler($view->current_display, 'field', 'edit_media');
    }
    // Already shown in the filter: no need to repeat it on every row.
    $title = $input['title'] ?? 'All';
    if (is_scalar($title) && isset($this->titles('All')[$title])) {
      $view->removeHandler($view->current_display, 'field', 'title');
    }
    if (is_scalar($input['section']) && ctype_digit((string) $input['section'])) {
      $view->removeHandler($view->current_display, 'field', 'field_sections');
    }
  }

  /**
   * Sorts by piece, then order of the first section, then file name.
   *
   * Done here and not in SQL: a sheet with several sections would otherwise
   * appear several times.
   */
  #[Hook('views_post_execute')]
  public function postExecute(ViewExecutable $view): void {
    if (!in_array($view->id(), self::VIEWS, TRUE)) {
      return;
    }
    // Disabled concerts: only those who manage sheets see them.
    $view->result = array_values(array_filter($view->result, static fn($row) => $row->_entity->access('view')));
    $keys = [];
    foreach ($view->result as $i => $row) {
      $media = $row->_entity;
      $weights = array_map(
        static fn($term) => (int) $term->getWeight(),
        $media->get('field_sections')->referencedEntities(),
      );
      $keys[$i] = [
        (string) $media->get('field_piece')->entity?->label(),
        (int) $media->get('field_piece')->target_id,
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
   * Checkbox in the first column; the file name opens the PDF.
   */
  #[Hook('preprocess_views_view_field')]
  public function preprocessField(array &$variables): void {
    if ($variables['view']->id() === 'musicians' && $variables['field']->field === 'login' && !$variables['row']->_entity->getLastLoginTime()) {
      // Date recorded by AccountHooks::mailAlter().
      $sent = $this->userData->get('partotheque', (int) $variables['row']->_entity->id(), 'link_sent');
      $variables['output'] = is_numeric($sent) ? 'Jamais (lien envoyé le ' . date('d/m/Y', (int) $sent) . ')' : 'Jamais';
      return;
    }
    $field = $variables['field']->field;
    if ($variables['view']->id() === 'sheets' && $field === 'edit_media' && $this->manages() && $variables['row']->_entity->access('delete')) {
      $variables['output'] = [
        '#type' => 'inline_template',
        '#template' => '{{ edit }} <a class="delete-link" href="{{ url }}" aria-label="Supprimer {{ name }}">Supprimer</a>',
        '#context' => [
          'edit' => $variables['output'],
          'name' => $variables['row']->_entity->label(),
          'url' => Url::fromRoute('partotheque.delete_sheets', [], ['query' => ['ids' => [$variables['row']->_entity->id()], 'destination' => $this->back()]])->toString(),
        ],
      ];
      return;
    }
    if (!in_array($variables['view']->id(), self::VIEWS, TRUE) || !in_array($field, ['title', 'field_sections', 'name'], TRUE)) {
      return;
    }
    $media = $variables['row']->_entity;
    if (!$media instanceof MediaInterface || !$file = $media->get('field_media_document')->entity) {
      return;
    }
    if ($field === 'name') {
      $variables['output'] = Link::fromTextAndUrl($file->getFilename(), \Drupal::service('file_url_generator')->generate($file->getFileUri()))->toRenderable();
    }
    if ($field !== array_key_first($variables['view']->field)) {
      return;
    }
    $variables['output'] = [
      '#type' => 'inline_template',
      '#template' => '<input type="checkbox" form="zip" name="ids[]" value="{{ id }}" aria-label="Sélectionner {{ name }}">{{ content }}',
      '#context' => ['id' => $media->id(), 'name' => $file->getFilename(), 'content' => $variables['output']],
    ];
  }

  /**
   * Section reminder and grouped download button, between the filters and the list.
   *
   * By POST: the chosen list does not appear in the server logs.
   */
  #[Hook('preprocess_views_view')]
  public function preprocessView(array &$variables): void {
    $view = $variables['view'];
    $variables['attributes']['class'][] = 'view-' . $view->id();
    if (!in_array($view->id(), self::VIEWS, TRUE)) {
      return;
    }
    $ids = array_map(static fn($row) => $row->_entity->id(), $view->result);
    // Empty list: pieces without sheets are still named.
    if (!$view->result && $nothing = $this->nothing($view)) {
      $variables['empty'] = [
        '#type' => 'inline_template',
        '#template' => '<table class="nothing"><tbody>{% for t in titles %}<tr class="nothing"><td>{{ t }}</td><td><em>{{ text }}</em></td></tr>{% endfor %}</tbody></table>',
        '#context' => ['titles' => array_values($nothing), 'text' => $this->nothingText($view)],
      ];
    }
    $variables['attachment_before'] = [
      '#type' => 'inline_template',
      '#template' => '{% if account %}<p class="description"><a href="{{ account }}">Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.</p>{% endif %}{% if ids %}<form id="zip" class="zip" method="post" action="{{ url }}" data-max="{{ max }}"><input type="hidden" name="all" value="{{ ids }}"><input type="hidden" name="token" value="{{ token }}"><input type="submit" class="button--secondary" value="Télécharger (zip)">{% if edit or delete %}<input type="hidden" name="destination" value="{{ back }}">{% endif %}{% if edit %}<input type="submit" class="button--secondary" value="Modifier la sélection" formaction="{{ edit }}" formmethod="get" data-selection>{% endif %}{% if share %}<input type="submit" class="button--secondary" value="Créer un lien de partage" formaction="{{ share }}" formmethod="get" data-share>{% endif %}{% if delete %}<input type="submit" class="button--danger" value="Supprimer la sélection" formaction="{{ delete }}" formmethod="get" data-selection>{% endif %}<span data-zip-note role="status"></span></form>{% endif %}',
      '#context' => [
        'url' => Url::fromRoute('partotheque.zip')->toString(),
        // Another site cannot trigger the zip on the musician's behalf.
        'token' => $this->csrfToken->get(ZipController::TOKEN),
        'account' => $this->section() ? NULL : Url::fromRoute('entity.user.edit_form', ['user' => $this->currentUser->id()])->toString(),
        'max' => ZipController::MAX,
        'edit' => $this->manages() ? Url::fromRoute('partotheque.edit_sheets')->toString() : NULL,
        'delete' => $this->manages() && $this->currentUser->hasPermission('delete any sheet media') ? Url::fromRoute('partotheque.delete_sheets')->toString() : NULL,
        'share' => $this->currentUser->hasPermission('share sheets') ? Url::fromRoute('partotheque.share_create')->toString() : NULL,
        'back' => $this->back(),
        'ids' => implode(',', $ids),
      ],
      '#attached' => ['library' => ['partotheque/zip']],
    ];
  }

  /**
   * "Nothing" row for each chosen piece (or piece of the chosen concert)
   * without a sheet in the list: the musician sees there is nothing to play.
   */
  #[Hook('preprocess_views_view_table')]
  public function preprocessTable(array &$variables): void {
    $view = $variables['view'];
    if (!in_array($view->id(), self::VIEWS, TRUE) || !$variables['rows']) {
      return;
    }
    // Sort by clicking the title, section or downloads header (sort.js); a
    // section sorts in score order, the first one for several sections.
    $values = [];
    foreach ($view->result as $i => $row) {
      $weights = array_map(static fn($term) => (int) $term->getWeight(), $row->_entity->get('field_sections')->referencedEntities());
      $values[$i] = ['field_sections' => $weights ? min($weights) : 9999];
    }
    Sortable::table($variables, ['title' => 'text', 'field_sections' => 'number', 'downloads' => 'number'], $values);
    if (!$nothing = $this->nothing($view)) {
      return;
    }
    $text = $this->nothingText($view);
    $rows = [];
    foreach (array_values($variables['rows']) as $i => $row) {
      $rows[] = [(string) $view->result[$i]?->_entity->get('field_piece')->entity?->label(), $row];
    }
    foreach ($nothing as $title) {
      $row = ['attributes' => new Attribute(['class' => ['nothing']]), 'columns' => []];
      foreach ($variables['rows'][array_key_first($variables['rows'])]['columns'] as $key => $column) {
        $content = match ($key) {
          'title' => $title,
          'name' => ['#markup' => '<em>' . $text . '</em>'],
          default => '',
        };
        $row['columns'][$key] = [
          'default_classes' => $column['default_classes'] ?? FALSE,
          'fields' => $column['fields'] ?? [],
          'attributes' => new Attribute(),
          'wrapper_element' => '',
          'content' => [['separator' => '', 'field_output' => $content]],
        ];
      }
      $rows[] = [$title, $row];
    }
    // Ordered by title, like the sheets.
    usort($rows, static fn($a, $b) => strnatcasecmp($a[0], $b[0]));
    $variables['rows'] = array_column($rows, 1);
  }

  /**
   * Chosen pieces, or pieces of the chosen concert, without a sheet in the list.
   *
   * @return array<int|string, string>
   *   Piece id => title.
   */
  private function nothing(ViewExecutable $view): array {
    $input = $view->getExposedInput();
    $title = (string) ($input['title'] ?? 'All');
    $concert = (string) ($input['concert'] ?? 'All');
    $pieces = match (TRUE) {
      ctype_digit($title) => array_intersect_key($this->titles('All'), [$title => 1]),
      ctype_digit($concert) => $this->titles($concert),
      default => [],
    };
    foreach ($view->result as $row) {
      unset($pieces[$row->_entity->get('field_piece')->target_id]);
    }
    return $pieces;
  }

  private function nothingText(ViewExecutable $view): string {
    $section = $view->getExposedInput()['section'] ?? 'All';
    return is_scalar($section) && ctype_digit((string) $section) ? 'Rien pour ce pupitre' : 'Aucune partition';
  }

  /**
   * Concerts newest to oldest, with their date.
   */
  #[Hook('form_views_exposed_form_alter')]
  public function exposedForm(array &$form, FormStateInterface $form_state): void {
    if (!in_array($form_state->get('view')?->id(), self::VIEWS, TRUE) || !isset($form['concert'])) {
      return;
    }
    $options = ['All' => 'Tous les concerts'] + $this->concerts->options($this->manages());
    $form['concert']['#options'] = $options;
    $form['concert']['#weight'] = -3;
    $form['section']['#weight'] = -1;

    $input = $form_state->getUserInput();
    $titles = $this->titles($input['concert'] ?? 'All');
    $chosen = $input['title'] ?? 'All';
    if ($chosen !== 'All' && !isset($titles[$chosen])) {
      // Direct link to a piece outside the chosen concert, or unknown title.
      $titles += array_intersect_key($this->titles('All'), [$chosen => 1]);
    }
    if (!isset($titles[$chosen])) {
      $input['title'] = 'All';
      $form_state->setUserInput($input);
    }
    $form['title'] = [
      '#type' => 'select',
      '#title' => 'Titre',
      '#options' => ['All' => 'Tous les titres'] + $titles,
      '#default_value' => 'All',
      '#weight' => -2,
    ];
    $form['#attributes']['data-filter-auto'] = '';
    $form['#attached']['library'][] = 'partotheque/filters';
    if (isset($form['section']['#options']['All'])) {
      $form['section']['#options']['All'] = 'Tous les pupitres';
    }
  }

  /**
   * Filter by title.
   */
  #[Hook('views_query_alter')]
  public function queryAlter(ViewExecutable $view, QueryPluginBase $query): void {
    $id = (string) ($view->getExposedInput()['title'] ?? 'All');
    if (in_array($view->id(), self::VIEWS, TRUE) && ctype_digit($id) && isset($this->titles('All')[$id])) {
      $query->addWhere(1, 'media__field_piece.field_piece_target_id', $id);
    }
  }

  /**
   * Section set in the account.
   */
  private function section(): ?string {
    $account = $this->entityTypeManager->getStorage('user')->load($this->currentUser->id());
    return $account?->get('field_section')->entity?->id();
  }

  /**
   * The list with its filters, to come back to after a deletion.
   */
  private function back(): string {
    return \Drupal::request()->getRequestUri();
  }

  /**
   * Archivist or administrator, not in musician view.
   */
  private function manages(): bool {
    return $this->viewMode->editing();
  }

  /**
   * Piece titles, optionally of one concert only: id => title.
   */
  private function titles(mixed $concert): array {
    $storage = $this->entityTypeManager->getStorage('node');
    $query = $storage->getQuery()->accessCheck(TRUE)->condition('type', 'piece');
    if (is_scalar($concert) && ctype_digit((string) $concert)) {
      $query->condition('field_concerts', $concert);
    }
    $nodes = $storage->loadMultiple($query->execute());
    if (!$this->manages()) {
      $nodes = array_filter($nodes, Concerts::visible(...));
    }
    $titles = array_map(static fn($node) => (string) $node->label(), $nodes);
    uasort($titles, 'strnatcasecmp');
    return $titles;
  }

}
