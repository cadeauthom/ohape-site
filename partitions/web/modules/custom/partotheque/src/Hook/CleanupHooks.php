<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Url;
use Drupal\file\FileUsage\FileUsageInterface;
use Drupal\media\MediaInterface;
use Drupal\node\NodeInterface;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\Shares;
use Drupal\partotheque\Downloads;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * What disappears, and what must not disappear.
 */
final class CleanupHooks {

  /**
   * Pieces being deleted: id => TRUE.
   */
  private array $deleting = [];

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly Concerts $concerts,
    #[Autowire(service: 'file.usage')]
    private readonly FileUsageInterface $fileUsage,
    private readonly Downloads $downloads,
    private readonly MessengerInterface $messenger,
    private readonly Shares $shares,
  ) {}

  /**
   * Deleting a sheet deletes its PDF, and the share links containing it.
   */
  #[Hook('media_delete')]
  public function mediaDelete(MediaInterface $media): void {
    if ($media->bundle() !== 'sheet') {
      return;
    }
    $this->downloads->forget($media->id());
    $this->shares->removeSheets([$media->id()]);
    $file = $media->get('field_media_document')->entity;
    if ($file && !$this->fileUsage->listUsage($file)) {
      $file->delete();
    }
    $this->deleteIfEmpty($media->get('field_piece')->target_id);
  }

  /**
   * A sheet changes piece: the old one may end up empty.
   */
  #[Hook('media_update')]
  public function mediaUpdate(MediaInterface $media): void {
    $before = $media->bundle() === 'sheet' ? $media->getOriginal()?->get('field_piece')->target_id : NULL;
    if ($before && $before != $media->get('field_piece')->target_id && $title = $this->deleteIfEmpty($before)) {
      $this->messenger->addStatus("L’œuvre « $title » n’a plus de partition : elle a été supprimée.");
    }
  }

  /**
   * A piece that loses its last sheet disappears. Returns its title.
   */
  private function deleteIfEmpty(int|string|null $id): ?string {
    if (!$id || isset($this->deleting[$id]) || $this->concerts->sheets($id)) {
      return NULL;
    }
    $piece = $this->entityTypeManager->getStorage('node')->load($id);
    $piece?->delete();
    return $piece ? (string) $piece->label() : NULL;
  }

  /**
   * Deletion from the « Modifier » page: same notice as in the list.
   */
  #[Hook('form_media_sheet_delete_form_alter')]
  public function sheetDeleteForm(array &$form, FormStateInterface $form_state): void {
    $media = $form_state->getFormObject()->getEntity();
    $form['#title'] = 'Supprimer la partition « ' . $media->label() . ' » ?';
    $form['description'] = [
      '#type' => 'inline_template',
      '#template' => '<p>Le fichier PDF sera effacé. Cette action est définitive.</p>{% if titles %}<p><strong>Cette œuvre n’aura plus de partition et sera supprimée aussi :</strong> {{ titles|join(", ") }}.</p>{% endif %}',
      '#context' => ['titles' => $this->concerts->emptiedBy([$media->id()])],
    ];
    $form['actions']['submit']['#submit'][] = [self::class, 'goToList'];
  }

  public static function goToList(array $form, FormStateInterface $form_state): void {
    $form_state->setRedirect('view.sheets.page');
  }

  /**
   * Deleting a piece deletes its sheets, hence their PDFs.
   */
  #[Hook('node_predelete')]
  public function piecePredelete(NodeInterface $node): void {
    if ($node->bundle() === 'piece') {
      $this->deleting[$node->id()] = TRUE;
      $storage = $this->entityTypeManager->getStorage('media');
      $storage->delete($storage->loadMultiple($this->concerts->sheets($node->id())));
    }
  }

  /**
   * The confirmation announces what will disappear.
   */
  #[Hook('form_node_piece_delete_form_alter')]
  public function pieceDeleteForm(array &$form, FormStateInterface $form_state): void {
    $piece = $form_state->getFormObject()->getEntity();
    $count = count($this->concerts->sheets($piece->id()));
    $form['#title'] = 'Supprimer l’œuvre « ' . $piece->label() . ' » ?';
    $form['description'] = [
      '#type' => 'inline_template',
      '#template' => '<p>{% if n %}<strong>{{ n > 1 ? n ~ " partitions (PDF) seront supprimées" : "1 partition (PDF) sera supprimée" }} avec elle.</strong> {% endif %}Cette action est définitive.</p>{% if concerts %}<p>Elle est au programme de : {{ concerts|join(", ") }}. Pour la retirer d’un concert sans la supprimer, décochez-la dans son programme.</p>{% endif %}',
      '#context' => [
        'n' => $count,
        'concerts' => array_map(static fn($c) => $c->label(), array_values($piece->get('field_concerts')->referencedEntities())),
      ],
    ];
    if (isset($form['actions']['cancel']['#url'])) {
      $form['actions']['cancel']['#url'] = Url::fromRoute('partotheque.programs', [], ['fragment' => 'pieces']);
    }
    $form['actions']['submit']['#submit'][] = [FormHooks::class, 'goToPieces'];
  }

  /**
   * A person leaving never deletes the sheets they added.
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
