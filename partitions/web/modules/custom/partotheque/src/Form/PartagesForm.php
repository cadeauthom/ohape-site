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
use Drupal\partotheque\Partages;

/**
 * Liens de partage : liste, copie du lien, suppression.
 */
final class PartagesForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected readonly Partages $partages,
    protected readonly DateFormatterInterface $dateFormatter,
    protected readonly TimeInterface $time,
    protected readonly EntityTypeManagerInterface $entityTypeManager,
  ) {}

  public function getFormId(): string {
    return 'partotheque_partages';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'partages';
    $form['#cache']['max-age'] = 0;
    $form['aide'] = [
      '#markup' => '<p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a href="' . Url::fromRoute('view.partitions.page')->toString() . '">Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut jusqu’à minuit de son dernier jour, ' . Partages::JOURS_MAX . ' jours au plus ; « Prolonger » repart d’aujourd’hui, « Autoriser » repart du nombre de téléchargements déjà faits. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>',
    ];
    $liens = $this->partages->tous();
    if (!$liens) {
      $form['vide'] = ['#markup' => '<p>Aucun lien de partage.</p>'];
      return $form;
    }

    $options = [];
    $total = 0;
    foreach ($liens as $id => $lien) {
      $ouvert = $this->partages->ouvert($lien);
      $url = Url::fromRoute('partotheque.partage', ['jeton' => $lien->jeton], ['absolute' => TRUE])->toString();
      $total += (int) $lien->taille;
      $options[$id] = [
        '#attributes' => ['id' => 'lien-' . substr($lien->jeton, 0, 8), 'class' => [$ouvert ? 'ouvert' : 'ferme']],
        'libelle' => ['data' => $this->contenu($lien)],
        'taille' => ByteSizeMarkup::create((int) $lien->taille),
        'cree' => $this->dateFormatter->format((int) $lien->cree, 'custom', 'd/m/Y'),
        'expire' => $this->dateFormatter->format(Partages::dernierJour($lien), 'custom', 'd/m/Y'),
        'telechargements' => $lien->telechargements . ' / ' . $lien->max,
        'lien' => ['data' => $ouvert ? [
          '#type' => 'inline_template',
          '#template' => '<span class="copier"><input type="text" readonly value="{{ url }}" aria-label="Lien pour {{ nom }}" data-copier><button type="button" class="button button--small" data-copier-bouton>Copier</button></span>',
          '#context' => ['url' => $url, 'nom' => $lien->libelle ?: 'ce partage'],
        ] : ['#markup' => $lien->telechargements >= $lien->max ? 'Épuisé' : 'Expiré']],
      ];
    }
    // Une barre collée en haut, comme sur les pages Musiciens et Partitions :
    // les boutons ne s'activent qu'avec des liens cochés.
    $bouton = static fn(string $nom, string $libelle, string $type = 'secondary') => [
      '#type' => 'submit',
      '#value' => $libelle,
      '#name' => $nom,
      '#button_type' => $type,
      '#attributes' => ['data-partages-bouton' => $libelle],
    ];
    $nombre = static fn(string $titre, int $defaut, int $max) => [
      '#type' => 'number',
      '#title' => $titre,
      '#default_value' => $defaut,
      '#min' => 1,
      '#max' => $max,
      '#size' => 4,
    ];
    $form['barre'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['barre', 'barre--partages']],
      'jours' => $nombre('Jours', Partages::JOURS_DEFAUT, Partages::JOURS_MAX),
      'prolonger' => ['#submit' => ['::prolonger']] + $bouton('prolonger', 'Prolonger'),
      'encore' => $nombre('Téléchargements', Partages::TELECHARGEMENTS_DEFAUT, Partages::TELECHARGEMENTS_MAX),
      'autoriser' => ['#submit' => ['::autoriser']] + $bouton('autoriser', 'Autoriser'),
      'supprimer' => $bouton('supprimer', 'Supprimer', 'danger'),
      'note' => ['#markup' => '<span data-partages-note role="status"></span>'],
    ];
    $form['liens'] = [
      '#type' => 'tableselect',
      // Classes des titres : largeur des colonnes (CSS, tableau à colonnes fixes).
      '#header' => [
        'libelle' => ['data' => 'Pour qui, partitions', 'class' => ['col-qui']],
        'taille' => ['data' => 'Taille', 'class' => ['col-taille']],
        'cree' => ['data' => 'Créé le', 'class' => ['col-cree']],
        'expire' => ['data' => 'Valable jusqu’au', 'class' => ['col-expire']],
        'telechargements' => ['data' => 'Téléchargements', 'class' => ['col-nombre']],
        'lien' => ['data' => 'Lien', 'class' => ['col-lien']],
      ],
      '#options' => $options,
      '#js_select' => TRUE,
      '#prefix' => '<div class="table-scroll">',
      '#suffix' => '</div>',
    ];
    $form['place'] = [
      '#markup' => '<p class="description">Place occupée par les zips : ' . ByteSizeMarkup::create($total) . ' sur ' . Partages::go(Partages::placeMax()) . '.</p>',
    ];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['nettoyer'] = [
      '#type' => 'submit',
      '#value' => 'Supprimer les liens expirés ou épuisés',
      '#name' => 'nettoyer',
      '#limit_validation_errors' => [],
      '#submit' => ['::nettoyer'],
    ];
    $form['#attached']['library'][] = 'partotheque/partages';
    return $form;
  }

  /**
   * Pour qui, puis les noms des PDF du lien, sans lien vers eux.
   */
  private function contenu(object $lien): array {
    $ids = array_filter(explode(',', (string) $lien->partitions));
    $noms = [];
    foreach ($this->entityTypeManager->getStorage('media')->loadMultiple($ids) as $media) {
      $noms[] = (string) $media->label();
    }
    natcasesort($noms);
    return [
      '#type' => 'inline_template',
      '#template' => '<strong>{{ libelle }}</strong><details><summary>{{ n }} partition(s)</summary><ul>{% for nom in noms %}<li>{{ nom }}</li>{% endfor %}</ul></details>',
      '#context' => ['libelle' => $lien->libelle !== '' ? $lien->libelle : '–', 'n' => $lien->nombre, 'noms' => $noms],
    ];
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $bouton = $form_state->getTriggeringElement()['#name'] ?? '';
    if (in_array($bouton, ['supprimer', 'prolonger', 'autoriser'], TRUE) && !array_filter((array) $form_state->getValue('liens'))) {
      $form_state->setErrorByName('liens', 'Cochez au moins un lien.');
    }
    $jours = (int) $form_state->getValue('jours');
    if ($bouton === 'prolonger' && ($jours < 1 || $jours > Partages::JOURS_MAX)) {
      $form_state->setErrorByName('jours', 'Entre 1 et ' . Partages::JOURS_MAX . ' jours.');
    }
    $encore = (int) $form_state->getValue('encore');
    if ($bouton === 'autoriser' && ($encore < 1 || $encore > Partages::TELECHARGEMENTS_MAX)) {
      $form_state->setErrorByName('encore', 'Entre 1 et ' . Partages::TELECHARGEMENTS_MAX . ' téléchargements.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $n = $this->partages->supprimer(array_keys(array_filter((array) $form_state->getValue('liens'))));
    $this->messenger()->addStatus("$n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.");
  }

  public function prolonger(array &$form, FormStateInterface $form_state): void {
    $jours = (int) $form_state->getValue('jours');
    $n = $this->partages->prolonger(array_keys(array_filter((array) $form_state->getValue('liens'))), $jours);
    $fin = $this->dateFormatter->format(Partages::dernierJour($this->partages->fin($jours)), 'custom', 'd/m/Y');
    $this->messenger()->addStatus("$n lien(s) valable(s) jusqu’au $fin inclus. Un lien épuisé le reste : « Autoriser » lui redonne des téléchargements.");
  }

  public function autoriser(array &$form, FormStateInterface $form_state): void {
    $encore = (int) $form_state->getValue('encore');
    $n = $this->partages->autoriser(array_keys(array_filter((array) $form_state->getValue('liens'))), $encore);
    $this->messenger()->addStatus("$n lien(s) : encore $encore téléchargement(s) chacun. Un lien expiré le reste : « Prolonger » lui redonne des jours.");
  }

  public function nettoyer(array &$form, FormStateInterface $form_state): void {
    $n = $this->partages->nettoyer();
    $this->messenger()->addStatus("$n lien(s) expiré(s) ou épuisé(s) supprimé(s).");
  }

}
