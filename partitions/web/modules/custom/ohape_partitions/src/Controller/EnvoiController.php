<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Controller;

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
use Drupal\ohape_partitions\Brouillons;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Envoi des PDF, un fichier par requête.
 *
 * PHP refuse plus de 20 fichiers par requête chez OVH ; un par un, il n'y a
 * plus de limite commune ni de durée maximale pour l'ensemble.
 */
final class EnvoiController implements ContainerInjectionInterface {

  use AutowireTrait;

  /**
   * Autant que de lignes sur la page « À valider ».
   */
  public const MAX = 50;

  private const DOSSIER = 'private://partitions';

  public function __construct(
    private readonly Brouillons $brouillons,
    private readonly FileUploadHandlerInterface $uploadHandler,
    private readonly FileSystemInterface $fileSystem,
    #[Autowire(service: 'csrf_token')]
    private readonly CsrfTokenGenerator $csrfToken,
  ) {}

  public function page(): array {
    $size = Environment::getUploadMaxSize();
    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<div class="envoi" data-envoi>
  <p>Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.</p>
  <label for="envoi-fichiers">Fichiers PDF</label>
  <input type="file" id="envoi-fichiers" multiple accept=".pdf,application/pdf" aria-describedby="envoi-aide">
  <p class="description" id="envoi-aide">{{ max }} fichiers au maximum par envoi, {{ size }} par fichier. Vous pouvez aussi les glisser ici.</p>
  <div data-envoi-suivi hidden>
    <progress value="0" max="1" aria-label="Avancement"></progress>
    <p role="status" data-envoi-texte></p>
    <ul data-envoi-erreurs></ul>
    <a class="button" href="{{ valider }}" data-envoi-suite hidden>Continuer vers la validation</a>
  </div>
  <noscript><p>L’envoi demande JavaScript : activez-le dans votre navigateur.</p></noscript>
</div>
TWIG,
      '#context' => [
        'max' => self::MAX,
        'size' => ByteSizeMarkup::create($size),
        'valider' => Url::fromRoute('ohape_partitions.valider')->toString(),
      ],
      '#attached' => [
        'library' => ['ohape_partitions/envoi'],
        'drupalSettings' => [
          'ohapeEnvoi' => [
            'url' => Url::fromRoute('ohape_partitions.envoi_fichier')->toString(),
            'jeton' => $this->csrfToken->get(CsrfRequestHeaderAccessCheck::TOKEN_KEY),
            'max' => self::MAX,
            'taille' => $size,
          ],
        ],
      ],
      // Le jeton est propre à la session.
      '#cache' => ['max-age' => 0],
    ];
  }

  public function fichier(Request $request): JsonResponse {
    $upload = $request->files->get('fichier');
    if (!$upload instanceof UploadedFile) {
      return $this->refus('fichier non reçu, peut-être trop lourd');
    }
    if (!$upload->isValid()) {
      return $this->refus(in_array($upload->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], TRUE) ? 'fichier trop lourd' : 'envoi interrompu');
    }
    // La norme tolère quelques octets avant l'en-tête.
    if (!str_contains((string) file_get_contents($upload->getPathname(), FALSE, NULL, 0, 1024), '%PDF-')) {
      return $this->refus('ce n’est pas un PDF');
    }
    if ($this->brouillons->existe($upload->getClientOriginalName(), $upload->getPathname())) {
      return new JsonResponse(['etat' => 'doublon']);
    }
    $directory = self::DOSSIER;
    $this->fileSystem->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
    $result = $this->uploadHandler->handleFileUpload(
      new FormUploadedFile($upload),
      ['FileExtension' => ['extensions' => 'pdf']],
      self::DOSSIER,
      FileExists::Rename,
    );
    if ($result->hasViolations()) {
      return $this->refus(strip_tags((string) $result->getViolations()->get(0)->getMessage()));
    }
    $this->brouillons->creer($result->getFile());
    return new JsonResponse(['etat' => 'ok']);
  }

  private function refus(string $message): JsonResponse {
    return new JsonResponse(['etat' => 'refus', 'message' => $message], 422);
  }

}
