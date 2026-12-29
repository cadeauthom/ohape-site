<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Backup;
use Drupal\partotheque\BackupBatch;
use Symfony\Component\HttpFoundation\Response;

/**
 * Data export (JSON file) and import: choose the file, check, import.
 */
final class BackupForm extends FormBase {

  use AutowireTrait;

  private const MAX_SIZE = 20971520;

  public function __construct(
    protected Backup $backup,
    protected DateFormatterInterface $dateFormatter,
    protected TimeInterface $time,
  ) {}

  public function getFormId(): string {
    return 'partotheque_backup';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'backup';
    $plan = $form_state->get('plan');
    if ($plan !== NULL) {
      return $this->confirmation($form, $form_state, $plan);
    }

    $form['export'] = [
      '#type' => 'details',
      '#title' => 'Exporter',
      '#open' => TRUE,
      'help' => [
        '#type' => 'inline_template',
        '#template' => <<<'TWIG'
<p>Un fichier <code>partotheque-AAAA-MM-JJ.json</code> qui permet de reconstruire la partothèque sur un site neuf : concerts, œuvres, partitions (titre, pupitres, compteurs de téléchargement), comptes (identifiant, email, nom, rôle, pupitre) et noms d’instruments personnalisés.</p>
<ul>
  <li><strong>Les PDF n’y sont pas</strong> : copiez aussi le dossier <code>private/sheets/</code> par FTP.</li>
  <li><strong>Les mots de passe n’y sont pas</strong> : après un import, envoyez les liens de connexion depuis la page Musiciens.</li>
  <li>Les liens de partage ne sont pas exportés.</li>
  <li>Le fichier contient des données personnelles : gardez-le en lieu sûr, ne le partagez pas.</li>
</ul>
<p>Exportez avant chaque mise à jour du site, et régulièrement.</p>
TWIG,
      ],
      'actions' => [
        '#type' => 'actions',
        'download' => ['#type' => 'submit', '#value' => 'Télécharger l’export', '#submit' => ['::export'], '#limit_validation_errors' => []],
      ],
    ];

    $form['import'] = [
      '#type' => 'details',
      '#title' => 'Importer',
      '#open' => TRUE,
      'help' => [
        '#markup' => '<p>Pour remplir un site neuf avec un export. Déposez d’abord les PDF dans <code>private/sheets/</code> par FTP. Seul ce qui manque est ajouté : rien n’est modifié ni supprimé, et importer deux fois le même fichier ne crée rien de plus.</p>',
      ],
      'file' => [
        '#type' => 'file',
        '#title' => 'Fichier d’export (.json)',
        '#attributes' => ['accept' => '.json,application/json'],
      ],
      'actions' => [
        '#type' => 'actions',
        'check' => ['#type' => 'submit', '#value' => 'Vérifier le fichier', '#validate' => ['::validateFile'], '#submit' => ['::readFile']],
      ],
    ];
    return $form;
  }

