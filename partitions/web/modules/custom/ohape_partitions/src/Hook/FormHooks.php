<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Password\PasswordGeneratorInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Réduit les formulaires de gestion aux champs utiles.
 */
final class FormHooks {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly RequestStack $requestStack,
    private readonly PasswordGeneratorInterface $passwordGenerator,
  ) {}

  /**
   * Œuvre : création puis envoi des PDF.
   */
  #[Hook('form_node_oeuvre_form_alter')]
  public function oeuvreForm(array &$form): void {
    $this->hide($form, ['advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $form['actions']['submit']['#value'] = 'Enregistrer et envoyer les PDF';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToUpload'];
  }

  #[Hook('form_node_oeuvre_edit_form_alter')]
  public function oeuvreEditForm(array &$form): void {
    $this->hide($form, ['advanced', 'meta', 'author', 'options', 'revision', 'revision_information', 'revision_log', 'status']);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToOeuvres'];
  }

  public static function goToUpload(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('media_bulk_upload.upload_form', ['media_bulk_config' => 'partitions'],
      ['query' => ['oeuvre' => $form_state->getFormObject()->getEntity()->id()]]);
  }

  public static function goToOeuvres(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.oeuvres.page');
  }

  /**
   * Concert : nom et date.
   */
  #[Hook('form_taxonomy_term_concert_form_alter')]
  public function concertForm(array &$form): void {
    $this->hide($form, ['relations', 'advanced', 'revision', 'revision_information', 'revision_log_message', 'status']);
    $form['actions']['submit']['#submit'][] = [self::class, 'goToConcerts'];
    if (isset($form['actions']['overview'])) {
      $form['actions']['overview']['#access'] = FALSE;
    }
  }

  public static function goToConcerts(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.concerts.page');
  }

  /**
   * Partition seule : fichier, libellé, œuvre, pupitres.
   */
  #[Hook('form_media_partition_edit_form_alter')]
  public function partitionForm(array &$form): void {
    $this->hide($form, ['advanced', 'revision', 'revision_information', 'revision_log_message', 'status']);
    $form['name']['widget'][0]['value']['#title'] = 'Libellé';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToVerifier'];
  }

  public static function goToVerifier(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.partitions_gestion.page');
  }

  /**
   * Envoi en lot : les fichiers et l'œuvre.
   */
  #[Hook('form_media_bulk_upload_form_alter')]
  public function bulkForm(array &$form): void {
    $this->hide($form, ['information_wrapper']);
    $form['file_upload']['#title'] = 'Fichiers PDF';
    $form['file_upload']['#description'] = 'Jusqu’à ' . ini_get('max_file_uploads') . ' fichiers à la fois. Le pupitre est déduit du nom du fichier (« Clarinette 1.pdf »).';
    $form['submit']['#value'] = 'Ajouter ces partitions';
    if (!isset($form['fields']['shared'])) {
      return;
    }
    $shared = &$form['fields']['shared'];
    $form['fields']['#type'] = 'container';
    $form['fields']['#weight'] = -10;
    $this->hide($shared, ['advanced', 'revision', 'revision_information', 'revision_log_message']);
    if (!isset($shared['field_oeuvre']['widget'][0]['target_id'])) {
      return;
    }
    $element = &$shared['field_oeuvre']['widget'][0]['target_id'];
    // Sans œuvre, les partitions seraient introuvables.
    $element['#required'] = TRUE;
    $element['#description'] = 'Tapez les premières lettres du titre, puis choisissez dans la liste.';
    $id = $this->requestStack->getCurrentRequest()?->query->get('oeuvre');
    if (is_string($id) && ctype_digit($id)) {
      $oeuvre = $this->entityTypeManager->getStorage('node')->load($id);
      if ($oeuvre?->bundle() === 'oeuvre' && $oeuvre->access('view')) {
        $element['#default_value'] = $oeuvre;
      }
    }
  }

  /**
   * Nouveau compte : pas de mot de passe à saisir, un lien part par email.
   */
  #[Hook('form_user_register_form_alter')]
  public function newUserForm(array &$form): void {
    if (empty($form['administer_users']['#value'])) {
      return;
    }
    $form['account']['pass'] = [
      '#type' => 'value',
      '#value' => $this->passwordGenerator->generate(32),
    ];
    $form['account']['name']['#title'] = 'Identifiant';
    $form['account']['name']['#description'] = 'Pour se connecter, par exemple « prenom.nom ».';
    $form['account']['name']['#weight'] = -10;
    $form['account']['mail']['#title'] = 'Adresse email';
    $form['account']['mail']['#description'] = '';
    $form['account']['mail']['#required'] = TRUE;
    $form['account']['mail']['#weight'] = -9;
    $form['account']['status']['#access'] = FALSE;
    $form['account']['roles']['#default_value'] = ['musicien'];
    $form['account']['roles']['authenticated']['#access'] = FALSE;
    $form['account']['notify']['#title'] = 'Envoyer un email avec un lien pour choisir son mot de passe';
    $form['account']['notify']['#default_value'] = TRUE;
    $this->hide($form, ['language']);
    $form['actions']['submit']['#value'] = 'Créer le compte';
    $form['actions']['submit']['#submit'][] = [self::class, 'goToMusiciens'];
  }

  public static function goToMusiciens(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.musiciens.page');
  }

  #[Hook('form_user_form_alter')]
  public function userForm(array &$form): void {
    $this->hide($form, ['language']);
    $form['account']['mail']['#description'] = '';
    if (isset($form['account']['roles']['authenticated'])) {
      $form['account']['roles']['authenticated']['#access'] = FALSE;
    }
  }

  private function hide(array &$form, array $keys): void {
    foreach ($keys as $key) {
      if (isset($form[$key])) {
        $form[$key]['#access'] = FALSE;
      }
    }
  }

}
