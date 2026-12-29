<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Core\Access\CsrfTokenGenerator;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Telechargements;
use Drupal\partotheque\Zip;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Télécharge plusieurs partitions dans un fichier zip.
 */
final class ZipController implements ContainerInjectionInterface {

  use AutowireTrait;

  public const MAX = Zip::MAX;

  /**
   * Valeur du jeton CSRF du formulaire zip.
   */
  public const JETON = 'partotheque_zip';

  /**
   * Préfixe des zips temporaires (effacés par le cron après une heure).
   */
  public const PREFIXE = 'zip';

  public function __construct(
    private readonly Zip $zip,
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
    $ids = Zip::ids($request->request->all()['ids'] ?? explode(',', $request->request->getString('tout')));

    $temp = $this->fileSystem->realpath($this->fileSystem->tempnam('temporary://', self::PREFIXE));
    // Supprimé même si le téléchargement est interrompu.
    register_shutdown_function(static function () use ($temp): void {
      if (is_file($temp)) {
        unlink($temp);
      }
    });
    [$mis, , $erreur] = $this->zip->construire($ids, $temp);
    if ($erreur) {
      return $this->refus($erreur);
    }
    $this->telechargements->ajouter($mis);
    $response = new BinaryFileResponse($temp, 200, ['Content-Type' => 'application/zip'], FALSE);
    $response->setContentDisposition('attachment', 'partitions.zip');
    $response->headers->set('Cache-Control', 'private, no-store');
    return $response;
  }

  private function refus(string $message): Response {
    $this->messenger->addError($message);
    return new RedirectResponse(Url::fromRoute('view.partitions.page')->toString(), 303);
  }

}
