<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\Datetime\DateFormatterInterface;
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
  ) {}

  public function getFormId(): string {
    return 'partotheque_partages';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'partages';
    $form['#cache']['max-age'] = 0;
    $form['aide'] = [
      '#markup' => '<p>Un lien de partage donne un zip de partitions à une personne sans compte (chef invité, musicien remplaçant…). Pour en créer un, cochez des partitions dans <a href="' . Url::fromRoute('view.partitions.page')->toString() . '">Partitions</a> (ou filtrez la liste), puis « Créer un lien de partage ». Les liens expirés ou épuisés sont effacés automatiquement, avec leur zip.</p>',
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
        'contenu' => $lien->nombre . ' partition(s), ' . ByteSizeMarkup::create((int) $lien->taille),
        'cree' => $this->dateFormatter->format((int) $lien->cree, 'custom', 'd/m/Y'),
        'expire' => $this->dateFormatter->format((int) $lien->expire, 'custom', 'd/m/Y H:i'),
        'telechargements' => $lien->telechargements . ' / ' . $lien->max,
        'lien' => ['data' => $ouvert ? [
          '#type' => 'inline_template',
          '#template' => '<input type="text" readonly value="{{ url }}" aria-label="Lien pour {{ nom }}" data-copier>',
          '#context' => ['url' => $url, 'nom' => $lien->libelle ?: 'ce partage'],
        ] : ['#markup' => $lien->telechargements >= $lien->max ? 'Épuisé' : 'Expiré']],
      ];
    }
    $form['liens'] = [
      '#type' => 'tableselect',
      '#header' => [
        'libelle' => 'Pour qui',
        'contenu' => 'Contenu',
        'cree' => 'Créé le',
        'expire' => 'Valable jusqu’au',
        'telechargements' => 'Téléchargements',
        'lien' => 'Lien',
      ],
      '#options' => $options,
      '#js_select' => TRUE,
    ];
    $form['place'] = [
      '#markup' => '<p class="description">Place occupée par les zips : ' . ByteSizeMarkup::create($total) . '.</p>',
    ];
    $form['actions'] = ['#type' => 'actions'];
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

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (($form_state->getTriggeringElement()['#name'] ?? '') === 'supprimer' && !array_filter((array) $form_state->getValue('liens'))) {
      $form_state->setErrorByName('liens', 'Cochez au moins un lien.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $n = $this->partages->supprimer(array_keys(array_filter((array) $form_state->getValue('liens'))));
    $this->messenger()->addStatus("$n lien(s) supprimé(s), avec leur zip. Ces adresses ne marchent plus.");
  }

  public function nettoyer(array &$form, FormStateInterface $form_state): void {
    $n = $this->partages->nettoyer();
    $this->messenger()->addStatus("$n lien(s) expiré(s) ou épuisé(s) supprimé(s).");
  }

}
