<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\StringTranslation\ByteSizeMarkup;
use Drupal\Core\Url;
use Drupal\partotheque\Identite;
use Drupal\partotheque\Partages;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lien de partage, ouvert sans compte.
 *
 * L'adresse affiche une page avec un bouton : les messageries qui ouvrent
 * le lien pour en montrer un aperçu ne consomment pas de téléchargement.
 */
final class PartageController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    private readonly Partages $partages,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  public function page(string $jeton): array {
    $lien = $this->partages->valable($jeton);
    if (!$lien || !$this->partages->chemin($lien)) {
      return $this->ferme();
    }
    return [
      '#type' => 'inline_template',
      '#template' => '<div class="partage"><p>{% if orchestre %}L’orchestre {{ orchestre }} vous partage{% else %}On vous partage{% endif %} {{ n }} partition(s) dans un fichier zip ({{ taille }}).</p><form method="post" action="{{ action }}"><input type="submit" class="button button--primary" value="Télécharger le zip"></form><p class="description">Lien valable jusqu’au {{ fin }} inclus, encore {{ reste }} téléchargement(s).</p><p class="description">Vos données : ce lien ne demande aucun compte et ne dépose aucun cookie. Le site ne garde rien de votre visite, seulement le nombre de téléchargements de ce lien et de chaque partition. L’hébergeur{% if hebergeur %}, {{ hebergeur }},{% endif %} conserve ses propres journaux techniques, comme la loi l’y oblige.</p></div>',
      '#context' => [
        'orchestre' => Identite::orchestre(),
        'n' => $lien->nombre,
        'taille' => ByteSizeMarkup::create((int) $lien->taille),
        'action' => Url::fromRoute('partotheque.partage_zip', ['jeton' => $jeton])->toString(),
        'fin' => $this->dateFormatter->format(Partages::dernierJour($lien), 'custom', 'd/m/Y'),
        'reste' => $lien->max - $lien->telechargements,
        'hebergeur' => Identite::hebergeur(),
      ],
      '#cache' => ['max-age' => 0],
    ];
  }

  public function telecharger(string $jeton): Response {
    $lien = $this->partages->valable($jeton);
    $chemin = $lien ? $this->partages->chemin($lien) : NULL;
    if (!$chemin || !$this->partages->consommer($lien)) {
      return new RedirectResponse(Url::fromRoute('partotheque.partage', ['jeton' => $jeton])->toString(), 303);
    }
    $response = new BinaryFileResponse($chemin, 200, ['Content-Type' => 'application/zip'], FALSE);
    $response->setContentDisposition('attachment', 'partitions.zip');
    $response->headers->set('Cache-Control', 'private, no-store');
    $response->headers->set('Referrer-Policy', 'no-referrer');
    return $response;
  }

  private function ferme(): array {
    $contact = Identite::contact();
    return [
      '#type' => 'inline_template',
      '#template' => '<p>Ce lien n’est plus valable : il a expiré, ou tous ses téléchargements ont été utilisés.{% if contact %} Pour en obtenir un nouveau, écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.{% endif %}</p>',
      '#context' => ['contact' => $contact],
      '#cache' => ['max-age' => 0],
    ];
  }

}
