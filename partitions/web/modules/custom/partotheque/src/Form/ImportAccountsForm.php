<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Component\Utility\EmailValidatorInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Accounts;
use Drupal\partotheque\AccountsBatch;

/**
 * Creating several accounts: paste the list, check, create.
 */
final class ImportAccountsForm extends FormBase {

  use AutowireTrait;

  private const MAX = 150;

  public function __construct(
    protected Accounts $accounts,
    protected EmailValidatorInterface $emailValidator,
  ) {}

  public function getFormId(): string {
    return 'partotheque_import_accounts';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'import-accounts';
    $people = $form_state->get('people');
    if ($people === NULL) {
      $form['format'] = $this->format();
      $form['file'] = [
        '#type' => 'file',
        '#title' => 'Fichier',
        '#description' => 'Classeur (.xlsx, .ods : première feuille), CSV ou texte.',
      ];
      $form['list'] = [
        '#type' => 'textarea',
        '#title' => 'Ou coller la liste ici',
        '#rows' => 10,
        '#default_value' => $form_state->get('list') ?? '',
        '#attributes' => ['placeholder' => "Marie Martin marie.martin@exemple.fr\nJean Dupont jean.dupont@exemple.fr", 'spellcheck' => 'false'],
        '#description' => 'Si un fichier est choisi, c’est lui qui est lu.',
      ];
      $form['actions'] = [
        '#type' => 'actions',
        'submit' => ['#type' => 'submit', '#value' => 'Vérifier la liste', '#validate' => ['::validateList'], '#submit' => ['::readList']],
      ];
      return $form;
    }

    $form['help'] = ['#markup' => '<p>Corrigez si besoin, puis créez les comptes. Les lignes décochées sont ignorées.</p>'];
    $form['accounts'] = [
      '#type' => 'table',
      '#header' => ['Créer', 'Prénom', 'Nom', 'Email', 'Identifiant', 'Remarque'],
    ];
    foreach ($people as $i => $person) {
      $who = trim($person['first_name'] . ' ' . $person['last_name']) ?: 'ligne ' . ($i + 1);
      $form['accounts'][$i]['create'] = [
        '#type' => 'checkbox',
        '#title' => 'Créer ' . $who,
        '#title_display' => 'invisible',
        '#default_value' => !$person['exists'],
        '#disabled' => $person['exists'],
      ];
      foreach (['first_name' => 'Prénom', 'last_name' => 'Nom', 'mail' => 'Email', 'username' => 'Identifiant'] as $key => $label) {
        $form['accounts'][$i][$key] = [
          '#type' => 'textfield',
          '#title' => "$label de $who",
          '#title_display' => 'invisible',
          '#default_value' => $person[$key],
          '#maxlength' => $key === 'username' ? 60 : 200,
          '#disabled' => $person['exists'],
        ];
      }
      $form['accounts'][$i]['remark'] = ['#plain_text' => $person['remark']];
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
      'back' => [
        '#type' => 'submit',
        '#value' => 'Revenir à la liste',
        '#submit' => ['::back'],
        '#limit_validation_errors' => [],
        '#attributes' => ['class' => ['button--secondary']],
      ],
    ];
    return $form;
  }

