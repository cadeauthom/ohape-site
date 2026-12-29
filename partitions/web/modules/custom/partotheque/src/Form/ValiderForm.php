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
use Drupal\partotheque\Brouillons;
use Drupal\partotheque\Controller\EnvoiController;
use Drupal\partotheque\PupitreGuesser;
use Drupal\partotheque\Titres;

/**
 * Tableau des partitions à valider : non publiées, ou publiées sans pupitre.
 *
 * Valeurs des listes : « o:12 » œuvre existante, « t:Titre » titre proposé,
 * « nouveau » saisie libre. Le concert se choisit ensuite, dans son programme.
 */
final class ValiderForm extends FormBase {

  use AutowireTrait;

  /**
   * Lignes par page : PHP limite le nombre de champs d'un formulaire.
   */
  private const MAX = 50;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected FileUrlGeneratorInterface $fileUrlGenerator,
    protected Titres $titres,
    protected Brouillons $brouillons,
    protected ClassResolverInterface $classResolver,
  ) {}

  public function getFormId(): string {
    return 'partotheque_valider';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#cache']['max-age'] = 0;
    // Envoi des PDF en haut de la page : ils apparaissent dans le tableau dessous.
    $form['envoi'] = $this->classResolver->getInstanceFromDefinition(EnvoiController::class)->zone();
    $form['envoi']['#access'] = $this->currentUser()->hasPermission('create partition media');
    $form['envoi']['#weight'] = -100;
    // Le dossier n'est lu que sur demande.
    $form['dossier'] = [
      '#type' => 'link',
      '#title' => 'Ajouter des PDF déposés par FTP',
      '#url' => Url::fromRoute('partotheque.dossier'),
      '#access' => $this->currentUser()->hasPermission('create partition media'),
      '#prefix' => '<p class="dossier">',
      '#suffix' => '</p>',
      '#weight' => -99,
    ];
    $drafts = $this->drafts();
    if (!$drafts) {
      $form['vide'] = ['#markup' => '<p>Rien à valider pour le moment.</p>'];
      return $form;
    }
    $total = count($drafts);

    // Titre proposé pour chaque ligne ; il a pu être créé entre-temps.
    $rows = [];
    foreach ($drafts as $id => $media) {
      $title = trim((string) $media->get('field_titre_propose')->value);
      $oeuvre = $media->get('field_oeuvre')->entity ?? ($title !== '' ? $this->titres->find($title) : NULL);
      $value = match (TRUE) {
        (bool) $oeuvre => 'o:' . $oeuvre->id(),
        $title !== '' => 't:' . $title,
        default => 'nouveau',
      };
      $rows[$id] = [$value, $oeuvre ? (string) $oeuvre->label() : $title];
    }
    uksort($rows, static fn($a, $b) => strnatcasecmp($rows[$a][1], $rows[$b][1]) ?: $a <=> $b);
    // Pages de 50 lignes au plus, sans couper une œuvre (sauf si elle en a plus de 50).
    $pages = self::pages($rows);
    $page = min(max(0, $this->getRequest()->query->getInt('page')), count($pages) - 1);
    $rows = $pages[$page];

    $existing = [];
    foreach ($this->titres->oeuvres() as $oeuvre) {
      $existing['o:' . $oeuvre->id()] = (string) $oeuvre->label();
    }
    $titles = array_filter(['Œuvres existantes' => $existing]) + ['nouveau' => '+ Nouveau titre…'];
    $pupitres = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadTree('pupitre') as $term) {
      $pupitres[$term->tid] = $term->name;
    }

    $form['#attributes']['class'][] = 'validation';
    $form['#attached']['library'][] = 'partotheque/valider';

    // Barre unique, toujours visible : choix appliqués aux lignes cochées et
    // boutons. Les boutons d'abord : la touche Entrée enregistre, elle ne
    // valide rien (l'ordre affiché est fixé par la feuille de style).
    $form['barre'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['barre']],
    ];
    $form['barre']['actions'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['form-actions']],
      'garder' => ['#type' => 'submit', '#value' => 'Enregistrer sans valider', '#attributes' => ['class' => ['button--secondary']]],
      'valider' => ['#type' => 'submit', '#value' => 'Valider la sélection', '#name' => 'valider_lot', '#action' => 'valider'],
      'supprimer' => [
        '#type' => 'submit', '#value' => 'Supprimer la sélection', '#name' => 'supprimer_lot', '#action' => 'supprimer',
        '#attributes' => ['class' => ['button--danger'], 'data-confirmer' => 'Supprimer définitivement les fichiers cochés ?'],
      ],
    ];
    // Rempli par valider.js ; caché sans JavaScript.
    $form['barre']['lot'] = [
      '#type' => 'inline_template',
      '#template' => '<div class="lot" data-lot-barre hidden><span data-lot-compte></span><label>Titre <select data-lot="titre"></select></label><label>Pupitre <select data-lot="pupitre"></select></label></div>',
    ];
    if (count($pages) > 1) {
      $form['pages_haut'] = $this->navigation($pages, $page, $total);
    }

    $form['lignes'] = [
      '#type' => 'table',
      '#tree' => TRUE,
      '#header' => [
        ['data' => ['#type' => 'inline_template', '#template' => '<input type="checkbox" data-cocher="tout" aria-label="Tout cocher">']],
        'Fichier', 'Titre', 'Pupitre', '',
      ],
    ];
    $group = NULL;
    $groupId = '';
    $counts = array_count_values(array_column($rows, 0));
    $membres = [];
    foreach ($rows as $id => [$value]) {
      $membres[$value][] = $id;
    }
    $labels = array_column($rows, 1, 0);
    foreach ($rows as $id => [$value, $title]) {
      if ($value !== $group) {
        $group = $value;
        $form['lignes']["g$id"] = [
          '#attributes' => ['class' => ['groupe']],
          'titre' => [
            'etiquette' => [
              '#type' => 'inline_template',
              '#template' => '<label><input type="checkbox" data-cocher="{{ g }}"> {{ t }} <span>({{ n }})</span></label>',
              '#context' => ['g' => "g$id", 't' => $title !== '' ? $title : 'Titre non reconnu', 'n' => $counts[$value]],
            ],
            '#wrapper_attributes' => ['colspan' => 5],
          ],
        ];
        // Nouveau titre très proche d'une œuvre ou d'un autre nouveau titre : même œuvre ?
        if (str_starts_with($value, 't:') && $cible = $this->proche($value, $title, $existing, $labels, $counts)) {
          $form['lignes']["g$id"]['titre']['proche'] = [
            '#type' => 'container',
            '#attributes' => ['class' => ['proche']],
            'texte' => ['#plain_text' => 'Même œuvre que « ' . $cible[1] . ' » ? '],
            'rattacher' => [
              '#type' => 'submit',
              '#value' => 'Rattacher à « ' . $cible[1] . ' »',
              '#name' => 'rattacher_' . $id,
              '#attributes' => ['class' => ['button--small']],
              '#limit_validation_errors' => [],
              '#submit' => ['::rattacher'],
              '#groupe' => $membres[$value],
              '#cible' => $cible[0],
            ],
            // L'inverse : ce titre-ci est le bon (faute dans l'autre).
            'garder' => [
              '#type' => 'submit',
              '#value' => 'Garder « ' . $title . ' »',
              '#name' => 'garder_' . $id,
              '#attributes' => ['class' => ['button--small']],
              '#limit_validation_errors' => [],
              '#submit' => ['::garder'],
              '#groupe' => $membres[$cible[0]] ?? [],
              '#cible' => $cible[0],
              '#titre' => $title,
            ],
          ];
        }
        $groupId = "g$id";
      }
      $form['lignes'][$id] = $this->row($drafts[$id], $value, $titles, $pupitres) + ['#attributes' => ['data-ligne' => $groupId]];
    }
    if (count($pages) > 1) {
      $form['pages_bas'] = $this->navigation($pages, $page, $total);
      $form['pages_bas']['#weight'] = 90;
    }
    return $form;
  }

  /**
   * Liens vers les pages : « ‹ 1 2 3 … 8 › » centrés, « 1–50 / 101 » à gauche.
   */
  private function navigation(array $pages, int $page, int $total): array {
    $dernier = count($pages) - 1;
    $voisins = array_unique([0, $page - 1, $page, $page + 1, $dernier]);
    $voisins = array_filter($voisins, static fn($n) => $n >= 0 && $n <= $dernier);
    sort($voisins);
    $url = static fn(int $n) => Url::fromRoute('partotheque.valider', [], ['query' => $n ? ['page' => $n] : []])->toString();
    $debuts = [];
    $compte = 0;
    foreach ($pages as $n => $lignes) {
      $debuts[$n] = [$compte + 1, $compte + count($lignes)];
      $compte += count($lignes);
    }
    $liens = [];
    $avant = -1;
    foreach ($voisins as $n) {
      if ($n > $avant + 1) {
        $liens[] = ['ellipse' => TRUE];
      }
      $liens[] = ['n' => $n + 1, 'url' => $url($n), 'actuelle' => $n === $page, 'plage' => $debuts[$n][0] . '–' . $debuts[$n][1]];
      $avant = $n;
    }
    return [
      '#type' => 'inline_template',
      '#template' => '<nav class="pages" aria-label="Pages"><span class="pages-plage" title="Partitions affichées / partitions à valider">{{ plage }} / {{ total }}</span><span class="pages-liens">'
        . '{% if precedent %}<a href="{{ precedent }}" rel="prev" aria-label="Page précédente">‹</a>{% else %}<span class="inactif" aria-hidden="true">‹</span>{% endif %}'
        . '{% for l in liens %}{% if l.ellipse %}<span class="ellipse">…</span>{% elseif l.actuelle %}<strong aria-current="page" title="{{ l.plage }}">{{ l.n }}</strong>{% else %}<a href="{{ l.url }}" title="{{ l.plage }}">{{ l.n }}</a>{% endif %}{% endfor %}'
        . '{% if suivant %}<a href="{{ suivant }}" rel="next" aria-label="Page suivante">›</a>{% else %}<span class="inactif" aria-hidden="true">›</span>{% endif %}'
        . '</span></nav>',
      '#context' => [
        'liens' => $liens,
        'precedent' => $page > 0 ? $url($page - 1) : NULL,
        'suivant' => $page < $dernier ? $url($page + 1) : NULL,
        'total' => $total,
        'plage' => $debuts[$page][0] . '–' . $debuts[$page][1],
      ],
    ];
  }

  /**
   * Découpe les lignes (déjà groupées par titre) en pages de self::MAX au plus.
   *
   * Une œuvre n'est pas coupée entre deux pages, sauf si elle dépasse à elle seule une page.
   *
   * @return array<int, array>
   */
  private static function pages(array $rows): array {
    $groupes = [];
    foreach ($rows as $id => $row) {
      $groupes[$row[0]][$id] = $row;
    }
    $pages = [[]];
    foreach ($groupes as $groupe) {
      foreach (array_chunk($groupe, self::MAX, TRUE) as $morceau) {
        $courante = &$pages[count($pages) - 1];
        if ($courante && count($courante) + count($morceau) > self::MAX) {
          $pages[] = [];
          $courante = &$pages[count($pages) - 1];
        }
        $courante += $morceau;
        unset($courante);
      }
    }
    return $pages;
  }

  /**
   * Œuvre existante, ou nouveau titre plus fréquent, proche de ce titre : [valeur, libellé].
   */
  private function proche(string $value, string $title, array $existing, array $labels, array $counts): ?array {
    foreach ($existing as $cle => $nom) {
      if (PupitreGuesser::proches($title, $nom)) {
        return [$cle, $nom];
      }
    }
    foreach ($labels as $cle => $nom) {
      // Vers le groupe le plus fourni (à égalité, le premier par ordre alphabétique) : une seule proposition par paire.
      $avant = ($counts[$cle] <=> $counts[$value]) ?: strnatcasecmp($title, $nom);
      if ($cle !== $value && str_starts_with((string) $cle, 't:') && $avant > 0 && PupitreGuesser::proches($title, $nom)) {
        return [$cle, $nom];
      }
    }
    return NULL;
  }

  /**
   * « Rattacher » : les partitions du groupe prennent l'œuvre ou le titre proposé.
   */
  public function rattacher(array &$form, FormStateInterface $form_state): void {
    $trigger = $form_state->getTriggeringElement();
    $cible = (string) ($trigger['#cible'] ?? '');
    $drafts = $this->drafts();
    $oeuvre = str_starts_with($cible, 'o:') ? $this->entityTypeManager->getStorage('node')->load(substr($cible, 2)) : NULL;
    $n = 0;
    foreach ((array) ($trigger['#groupe'] ?? []) as $id) {
      $media = $drafts[$id] ?? NULL;
      // Une partition déjà publiée garde son œuvre jusqu'à la validation.
      if (!$media || $media->isPublished()) {
        continue;
      }
      if ($oeuvre) {
        $media->set('field_oeuvre', $oeuvre)->set('field_titre_propose', NULL);
      }
      elseif (str_starts_with($cible, 't:')) {
        $media->set('field_oeuvre', NULL)->set('field_titre_propose', mb_substr(substr($cible, 2), 0, 255));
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
   * « Garder » : l'œuvre proche prend ce titre, ou l'autre groupe passe sous ce titre.
   */
  public function garder(array &$form, FormStateInterface $form_state): void {
    $trigger = $form_state->getTriggeringElement();
    $cible = (string) ($trigger['#cible'] ?? '');
    $titre = mb_substr(trim((string) ($trigger['#titre'] ?? '')), 0, 255);
    if ($titre === '') {
      return;
    }
    if (str_starts_with($cible, 'o:') && $oeuvre = $this->entityTypeManager->getStorage('node')->load(substr($cible, 2))) {
      $ancien = (string) $oeuvre->label();
      $oeuvre->setTitle($titre)->save();
      // Les partitions de ce groupe retrouvent l'œuvre par son nouveau titre.
      $this->messenger()->addStatus("L’œuvre « $ancien » s’appelle maintenant « $titre ». Les partitions restent à valider.");
      return;
    }
    $drafts = $this->drafts();
    $n = 0;
    foreach ((array) ($trigger['#groupe'] ?? []) as $id) {
      $media = $drafts[$id] ?? NULL;
      if ($media && !$media->isPublished()) {
        $media->set('field_oeuvre', NULL)->set('field_titre_propose', $titre)->save();
        $n++;
      }
    }
    $this->messenger()->addStatus($this->formatPlural($n, '1 partition rangée sous « @t ».', '@count partitions rangées sous « @t ».', ['@t' => $titre]) . ' Elles restent à valider.');
  }

  private function row(MediaInterface $media, string $title, array $titles, array $pupitres): array {
    $file = $media->get('field_media_document')->entity;
    $ids = array_column($media->get('field_pupitres')->getValue(), 'target_id');
    // Plusieurs pupitres : « Plusieurs pupitres… » et des cases à cocher.
    $current = match (count($ids)) {0 => '', 1 => (string) reset($ids), default => 'plusieurs'};
    $choix = ($ids ? [] : ['' => '– Choisir –']) + $pupitres + ['plusieurs' => '+ Plusieurs pupitres…'];
    if (str_starts_with($title, 't:')) {
      // Seulement le titre lu dans ce fichier, pas ceux des autres.
      $titles = [$title => substr($title, 2) . ' (nouveau)'] + $titles;
    }
    $hidden = ['#title_display' => 'invisible'];
    return [
      'choix' => ['#type' => 'checkbox', '#title' => 'Cocher ' . $file?->getFilename()] + $hidden,
      'fichier' => [
        'lien' => [
          '#type' => 'link',
          '#title' => $file?->getFilename() ?? 'Fichier manquant',
          '#url' => $file ? $this->fileUrlGenerator->generate($file->getFileUri()) : Url::fromRoute('<nolink>'),
          '#attributes' => ['target' => '_blank'],
        ],
        'publiee' => $media->isPublished() ? ['#markup' => '<div class="description">Déjà publiée, sans pupitre</div>'] : [],
      ],
      'titre' => [
        'choix' => ['#type' => 'select', '#title' => 'Titre', '#options' => $titles, '#default_value' => $title, '#attributes' => ['data-champ' => 'titre']] + $hidden,
        'nouveau' => [
          '#type' => 'container', '#attributes' => ['data-nouveau' => 'titre', 'data-si' => 'nouveau'],
          'nom' => ['#type' => 'textfield', '#title' => 'Nouveau titre', '#maxlength' => 255, '#size' => 20],
        ],
      ],
      'pupitre' => [
        'choix' => ['#type' => 'select', '#title' => 'Pupitre', '#options' => $choix, '#default_value' => $current, '#attributes' => ['data-champ' => 'pupitre']] + $hidden,
        'plusieurs' => [
          '#type' => 'container', '#attributes' => ['data-nouveau' => 'pupitre', 'data-si' => 'plusieurs', 'class' => ['plusieurs']],
          'cases' => ['#type' => 'checkboxes', '#title' => 'Pupitres', '#options' => $pupitres, '#default_value' => count($ids) > 1 ? $ids : []] + $hidden,
        ],
      ],
      'valider' => ['#type' => 'submit', '#value' => 'Valider', '#name' => 'valider_' . $media->id(), '#action' => 'valider', '#ligne' => $media->id()],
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
    if ($trigger['#action'] !== 'valider') {
      return;
    }
    foreach ($targets as $id) {
      $row = $form_state->getValue(['lignes', $id]);
      if ($row['titre']['choix'] === 'nouveau' && PupitreGuesser::key($row['titre']['nouveau']['nom']) === '') {
        $form_state->setErrorByName("lignes][$id][titre][nouveau][nom", 'Écrivez le nouveau titre.');
      }
      if (!self::pupitres($row)) {
        $champ = $row['pupitre']['choix'] === 'plusieurs' ? 'pupitre][plusieurs][cases' : 'pupitre][choix';
        $form_state->setErrorByName("lignes][$id][$champ", $row['pupitre']['choix'] === 'plusieurs' ? 'Cochez au moins un pupitre.' : 'Choisissez le pupitre.');
      }
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $action = $form_state->getTriggeringElement()['#action'] ?? 'garder';
    $targets = $action === 'garder' ? [] : $this->targets($form_state);
    $drafts = $this->drafts();
    $done = 0;
    $hidden = [];
    foreach ($form_state->getValue('lignes') ?? [] as $id => $row) {
      // Déjà traitée dans un autre onglet, ou ligne de titre du tableau.
      if (!isset($drafts[$id], $row['titre']['choix'])) {
        continue;
      }
      $media = $drafts[$id];
      $chosen = in_array((int) $id, $targets, TRUE);
      if ($chosen && $action === 'supprimer') {
        $media->delete();
        $done++;
        continue;
      }
      // Les saisies des autres lignes sont gardées aussi.
      $avant = $media->get('field_oeuvre')->target_id;
      $this->fill($media, $row);
      if (!$chosen && $media->isPublished() && $media->get('field_oeuvre')->isEmpty()) {
        // Déjà publiée : elle garde son œuvre tant que le nouveau titre n'est pas validé.
        $media->set('field_oeuvre', $avant)->set('field_titre_propose', NULL);
      }
      if ($chosen) {
        $oeuvre = $this->publish($media);
        if (!Concerts::visible($oeuvre)) {
          $hidden[$oeuvre->id()] = $oeuvre->label();
        }
        $done++;
      }
      $media->save();
    }
    $left = count($this->drafts());
    $rest = $left ? " Il en reste $left à valider." : '';
    $this->messenger()->addStatus(match ($action) {
      'valider' => $this->formatPlural($done, '1 partition validée.', '@count partitions validées.') . $rest,
      'supprimer' => $this->formatPlural($done, '1 fichier supprimé.', '@count fichiers supprimés.') . $rest,
      default => 'Modifications enregistrées.' . $rest,
    });
    if ($hidden) {
      $this->messenger()->addWarning(Concerts::avertissement($hidden));
    }
  }

  /**
   * Pupitres choisis sur une ligne : un seul, ou les cases cochées.
   *
   * @return string[]
   */
  private static function pupitres(array $row): array {
    $choix = (string) $row['pupitre']['choix'];
    if ($choix === 'plusieurs') {
      return array_values(array_map('strval', array_filter($row['pupitre']['plusieurs']['cases'] ?? [])));
    }
    return $choix === '' ? [] : [$choix];
  }

  /**
   * Recopie les choix d'une ligne dans le brouillon.
   */
  private function fill(MediaInterface $media, array $row): void {
    $media->set('field_pupitres', self::pupitres($row));

    $new = trim($row['titre']['nouveau']['nom']);
    [$oeuvre, $title] = match (TRUE) {
      str_starts_with($row['titre']['choix'], 'o:') => [substr($row['titre']['choix'], 2), NULL],
      str_starts_with($row['titre']['choix'], 't:') => [NULL, substr($row['titre']['choix'], 2)],
      default => [NULL, $new !== '' ? $new : NULL],
    };
    $media->set('field_oeuvre', $oeuvre)->set('field_titre_propose', $title);
  }

  /**
   * Crée ou retrouve l'œuvre et publie.
   */
  private function publish(MediaInterface $media): NodeInterface {
    $oeuvre = $this->titres->rattacher($media, $media->get('field_oeuvre')->entity, (string) $media->get('field_titre_propose')->value);
    $media->setPublished();
    return $oeuvre;
  }

  /**
   * @return int[]
   */
  private function targets(FormStateInterface $form_state): array {
    $line = $form_state->getTriggeringElement()['#ligne'] ?? NULL;
    if ($line !== NULL) {
      return [(int) $line];
    }
    return array_keys(array_filter($form_state->getValue('lignes') ?? [], static fn($row) => !empty($row['choix'])));
  }

  /**
   * @return \Drupal\media\MediaInterface[]
   */
  private function drafts(): array {
    return $this->entityTypeManager->getStorage('media')->loadMultiple($this->brouillons->ids());
  }

}
