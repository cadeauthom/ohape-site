<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\Core\Url;
use Drupal\partotheque\Shares;
use Drupal\partotheque\Zip;

/**
 * Creates a share link for the sheets chosen in the list.
 */
final class ShareForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected readonly EntityTypeManagerInterface $entityTypeManager,
    protected readonly Shares $shares,
  ) {}

  public function getFormId(): string {
    return 'partotheque_share';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $query = $this->getRequest()->query;
    // Checked boxes, otherwise the whole displayed list.
    $ids = Zip::ids($query->all()['ids'] ?? explode(',', $query->getString('all')));
    $ids = $form_state->getValue('ids') ? explode(',', $form_state->getValue('ids')) : $ids;
    $medias = array_filter(
      $this->entityTypeManager->getStorage('media')->loadMultiple(array_slice($ids, 0, Zip::MAX + 1)),
      static fn($media) => $media->bundle() === 'sheet' && $media->isPublished() && $media->access('view'),
    );
    if (!$medias) {
      return ['empty' => ['#markup' => '<p>Aucune partition choisie : cochez-en dans la liste ou filtrez-la, puis « Créer un lien de partage ».</p>']];
    }
    if (count($ids) > Zip::MAX) {
      return ['empty' => ['#markup' => '<p>Un lien contient au maximum ' . Zip::MAX . ' partitions. Choisissez un concert ou un pupitre.</p>']];
    }

    $pieces = [];
    $size = 0;
    foreach ($medias as $media) {
      $pieces[(string) $media->get('field_piece')->entity?->label()][] = $media->label();
      $size += (int) $media->get('field_media_document')->entity?->getSize();
    }
    ksort($pieces, SORT_NATURAL | SORT_FLAG_CASE);
    $form['summary'] = [
      '#type' => 'inline_template',
      '#template' => '<p>{{ n }} partition(s), {{ size }}. Le zip est fabriqué maintenant : une partition modifiée ensuite ne change pas ce lien ; une partition supprimée du site supprime le lien.</p><details><summary>Contenu</summary><ul>{% for title, names in pieces %}<li><strong>{{ title ?: "Sans titre" }}</strong> : {{ names|join(", ") }}</li>{% endfor %}</ul></details>',
      '#context' => ['n' => count($medias), 'size' => ByteSizeMarkup::create($size), 'pieces' => $pieces],
    ];
    $form['ids'] = ['#type' => 'hidden', '#value' => implode(',', array_keys($medias))];
    $form['label'] = [
      '#type' => 'textfield',
      '#title' => 'Pour qui',
      '#description' => 'Visible seulement dans la liste des liens, par exemple « Chef invité, concert de juin ».',
      '#maxlength' => 255,
    ];
    $form['days'] = [
      '#type' => 'number',
      '#title' => 'Valable pendant (jours)',
      '#description' => 'Jusqu’à minuit du dernier jour.',
      '#default_value' => Shares::DAYS_DEFAULT,
      '#min' => 1,
      '#max' => Shares::DAYS_MAX,
      '#required' => TRUE,
    ];
    $form['max'] = [
      '#type' => 'number',
      '#title' => 'Nombre de téléchargements',
      '#default_value' => Shares::DOWNLOADS_DEFAULT,
      '#min' => 1,
      '#max' => Shares::DOWNLOADS_MAX,
      '#required' => TRUE,
    ];
    $form['warning'] = [
      '#markup' => '<p class="description">Toute personne qui a le lien peut télécharger le zip, sans compte. Ne le donnez qu’à la personne concernée.</p>',
    ];
    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['submit'] = ['#type' => 'submit', '#value' => 'Créer le lien'];
    $form['actions']['cancel'] = [
      '#type' => 'link',
      '#title' => 'Annuler',
      '#url' => Url::fromRoute('view.sheets.page'),
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $days = (int) $form_state->getValue('days');
    if ($days < 1 || $days > Shares::DAYS_MAX) {
      $form_state->setErrorByName('days', 'Entre 1 et ' . Shares::DAYS_MAX . ' jours.');
    }
    $max = (int) $form_state->getValue('max');
    if ($max < 1 || $max > Shares::DOWNLOADS_MAX) {
      $form_state->setErrorByName('max', 'Entre 1 et ' . Shares::DOWNLOADS_MAX . ' téléchargements.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $ids = Zip::ids(explode(',', (string) $form_state->getValue('ids')));
    [$token, $error] = $this->shares->create($ids, (string) $form_state->getValue('label'), (int) $form_state->getValue('days'), (int) $form_state->getValue('max'));
    if ($error) {
      $this->messenger()->addError($error);
      $form_state->setRebuild();
      return;
    }
    // The return to the sheet list, passed by its action bar, is not used here.
    $this->getRequest()->query->remove('destination');
    $this->messenger()->addStatus('Lien créé : copiez-le ci-dessous et envoyez-le.');
    $form_state->setRedirect('partotheque.shares', [], ['fragment' => 'link-' . substr($token, 0, 8)]);
  }

}
