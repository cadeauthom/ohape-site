<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Core\Access\CsrfTokenGenerator;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Downloads;
use Drupal\partotheque\Zip;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Downloads several sheets in a zip file.
 */
final class ZipController implements ContainerInjectionInterface {

  use AutowireTrait;

  public const MAX = Zip::MAX;

  /**
   * CSRF token value of the zip form.
   */
  public const TOKEN = 'partotheque_zip';

  /**
   * Prefix of temporary zips (deleted by cron after one hour).
   */
  public const PREFIX = 'zip';

  public function __construct(
    private readonly Zip $zip,
    private readonly FileSystemInterface $fileSystem,
    private readonly MessengerInterface $messenger,
    private readonly Downloads $downloads,
    #[Autowire(service: 'csrf_token')]
    private readonly CsrfTokenGenerator $csrfToken,
  ) {}

  public function download(Request $request): Response {
    if (!$this->csrfToken->validate($request->request->getString('token'), self::TOKEN)) {
      return $this->refuse('La page a expiré : rechargez-la puis recommencez.');
    }
    // No box checked: all displayed sheets.
    $ids = Zip::ids($request->request->all()['ids'] ?? explode(',', $request->request->getString('all')));

    $temp = $this->fileSystem->realpath($this->fileSystem->tempnam('temporary://', self::PREFIX));
    // Deleted even if the download is interrupted.
    register_shutdown_function(static function () use ($temp): void {
      if (is_file($temp)) {
        unlink($temp);
      }
    });
    [$added, , $error] = $this->zip->build($ids, $temp);
    if ($error) {
      return $this->refuse($error);
    }
    $this->downloads->add($added);
    $response = new BinaryFileResponse($temp, 200, ['Content-Type' => 'application/zip'], FALSE);
    $response->setContentDisposition('attachment', 'partitions.zip');
    $response->headers->set('Cache-Control', 'private, no-store');
    return $response;
  }

  private function refuse(string $message): Response {
    $this->messenger->addError($message);
    return new RedirectResponse(Url::fromRoute('view.sheets.page')->toString(), 303);
  }

}
