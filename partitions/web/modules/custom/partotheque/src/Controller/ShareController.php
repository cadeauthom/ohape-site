<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\Core\Url;
use Drupal\partotheque\Identity;
use Drupal\partotheque\Shares;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Share link, opened without an account.
 *
 * The address shows a page with a button: messaging apps that open the link
 * to show a preview do not consume a download.
 */
final class ShareController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    private readonly Shares $shares,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  public function page(string $token): array {
    $link = $this->shares->valid($token);
    if (!$link || !$this->shares->path($link)) {
      return $this->closed();
    }
    return [
      '#type' => 'inline_template',
      '#template' => '<div class="share-page"><p>{% if orchestra %}L’orchestre {{ orchestra }} vous partage{% else %}On vous partage{% endif %} {{ n }} partition(s) dans un fichier zip ({{ size }}).</p><form method="post" action="{{ action }}"><input type="submit" class="button button--primary" value="Télécharger le zip"></form><p class="description">Lien valable jusqu’au {{ end }} inclus, encore {{ rest }} téléchargement(s).</p><p class="description">Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if host %}, {{ host }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.</p></div>',
      '#context' => [
        'orchestra' => Identity::orchestra(),
        'n' => $link->count,
        'size' => ByteSizeMarkup::create((int) $link->size),
        'action' => Url::fromRoute('partotheque.share_zip', ['token' => $token])->toString(),
        'end' => $this->dateFormatter->format(Shares::lastDay($link), 'custom', 'd/m/Y'),
        'rest' => $link->max - $link->downloads,
        'host' => Identity::host(),
      ],
      '#cache' => ['max-age' => 0],
    ];
  }

  public function download(string $token): Response {
    $link = $this->shares->valid($token);
    $path = $link ? $this->shares->path($link) : NULL;
    if (!$path || !$this->shares->consume($link)) {
      return new RedirectResponse(Url::fromRoute('partotheque.share', ['token' => $token])->toString(), 303);
    }
    $response = new BinaryFileResponse($path, 200, ['Content-Type' => 'application/zip'], FALSE);
    $response->setContentDisposition('attachment', 'partitions.zip');
    $response->headers->set('Cache-Control', 'private, no-store');
    $response->headers->set('Referrer-Policy', 'no-referrer');
    return $response;
  }

  private function closed(): array {
    $contact = Identity::contact();
    return [
      '#type' => 'inline_template',
      '#template' => '<p>Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.{% if contact %} Pour en obtenir un nouveau, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.{% endif %}</p>',
      '#context' => ['contact' => $contact],
      '#cache' => ['max-age' => 0],
    ];
  }

}
