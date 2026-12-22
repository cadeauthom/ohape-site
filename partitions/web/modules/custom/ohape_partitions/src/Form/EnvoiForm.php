<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\ohape_partitions\Concerts;
use Drupal\ohape_partitions\PupitreGuesser;
use Drupal\ohape_partitions\Titres;

/**
 * Envoi des PDF : chaque fichier devient une partition « à valider ».
 *
 * Propriétés ni private ni readonly : Drupal sérialise le formulaire.
 */
final class EnvoiForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Titres $titres,
    protected Concerts $concerts,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_envoi';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['fichiers'] = [
      '#type' => 'managed_file',
      '#title' => 'Fichiers PDF',
      '#multiple' => TRUE,
      '#required' => TRUE,
      '#upload_location' => 'private://partitions',
      '#upload_validators' => ['FileExtension' => ['extensions' => 'pdf']],
      '#description' => 'Jusqu’à ' . ini_get('max_file_uploads') . ' fichiers à la fois. Le titre et l’instrument sont lus dans le nom, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.',
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Continuer vers la validation'],
    ];
    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $terms = $this->entityTypeManager->getStorage('taxonomy_term');
    $next = $this->concerts->next();
    foreach ($this->entityTypeManager->getStorage('file')->loadMultiple($form_state->getValue('fichiers')) as $file) {
      $read = PupitreGuesser::parse($file->getFilename());
      $oeuvre = $this->titres->find($read['titre']);
      $ids = $terms->getQuery()->accessCheck(FALSE)
        ->condition('vid', 'pupitre')->condition('name', $read['pupitres'], 'IN')->sort('weight')->execute();
      $this->entityTypeManager->getStorage('media')->create([
        'bundle' => 'partition',
        'status' => 0,
        'name' => $read['partie'] ?: PupitreGuesser::label($file->getFilename()),
        'uid' => $this->currentUser()->id(),
        'field_media_document' => $file,
        'field_pupitres' => array_values($ids),
        'field_oeuvre' => $oeuvre,
        'field_titre_propose' => $oeuvre ? NULL : mb_substr($read['titre'], 0, 255),
        // Une œuvre connue a déjà ses concerts : on n'en ajoute pas d'office.
        'field_concert_propose' => $oeuvre ? NULL : $next,
      ])->save();
    }
    $form_state->setRedirect('ohape_partitions.valider');
  }

}
