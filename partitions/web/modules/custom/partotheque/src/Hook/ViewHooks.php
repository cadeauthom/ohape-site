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
use Drupal\partotheque\Controller\ZipController;
use Drupal\partotheque\Vue;
use Drupal\views\Plugin\views\query\QueryPluginBase;
use Drupal\views\ViewExecutable;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Valeurs par défaut, tri et liens des listes de partitions.
 */
final class ViewHooks {

  private const VIEWS = ['partitions'];

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Concerts $concerts,
    private readonly AccountInterface $currentUser,
    #[Autowire(service: 'csrf_token')]
    private readonly CsrfTokenGenerator $csrfToken,
    private readonly Vue $vue,
  ) {}

  /**
   * Nombre de téléchargements, disponible comme colonne des listes.
   */
  #[Hook('views_data')]
  public function viewsData(): array {
    return [
      'partotheque_telechargements' => [
        'table' => [
          'group' => 'Partition',
          'join' => ['media_field_data' => ['left_field' => 'mid', 'field' => 'mid']],
        ],
        'nombre' => [
          'title' => 'Téléchargements',
          'help' => 'Nombre de fois où le PDF a été téléchargé.',
          'field' => ['id' => 'numeric'],
        ],
      ],
    ];
  }

  /**
   * Sans choix : prochain concert, et pupitre de la personne.
   *
   * Si ce pupitre n'a rien à jouer ici, tous les pupitres plutôt qu'une liste vide.
   */
  #[Hook('views_pre_view')]
  public function preView(ViewExecutable $view): void {
    $input = $view->getExposedInput();
    if ($view->id() !== 'partitions') {
      return;
    }
    // La liste dépend de la date et de la personne.
    $view->element['#cache']['max-age'] = 0;
    $input += ['concert' => $this->concerts->next() ?? 'All'];
    if (!isset($input['pupitre'])) {
      $pupitre = $this->pupitre();
      $input['pupitre'] = $pupitre && $this->concerts->jouePar($pupitre, $input['concert'], $input['titre'] ?? 'All') ? $pupitre : 'All';
    }
    $view->setExposedInput($input);
    // Colonne utile à ceux qui gèrent les partitions, pas aux musiciens.
    if (!$this->gere()) {
      $view->removeHandler($view->current_display, 'field', 'telechargements');
      // Archiviste en vue musicien : pas de lien « Modifier ».
      $view->removeHandler($view->current_display, 'field', 'edit_media');
    }
    // Déjà affiché dans le filtre : inutile de le répéter à chaque ligne.
    $titre = $input['titre'] ?? 'All';
    if (is_scalar($titre) && isset($this->titles('All')[$titre])) {
      $view->removeHandler($view->current_display, 'field', 'title');
    }
    if (is_scalar($input['pupitre']) && ctype_digit((string) $input['pupitre'])) {
      $view->removeHandler($view->current_display, 'field', 'field_pupitres');
    }
  }

  /**
   * Trie par œuvre, puis ordre du premier pupitre, puis nom de fichier.
   *
   * Fait ici et non en SQL : une partition à plusieurs pupitres
   * apparaîtrait sinon plusieurs fois.
   */
  #[Hook('views_post_execute')]
  public function postExecute(ViewExecutable $view): void {
    if (!in_array($view->id(), self::VIEWS, TRUE)) {
      return;
    }
    // Concerts désactivés : seuls ceux qui gèrent les partitions les voient.
    $view->result = array_values(array_filter($view->result, static fn($row) => $row->_entity->access('view')));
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
   * Case à cocher dans la première colonne ; le nom du fichier ouvre le PDF.
   */
  #[Hook('preprocess_views_view_field')]
  public function preprocessField(array &$variables): void {
    if ($variables['view']->id() === 'musiciens' && $variables['field']->field === 'login' && !$variables['row']->_entity->getLastLoginTime()) {
      $variables['output'] = 'Jamais';
      return;
    }
    $field = $variables['field']->field;
    if ($variables['view']->id() === 'partitions' && $field === 'edit_media' && $this->gere() && $variables['row']->_entity->access('delete')) {
      $variables['output'] = [
        '#type' => 'inline_template',
        '#template' => '{{ modifier }} <a class="supprimer" href="{{ url }}" aria-label="Supprimer {{ nom }}">Supprimer</a>',
        '#context' => [
          'modifier' => $variables['output'],
          'nom' => $variables['row']->_entity->label(),
          'url' => Url::fromRoute('partotheque.supprimer', [], ['query' => ['ids' => [$variables['row']->_entity->id()], 'destination' => $this->retour()]])->toString(),
        ],
      ];
      return;
    }
    if (!in_array($variables['view']->id(), self::VIEWS, TRUE) || !in_array($field, ['title', 'field_pupitres', 'name'], TRUE)) {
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
      '#template' => '<input type="checkbox" form="zip" name="ids[]" value="{{ id }}" aria-label="Sélectionner {{ nom }}">{{ contenu }}',
      '#context' => ['id' => $media->id(), 'nom' => $file->getFilename(), 'contenu' => $variables['output']],
    ];
  }

  /**
   * Rappel du pupitre et bouton de téléchargement groupé, entre les filtres et la liste.
   *
   * En POST : la liste choisie n'apparaît pas dans les journaux du serveur.
   */
  #[Hook('preprocess_views_view')]
  public function preprocessView(array &$variables): void {
    $view = $variables['view'];
    $variables['attributes']['class'][] = 'view-' . $view->id();
    if (!in_array($view->id(), self::VIEWS, TRUE)) {
      return;
    }
    $ids = array_map(static fn($row) => $row->_entity->id(), $view->result);
    // Liste vide : les œuvres sans partition sont quand même nommées.
    if (!$view->result && $rien = $this->rien($view)) {
      $variables['empty'] = [
        '#type' => 'inline_template',
        '#template' => '<table class="rien"><tbody>{% for t in titres %}<tr class="rien"><td>{{ t }}</td><td><em>{{ texte }}</em></td></tr>{% endfor %}</tbody></table>',
        '#context' => ['titres' => array_values($rien), 'texte' => $this->texteRien($view)],
      ];
    }
    $variables['attachment_before'] = [
      '#type' => 'inline_template',
      '#template' => '{% if compte %}<p class="description"><a href="{{ compte }}">Indiquez votre pupitre</a> dans votre compte pour voir directement vos partitions.</p>{% endif %}{% if ids %}<form id="zip" class="zip" method="post" action="{{ url }}" data-max="{{ max }}"><input type="hidden" name="tout" value="{{ ids }}"><input type="hidden" name="jeton" value="{{ jeton }}"><input type="submit" class="button--secondary" value="Télécharger (zip)">{% if modifier or supprimer %}<input type="hidden" name="destination" value="{{ retour }}">{% endif %}{% if modifier %}<input type="submit" class="button--secondary" value="Modifier la sélection" formaction="{{ modifier }}" formmethod="get" data-selection>{% endif %}{% if partager %}<input type="submit" class="button--secondary" value="Créer un lien de partage" formaction="{{ partager }}" formmethod="get" data-partage>{% endif %}{% if supprimer %}<input type="submit" class="button--danger" value="Supprimer la sélection" formaction="{{ supprimer }}" formmethod="get" data-selection>{% endif %}<span data-zip-note role="status"></span></form>{% endif %}',
      '#context' => [
        'url' => Url::fromRoute('partotheque.zip')->toString(),
        // Un autre site ne peut pas déclencher le zip à la place du musicien.
        'jeton' => $this->csrfToken->get(ZipController::JETON),
        'compte' => $this->pupitre() ? NULL : Url::fromRoute('entity.user.edit_form', ['user' => $this->currentUser->id()])->toString(),
        'max' => ZipController::MAX,
        'modifier' => $this->gere() ? Url::fromRoute('partotheque.modifier')->toString() : NULL,
        'supprimer' => $this->gere() && $this->currentUser->hasPermission('delete any partition media') ? Url::fromRoute('partotheque.supprimer')->toString() : NULL,
        'partager' => $this->gere() && $this->currentUser->hasPermission('share partitions') ? Url::fromRoute('partotheque.partage_creer')->toString() : NULL,
        'retour' => $this->retour(),
        'ids' => implode(',', $ids),
      ],
      '#attached' => ['library' => ['partotheque/zip']],
    ];
  }

  /**
   * Ligne « rien » pour chaque œuvre choisie (ou du concert choisi) sans
   * partition dans la liste : le musicien voit qu'il n'a rien à jouer.
   */
  #[Hook('preprocess_views_view_table')]
  public function preprocessTable(array &$variables): void {
    $view = $variables['view'];
    if (!in_array($view->id(), self::VIEWS, TRUE) || !$variables['rows'] || !$rien = $this->rien($view)) {
      return;
    }
    $texte = $this->texteRien($view);
    $lignes = [];
    foreach (array_values($variables['rows']) as $i => $row) {
      $lignes[] = [(string) $view->result[$i]?->_entity->get('field_oeuvre')->entity?->label(), $row];
    }
    foreach ($rien as $titre) {
      $row = ['attributes' => new Attribute(['class' => ['rien']]), 'columns' => []];
      foreach ($variables['rows'][array_key_first($variables['rows'])]['columns'] as $cle => $colonne) {
        $contenu = match ($cle) {
          'title' => $titre,
          'name' => ['#markup' => '<em>' . $texte . '</em>'],
          default => '',
        };
        $row['columns'][$cle] = [
          'default_classes' => $colonne['default_classes'] ?? FALSE,
          'fields' => $colonne['fields'] ?? [],
          'attributes' => new Attribute(),
          'wrapper_element' => '',
          'content' => [['separator' => '', 'field_output' => $contenu]],
        ];
      }
      $lignes[] = [$titre, $row];
    }
    // Rangées par titre, comme les partitions.
    usort($lignes, static fn($a, $b) => strnatcasecmp($a[0], $b[0]));
    $variables['rows'] = array_column($lignes, 1);
  }

  /**
   * Œuvres choisies, ou du concert choisi, sans partition dans la liste.
   *
   * @return array<int|string, string>
   *   Id de l'œuvre => titre.
   */
  private function rien(ViewExecutable $view): array {
    $input = $view->getExposedInput();
    $titre = (string) ($input['titre'] ?? 'All');
    $concert = (string) ($input['concert'] ?? 'All');
    $oeuvres = match (TRUE) {
      ctype_digit($titre) => array_intersect_key($this->titles('All'), [$titre => 1]),
      ctype_digit($concert) => $this->titles($concert),
      default => [],
    };
    foreach ($view->result as $row) {
      unset($oeuvres[$row->_entity->get('field_oeuvre')->target_id]);
    }
    return $oeuvres;
  }

  private function texteRien(ViewExecutable $view): string {
    $pupitre = $view->getExposedInput()['pupitre'] ?? 'All';
    return is_scalar($pupitre) && ctype_digit((string) $pupitre) ? 'Rien pour ce pupitre' : 'Aucune partition';
  }

  /**
   * Concerts du plus récent au plus ancien, avec leur date.
   */
  #[Hook('form_views_exposed_form_alter')]
  public function exposedForm(array &$form, FormStateInterface $form_state): void {
    if (!in_array($form_state->get('view')?->id(), self::VIEWS, TRUE) || !isset($form['concert'])) {
      return;
    }
    $options = ['All' => 'Tous les concerts'] + $this->concerts->options($this->gere());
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
    $form['#attached']['library'][] = 'partotheque/filtres';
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
   * Pupitre indiqué dans le compte.
   */
  private function pupitre(): ?string {
    $account = $this->entityTypeManager->getStorage('user')->load($this->currentUser->id());
    return $account?->get('field_pupitre')->entity?->id();
  }

  /**
   * La liste avec ses filtres, pour y revenir après une suppression.
   */
  private function retour(): string {
    return \Drupal::request()->getRequestUri();
  }

  /**
   * Archiviste ou administrateur, hors vue musicien.
   */
  private function gere(): bool {
    return $this->vue->edition();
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
    $nodes = $storage->loadMultiple($query->execute());
    if (!$this->gere()) {
      $nodes = array_filter($nodes, Concerts::visible(...));
    }
    $titles = array_map(static fn($node) => (string) $node->label(), $nodes);
    uasort($titles, 'strnatcasecmp');
    return $titles;
  }

}