  /**
   * Format instructions, displayed above the form.
   */
  private function format(): array {
    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<section class="format-help">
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

  public function validateList(array &$form, FormStateInterface $form_state): void {
    $file = $this->getRequest()->files->all('files')['file'] ?? NULL;
    if ($file) {
      $content = $file->isValid() && $file->getSize() <= 1048576 ? (string) file_get_contents($file->getPathname()) : '';
      if ($content === '') {
        $form_state->setErrorByName('file', 'Ce fichier est vide, trop lourd (1 Mo au maximum) ou n’a pas été reçu.');
        return;
      }
      if (str_starts_with($content, 'PK')) {
        $content = Accounts::spreadsheet($file->getPathname());
        if ($content === NULL) {
          $form_state->setErrorByName('file', 'Ce fichier compressé n’est pas un classeur lisible (.xlsx ou .ods). Copiez-collez plutôt les trois colonnes ci-dessous.');
          return;
        }
      }
      // Old Excel format (.xls): binary, unreadable here.
      elseif (str_starts_with($content, "\xD0\xCF\x11\xE0")) {
        $form_state->setErrorByName('file', 'Ancien format Excel (.xls) : enregistrez-le en .xlsx, ou copiez-collez les trois colonnes ci-dessous.');
        return;
      }
      $content = Accounts::text($content);
      // PDF, image…: control bytes that no text contains.
      if (preg_match('/[\x00-\x08\x0E-\x1F]/', $content)) {
        $form_state->setErrorByName('file', 'Ce fichier n’est ni un classeur (.xlsx, .ods) ni du texte (.csv, .txt).');
        return;
      }
      $form_state->setValue('list', $content);
    }
    if (trim((string) $form_state->getValue('list')) === '') {
      $form_state->setErrorByName('list', 'Choisissez un fichier ou collez une liste.');
      return;
    }
    $count = count(Accounts::read($form_state->getValue('list')));
    if ($count === 0) {
      $form_state->setErrorByName('list', 'Aucune personne trouvée dans cette liste.');
    }
    elseif ($count > self::MAX) {
      $form_state->setErrorByName('list', self::MAX . ' personnes au maximum à la fois.');
    }
  }

  public function readList(array &$form, FormStateInterface $form_state): void {
    $taken = $this->accounts->usernames();
    $names = $this->namesByEmail();
    $seen = [];
    $people = [];
    foreach (Accounts::read($form_state->getValue('list')) as $person) {
      $existing = $names[$person['mail']] ?? NULL;
      $double = $person['mail'] !== '' && isset($seen[$person['mail']]);
      $seen[$person['mail']] = TRUE;
      $skip = $existing !== NULL || $double;
      $person['username'] = $skip ? (string) $existing : Accounts::username($person['first_name'], $person['last_name'], $taken);
      if (!$skip) {
        $taken[] = $person['username'];
      }
      $person['exists'] = $skip;
      $person['remark'] = match (TRUE) {
        $existing !== NULL => 'A déjà un compte',
        $double => 'Email déjà dans la liste',
        $person['mail'] === '' => 'Email manquant',
        !$this->emailValidator->isValid($person['mail']) => 'Email à corriger',
        $person['last_name'] === '' => 'Nom manquant',
        default => '',
      };
      $people[] = $person;
    }
    $form_state->set('list', $form_state->getValue('list'))->set('people', $people)->setRebuild();
  }

  public function back(array &$form, FormStateInterface $form_state): void {
    // Otherwise the checkboxes of the old list would apply to the new one.
    $form_state->set('people', NULL)->setUserInput([])->setRebuild();
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if ($form_state->get('people') === NULL) {
      return;
    }
    $rows = $this->chosen($form_state);
    if (!$rows) {
      $form_state->setErrorByName('accounts', 'Aucun compte à créer.');
      return;
    }
    $taken = $this->accounts->usernames();
    $mails = $this->accounts->emails();
    // Typed usernames first, so they are not assigned automatically.
    $typed = array_filter(array_column($rows, 'username'), static fn($name) => $name !== '');
    foreach ($rows as $i => &$row) {
      $error = fn(string $key, string $message) => $form_state->setErrorByName("accounts][$i][$key", 'Ligne ' . ($i + 1) . ' : ' . $message);
      if ($row['first_name'] === '') {
        $error('first_name', 'prénom manquant.');
      }
      if (!$this->emailValidator->isValid($row['mail'])) {
        $error('mail', 'adresse email incorrecte.');
      }
      elseif (in_array($row['mail'], $mails, TRUE)) {
        $error('mail', 'cette adresse est déjà utilisée par un autre compte ou une autre ligne.');
      }
      if ($row['username'] === '') {
        $row['username'] = Accounts::username($row['first_name'], $row['last_name'], [...$taken, ...$typed]);
      }
      elseif (!preg_match('/^[\pL\pN][\pL\pN._-]*$/u', $row['username'])) {
        $error('username', 'l’identifiant ne peut contenir que des lettres, des chiffres, des points et des tirets.');
      }
      elseif (in_array($row['username'], $taken, TRUE)) {
        $error('username', 'l’identifiant « ' . $row['username'] . ' » est déjà pris.');
      }
      $taken[] = $row['username'];
      $mails[] = $row['mail'];
    }
    unset($row);
    $form_state->set('valid', $rows);
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    batch_set(AccountsBatch::batchCreate(array_values($form_state->get('valid')), (bool) $form_state->getValue('notify')));
    $form_state->setRedirect('view.musicians.page');
  }

  /**
   * Checked rows, cleaned.
   */
  private function chosen(FormStateInterface $form_state): array {
    $people = $form_state->get('people');
    $rows = [];
    foreach ($form_state->getValue('accounts') ?: [] as $i => $row) {
      if (empty($row['create']) || $people[$i]['exists']) {
        continue;
      }
      $rows[$i] = [
        'first_name' => trim($row['first_name']),
        'last_name' => trim($row['last_name']),
        'mail' => mb_strtolower(trim($row['mail'])),
        'username' => mb_strtolower(trim($row['username'])),
      ];
    }
    return $rows;
  }

  private function namesByEmail(): array {
    $names = [];
    foreach ($this->accounts->emails() as $uid => $mail) {
      if ($mail !== '') {
        $names[$mail] = $this->accounts->name($uid);
      }
    }
    return $names;
  }

}
