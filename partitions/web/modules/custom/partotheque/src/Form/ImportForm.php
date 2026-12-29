<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ClassResolverInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileUrlGeneratorInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\media\MediaInterface;
use Drupal\node\NodeInterface;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\Drafts;
use Drupal\partotheque\Controller\UploadController;
use Drupal\partotheque\SectionGuesser;
use Drupal\partotheque\Titles;

/**
 * Table of sheets to validate: unpublished, or published without a section.
 *
 * List values: "o:12" existing piece, "t:Title" proposed title, "new" free
 * input. The concert is chosen afterwards, in its program.
 */
final class ImportForm extends FormBase {

  use AutowireTrait;

  /**
   * Rows per page: PHP limits the number of fields in a form.
   */
  private const MAX = 50;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected FileUrlGeneratorInterface $fileUrlGenerator,
    protected Titles $titles,
    protected Drafts $drafts,
    protected ClassResolverInterface $classResolver,
  ) {}

  public function getFormId(): string {
    return 'partotheque_import';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#cache']['max-age'] = 0;
    // PDF upload at the top of the page: files appear in the table below.
    $form['upload'] = $this->classResolver->getInstanceFromDefinition(UploadController::class)->dropZone();
    $form['upload']['#access'] = $this->currentUser()->hasPermission('create sheet media');
    $form['upload']['#weight'] = -100;
    // The folder is only read on request.
    $form['folder'] = [
      '#type' => 'link',
      '#title' => 'Ajouter des PDF déposés par FTP',
      '#url' => Url::fromRoute('partotheque.folder'),
      '#access' => $this->currentUser()->hasPermission('create sheet media'),
      '#prefix' => '<p class="folder">',
      '#suffix' => '</p>',
      '#weight' => -99,
    ];
    $drafts = $this->drafts();
    if (!$drafts) {
      $form['empty'] = ['#markup' => '<p>Rien à valider pour le moment.</p>'];
      return $form;
    }
    $total = count($drafts);

    // Proposed title for each row; it may have been created in the meantime.
    $rows = [];
    foreach ($drafts as $id => $media) {
      $title = trim((string) $media->get('field_proposed_title')->value);
      $piece = $media->get('field_piece')->entity ?? ($title !== '' ? $this->titles->find($title) : NULL);
      $value = match (TRUE) {
        (bool) $piece => 'o:' . $piece->id(),
        $title !== '' => 't:' . $title,
        default => 'new',
      };
      $rows[$id] = [$value, $piece ? (string) $piece->label() : $title];
    }
    uksort($rows, static fn($a, $b) => strnatcasecmp($rows[$a][1], $rows[$b][1]) ?: $a <=> $b);
    // Pages of at most 50 rows, without splitting a piece (unless it has more than 50).
    $pages = self::pages($rows);
    $page = min(max(0, $this->getRequest()->query->getInt('page')), count($pages) - 1);
    $rows = $pages[$page];

    $existing = [];
    foreach ($this->titles->pieces() as $piece) {
      $existing['o:' . $piece->id()] = (string) $piece->label();
    }
    $titles = array_filter(['Œuvres existantes' => $existing]) + ['new' => '+ Nouveau titre…'];
    $sections = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadTree('section') as $term) {
      $sections[$term->tid] = $term->name;
    }

    $form['#attributes']['class'][] = 'validation';
    $form['#attached']['library'][] = 'partotheque/import';

    // Single bar, always visible: choices applied to the checked rows, and
    // buttons. Buttons first: the Enter key saves, it validates nothing (the
    // displayed order is set by the stylesheet).
    $form['action_bar'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['action-bar']],
    ];
    $form['action_bar']['actions'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['form-actions']],
      'keep' => ['#type' => 'submit', '#value' => 'Enregistrer sans valider', '#attributes' => ['class' => ['button--secondary']]],
      'validate' => ['#type' => 'submit', '#value' => 'Valider la sélection', '#name' => 'validate_batch', '#action' => 'validate'],
      'delete' => [
        '#type' => 'submit', '#value' => 'Supprimer la sélection', '#name' => 'delete_batch', '#action' => 'delete',
        '#attributes' => ['class' => ['button--danger'], 'data-confirm' => 'Supprimer définitivement les fichiers cochés ?'],
      ],
    ];
    // Filled by import.js; hidden without JavaScript.
    $form['action_bar']['batch'] = [
      '#type' => 'inline_template',
      '#template' => '<div class="batch" data-batch-bar hidden><span data-batch-count></span><label>Titre <select data-batch="title"></select></label><label>Pupitre <select data-batch="section"></select></label></div>',
    ];
    if (count($pages) > 1) {
      $form['pages_top'] = $this->navigation($pages, $page, $total);
    }

    $form['rows'] = [
      '#type' => 'table',
      '#tree' => TRUE,
      '#header' => [
        ['data' => ['#type' => 'inline_template', '#template' => '<input type="checkbox" data-check="all" aria-label="Tout cocher">']],
        'Fichier', 'Titre', 'Pupitre', '',
      ],
    ];
    $group = NULL;
    $groupId = '';
    $counts = array_count_values(array_column($rows, 0));
    $members = [];
    foreach ($rows as $id => [$value]) {
      $members[$value][] = $id;
    }
    $labels = array_column($rows, 1, 0);
    foreach ($rows as $id => [$value, $title]) {
      if ($value !== $group) {
        $group = $value;
        $form['rows']["g$id"] = [
          '#attributes' => ['class' => ['group']],
          'title' => [
            'label' => [
              '#type' => 'inline_template',
              '#template' => '<label><input type="checkbox" data-check="{{ g }}"> {{ t }} <span>({{ n }})</span></label>',
              '#context' => ['g' => "g$id", 't' => $title !== '' ? $title : 'Titre non reconnu', 'n' => $counts[$value]],
            ],
            '#wrapper_attributes' => ['colspan' => 5],
          ],
        ];
        // New title very close to a piece or to another new title: same piece?
        if (str_starts_with($value, 't:') && $target = $this->similar($value, $title, $existing, $labels, $counts)) {
          $form['rows']["g$id"]['title']['similar'] = [
            '#type' => 'container',
            '#attributes' => ['class' => ['similar']],
            'text' => ['#plain_text' => 'Même œuvre que « ' . $target[1] . ' » ? '],
            'attach' => [
              '#type' => 'submit',
              '#value' => 'Rattacher à « ' . $target[1] . ' »',
              '#name' => 'attach_' . $id,
              '#attributes' => ['class' => ['button--small']],
              '#limit_validation_errors' => [],
              '#submit' => ['::attach'],
              '#group_ids' => $members[$value],
              '#target' => $target[0],
            ],
            // The reverse: this title is the right one (typo in the other).
            'keep' => [
              '#type' => 'submit',
              '#value' => 'Garder « ' . $title . ' »',
              '#name' => 'keep_' . $id,
              '#attributes' => ['class' => ['button--small']],
              '#limit_validation_errors' => [],
              '#submit' => ['::keep'],
              '#group_ids' => $members[$target[0]] ?? [],
              '#target' => $target[0],
              '#new_title' => $title,
            ],
          ];
        }
        $groupId = "g$id";
      }
      $form['rows'][$id] = $this->row($drafts[$id], $value, $titles, $sections) + ['#attributes' => ['data-row' => $groupId]];
    }
    if (count($pages) > 1) {
      $form['pages_bottom'] = $this->navigation($pages, $page, $total);
      $form['pages_bottom']['#weight'] = 90;
    }
    return $form;
  }

  /**
   * Page links: "‹ 1 2 3 … 8 ›" centered, "1–50 / 101" on the left.
   */
  private function navigation(array $pages, int $page, int $total): array {
    $last = count($pages) - 1;
    $neighbours = array_unique([0, $page - 1, $page, $page + 1, $last]);
    $neighbours = array_filter($neighbours, static fn($n) => $n >= 0 && $n <= $last);
    sort($neighbours);
    $url = static fn(int $n) => Url::fromRoute('partotheque.import', [], ['query' => $n ? ['page' => $n] : []])->toString();
    $bounds = [];
    $count = 0;
    foreach ($pages as $n => $pageRows) {
      $bounds[$n] = [$count + 1, $count + count($pageRows)];
      $count += count($pageRows);
    }
    $links = [];
    $previous = -1;
    foreach ($neighbours as $n) {
      if ($n > $previous + 1) {
        $links[] = ['ellipsis' => TRUE];
      }
      $links[] = ['n' => $n + 1, 'url' => $url($n), 'current' => $n === $page, 'range' => $bounds[$n][0] . '–' . $bounds[$n][1]];
      $previous = $n;
    }
    return [
      '#type' => 'inline_template',
      '#template' => '<nav class="pages" aria-label="Pages"><span class="pages-range" title="Partitions affichées / partitions à valider">{{ range }} / {{ total }}</span><span class="pages-links">'
        . '{% if previous %}<a href="{{ previous }}" rel="prev" aria-label="Page précédente">‹</a>{% else %}<span class="inactive" aria-hidden="true">‹</span>{% endif %}'
        . '{% for l in links %}{% if l.ellipsis %}<span class="ellipsis">…</span>{% elseif l.current %}<strong aria-current="page" title="{{ l.range }}">{{ l.n }}</strong>{% else %}<a href="{{ l.url }}" title="{{ l.range }}">{{ l.n }}</a>{% endif %}{% endfor %}'
        . '{% if next %}<a href="{{ next }}" rel="next" aria-label="Page suivante">›</a>{% else %}<span class="inactive" aria-hidden="true">›</span>{% endif %}'
        . '</span></nav>',
      '#context' => [
        'links' => $links,
        'previous' => $page > 0 ? $url($page - 1) : NULL,
        'next' => $page < $last ? $url($page + 1) : NULL,
        'total' => $total,
        'range' => $bounds[$page][0] . '–' . $bounds[$page][1],
      ],
    ];
  }

  /**
   * Splits the rows (already grouped by title) into pages of at most self::MAX.
   *
   * A piece is not split across two pages, unless it alone exceeds a page.
   *
   * @return array<int, array>
   */
  private static function pages(array $rows): array {
    $groups = [];
    foreach ($rows as $id => $row) {
      $groups[$row[0]][$id] = $row;
    }
    $pages = [[]];
    foreach ($groups as $group) {
      foreach (array_chunk($group, self::MAX, TRUE) as $chunk) {
        $current = &$pages[count($pages) - 1];
        if ($current && count($current) + count($chunk) > self::MAX) {
          $pages[] = [];
          $current = &$pages[count($pages) - 1];
        }
        $current += $chunk;
        unset($current);
      }
    }
    return $pages;
  }

  /**
   * Existing piece, or more frequent new title, close to this title: [value, label].
   */
  private function similar(string $value, string $title, array $existing, array $labels, array $counts): ?array {
    foreach ($existing as $key => $name) {
      if (SectionGuesser::similar($title, $name)) {
        return [$key, $name];
      }
    }
    foreach ($labels as $key => $name) {
      // Towards the larger group (if equal, the first alphabetically): a single suggestion per pair.
      $before = ($counts[$key] <=> $counts[$value]) ?: strnatcasecmp($title, $name);
      if ($key !== $value && str_starts_with((string) $key, 't:') && $before > 0 && SectionGuesser::similar($title, $name)) {
        return [$key, $name];
      }
    }
    return NULL;
  }

  /**
   * "Attach": the group's sheets take the piece or the proposed title.
   */
  public function attach(array &$form, FormStateInterface $form_state): void {
    $trigger = $form_state->getTriggeringElement();
    $target = (string) ($trigger['#target'] ?? '');
    $drafts = $this->drafts();
    $piece = str_starts_with($target, 'o:') ? $this->entityTypeManager->getStorage('node')->load(substr($target, 2)) : NULL;
    $n = 0;
    foreach ((array) ($trigger['#group_ids'] ?? []) as $id) {
      $media = $drafts[$id] ?? NULL;
      // An already published sheet keeps its piece until validation.
      if (!$media || $media->isPublished()) {
        continue;
      }
      if ($piece) {
        $media->set('field_piece', $piece)->set('field_proposed_title', NULL);
      }
      elseif (str_starts_with($target, 't:')) {
        $media->set('field_piece', NULL)->set('field_proposed_title', mb_substr(substr($target, 2), 0, 255));
      }
      else {
        continue;
      }
      $media->save();
      $n++;
    }
    $this->messenger()->addStatus($this->formatPlural($n, '1 partition rattachée.', '@count partitions rattachées.') . ' Elles restent à valider.');
  }

  /**
   * "Keep": the similar piece takes this title, or the other group moves under this title.
   */
  public function keep(array &$form, FormStateInterface $form_state): void {
    $trigger = $form_state->getTriggeringElement();
    $target = (string) ($trigger['#target'] ?? '');
    $title = mb_substr(trim((string) ($trigger['#new_title'] ?? '')), 0, 255);
    if ($title === '') {
      return;
    }
    if (str_starts_with($target, 'o:') && $piece = $this->entityTypeManager->getStorage('node')->load(substr($target, 2))) {
      $old = (string) $piece->label();
      $piece->setTitle($title)->save();
      // The sheets of this group find the piece again by its new title.
      $this->messenger()->addStatus("L’œuvre « $old » s’appelle maintenant « $title ». Les partitions restent à valider.");
      return;
    }
    $drafts = $this->drafts();
    $n = 0;
    foreach ((array) ($trigger['#group_ids'] ?? []) as $id) {
      $media = $drafts[$id] ?? NULL;
      if ($media && !$media->isPublished()) {
        $media->set('field_piece', NULL)->set('field_proposed_title', $title)->save();
        $n++;
      }
    }
    $this->messenger()->addStatus($this->formatPlural($n, '1 partition rangée sous « @t ».', '@count partitions rangées sous « @t ».', ['@t' => $title]) . ' Elles restent à valider.');
  }

  private function row(MediaInterface $media, string $title, array $titles, array $sections): array {
    $file = $media->get('field_media_document')->entity;
    $ids = array_column($media->get('field_sections')->getValue(), 'target_id');
    // Several sections: "Plusieurs pupitres…" and checkboxes.
    $current = match (count($ids)) {0 => '', 1 => (string) reset($ids), default => 'several'};
    $choices = ($ids ? [] : ['' => '– Choisir –']) + $sections + ['several' => '+ Plusieurs pupitres…'];
    if (str_starts_with($title, 't:')) {
      // Only the title read from this file, not those of the others.
      $titles = [$title => substr($title, 2) . ' (nouveau)'] + $titles;
    }
    $hidden = ['#title_display' => 'invisible'];
    return [
      'check' => ['#type' => 'checkbox', '#title' => 'Cocher ' . $file?->getFilename()] + $hidden,
      'file' => [
        'link' => [
          '#type' => 'link',
          '#title' => $file?->getFilename() ?? 'Fichier manquant',
          '#url' => $file ? $this->fileUrlGenerator->generate($file->getFileUri()) : Url::fromRoute('<nolink>'),
          '#attributes' => ['target' => '_blank'],
        ],
        // Folder of a PDF dropped by FTP: may explain the title read.
        'folder' => ($folder = Drafts::folderOf((string) $file?->getFileUri())) !== '' ? ['#plain_text' => $folder, '#prefix' => '<div class="description">Dossier : ', '#suffix' => '</div>'] : [],
        'published' => $media->isPublished() ? ['#markup' => '<div class="description">Déjà publiée, sans pupitre</div>'] : [],
      ],
      'title' => [
        'choice' => ['#type' => 'select', '#title' => 'Titre', '#options' => $titles, '#default_value' => $title, '#attributes' => ['data-field' => 'title']] + $hidden,
        'new' => [
          '#type' => 'container', '#attributes' => ['data-new' => 'title', 'data-when' => 'new'],
          'name' => ['#type' => 'textfield', '#title' => 'Nouveau titre', '#maxlength' => 255, '#size' => 20],
        ],
      ],
      'section' => [
        'choice' => ['#type' => 'select', '#title' => 'Pupitre', '#options' => $choices, '#default_value' => $current, '#attributes' => ['data-field' => 'section']] + $hidden,
        'several' => [
          '#type' => 'container', '#attributes' => ['data-new' => 'section', 'data-when' => 'several', 'class' => ['several']],
          'boxes' => ['#type' => 'checkboxes', '#title' => 'Pupitres', '#options' => $sections, '#default_value' => count($ids) > 1 ? $ids : []] + $hidden,
        ],
      ],
      'validate' => ['#type' => 'submit', '#value' => 'Valider', '#name' => 'validate_' . $media->id(), '#action' => 'validate', '#row' => $media->id()],
    ];
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $trigger = $form_state->getTriggeringElement();
    if (!isset($trigger['#action'])) {
      return;
    }
    $targets = $this->targets($form_state);
    if (!$targets) {
      $form_state->setErrorByName('actions', 'Cochez au moins une ligne.');
    }
    if ($trigger['#action'] !== 'validate') {
      return;
    }
    foreach ($targets as $id) {
      $row = $form_state->getValue(['rows', $id]);
      if ($row['title']['choice'] === 'new' && SectionGuesser::key($row['title']['new']['name']) === '') {
        $form_state->setErrorByName("rows][$id][title][new][name", 'Écrivez le nouveau titre.');
      }
      if (!self::sections($row)) {
        $element = $row['section']['choice'] === 'several' ? 'section][several][boxes' : 'section][choice';
        $form_state->setErrorByName("rows][$id][$element", $row['section']['choice'] === 'several' ? 'Cochez au moins un pupitre.' : 'Choisissez le pupitre.');
      }
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $action = $form_state->getTriggeringElement()['#action'] ?? 'keep';
    $targets = $action === 'keep' ? [] : $this->targets($form_state);
    $drafts = $this->drafts();
    $done = 0;
    $hidden = [];
    foreach ($form_state->getValue('rows') ?? [] as $id => $row) {
      // Already handled in another tab, or a title row of the table.
      if (!isset($drafts[$id], $row['title']['choice'])) {
        continue;
      }
      $media = $drafts[$id];
      $chosen = in_array((int) $id, $targets, TRUE);
      if ($chosen && $action === 'delete') {
        $media->delete();
        $done++;
        continue;
      }
      // The input of the other rows is kept too.
      $before = $media->get('field_piece')->target_id;
      $this->fill($media, $row);
      if (!$chosen && $media->isPublished() && $media->get('field_piece')->isEmpty()) {
        // Already published: it keeps its piece until the new title is validated.
        $media->set('field_piece', $before)->set('field_proposed_title', NULL);
      }
      if ($chosen) {
        $piece = $this->publish($media);
        if (!Concerts::visible($piece)) {
          $hidden[$piece->id()] = $piece->label();
        }
        $done++;
      }
      $media->save();
    }
    $left = count($this->drafts());
    $rest = $left ? " Il en reste $left à valider." : '';
    $this->messenger()->addStatus(match ($action) {
      'validate' => $this->formatPlural($done, '1 partition validée.', '@count partitions validées.') . $rest,
      'delete' => $this->formatPlural($done, '1 fichier supprimé.', '@count fichiers supprimés.') . $rest,
      default => 'Modifications enregistrées.' . $rest,
    });
    if ($hidden) {
      $this->messenger()->addWarning(Concerts::warning($hidden));
    }
  }

  /**
   * Sections chosen on a row: a single one, or the checked boxes.
   *
   * @return string[]
   */
  private static function sections(array $row): array {
    $choice = (string) $row['section']['choice'];
    if ($choice === 'several') {
      return array_values(array_map('strval', array_filter($row['section']['several']['boxes'] ?? [])));
    }
    return $choice === '' ? [] : [$choice];
  }

  /**
   * Copies a row's choices into the draft.
   */
  private function fill(MediaInterface $media, array $row): void {
    $media->set('field_sections', self::sections($row));

    $new = trim($row['title']['new']['name']);
    [$piece, $title] = match (TRUE) {
      str_starts_with($row['title']['choice'], 'o:') => [substr($row['title']['choice'], 2), NULL],
      str_starts_with($row['title']['choice'], 't:') => [NULL, substr($row['title']['choice'], 2)],
      default => [NULL, $new !== '' ? $new : NULL],
    };
    $media->set('field_piece', $piece)->set('field_proposed_title', $title);
  }

  /**
   * Creates or finds the piece and publishes.
   */
  private function publish(MediaInterface $media): NodeInterface {
    $piece = $this->titles->attach($media, $media->get('field_piece')->entity, (string) $media->get('field_proposed_title')->value);
    $media->setPublished();
    return $piece;
  }

  /**
   * @return int[]
   */
  private function targets(FormStateInterface $form_state): array {
    $line = $form_state->getTriggeringElement()['#row'] ?? NULL;
    if ($line !== NULL) {
      return [(int) $line];
    }
    return array_keys(array_filter($form_state->getValue('rows') ?? [], static fn($row) => !empty($row['check'])));
  }

  /**
   * @return \Drupal\media\MediaInterface[]
   */
  private function drafts(): array {
    return $this->entityTypeManager->getStorage('media')->loadMultiple($this->drafts->ids());
  }

}
