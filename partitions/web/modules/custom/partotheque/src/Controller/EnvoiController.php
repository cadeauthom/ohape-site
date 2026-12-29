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
use Drupal\partotheque\Brouillons;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;

/**
 * Envoi des PDF, un fichier par requête.
 *
 * PHP refuse plus de 20 fichiers par requête chez OVH ; un par un, il n'y a
 * plus de limite commune ni de durée maximale pour l'ensemble.
 */
final class EnvoiController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    private readonly Brouillons $brouillons,
    private readonly FileUploadHandlerInterface $uploadHandler,
    private readonly FileSystemInterface $fileSystem,
    #[Autowire(service: 'csrf_token')]
    private readonly CsrfTokenGenerator $csrfToken,
  ) {}

  /**
   * Ancienne page « Envoyer des PDF » : l'envoi est maintenant en haut de « À valider ».
   */
  public function page(): RedirectResponse {
    return new RedirectResponse(Url::fromRoute('partotheque.valider')->toString(), 301);
  }

  /**
   * Zone d'envoi, affichée en haut de la page des nouveaux PDF.
   */
  public function zone(): array {
    $size = Environment::getUploadMaxSize();
    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<div class="envoi" data-envoi>
  <p>Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.</p>
  <label for="envoi-fichiers">Fichiers PDF</label>
  <input type="file" id="envoi-fichiers" multiple accept=".pdf,application/pdf" aria-describedby="envoi-aide">
  <p class="description" id="envoi-aide">Glissez les fichiers ici ou choisissez-les ({{ size }} au maximum par fichier). Le titre et l’instrument sont lus dans le nom du fichier, par exemple « Marche slave - Clarinette 1.pdf ». Rien n’est visible par les musiciens avant validation.</p>
  <div data-envoi-suivi hidden>
    <progress value="0" max="1" aria-label="Avancement"></progress>
    <p role="status" data-envoi-texte></p>
    <ul data-envoi-erreurs></ul>
    <a class="button" href="{{ valider }}" data-envoi-suite hidden>Afficher les partitions envoyées</a>
  </div>
  <noscript><p>L’envoi demande JavaScript : activez-le dans votre navigateur.</p></noscript>
</div>
TWIG,
      '#context' => [
        'size' => ByteSizeMarkup::create($size),
        'valider' => Url::fromRoute('partotheque.valider')->toString(),
      ],
      '#attached' => [
        'library' => ['partotheque/envoi'],
        'drupalSettings' => [
          'partothequeEnvoi' => [
            'url' => Url::fromRoute('partotheque.envoi_fichier')->toString(),
            'jeton' => $this->csrfToken->get(CsrfRequestHeaderAccessCheck::TOKEN_KEY),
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
    if (!Brouillons::pdf($upload->getPathname())) {
      return $this->refus('ce n’est pas un PDF');
    }
    if ($this->brouillons->existe($upload->getClientOriginalName(), $upload->getPathname())) {
      return new JsonResponse(['etat' => 'doublon']);
    }
    $directory = Brouillons::DOSSIER;
    $this->fileSystem->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY | FileSystemInterface::MODIFY_PERMISSIONS);
    $result = $this->uploadHandler->handleFileUpload(
      new FormUploadedFile($upload),
      ['FileExtension' => ['extensions' => 'pdf']],
      Brouillons::DOSSIER,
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