  /**
   * Second step: what will be created, before importing.
   */
  private function confirmation(array $form, FormStateInterface $form_state, array $plan): array {
    $data = $form_state->get('data');
    $rows = [];
    foreach (['concerts' => 'Concerts', 'pieces' => 'Œuvres', 'users' => 'Comptes', 'sheets' => 'Partitions'] as $type => $label) {
      $rows[] = [$label, $plan[$type]['create'], $plan[$type]['existing'], $type === 'sheets' ? count($plan['sheets']['missing']) : ''];
    }
    $form['summary'] = [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<p>Fichier exporté{% if site %} de « {{ site }} »{% endif %}{% if date %} le {{ date }}{% endif %}.</p>
TWIG,
      '#context' => [
        'site' => $data['site'],
        'date' => ($time = strtotime($data['exported'])) ? $this->dateFormatter->format($time, 'custom', 'd/m/Y à H:i') : '',
      ],
    ];
    $form['counts'] = [
      '#type' => 'table',
      '#header' => ['', 'À créer', 'Déjà présents (ignorés)', 'PDF absents (ignorés)'],
      '#rows' => $rows,
    ];
    $notes = [];
    if ($plan['users']['existing']) {
      $notes[] = 'Un compte est ignoré si son identifiant ou son email existe déjà.';
    }
    if ($plan['users']['create']) {
      $notes[] = 'Les comptes sont créés sans mot de passe : envoyez ensuite les liens de connexion depuis la page Musiciens.';
    }
    if ($n = $plan['sections']['names']) {
      $notes[] = ($n > 1 ? "$n noms d’instruments personnalisés" : '1 nom d’instrument personnalisé') . ' à ajouter aux pupitres.';
    }
    if ($plan['sections']['unknown']) {
      $notes[] = 'Pupitres inconnus sur ce site, ignorés : ' . implode(', ', $plan['sections']['unknown']) . '.';
    }
    if ($missing = $plan['sheets']['missing']) {
      $n = count($missing);
      $notes[] = 'PDF absents du dossier private/sheets/ : ' . implode(', ', array_slice($missing, 0, 20)) . ($n > 20 ? ' et ' . ($n - 20) . ' autres' : '')
        . '. Ces partitions ne seront pas créées ; déposez les PDF par FTP et importez à nouveau le fichier.';
    }
    $form['notes'] = ['#theme' => 'item_list', '#items' => $notes, '#access' => (bool) $notes];
    $total = $plan['concerts']['create'] + $plan['pieces']['create'] + $plan['users']['create'] + $plan['sheets']['create'] + $plan['sections']['names'];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Importer', '#access' => $total > 0],
      'back' => [
        '#type' => 'submit',
        '#value' => $total > 0 ? 'Annuler' : 'Rien à importer : revenir',
        '#submit' => ['::back'],
        '#limit_validation_errors' => [],
        '#attributes' => ['class' => ['button--secondary']],
      ],
    ];
    return $form;
  }

  public function export(array &$form, FormStateInterface $form_state): void {
    $json = json_encode($this->backup->export(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $name = 'partotheque-' . $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d') . '.json';
    $form_state->setResponse(new Response($json . "\n", 200, [
      'Content-Type' => 'application/json; charset=utf-8',
      'Content-Disposition' => 'attachment; filename="' . $name . '"',
      'Cache-Control' => 'no-store, private',
      'X-Content-Type-Options' => 'nosniff',
    ]));
  }

  public function validateFile(array &$form, FormStateInterface $form_state): void {
    $file = $this->getRequest()->files->all('files')['file'] ?? NULL;
    if (!$file) {
      $form_state->setErrorByName('file', 'Choisissez le fichier d’export.');
      return;
    }
    if (!$file->isValid() || $file->getSize() === 0 || $file->getSize() > self::MAX_SIZE) {
      $form_state->setErrorByName('file', 'Ce fichier est vide, trop lourd (20 Mo au maximum) ou n’a pas été reçu.');
      return;
    }
    if (strtolower(pathinfo((string) $file->getClientOriginalName(), PATHINFO_EXTENSION)) !== 'json') {
      $form_state->setErrorByName('file', 'Choisissez un fichier .json exporté depuis cette page.');
      return;
    }
    $data = Backup::check((string) file_get_contents($file->getPathname()));
    if (is_string($data)) {
      $form_state->setErrorByName('file', $data);
      return;
    }
    $form_state->set('data', $data);
  }

  public function readFile(array &$form, FormStateInterface $form_state): void {
    $form_state->set('plan', $this->backup->plan($form_state->get('data')))->setRebuild();
  }

  public function back(array &$form, FormStateInterface $form_state): void {
    $form_state->set('plan', NULL)->set('data', NULL)->setRebuild();
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    if ($data = $form_state->get('data')) {
      batch_set(BackupBatch::batch($data));
    }
    $form_state->setRedirect('partotheque.backup');
  }

}
