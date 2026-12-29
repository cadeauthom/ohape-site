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
      '#markup' => '<p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a href="' . Url::fromRoute('view.partitions.page')->toString() . '">Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Un lien vaut ' . Partages::JOURS_MAX . ' jours au plus ; « Prolonger » repart d’aujourd’hui. Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip, comme ceux qui contiennent une partition supprimée du site.</p>',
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
        'libelle' => $lien->libelle !== '' ? $lien->libelle : '–',
        'taille' => ByteSizeMarkup::create((int) $lien->taille),
        'contenu' => ['data' => $this->contenu($lien)],
        'cree' => $this->dateFormatter->format((int) $lien->cree, 'custom', 'd/m/Y'),
        'expire' => $this->dateFormatter->format((int) $lien->expire, 'custom', 'd/m/Y H:i'),
        'telechargements' => $lien->telechargements . ' / ' . $lien->max,
        'lien' => ['data' => $ouvert ? [
          '#type' => 'inline_template',
          '#template' => '<span class="copier"><input type="text" readonly value="{{ url }}" aria-label="Lien pour {{ nom }}" data-copier><button type="button" class="button button--small" data-copier-bouton>Copier</button></span>',
          '#context' => ['url' => $url, 'nom' => $lien->libelle ?: 'ce partage'],
        ] : ['#markup' => $lien->telechargements >= $lien->max ? 'Épuisé' : 'Expiré']],
      ];
    }
    $form['liens'] = [
      '#type' => 'tableselect',
      // Classes des titres : largeur des colonnes (CSS, tableau à colonnes fixes).
      '#header' => [
        'libelle' => ['data' => 'Pour qui', 'class' => ['col-qui']],
        'taille' => ['data' => 'Taille', 'class' => ['col-taille']],
        'contenu' => ['data' => 'Partitions', 'class' => ['col-contenu']],
        'cree' => ['data' => 'Créé le', 'class' => ['col-cree']],
        'expire' => ['data' => 'Valable jusqu’au', 'class' => ['col-expire']],
        'telechargements' => ['data' => 'Téléchargements', 'class' => ['col-nombre']],
        'lien' => ['data' => 'Lien', 'class' => ['col-lien']],
      ],
      '#options' => $options,
      '#js_select' => TRUE,
    ];
    $form['place'] = [
      '#markup' => '<p class="description">Place occupée par les zips : ' . ByteSizeMarkup::create($total) . ' sur ' . ByteSizeMarkup::create(Partages::PLACE_MAX) . '.</p>',
    ];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['jours'] = [
      '#type' => 'number',
      '#title' => 'Prolonger de (jours)',
      '#default_value' => Partages::JOURS_DEFAUT,
      '#min' => 1,
      '#max' => Partages::JOURS_MAX,
      '#size' => 3,
    ];
    $form['actions']['prolonger'] = [
      '#type' => 'submit',
      '#value' => 'Prolonger les liens cochés',
      '#name' => 'prolonger',
      '#submit' => ['::prolonger'],
    ];
    $form['actions']['supprimer'] = [
      '#type' => 'submit',
      '#value' => 'Supprimer les liens cochés',
      '#button_type' => 'danger',
      '#name' => 'supprimer',
    ];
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
   * Noms des PDF du lien, sans lien vers eux.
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
      '#template' => '<details><summary>{{ n }} partition(s)</summary><ul>{% for nom in noms %}<li>{{ nom }}</li>{% endfor %}</ul></details>',
      '#context' => ['n' => $lien->nombre, 'noms' => $noms],
    ];
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $bouton = $form_state->getTriggeringElement()['#name'] ?? '';
    if (in_array($bouton, ['supprimer', 'prolonger'], TRUE) && !array_filter((array) $form_state->getValue('liens'))) {
      $form_state->setErrorByName('liens', 'Cochez au moins un lien.');
    }
    $jours = (int) $form_state->getValue('jours');
    if ($bouton === 'prolonger' && ($jours < 1 || $jours > Partages::JOURS_MAX)) {
      $form_state->setErrorByName('jours', 'Entre 1 et ' . Partages::JOURS_MAX . ' jours.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $n = $this->partages->supprimer(array_keys(array_filter((array) $form_state->getValue('liens'))));
    $this->messenger()->addStatus("$n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.");
  }

  public function prolonger(array &$form, FormStateInterface $form_state): void {
    $jours = (int) $form_state->getValue('jours');
    $n = $this->partages->prolonger(array_keys(array_filter((array) $form_state->getValue('liens'))), $jours);
    $fin = $this->dateFormatter->format($this->time->getRequestTime() + $jours * 86400, 'custom', 'd/m/Y H:i');
    $this->messenger()->addStatus("$n lien(s) valable(s) jusqu’au $fin. Un lien épuisé reste épuisé : créez-en un nouveau.");
  }

  public function nettoyer(array &$form, FormStateInterface $form_state): void {
    $n = $this->partages->nettoyer();
    $this->messenger()->addStatus("$n lien(s) expiré(s) ou épuisé(s) supprimé(s).");
  }

}
