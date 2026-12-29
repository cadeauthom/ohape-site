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

  /**
   * Parts of an export, in display order.
   */
  private const PARTS = [
    'concerts' => 'Concerts',
    'pieces' => 'Œuvres (et leurs concerts)',
    'sheets' => 'Partitions',
    'users' => 'Comptes',
    'sections' => 'Noms d’instruments personnalisés',
  ];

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
      'export_parts' => [
        '#type' => 'checkboxes',
        '#title' => 'À exporter',
        '#options' => self::PARTS,
        '#default_value' => array_keys(self::PARTS),
      ],
      'actions' => [
        '#type' => 'actions',
        'download' => [
          '#type' => 'submit',
          '#value' => 'Télécharger l’export',
          '#validate' => ['::validateExport'],
          '#submit' => ['::export'],
          '#limit_validation_errors' => [['export_parts']],
        ],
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
   * Second step: the parts of the file to import, with what they will create.
   */
  private function confirmation(array $form, FormStateInterface $form_state, array $plan): array {
    $data = $form_state->get('data');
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
    $options = [];
    foreach (self::PARTS as $part => $label) {
      if (!isset($plan[$part])) {
        continue;
      }
      $counts = $plan[$part];
      $options[$part] = $label . ' : ' . match ($part) {
        'sections' => $counts['create'] . ' à ajouter, ' . $counts['existing'] . ' déjà là',
        'sheets' => $counts['create'] . ' à créer, ' . $counts['existing'] . ' déjà présentes'
          . ($counts['missing'] ? ', ' . count($counts['missing']) . ' PDF absents' : ''),
        default => $counts['create'] . ' à créer, ' . $counts['existing'] . ' déjà présents',
      };
    }
    $form['parts'] = [
      '#type' => 'checkboxes',
      '#title' => 'À importer',
      '#options' => $options,
      '#default_value' => array_keys($options),
      '#description' => 'Seul ce qui manque est créé ; ce qui est déjà sur le site n’est pas modifié.',
    ];

    // What a part becomes without another one: shown when that one is unchecked or absent from the file.
    if (isset($plan['pieces']) && ($plan['pieces']['links_found'] || $plan['pieces']['links_lost'])) {
      $form['pieces_alone'] = $this->note(isset($plan['concerts']) ? 'concerts' : NULL,
        'Œuvres importées sans les concerts : reliées seulement aux concerts déjà sur le site (même nom et même date)'
        . ' : ' . $plan['pieces']['links_found'] . ' lien(s) retrouvé(s), ' . $plan['pieces']['links_lost'] . ' perdu(s).');
    }
    if (isset($plan['sheets']) && ($plan['sheets']['attached'] || $plan['sheets']['unfiled'])) {
      $form['sheets_alone'] = $this->note(isset($plan['pieces']) ? 'pieces' : NULL,
        'Partitions importées sans les œuvres : ' . $plan['sheets']['attached'] . ' rattachée(s) à l’œuvre du site qui a le même titre, '
        . $plan['sheets']['unfiled'] . ' sans œuvre (aucune du même titre) : celles-ci seront non publiées, à classer dans « Import ».');
    }

    $notes = [];
    if (!empty($plan['users']['existing'])) {
      $notes[] = 'Un compte est ignoré si son identifiant ou son email existe déjà.';
    }
    if (!empty($plan['users']['create'])) {
      $notes[] = 'Les comptes sont créés sans mot de passe : envoyez ensuite les liens de connexion depuis la page Musiciens.';
    }
    if (!empty($plan['sections']['unknown'])) {
      $notes[] = 'Pupitres inconnus sur ce site, ignorés : ' . implode(', ', $plan['sections']['unknown']) . '.';
    }
    if ($missing = $plan['sheets']['missing'] ?? []) {
      $n = count($missing);
      $notes[] = 'PDF absents du dossier private/sheets/ : ' . implode(', ', array_slice($missing, 0, 20)) . ($n > 20 ? ' et ' . ($n - 20) . ' autres' : '')
        . '. Ces partitions ne seront pas créées ; déposez les PDF par FTP et importez à nouveau le fichier.';
    }
    $form['notes'] = ['#theme' => 'item_list', '#items' => $notes, '#access' => (bool) $notes];
    $form['actions'] = [
      '#type' => 'actions',
      'submit' => ['#type' => 'submit', '#value' => 'Importer'],
      'back' => [
        '#type' => 'submit',
        '#value' => 'Annuler',
        '#submit' => ['::back'],
        '#limit_validation_errors' => [],
        '#attributes' => ['class' => ['button--secondary']],
      ],
    ];
    return $form;
  }

  /**
   * Paragraph shown only when the part $unless is unchecked (always if NULL).
   */
  private function note(?string $unless, string $text): array {
    $note = ['#type' => 'container', 'text' => ['#markup' => '<p>' . htmlspecialchars($text) . '</p>']];
    if ($unless !== NULL) {
      $note['#states'] = ['visible' => [':input[name="parts[' . $unless . ']"]' => ['checked' => FALSE]]];
    }
    return $note;
  }

  public function validateExport(array &$form, FormStateInterface $form_state): void {
    if (!array_filter((array) $form_state->getValue('export_parts'))) {
      $form_state->setErrorByName('export_parts', 'Cochez au moins une partie à exporter.');
    }
  }

  public function export(array &$form, FormStateInterface $form_state): void {
    $parts = array_values(array_filter((array) $form_state->getValue('export_parts')));
    $json = json_encode($this->backup->export($parts), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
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

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    if ($form_state->get('plan') !== NULL && ($form_state->getTriggeringElement()['#parents'] ?? []) === ['submit']
      && !array_filter((array) $form_state->getValue('parts'))) {
      $form_state->setErrorByName('parts', 'Cochez au moins une partie à importer.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    if ($data = $form_state->get('data')) {
      batch_set(BackupBatch::batch($data, array_values(array_filter((array) $form_state->getValue('parts')))));
    }
    $form_state->setRedirect('partotheque.backup');
  }

}
