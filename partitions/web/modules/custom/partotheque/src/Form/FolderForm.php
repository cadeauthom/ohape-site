<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\partotheque\Drafts;

/**
 * PDFs present in the private folder but unknown to the database.
 */
final class FolderForm extends FormBase {

  use AutowireTrait;

  private const MAX = 200;

  public function __construct(
    protected Drafts $drafts,
    protected FileSystemInterface $fileSystem,
  ) {}

  public function getFormId(): string {
    return 'partotheque_folder';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#cache']['max-age'] = 0;
    $uris = $this->drafts->orphans();
    if (!$uris) {
      return $form + ['empty' => ['#markup' => '<p>Tous les PDF du dossier sont dans la partothèque.</p>']];
    }
    $form['help'] = ['#markup' => '<p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>'
      . (count($uris) > self::MAX ? '<p>Les ' . self::MAX . ' premiers sur ' . count($uris) . ' sont affichés.</p>' : ''),
    ];
    $options = $default = [];
    foreach (array_slice($uris, 0, self::MAX) as $uri) {
      $problem = $this->drafts->problem($uri);
      $options[md5($uri)] = [
        // The file name only: the folders are shown in « Import ».
        'file' => mb_scrub(basename($uri)),
        'size' => ByteSizeMarkup::create((int) filesize($uri)),
        'state' => $problem ? 'Ne peut pas être ajouté : ' . $problem : 'Peut être ajouté',
      ];
      $default[md5($uri)] = !$problem;
    }
    $form['files'] = [
      '#type' => 'tableselect',
      '#header' => ['file' => 'Fichier', 'size' => 'Taille', 'state' => 'État'],
      '#options' => $options,
      '#default_value' => $default,
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'add' => ['#type' => 'submit', '#value' => 'Ajouter à « À valider »', '#name' => 'add'],
      'delete' => [
        '#type' => 'submit', '#value' => 'Supprimer les fichiers cochés', '#name' => 'delete',
        '#attributes' => ['class' => ['button--danger'], 'onclick' => "return confirm('Supprimer définitivement les fichiers cochés ?')"],
      ],
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (!array_filter($form_state->getValue('files') ?: [])) {
      $form_state->setErrorByName('files', 'Cochez au moins un fichier.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $checked = array_filter($form_state->getValue('files'));
    $delete = $form_state->getTriggeringElement()['#name'] === 'delete';
    $done = $refused = 0;
    // Only files still unknown to the database.
    foreach ($this->drafts->orphans() as $uri) {
      if (!isset($checked[md5($uri)])) {
        continue;
      }
      if ($delete) {
        $this->fileSystem->delete($uri);
        $done++;
      }
      elseif ($this->drafts->problem($uri)) {
        $refused++;
      }
      else {
        $this->drafts->adopt($uri);
        $done++;
      }
    }
    if ($done) {
      $this->messenger()->addStatus(($done > 1 ? "$done fichiers " : '1 fichier ') . ($delete ? 'supprimé' : 'ajouté') . ($done > 1 ? 's.' : '.'));
    }
    if ($refused) {
      $this->messenger()->addWarning(($refused > 1 ? "$refused fichiers n’ont pas été ajoutés" : '1 fichier n’a pas été ajouté') . ' : voir la colonne État.');
    }
    if (!$delete && !$refused) {
      $form_state->setRedirect('partotheque.import');
    }
  }

}
