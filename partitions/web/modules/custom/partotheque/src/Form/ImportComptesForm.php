<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Component\Utility\EmailValidatorInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Comptes;
use Drupal\partotheque\ComptesBatch;

/**
 * Création de plusieurs comptes : coller la liste, vérifier, créer.
 */
final class ImportComptesForm extends FormBase {

  use AutowireTrait;

  private const MAX = 150;

  public function __construct(
    protected Comptes $comptes,
    protected EmailValidatorInterface $emailValidator,
  ) {}

  public function getFormId(): string {
    return 'partotheque_import_comptes';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'import-comptes';
    $people = $form_state->get('people');
    if ($people === NULL) {
      $form['format'] = $this->format();
      $form['fichier'] = [
        '#type' => 'file',
        '#title' => 'Fichier',
        '#description' => 'Classeur (.xlsx, .ods : première feuille), CSV ou texte.',
      ];
      $form['liste'] = [
        '#type' => 'textarea',
        '#title' => 'Ou coller la liste ici',
        '#rows' => 10,
        '#default_value' => $form_state->get('liste') ?? '',
        '#attributes' => ['placeholder' => "Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr", 'spellcheck' => 'false'],
        '#description' => 'Si un fichier est choisi, c’est lui qui est lu.',
      ];
      $form['actions'] = [
        '#type' => 'actions',
        'submit' => ['#type' => 'submit', '#value' => 'Vérifier la liste', '#validate' => ['::validateListe'], '#submit' => ['::lireListe']],
      ];
      return $form;
    }

    $form['aide'] = ['#markup' => '<p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>'];
    $form['comptes'] = [
      '#type' => 'table',
      '#header' => ['Créer', 'Prénom', 'Nom', 'Email', 'Identifiant', 'Remarque'],
    ];
    foreach ($people as $i => $person) {
      $who = trim($person['prenom'] . ' ' . $person['nom']) ?: 'ligne ' . ($i + 1);
      $form['comptes'][$i]['creer'] = [
        '#type' => 'checkbox',
        '#title' => 'Créer ' . $who,
        '#title_display' => 'invisible',
        '#default_value' => !$person['existe'],
        '#disabled' => $person['existe'],
      ];
      foreach (['prenom' => 'Prénom', 'nom' => 'Nom', 'mail' => 'Email', 'identifiant' => 'Identifiant'] as $key => $label) {
        $form['comptes'][$i][$key] = [
          '#type' => 'textfield',
          '#title' => "$label de $who",
          '#title_display' => 'invisible',
          '#default_value' => $person[$key],
          '#maxlength' => $key === 'identifiant' ? 60 : 200,
          '#disabled' => $person['existe'],
        ];
      }
      $form['comptes'][$i]['remarque'] = ['#plain_text' => $person['remarque']];
    }
    $form['notify'] = [
      '#type' => 'checkbox',
      '#title' => 'Envoyer à chacun l’email avec le lien pour choisir son mot de passe',
      '#description' => 'Le lien est valable 7 jours. Décoché, vous pourrez l’envoyer plus tard depuis la page Musiciens.',
      '#default_value' => TRUE,
    ];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Créer les comptes'],
      'retour' => [
        '#type' => 'submit',
        '#value' => 'Revenir à la liste',
        '#submit' => ['::retour'],
        '#limit_validation_errors' => [],
        '#attributes' => ['class' => ['button--secondary']],
      ],
    ];
    return $form;
  }

  /**
   * Mode d'emploi du format, affiché au-dessus du formulaire.
   */
  private function format(): array {
    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<section class="aide">
  <h2>Format de la liste</h2>
  <p>Une personne par ligne, avec trois colonnes : <strong>prénom</strong>, <strong>nom</strong>, <strong>email</strong>.</p>
  <pre>Prénom;Nom;Email
Marie;Martin;marie.martin@exemple.fr
Jean-Pierre;Le Gall;jp.legall@exemple.fr
Zoé;de la Tour;zoe@exemple.fr</pre>
  <ul>
    <li><strong>Fichier :</strong> classeur Excel ou LibreOffice (.xlsx, .ods : la première feuille), CSV ou texte, {{ max }} personnes au maximum.</li>
    <li><strong>Copier-coller :</strong> sélectionnez les trois colonnes dans le tableur et collez-les. Le format « Marie Martin marie.martin@exemple.fr » marche aussi.</li>
    <li><strong>Séparateur :</strong> point-virgule, virgule ou tabulation.</li>
    <li><strong>Ligne de titres :</strong> facultative. Avec les titres « Prénom » et « Nom », les colonnes peuvent être dans n’importe quel ordre et les autres colonnes sont ignorées.</li>
    <li><strong>Email :</strong> obligatoire et différent pour chaque personne.</li>
  </ul>
  <details>
    <summary>Comment l’identifiant est choisi</summary>
    <p>C’est le prénom, en minuscules et sans accents. S’il est déjà pris, on ajoute la première lettre du nom, puis les deux premières, puis le nom entier.</p>
    <table>
      <thead><tr><th>Dans l’ordre de la liste</th><th>Identifiant</th></tr></thead>
      <tbody>
        <tr><td>Jean Dupont</td><td>jean</td></tr>
        <tr><td>Jean Martin</td><td>jeanm</td></tr>
        <tr><td>Jean Marchand</td><td>jeanma</td></tr>
        <tr><td>Jean Mallet</td><td>jeanmallet</td></tr>
        <tr><td>Jean-Pierre Le Gall</td><td>jean-pierre</td></tr>
      </tbody>
    </table>
  </details>
  <p>À l’étape suivante, vous pourrez tout vérifier et corriger. Aucun compte n’est créé avant.</p>
</section>
TWIG,
      '#context' => ['max' => self::MAX],
    ];
  }

  public function validateListe(array &$form, FormStateInterface $form_state): void {
    $file = $this->getRequest()->files->all('files')['fichier'] ?? NULL;
    if ($file) {
      $content = $file->isValid() && $file->getSize() <= 1048576 ? (string) file_get_contents($file->getPathname()) : '';
      if ($content === '') {
        $form_state->setErrorByName('fichier', 'Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.');
        return;
      }
      if (str_starts_with($content, 'PK')) {
        $content = Comptes::classeur($file->getPathname());
        if ($content === NULL) {
          $form_state->setErrorByName('fichier', 'Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.');
          return;
        }
      }
      // Ancien format Excel (.xls) : binaire, illisible ici.
      elseif (str_starts_with($content, "\xD0\xCF\x11\xE0")) {
        $form_state->setErrorByName('fichier', 'Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.');
        return;
      }
      $content = Comptes::texte($content);
      // PDF, image… : des octets de contrôle qu'aucun texte ne contient.
      if (preg_match('/[\x00-\x08\x0E-\x1F]/', $content)) {
        $form_state->setErrorByName('fichier', 'Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).');
        return;
      }
      $form_state->setValue('liste', $content);
    }
    if (trim((string) $form_state->getValue('liste')) === '') {
      $form_state->setErrorByName('liste', 'Choisissez un fichier ou collez une liste.');
      return;
    }
    $count = count(Comptes::lire($form_state->getValue('liste')));
    if ($count === 0) {
      $form_state->setErrorByName('liste', 'Aucune personne trouvée dans cette liste.');
    }
    elseif ($count > self::MAX) {
      $form_state->setErrorByName('liste', self::MAX . ' personnes au maximum à la fois.');
    }
  }

  public function lireListe(array &$form, FormStateInterface $form_state): void {
    $taken = $this->comptes->identifiants();
    $names = $this->nomsParEmail();
    $seen = [];
    $people = [];
    foreach (Comptes::lire($form_state->getValue('liste')) as $person) {
      $existing = $names[$person['mail']] ?? NULL;
      $double = $person['mail'] !== '' && isset($seen[$person['mail']]);
      $seen[$person['mail']] = TRUE;
      $skip = $existing !== NULL || $double;
      $person['identifiant'] = $skip ? (string) $existing : Comptes::identifiant($person['prenom'], $person['nom'], $taken);
      if (!$skip) {
        $taken[] = $person['identifiant'];
      }
      $person['existe'] = $skip;
      $person['remarque'] = match (TRUE) {
        $existing !== NULL => 'A déjà un compte',
        $double => 'Email déjà dans la liste',
        $person['mail'] === '' => 'Email manquant',
        !$this->emailValidator->isValid($person['mail']) => 'Email à corriger',
        $person['nom'] === '' => 'Nom manquant',
        default => '',
      };
      $people[] = $person;
    }
    $form_state->set('liste', $form_state->getValue('liste'))->set('people', $people)->setRebuild();
  }

  public function retour(array &$form, FormStateInterface $form_state): void {
    // Sinon les cases de l'ancienne liste s'appliqueraient à la nouvelle.
    $form_state->set('people', NULL)->setUserInput([])->setRebuild();
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if ($form_state->get('people') === NULL) {
      return;
    }
    $rows = $this->choisis($form_state);
    if (!$rows) {
      $form_state->setErrorByName('comptes', 'Aucun compte à créer.');
      return;
    }
    $taken = $this->comptes->identifiants();
    $mails = $this->comptes->emails();
    // D'abord les identifiants saisis, pour ne pas les attribuer d'office.
    $typed = array_filter(array_column($rows, 'identifiant'), static fn($name) => $name !== '');
    foreach ($rows as $i => &$row) {
      $error = fn(string $key, string $message) => $form_state->setErrorByName("comptes][$i][$key", 'Ligne ' . ($i + 1) . ' : ' . $message);
      if ($row['prenom'] === '') {
        $error('prenom', 'prénom manquant.');
      }
      if (!$this->emailValidator->isValid($row['mail'])) {
        $error('mail', 'adresse email incorrecte.');
      }
      elseif (in_array($row['mail'], $mails, TRUE)) {
        $error('mail', 'cette adresse est déjà utilisée par un autre compte ou une autre ligne.');
      }
      if ($row['identifiant'] === '') {
        $row['identifiant'] = Comptes::identifiant($row['prenom'], $row['nom'], [...$taken, ...$typed]);
      }
      elseif (!preg_match('/^[\pL\pN][\pL\pN._-]*$/u', $row['identifiant'])) {
        $error('identifiant', 'l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.');
      }
      elseif (in_array($row['identifiant'], $taken, TRUE)) {
        $error('identifiant', 'l’identifiant « ' . $row['identifiant'] . ' » est déjà pris.');
      }
      $taken[] = $row['identifiant'];
      $mails[] = $row['mail'];
    }
    unset($row);
    $form_state->set('valides', $rows);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    batch_set(ComptesBatch::creation(array_values($form_state->get('valides')), (bool) $form_state->getValue('notify')));
    $form_state->setRedirect('view.musiciens.page');
  }

  /**
   * Lignes cochées, nettoyées.
   */
  private function choisis(FormStateInterface $form_state): array {
    $people = $form_state->get('people');
    $rows = [];
    foreach ($form_state->getValue('comptes') ?: [] as $i => $row) {
      if (empty($row['creer']) || $people[$i]['existe']) {
        continue;
      }
      $rows[$i] = [
        'prenom' => trim($row['prenom']),
        'nom' => trim($row['nom']),
        'mail' => mb_strtolower(trim($row['mail'])),
        'identifiant' => mb_strtolower(trim($row['identifiant'])),
      ];
    }
    return $rows;
  }

  private function nomsParEmail(): array {
    $names = [];
    foreach ($this->comptes->emails() as $uid => $mail) {
      if ($mail !== '') {
        $names[$mail] = $this->comptes->nom($uid);
      }
    }
    return $names;
  }

}
