<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Brouillons;
use Drupal\partotheque\Instruments;
use Drupal\partotheque\PupitreGuesser;
use Drupal\partotheque\PupitresFichier;

/**
 * Pupitres et instruments reconnus dans les noms de fichiers.
 *
 * Les pupitres et leurs instruments viennent du fichier des pupitres choisi à
 * l'installation (voir partitions/CONFIGURATION.md). On peut ajouter ici d'autres noms
 * d'instruments, gardés en base (field_alias_site).
 */
final class InstrumentsForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Instruments $instruments,
    protected Brouillons $brouillons,
  ) {}

  public function getFormId(): string {
    return 'partotheque_instruments';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'instruments';
    $form['aide'] = [
      '#markup' => '<p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>'
        . '<p>Un nom manque ? Ajoutez-le dans « Personnalisés », séparé des autres par une virgule. Exemple : « tambour, tambourin » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions. '
        . 'Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas.</p>'
        . '<p>Les pupitres et les noms reconnus viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>',
    ];
    $form['pupitres'] = [
      '#type' => 'table',
      '#tree' => TRUE,
      '#header' => ['Pupitre', 'Noms d’instruments', 'Partitions'],
      '#empty' => 'Aucun pupitre : videz les caches pour appliquer la liste des pupitres.',
    ];
    foreach ($this->instruments->reconnus() as $id => $ligne) {
      // Noms du code et ajouts du fichier des pupitres : tous « reconnus ».
      $reconnus = implode(', ', array_filter([$ligne['ajouts'], $ligne['base']])) ?: '–';
      $form['pupitres'][$id] = [
        'nom' => ['#plain_text' => $ligne['nom']],
        'noms' => [
          'reconnus' => [
            '#type' => 'inline_template',
            '#template' => '<div class="reconnus"><span>Reconnus :</span> {{ noms }}</div>',
            '#context' => ['noms' => $reconnus],
          ],
          'site' => [
            '#type' => 'textfield',
            '#title' => 'Personnalisés',
            '#default_value' => $ligne['site'],
            '#maxlength' => 1000,
            '#attributes' => ['aria-label' => 'Noms personnalisés : ' . $ligne['nom']],
            '#parents' => ['pupitres', $id, 'site'],
          ],
        ],
        'partitions' => ['#plain_text' => (string) $this->entityTypeManager->getStorage('media')->getQuery()
          ->accessCheck(FALSE)->condition('field_pupitres', $id)->count()->execute()],
      ];
    }
    if ($this->instruments->pupitres()) {
      $form['actions'] = ['#type' => 'actions', 'submit' => ['#type' => 'submit', '#value' => 'Enregistrer']];
    }
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    // Noms déjà pris par le fichier, puis par les ajouts du site.
    $mots = [];
    $lignes = $this->instruments->reconnus();
    foreach ($lignes as $ligne) {
      foreach (Instruments::liste($ligne['ajouts']) as $mot) {
        $mots[PupitreGuesser::mot($mot)] = $ligne['nom'];
      }
    }
    foreach ($lignes as $id => $ligne) {
      $champ = "pupitres][$id][site";
      foreach (Instruments::liste((string) $form_state->getValue(['pupitres', $id, 'site'])) as $mot) {
        $simple = PupitreGuesser::mot($mot);
        if (strlen($simple) < 2) {
          $form_state->setErrorByName($champ, "« $mot » est trop court pour être reconnu.");
          continue;
        }
        if (isset($mots[$simple])) {
          $form_state->setErrorByName($champ, "« $mot » est déjà ajouté dans " . $mots[$simple] . '.');
          continue;
        }
        $mots[$simple] = $ligne['nom'];
        // « other » est un fourre-tout : on peut en sortir la harpe.
        $deja = PupitresFichier::dejaReconnu($mot, $this->instruments->carte());
        if ($deja) {
          $noms = array_map(fn($cle) => $this->nom($lignes, $cle), $deja);
          $form_state->setErrorByName($champ, "« $mot » est déjà reconnu dans " . implode(', ', $noms) . '.');
        }
      }
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $change = FALSE;
    foreach ($this->instruments->pupitres() as $id => $pupitre) {
      $texte = implode(', ', Instruments::liste((string) $form_state->getValue(['pupitres', $id, 'site']))) ?: NULL;
      if (($pupitre->get('field_alias_site')->value ?: NULL) !== $texte) {
        $pupitre->set('field_alias_site', $texte)->save();
        $change = TRUE;
      }
    }
    if (!$change) {
      $this->messenger()->addStatus('Rien à enregistrer.');
      return;
    }
    $n = $this->brouillons->relire();
    $this->messenger()->addStatus('Instruments enregistrés.' . ($n ? ($n > 1 ? " $n partitions sans pupitre ont été reconnues." : ' 1 partition sans pupitre a été reconnue.') : ''));
  }

  /**
   * Nom affiché d'un pupitre, d'après sa clé.
   */
  private function nom(array $lignes, string $cle): string {
    foreach ($lignes as $ligne) {
      if ($ligne['cle'] === $cle) {
        return $ligne['nom'];
      }
    }
    return $cle;
  }

}
