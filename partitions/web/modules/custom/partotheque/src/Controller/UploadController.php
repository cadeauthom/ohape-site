<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Component\Utility\Environment;
use Drupal\Core\Access\CsrfRequestHeaderAccessCheck;
use Drupal\Core\Access\CsrfTokenGenerator;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\File\FileExists;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\Core\Url;
use Drupal\file\Upload\FileUploadHandlerInterface;
use Drupal\file\Upload\FormUploadedFile;
use Drupal\partotheque\Drafts;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * PDF upload, one file per request.
 *
 * PHP refuses more than 20 files per request at OVH; one by one, there is no
 * shared limit nor maximum duration for the whole set any more.
 */
final class UploadController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    private readonly Drafts $drafts,
    private readonly FileUploadHandlerInterface $uploadHandler,
    private readonly FileSystemInterface $fileSystem,
    #[Autowire(service: 'csrf_token')]
    private readonly CsrfTokenGenerator $csrfToken,
  ) {}

  /**
   * Former "Envoyer des PDF" page: the upload is now at the top of the import page.
   */
  public function page(): RedirectResponse {
    return new RedirectResponse(Url::fromRoute('partotheque.import')->toString(), 301);
  }

  /**
   * Upload drop zone, shown at the top of the new PDFs page.
   */
  public function dropZone(): array {
    $size = Environment::getUploadMaxSize();
    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<div class="upload" data-upload>
  <label for="upload-files">Envoyer des PDF</label>
  <input type="file" id="upload-files" multiple accept=".pdf,application/pdf" aria-describedby="upload-help">
  <p class="description" id="upload-help">Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.</p>
  <div data-upload-progress hidden>
    <progress value="0" max="1" aria-label="Avancement"></progress>
    <p role="status" data-upload-text></p>
    <ul data-upload-errors></ul>
    <a class="button" href="{{ import }}" data-upload-next hidden>Afficher les partitions envoyées</a>
  </div>
  <noscript><p>L’envoi demande JavaScript : activez-le dans votre navigateur.</p></noscript>
</div>
TWIG,
      '#context' => [
        'size' => ByteSizeMarkup::create($size),
        'import' => Url::fromRoute('partotheque.import')->toString(),
      ],
      '#attached' => [
        'library' => ['partotheque/upload'],
        'drupalSettings' => [
          'partothequeUpload' => [
            'url' => Url::fromRoute('partotheque.upload_file')->toString(),
            'token' => $this->csrfToken->get(CsrfRequestHeaderAccessCheck::TOKEN_KEY),
            'size' => $size,
          ],
        ],
      ],
      // The token is specific to the session.
      '#cache' => ['max-age' => 0],
    ];
  }

  public function uploadFile(Request $request): JsonResponse {
    $upload = $request->files->get('file');
    if (!$upload instanceof UploadedFile) {
      return $this->refused('fichier non reçu, peut-être trop lourd');
    }
    if (!$upload->isValid()) {
      return $this->refused(in_array($upload->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], TRUE) ? 'fichier trop lourd' : 'envoi interrompu');
    }
    if (!Drafts::pdf($upload->getPathname())) {
      return $this->refused('ce n’est pas un PDF');
    }
    if ($this->drafts->exists($upload->getClientOriginalName(), $upload->getPathname())) {
      return new JsonResponse(['state' => 'duplicate']);
    }
    $directory = Drafts::FOLDER;
    $this->fileSystem->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
    $result = $this->uploadHandler->handleFileUpload(
      new FormUploadedFile($upload),
      ['FileExtension' => ['extensions' => 'pdf']],
      Drafts::FOLDER,
      FileExists::Rename,
    );
    if ($result->hasViolations()) {
      return $this->refused(strip_tags((string) $result->getViolations()->get(0)->getMessage()));
    }
    $this->drafts->create($result->getFile());
    return new JsonResponse(['state' => 'ok']);
  }

  private function refused(string $message): JsonResponse {
    return new JsonResponse(['state' => 'refused', 'message' => $message], 422);
  }

}
