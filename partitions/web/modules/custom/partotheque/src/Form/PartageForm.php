<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\Core\Url;
use Drupal\partotheque\Partages;
use Drupal\partotheque\Zip;

/**
 * Crée un lien de partage pour les partitions choisies dans la liste.
 */
final class PartageForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected readonly EntityTypeManagerInterface $entityTypeManager,
    protected readonly Partages $partages,
  ) {}

  public function getFormId(): string {
    return 'partotheque_partage';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $query = $this->getRequest()->query;
    // Cases cochées, sinon toute la liste affichée.
    $ids = Zip::ids($query->all()['ids'] ?? explode(',', $query->getString('tout')));
    $ids = $form_state->getValue('ids') ? explode(',', $form_state->getValue('ids')) : $ids;
    $medias = array_filter(
      $this->entityTypeManager->getStorage('media')->loadMultiple(array_slice($ids, 0, Zip::MAX + 1)),
      static fn($media) => $media->bundle() === 'partition' && $media->isPublished() && $media->access('view'),
    );
    if (!$medias) {
      return ['vide' => ['#markup' => '<p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>']];
    }
    if (count($ids) > Zip::MAX) {
      return ['vide' => ['#markup' => '<p>Un lien contient au maximum ' . Zip::MAX . ' partitions. Choisissez un concert ou un pupitre.</p>']];
    }

    $oeuvres = [];
    $taille = 0;
    foreach ($medias as $media) {
      $oeuvres[(string) $media->get('field_oeuvre')->entity?->label()][] = $media->label();
      $taille += (int) $media->get('field_media_document')->entity?->getSize();
    }
    ksort($oeuvres, SORT_NATURAL | SORT_FLAG_CASE);
    $form['resume'] = [
      '#type' => 'inline_template',
      '#template' => '<p>{{ n }} partition(s), {{ taille }}. Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.</p><details><summary>Contenu</summary><ul>{% for titre, noms in oeuvres %}<li><strong>{{ titre ?: "Sans titre" }}</strong> : {{ noms|join(", ") }}</li>{% endfor %}</ul></details>',
      '#context' => ['n' => count($medias), 'taille' => ByteSizeMarkup::create($taille), 'oeuvres' => $oeuvres],
    ];
    $form['ids'] = ['#type' => 'hidden', '#value' => implode(',', array_keys($medias))];
    $form['libelle'] = [
      '#type' => 'textfield',
      '#title' => 'Pour qui',
      '#description' => 'Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».',
      '#maxlength' => 255,
    ];
    $form['jours'] = [
      '#type' => 'number',
      '#title' => 'Valable pendant (jours)',
      '#description' => 'Jusqu’à minuit du dernier jour.',
      '#default_value' => Partages::JOURS_DEFAUT,
      '#min' => 1,
      '#max' => Partages::JOURS_MAX,
      '#required' => TRUE,
    ];
    $form['max'] = [
      '#type' => 'number',
      '#title' => 'Nombre de téléchargements',
      '#default_value' => Partages::TELECHARGEMENTS_DEFAUT,
      '#min' => 1,
      '#max' => Partages::TELECHARGEMENTS_MAX,
      '#required' => TRUE,
    ];
    $form['avertissement'] = [
      '#markup' => '<p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>',
    ];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['submit'] = ['#type' => 'submit', '#value' => 'Créer le lien'];
    $form['actions']['annuler'] = [
      '#type' => 'link',
      '#title' => 'Annuler',
      '#url' => Url::fromRoute('view.partitions.page'),
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $jours = (int) $form_state->getValue('jours');
    if ($jours < 1 || $jours > Partages::JOURS_MAX) {
      $form_state->setErrorByName('jours', 'Entre 1 et ' . Partages::JOURS_MAX . ' jours.');
    }
    $max = (int) $form_state->getValue('max');
    if ($max < 1 || $max > Partages::TELECHARGEMENTS_MAX) {
      $form_state->setErrorByName('max', 'Entre 1 et ' . Partages::TELECHARGEMENTS_MAX . ' téléchargements.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $ids = Zip::ids(explode(',', (string) $form_state->getValue('ids')));
    [$jeton, $erreur] = $this->partages->creer($ids, (string) $form_state->getValue('libelle'), (int) $form_state->getValue('jours'), (int) $form_state->getValue('max'));
    if ($erreur) {
      $this->messenger()->addError($erreur);
      $form_state->setRebuild();
      return;
    }
    // Le retour vers la liste des partitions, transmis par sa barre, ne sert pas ici.
    $this->getRequest()->query->remove('destination');
    $this->messenger()->addStatus('Lien créé : copiez-le ci-dessous et envoyez-le.');
    $form_state->setRedirect('partotheque.partages', [], ['fragment' => 'lien-' . substr($jeton, 0, 8)]);
  }

}
