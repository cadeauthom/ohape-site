<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Url;
use Drupal\file\FileUsage\FileUsageInterface;
use Drupal\media\MediaInterface;
use Drupal\node\NodeInterface;
use Drupal\ohape_partitions\Concerts;
use Drupal\ohape_partitions\Telechargements;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Ce qui disparaît, et ce qui ne doit pas disparaître.
 */
final class MenageHooks {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Concerts $concerts,
    #[Autowire(service: 'file.usage')]
    private readonly FileUsageInterface $fileUsage,
    private readonly Telechargements $telechargements,
  ) {}

  /**
   * Supprimer une partition supprime son PDF.
   */
  #[Hook('media_delete')]
  public function mediaDelete(MediaInterface $media): void {
    if ($media->bundle() !== 'partition') {
      return;
    }
    $this->telechargements->oublier($media->id());
    $file = $media->get('field_media_document')->entity;
    if ($file && !$this->fileUsage->listUsage($file)) {
      $file->delete();
    }
  }

  /**
   * Supprimer une œuvre supprime ses partitions, donc leurs PDF.
   */
  #[Hook('node_predelete')]
  public function oeuvrePredelete(NodeInterface $node): void {
    if ($node->bundle() === 'oeuvre') {
      $storage = $this->entityTypeManager->getStorage('media');
      $storage->delete($storage->loadMultiple($this->concerts->partitions($node->id())));
    }
  }

  /**
   * La confirmation annonce ce qui va disparaître.
   */
  #[Hook('form_node_oeuvre_delete_form_alter')]
  public function oeuvreDeleteForm(array &$form, FormStateInterface $form_state): void {
    $oeuvre = $form_state->getFormObject()->getEntity();
    $count = count($this->concerts->partitions($oeuvre->id()));
    $form['#title'] = 'Supprimer l’œuvre « ' . $oeuvre->label() . ' » ?';
    $form['description'] = [
      '#type' => 'inline_template',
      '#template' => '<p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}',
      '#context' => [
        'n' => $count,
        'concerts' => array_map(static fn($c) => $c->label(), array_values($oeuvre->get('field_concerts')->referencedEntities())),
      ],
    ];
    if (isset($form['actions']['cancel']['#url'])) {
      $form['actions']['cancel']['#url'] = Url::fromRoute('view.oeuvres.page');
    }
    $form['actions']['submit']['#submit'][] = [FormHooks::class, 'goToOeuvres'];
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
