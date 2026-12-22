<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileUrlGeneratorInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\media\MediaInterface;
use Drupal\ohape_partitions\Concerts;
use Drupal\ohape_partitions\PupitreGuesser;
use Drupal\ohape_partitions\Titres;

/**
 * Tableau des partitions à valider (médias non publiés).
 *
 * Valeurs des listes : « o:12 » œuvre existante, « t:Titre » titre proposé,
 * « nouveau » saisie libre. Le concert choisi s'ajoute à ceux de l'œuvre.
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
    protected Concerts $concerts,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_valider';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#cache']['max-age'] = 0;
    $drafts = $this->drafts();
    if (!$drafts) {
      $form['vide'] = [
        '#type' => 'inline_template',
        '#template' => '<p>Rien à valider pour le moment.</p><p><a class="button" href="{{ url }}">Envoyer des PDF</a></p>',
        '#context' => ['url' => Url::fromRoute('ohape_partitions.envoi')->toString()],
      ];
      return $form;
    }
    $total = count($drafts);

    // Titre proposé pour chaque ligne ; il a pu être créé entre-temps.
    $rows = $proposed = [];
    foreach ($drafts as $id => $media) {
      $title = trim((string) $media->get('field_titre_propose')->value);
      $oeuvre = $media->get('field_oeuvre')->entity ?? ($title !== '' ? $this->titres->find($title) : NULL);
      $value = match (TRUE) {
        (bool) $oeuvre => 'o:' . $oeuvre->id(),
        $title !== '' => 't:' . $title,
        default => 'nouveau',
      };
      if (str_starts_with($value, 't:')) {
        $proposed[$value] = $title . ' (nouveau)';
      }
      $rows[$id] = [$value, $oeuvre ? (string) $oeuvre->label() : $title];
    }
    uksort($rows, static fn($a, $b) => strnatcasecmp($rows[$a][1], $rows[$b][1]) ?: $a <=> $b);
    $rows = array_slice($rows, 0, self::MAX, TRUE);

    $existing = $programmes = [];
    $concerts = $this->concerts->options();
    foreach ($this->titres->oeuvres() as $oeuvre) {
      $existing['o:' . $oeuvre->id()] = (string) $oeuvre->label();
      $programmes['o:' . $oeuvre->id()] = array_values(array_intersect_key($concerts, array_flip(array_column($oeuvre->get('field_concerts')->getValue(), 'target_id'))));
    }
    $titles = array_filter(['Titres lus dans les fichiers' => $proposed, 'Œuvres existantes' => $existing]) + ['nouveau' => '+ Nouveau titre…'];
    $concertOptions = ['' => 'Aucun ajout'] + $concerts + ['nouveau' => '+ Nouveau concert…'];
    $pupitres = [];
    foreach ($this->entityTypeManager->getStorage('taxonomy_term')->loadTree('pupitre') as $term) {
      $pupitres[$term->tid] = $term->name;
    }

    $form['#attributes']['class'][] = 'validation';
    $form['#attached']['library'][] = 'ohape_partitions/valider';
    $form['#attached']['drupalSettings']['ohapeProgrammes'] = $programmes;

    // En premier : la touche Entrée enregistre, elle ne valide rien.
    $form['actions'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['form-actions']],
      'garder' => ['#type' => 'submit', '#value' => 'Enregistrer sans valider', '#attributes' => ['class' => ['button--secondary']]],
      'valider' => ['#type' => 'submit', '#value' => 'Valider les lignes cochées', '#name' => 'valider_lot', '#action' => 'valider'],
      'supprimer' => [
        '#type' => 'submit', '#value' => 'Supprimer les lignes cochées', '#name' => 'supprimer_lot', '#action' => 'supprimer',
        '#attributes' => ['class' => ['button--danger'], 'data-confirmer' => 'Supprimer définitivement les fichiers cochés ?'],
      ],
    ];
    $form['lot'] = [
      '#type' => 'inline_template',
      '#template' => '<div class="lot" data-lot-barre hidden><strong data-lot-compte></strong><div><label>Concert <select data-lot="concert"></select></label></div><div><label>Titre <select data-lot="titre"></select></label></div><div><label>Pupitre <select data-lot="pupitre"></select></label></div></div>',
    ];
    if ($total > self::MAX) {
      $form['reste'] = ['#markup' => '<p>Les ' . self::MAX . ' premières partitions sur ' . $total . ' sont affichées. Les suivantes apparaîtront au fur et à mesure.</p>'];
    }

    $form['lignes'] = [
      '#type' => 'table',
      '#tree' => TRUE,
      '#header' => [
        ['data' => ['#type' => 'inline_template', '#template' => '<input type="checkbox" data-cocher="tout" aria-label="Tout cocher">']],
        'Fichier', 'Concert', 'Titre', 'Pupitre', '',
      ],
    ];
    $group = NULL;
    $counts = array_count_values(array_column($rows, 0));
    foreach ($rows as $id => [$value, $title]) {
      if ($value !== $group) {
        $group = $value;
        $form['lignes']["g$id"] = [
          '#attributes' => ['class' => ['groupe']],
          'titre' => [
            '#type' => 'inline_template',
            '#template' => '<label><input type="checkbox" data-cocher="{{ g }}"> {{ t }} <span>({{ n }})</span></label>',
            '#context' => ['g' => "g$id", 't' => $title !== '' ? $title : 'Titre non reconnu', 'n' => $counts[$value]],
            '#wrapper_attributes' => ['colspan' => 6],
          ],
        ];
        $groupId = "g$id";
      }
      $form['lignes'][$id] = $this->row($drafts[$id], $value, $titles, $concertOptions, $pupitres) + ['#attributes' => ['data-ligne' => $groupId]];
    }
    return $form;
  }

  private function row(MediaInterface $media, string $title, array $titles, array $concerts, array $pupitres): array {
    $file = $media->get('field_media_document')->entity;
    $ids = array_column($media->get('field_pupitres')->getValue(), 'target_id');
    $current = implode('-', $ids);
    if (count($ids) > 1) {
      $pupitres = [$current => implode(' + ', array_intersect_key($pupitres, array_flip($ids)))] + $pupitres;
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
        'partie' => ['#type' => 'textfield', '#title' => 'Nom affiché', '#default_value' => $media->label(), '#maxlength' => 255, '#size' => 20],
      ],
      'concert' => [
        'choix' => ['#type' => 'select', '#title' => 'Concert', '#options' => $concerts, '#default_value' => (string) $media->get('field_concert_propose')->target_id, '#attributes' => ['data-champ' => 'concert']] + $hidden,
        'nouveau' => [
          '#type' => 'container', '#attributes' => ['data-nouveau' => 'concert'],
          'nom' => ['#type' => 'textfield', '#title' => 'Nom du concert', '#maxlength' => 255, '#size' => 20],
          'date' => ['#type' => 'date', '#title' => 'Date'],
        ],
        'deja' => ['#type' => 'inline_template', '#template' => '<div class="description" data-deja></div>'],
      ],
      'titre' => [
        'choix' => ['#type' => 'select', '#title' => 'Titre', '#options' => $titles, '#default_value' => $title, '#attributes' => ['data-champ' => 'titre']] + $hidden,
        'nouveau' => [
          '#type' => 'container', '#attributes' => ['data-nouveau' => 'titre'],
          'nom' => ['#type' => 'textfield', '#title' => 'Nouveau titre', '#maxlength' => 255, '#size' => 20],
        ],
      ],
      'pupitre' => ['#type' => 'select', '#title' => 'Pupitre', '#options' => $pupitres, '#default_value' => $current, '#attributes' => ['data-champ' => 'pupitre']] + $hidden,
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
      if ($row['concert']['choix'] === 'nouveau' && (trim($row['concert']['nouveau']['nom']) === '' || !$row['concert']['nouveau']['date'])) {
        $form_state->setErrorByName("lignes][$id][concert][nouveau][nom", 'Indiquez le nom et la date du nouveau concert.');
      }
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $action = $form_state->getTriggeringElement()['#action'] ?? 'garder';
    $targets = $action === 'garder' ? [] : $this->targets($form_state);
    $drafts = $this->drafts();
    $done = 0;
    foreach ($form_state->getValue('lignes') ?? [] as $id => $row) {
      // Déjà traitée dans un autre onglet, ou ligne de titre du tableau.
      if (!isset($drafts[$id], $row['titre']['choix'])) {
        continue;
      }
      $media = $drafts[$id];
      $chosen = in_array((int) $id, $targets, TRUE);
      if ($chosen && $action === 'supprimer') {
        $file = $media->get('field_media_document')->entity;
        $media->delete();
        $file?->delete();
        $done++;
        continue;
      }
      // Les saisies des autres lignes sont gardées aussi.
      $this->fill($media, $row);
      if ($chosen) {
        $this->publish($media);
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
  }

  /**
   * Recopie les choix d'une ligne dans le brouillon.
   */
  private function fill(MediaInterface $media, array $row): void {
    if (trim($row['fichier']['partie']) !== '') {
      $media->setName(trim($row['fichier']['partie']));
    }
    $media->set('field_pupitres', explode('-', (string) $row['pupitre']));

    $new = trim($row['titre']['nouveau']['nom']);
    [$oeuvre, $title] = match (TRUE) {
      str_starts_with($row['titre']['choix'], 'o:') => [substr($row['titre']['choix'], 2), NULL],
      str_starts_with($row['titre']['choix'], 't:') => [NULL, substr($row['titre']['choix'], 2)],
      default => [NULL, $new !== '' ? $new : NULL],
    };
    $media->set('field_oeuvre', $oeuvre)->set('field_titre_propose', $title);

    $concert = $row['concert']['choix'];
    if ($concert === 'nouveau') {
      $name = trim($row['concert']['nouveau']['nom']);
      $date = $row['concert']['nouveau']['date'];
      $concert = $name !== '' && $date ? $this->concerts->findOrCreate($name, $date) : NULL;
    }
    $media->set('field_concert_propose', $concert ?: NULL);
  }

  /**
   * Crée ou retrouve l'œuvre, lui ajoute le concert et publie.
   */
  private function publish(MediaInterface $media): void {
    $title = (string) $media->get('field_titre_propose')->value;
    $oeuvre = $media->get('field_oeuvre')->entity ?? $this->titres->find($title)
      ?? $this->entityTypeManager->getStorage('node')->create(['type' => 'oeuvre', 'title' => $title, 'uid' => $this->currentUser()->id()]);
    $concert = $media->get('field_concert_propose')->target_id;
    if ($concert && !in_array($concert, array_column($oeuvre->get('field_concerts')->getValue(), 'target_id'))) {
      $oeuvre->get('field_concerts')->appendItem($concert);
    }
    if ($file = $media->get('field_media_document')->entity) {
      $this->titres->remember($oeuvre, [PupitreGuesser::parse($file->getFilename())['titre']]);
    }
    $oeuvre->save();
    $media->set('field_oeuvre', $oeuvre)->set('field_titre_propose', NULL)->set('field_concert_propose', NULL)->setPublished();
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
    $storage = $this->entityTypeManager->getStorage('media');
    return $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'partition')->condition('status', 0)->sort('mid')->execute());
  }

}
