<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\ohape_partitions\Instruments;

/**
 * Pupitres et instruments reconnus : consultation seulement.
 *
 * La liste se modifie dans pupitres.yml (versionné), voir partitions/README.md.
 */
final class InstrumentsForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Instruments $instruments,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_instruments';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'instruments';
    $form['aide'] = [
      '#markup' => '<p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>'
        . '<p>Cette liste est fixée par le fichier des pupitres (<code>pupitres.yml</code>) : pour ajouter un pupitre ou un instrument, '
        . 'demandez à l’administrateur du site. Les changements sont appliqués à la mise en ligne suivante.</p>',
    ];
    $form['pupitres'] = [
      '#type' => 'table',
      '#header' => ['Pupitre', 'Clé', 'Reconnus d’office', 'Ajouts', 'Partitions'],
      '#empty' => 'Aucun pupitre : videz les caches pour appliquer pupitres.yml.',
    ];
    foreach ($this->instruments->reconnus() as $id => $ligne) {
      $form['pupitres'][$id] = [
        'nom' => ['#plain_text' => $ligne['nom']],
        'cle' => ['#plain_text' => $ligne['cle'] ?: '–'],
        'base' => ['#plain_text' => $ligne['base'] ?: '–'],
        'ajouts' => ['#plain_text' => $ligne['ajouts'] ?: '–'],
        'partitions' => ['#plain_text' => (string) $this->entityTypeManager->getStorage('media')->getQuery()
          ->accessCheck(FALSE)->condition('field_pupitres', $id)->count()->execute()],
      ];
    }
    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {}

}
