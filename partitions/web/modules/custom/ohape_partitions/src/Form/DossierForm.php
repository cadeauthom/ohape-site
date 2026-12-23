<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\ohape_partitions\Brouillons;

/**
 * PDF présents dans le dossier privé mais inconnus de la base.
 */
final class DossierForm extends FormBase {

  use AutowireTrait;

  private const MAX = 200;

  public function __construct(
    protected Brouillons $brouillons,
    protected FileSystemInterface $fileSystem,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_dossier';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#cache']['max-age'] = 0;
    $uris = $this->brouillons->orphelins();
    if (!$uris) {
      return $form + ['vide' => ['#markup' => '<p>Tous les PDF du dossier sont dans la partothèque.</p>']];
    }
    $form['aide'] = ['#markup' => '<p>Ces PDF sont dans le dossier du serveur, par exemple déposés avec FileZilla, mais pas dans la partothèque : personne ne les voit. Ajoutez-les pour les retrouver dans « À valider ».</p>'
      . (count($uris) > self::MAX ? '<p>Les ' . self::MAX . ' premiers sur ' . count($uris) . ' sont affichés.</p>' : ''),
    ];
    $options = $defaut = [];
    foreach (array_slice($uris, 0, self::MAX) as $uri) {
      $probleme = $this->brouillons->probleme($uri);
      $options[md5($uri)] = [
        'fichier' => mb_scrub(substr($uri, strlen(Brouillons::DOSSIER) + 1)),
        'taille' => ByteSizeMarkup::create((int) filesize($uri)),
        'etat' => $probleme ? 'Ne peut pas être ajouté : ' . $probleme : 'Peut être ajouté',
      ];
      $defaut[md5($uri)] = !$probleme;
    }
    $form['fichiers'] = [
      '#type' => 'tableselect',
      '#header' => ['fichier' => 'Fichier', 'taille' => 'Taille', 'etat' => 'État'],
      '#options' => $options,
      '#default_value' => $defaut,
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'ajouter' => ['#type' => 'submit', '#value' => 'Ajouter à « À valider »', '#name' => 'ajouter'],
      'supprimer' => [
        '#type' => 'submit', '#value' => 'Supprimer les fichiers cochés', '#name' => 'supprimer',
        '#attributes' => ['class' => ['button--danger'], 'onclick' => "return confirm('Supprimer définitivement les fichiers cochés ?')"],
      ],
    ];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if (!array_filter($form_state->getValue('fichiers') ?: [])) {
      $form_state->setErrorByName('fichiers', 'Cochez au moins un fichier.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $coches = array_filter($form_state->getValue('fichiers'));
    $supprimer = $form_state->getTriggeringElement()['#name'] === 'supprimer';
    $faits = $refuses = 0;
    // Seulement des fichiers toujours inconnus de la base.
    foreach ($this->brouillons->orphelins() as $uri) {
      if (!isset($coches[md5($uri)])) {
        continue;
      }
      if ($supprimer) {
        $this->fileSystem->delete($uri);
        $faits++;
      }
      elseif ($this->brouillons->probleme($uri)) {
        $refuses++;
      }
      else {
        $this->brouillons->adopter($uri);
        $faits++;
      }
    }
    if ($faits) {
      $this->messenger()->addStatus(($faits > 1 ? "$faits fichiers " : '1 fichier ') . ($supprimer ? 'supprimé' : 'ajouté') . ($faits > 1 ? 's.' : '.'));
    }
    if ($refuses) {
      $this->messenger()->addWarning(($refuses > 1 ? "$refuses fichiers n’ont pas été ajoutés" : '1 fichier n’a pas été ajouté') . ' : voir la colonne État.');
    }
    if (!$supprimer && !$refuses) {
      $form_state->setRedirect('ohape_partitions.valider');
    }
  }

}
