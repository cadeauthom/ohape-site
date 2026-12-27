<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Controller;

use Drupal\Core\Access\CsrfTokenGenerator;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Url;
use Drupal\ohape_partitions\Telechargements;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;

/**
 * Télécharge plusieurs partitions dans un fichier zip.
 */
final class ZipController implements ContainerInjectionInterface {

  use AutowireTrait;

  public const MAX = 200;

  /**
   * Valeur du jeton CSRF du formulaire zip.
   */
  public const JETON = 'ohape_partitions_zip';

  private const MAX_OCTETS = 300 * 1024 * 1024;

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly FileSystemInterface $fileSystem,
    private readonly MessengerInterface $messenger,
    private readonly Telechargements $telechargements,
    #[Autowire(service: 'csrf_token')]
    private readonly CsrfTokenGenerator $csrfToken,
  ) {}

  public function telecharger(Request $request): Response {
    if (!$this->csrfToken->validate($request->request->getString('jeton'), self::JETON)) {
      return $this->refus('La page a expiré : rechargez-la puis recommencez.');
    }
    // Sans case cochée : toutes les partitions affichées.
    $ids = $request->request->all()['ids'] ?? explode(',', $request->request->getString('tout'));
    $ids = is_array($ids) ? array_unique(array_filter($ids, static fn($id) => is_string($id) && ctype_digit($id))) : [];
    if (count($ids) > self::MAX) {
      return $this->refus('Un zip contient au maximum ' . self::MAX . ' partitions. Choisissez un concert ou un pupitre.');
    }

    $files = [];
    $size = 0;
    foreach ($this->entityTypeManager->getStorage('media')->loadMultiple($ids) as $media) {
      // Même contrôle que pour ouvrir le PDF seul.
      if ($media->bundle() !== 'partition' || !$media->isPublished() || !$media->access('view')) {
        continue;
      }
      $path = $this->fileSystem->realpath((string) $media->get('field_media_document')->entity?->getFileUri());
      $folder = $this->nom((string) $media->get('field_oeuvre')->entity?->label()) ?: 'Sans titre';
      $base = $folder . '/' . ($this->nom(preg_replace('/\.pdf$/i', '', (string) $media->label())) ?: 'Partition');
      if (!$path || !is_file($path)) {
        return $this->refus('Le fichier de « ' . $base . ' » est introuvable. Prévenez l’archiviste.');
      }
      $name = $base;
      for ($i = 2; isset($files[mb_strtolower($name)]); $i++) {
        $name = "$base ($i)";
      }
      $files[mb_strtolower($name)] = [$path, "$name.pdf", $media->id()];
      $size += filesize($path);
    }
    if (!$files) {
      return $this->refus('Aucune partition à télécharger.');
    }
    if ($size > self::MAX_OCTETS) {
      return $this->refus('Cette sélection est trop lourde (300 Mo au maximum). Choisissez un concert ou un pupitre.');
    }

    $temp = $this->fileSystem->realpath($this->fileSystem->tempnam('temporary://', 'zip'));
    // Supprimé même si le téléchargement est interrompu.
    register_shutdown_function(static function () use ($temp): void {
      if (is_file($temp)) {
        unlink($temp);
      }
    });
    $zip = new \ZipArchive();
    $ok = $zip->open($temp, \ZipArchive::OVERWRITE) === TRUE;
    foreach ($files as [$path, $name]) {
      // Un PDF est déjà compressé.
      $ok = $ok && $zip->addFile($path, $name, 0, 0, \ZipArchive::FL_ENC_UTF_8)
        && $zip->setCompressionName($name, \ZipArchive::CM_STORE);
    }
    if (!$ok || !$zip->close()) {
      return $this->refus('Le zip n’a pas pu être créé. Réessayez avec moins de partitions.');
    }
    $this->telechargements->ajouter(array_column($files, 2));
    $response = new BinaryFileResponse($temp, 200, ['Content-Type' => 'application/zip'], FALSE);
    $response->setContentDisposition('attachment', 'partitions-ohape.zip');
    $response->headers->set('Cache-Control', 'private, no-store');
    return $response;
  }

  private function refus(string $message): Response {
    $this->messenger->addError($message);
    return new RedirectResponse(Url::fromRoute('view.partitions.page')->toString(), 303);
  }

  /**
   * Nom accepté par Windows, macOS et Linux.
   */
  private function nom(string $name): string {
    $name = preg_replace('/[\\\\\/:*?"<>|\x00-\x1f]+/u', ' ', $name);
    return trim(mb_substr(trim(preg_replace('/\s+/u', ' ', $name)), 0, 100), ' .');
  }

}
