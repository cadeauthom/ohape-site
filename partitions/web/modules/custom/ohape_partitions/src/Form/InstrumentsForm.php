<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\ohape_partitions\Brouillons;
use Drupal\ohape_partitions\Instruments;
use Drupal\ohape_partitions\PupitreGuesser;

/**
 * Pupitres, et instruments à reconnaître dans les noms de fichiers.
 */
final class InstrumentsForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Instruments $instruments,
    protected Brouillons $brouillons,
  ) {}

  public function getFormId(): string {
    return 'ohape_partitions_instruments';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'instruments';
    $form['aide'] = [
      '#markup' => '<p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>'
        . '<ul><li><strong>Reconnus d’office :</strong> les noms déjà connus du site. Cette liste ne se modifie pas.</li>'
        . '<li><strong>Vos ajouts :</strong> les noms qui manquent, séparés par des virgules. Exemple : « tambour, tambourin » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions.</li>'
        . '<li><strong>Aucun pupitre ne convient ?</strong> Créez-le en bas de la page.</li></ul>'
        . '<p>Inutile d’ajouter les pluriels en « s » ni les variantes de majuscules ou d’accents. Après l’enregistrement, les fichiers « À valider » sans pupitre sont relus ; les partitions déjà classées ne changent pas.</p>',
    ];
    $form['pupitres'] = [
      '#type' => 'table',
      '#tree' => TRUE,
      '#header' => ['Pupitre', 'Reconnus d’office', 'Vos ajouts', 'Ordre', 'Partitions'],
    ];
    $dernier = 0;
    foreach ($this->instruments->pupitres() as $id => $pupitre) {
      $nom = (string) $pupitre->label();
      $base = PupitreGuesser::BASE[$nom] ?? NULL;
      $n = $this->compte('media', 'field_pupitres', $id);
      $cache = ['#title_display' => 'invisible'];
      $form['pupitres'][$id] = [
        // Les noms d'origine sont liés à la reconnaissance : pas de changement.
        'nom' => $base === NULL
          ? ['#type' => 'textfield', '#title' => 'Nom du pupitre', '#default_value' => $nom, '#required' => TRUE, '#maxlength' => 100, '#size' => 18] + $cache
          : ['#plain_text' => $nom],
        'base' => ['#plain_text' => $base ?? '–'],
        'ajouts' => ['#type' => 'textfield', '#title' => "Instruments ajoutés : $nom", '#default_value' => $pupitre->get('field_instruments')->value, '#maxlength' => 1000, '#size' => 30] + $cache,
        'ordre' => ['#type' => 'number', '#title' => "Ordre : $nom", '#default_value' => $pupitre->getWeight(), '#min' => -100, '#max' => 100, '#required' => TRUE] + $cache,
        'fin' => $base === NULL && !$n && !$this->compte('user', 'field_pupitre', $id)
          ? ['#type' => 'checkbox', '#title' => 'Supprimer']
          : ['#plain_text' => (string) $n],
      ];
      if (!in_array($nom, ['Conducteur', PupitreGuesser::AUTRE], TRUE)) {
        $dernier = max($dernier, $pupitre->getWeight());
      }
    }
    $form['nouveau'] = [
      '#type' => 'fieldset',
      '#title' => 'Ajouter un pupitre',
      '#tree' => TRUE,
      'nom' => ['#type' => 'textfield', '#title' => 'Nom', '#maxlength' => 100, '#description' => 'Par exemple « Accordéons ».'],
      'ajouts' => ['#type' => 'textfield', '#title' => 'Instruments', '#maxlength' => 1000, '#description' => 'Par exemple « accordéon, accordion, bandonéon ».'],
      // Même rang que le dernier instrument : avant Conducteur et Autre.
      'ordre' => ['#type' => 'value', '#value' => $dernier],
    ];
    $form['actions'] = ['#type' => 'actions', 'submit' => ['#type' => 'submit', '#value' => 'Enregistrer']];
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    $lignes = $this->lignes($form_state);
    $noms = $mots = [];
    foreach ($lignes as $cle => $ligne) {
      $champ = $cle === 'nouveau' ? 'nouveau' : "pupitres][$cle";
      $nom = PupitreGuesser::key($ligne['nom']);
      if ($nom === '') {
        $form_state->setErrorByName("$champ][nom", 'Indiquez le nom du pupitre.');
      }
      elseif (isset($noms[$nom])) {
        $form_state->setErrorByName("$champ][nom", 'Le pupitre « ' . $ligne['nom'] . ' » existe déjà.');
      }
      $noms[$nom] = TRUE;
      foreach (Instruments::liste($ligne['ajouts']) as $mot) {
        $simple = PupitreGuesser::mot($mot);
        if (strlen($simple) < 2) {
          $form_state->setErrorByName("$champ][ajouts", "« $mot » est trop court pour être reconnu.");
          continue;
        }
        if (isset($mots[$simple])) {
          $form_state->setErrorByName("$champ][ajouts", "« $mot » est écrit deux fois (" . $mots[$simple] . ' et ' . $ligne['nom'] . ').');
        }
        $mots[$simple] = $ligne['nom'];
        // « Autre » est un fourre-tout : on peut en sortir la harpe.
        $deja = array_diff(PupitreGuesser::parse($mot)['pupitres'], [PupitreGuesser::AUTRE]);
        if ($deja) {
          $form_state->setErrorByName("$champ][ajouts", "« $mot » est déjà reconnu dans : " . implode(', ', $deja) . '.');
        }
      }
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $storage = $this->entityTypeManager->getStorage('taxonomy_term');
    $pupitres = $this->instruments->pupitres();
    foreach ($pupitres as $id => $pupitre) {
      if (!empty($form_state->getValue(['pupitres', $id, 'fin']))) {
        $pupitre->delete();
      }
    }
    foreach ($this->lignes($form_state) as $cle => $ligne) {
      $valeurs = ['name' => $ligne['nom'], 'weight' => (int) $ligne['ordre'], 'field_instruments' => implode(', ', Instruments::liste($ligne['ajouts'])) ?: NULL];
      $pupitre = $cle === 'nouveau' ? $storage->create(['vid' => 'pupitre']) : $pupitres[$cle];
      foreach ($valeurs as $champ => $valeur) {
        $pupitre->set($champ, $valeur);
      }
      $pupitre->save();
    }
    $n = $this->brouillons->relire();
    $this->messenger()->addStatus('Instruments enregistrés.' . ($n ? ($n > 1 ? " $n partitions sans pupitre ont été reconnues." : ' 1 partition sans pupitre a été reconnue.') : ''));
  }

  /**
   * Lignes à enregistrer, sans celles à supprimer : id ou « nouveau » => valeurs.
   */
  private function lignes(FormStateInterface $form_state): array {
    $lignes = [];
    foreach ($this->instruments->pupitres() as $id => $pupitre) {
      $ligne = $form_state->getValue(['pupitres', $id]);
      if ($ligne && empty($ligne['fin'])) {
        $lignes[$id] = ['nom' => trim($ligne['nom'] ?? (string) $pupitre->label())] + $ligne;
      }
    }
    $nouveau = $form_state->getValue('nouveau');
    if (trim($nouveau['nom'] . $nouveau['ajouts']) !== '') {
      $lignes['nouveau'] = ['nom' => trim($nouveau['nom'])] + $nouveau;
    }
    return $lignes;
  }

  private function compte(string $type, string $champ, int|string $id): int {
    return (int) $this->entityTypeManager->getStorage($type)->getQuery()->accessCheck(FALSE)->condition($champ, $id)->count()->execute();
  }

}
