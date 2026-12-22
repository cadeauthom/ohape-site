<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\file\FileUsage\FileUsageInterface;
use Drupal\media\MediaInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Ce qui disparaît, et ce qui ne doit pas disparaître.
 */
final class MenageHooks {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    #[Autowire(service: 'file.usage')]
    private readonly FileUsageInterface $fileUsage,
  ) {}

  /**
   * Supprimer une partition supprime son PDF.
   */
  #[Hook('media_delete')]
  public function mediaDelete(MediaInterface $media): void {
    if ($media->bundle() !== 'partition') {
      return;
    }
    $file = $media->get('field_media_document')->entity;
    if ($file && !$this->fileUsage->listUsage($file)) {
      $file->delete();
    }
  }

  /**
   * Une œuvre qui a des partitions ne peut pas être supprimée.
   */
  #[Hook('form_node_oeuvre_delete_form_alter')]
  public function oeuvreDeleteForm(array &$form, FormStateInterface $form_state): void {
    $id = $form_state->getFormObject()->getEntity()->id();
    $count = (int) $this->entityTypeManager->getStorage('media')->getQuery()->accessCheck(FALSE)
      ->condition('bundle', 'partition')->condition('field_oeuvre', $id)->count()->execute();
    if ($count) {
      $form['description'] = ['#markup' => '<p>Impossible : cette œuvre a encore ' . ($count > 1 ? "$count partitions" : '1 partition') . '. Supprimez-les ou rattachez-les à une autre œuvre d’abord.</p>'];
      $form['actions']['submit']['#access'] = FALSE;
    }
  }

  /**
   * Le départ d'une personne n'efface jamais les partitions qu'elle a ajoutées.
   */
  #[Hook('user_cancel_methods_alter')]
  public function cancelMethods(array &$methods): void {
    unset($methods['user_cancel_block_unpublish'], $methods['user_cancel_delete']);
    if (isset($methods['user_cancel_block'])) {
      $methods['user_cancel_block']['title'] = 'Bloquer le compte : plus d’accès, compte conservé';
    }
    if (isset($methods['user_cancel_reassign'])) {
      $methods['user_cancel_reassign']['title'] = 'Supprimer le compte et ses données personnelles (les partitions ajoutées restent)';
    }
  }

}
