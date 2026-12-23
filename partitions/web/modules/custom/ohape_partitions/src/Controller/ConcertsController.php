<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Controller;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\ohape_partitions\Concerts;
use Drupal\ohape_partitions\Titres;

/**
 * Tous les concerts : nom, date et programme. Sans date : permanent.
 *
 * L'archiviste voit en plus l'état, « Modifier », les concerts désactivés
 * les œuvres sans concert et le tableau de toutes les œuvres.
 */
final class ConcertsController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    private readonly Concerts $concerts,
    private readonly Titres $titres,
    private readonly AccountInterface $currentUser,
    private readonly TimeInterface $time,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  public function page(): array {
    $gere = $this->currentUser->hasPermission('edit terms in concert');
    $today = $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d');
    $retour = ['query' => ['destination' => Url::fromRoute('ohape_partitions.concerts')->toString()]];

    $venir = $permanents = $passes = [];
    foreach ($this->concerts->all() as $id => [$nom, $date, $actif]) {
      if (!$actif && !$gere) {
        continue;
      }
      $concert = [
        'id' => $id,
        'nom' => $nom,
        'date' => implode('/', array_reverse(explode('-', $date))),
        'actif' => $actif,
        'oeuvres' => $this->liens($this->concerts->programme($id)),
        'toutes' => $this->partitions(['concert' => $id]),
        'modifier' => $gere ? Url::fromRoute('entity.taxonomy_term.edit_form', ['taxonomy_term' => $id])->toString() : NULL,
      ];
      if ($date === '') {
        $permanents[] = $concert;
      }
      elseif ($date >= $today) {
        $venir[] = $concert;
      }
      else {
        array_unshift($passes, $concert);
      }
    }

    $seules = $toutes = [];
    if ($gere) {
      $oeuvres = $this->concerts->sansConcert();
      foreach ($this->liens($oeuvres) as $id => $lien) {
        $seules[] = $lien + ['modifier' => $oeuvres[$id]->toUrl('edit-form', $retour)->toString()];
      }
      $oeuvres = $this->titres->oeuvres();
      foreach ($this->liens($oeuvres) as $id => $lien) {
        $dates = $noms = [];
        foreach ($oeuvres[$id]->get('field_concerts')->referencedEntities() as $concert) {
          $dates[$concert->id()] = (string) $concert->get('field_date')->value;
          $noms[$concert->id()] = (string) $concert->label();
        }
        arsort($dates);
        $toutes[] = $lien + [
          // Du plus récent au plus ancien.
          'concerts' => array_values(array_replace($dates, $noms)),
          'modifier' => $oeuvres[$id]->toUrl('edit-form')->toString(),
        ];
      }
    }

    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
{% if seules %}
  <section class="concert concert--seules">
    <h2>Œuvres sans concert</h2>
    <p class="description">Les musiciens ne les voient pas. Ajoutez-les au programme d’un concert.</p>
    <ul>{% for o in seules %}<li><a href="{{ o.url }}">{{ o.titre }}</a> <a class="action" href="{{ o.modifier }}" aria-label="Choisir les concerts de {{ o.titre }}">Choisir un concert</a></li>{% endfor %}</ul>
  </section>
{% endif %}
{% if toutes %}<p><a href="#oeuvres">Toutes les œuvres ({{ toutes|length }})</a></p>{% endif %}
{% if not venir and not permanents and not passes %}<p>Aucun concert pour le moment.</p>{% endif %}
{% for groupe in [{titre: '', liste: venir}, {titre: '', liste: permanents}, {titre: 'Concerts passés', liste: passes}] %}
  {% if groupe.titre and groupe.liste %}<h2>{{ groupe.titre }}</h2>{% endif %}
  {% for c in groupe.liste %}
    <article class="concert" id="concert-{{ c.id }}">
      <h3>{{ c.nom }} <span>{{ c.date ?: 'Permanent' }}</span></h3>
      {% if c.modifier %}<p class="etat">{{ c.actif ? 'Activé' : 'Désactivé, invisible pour les musiciens' }} <a class="action" href="{{ c.modifier }}" aria-label="Modifier {{ c.nom }}">Modifier</a></p>{% endif %}
      {% if c.oeuvres %}
        <ul>{% for o in c.oeuvres %}<li><a href="{{ o.url }}">{{ o.titre }}</a></li>{% endfor %}</ul>
        <p><a href="{{ c.toutes }}">Toutes les partitions du concert</a></p>
      {% else %}
        <p class="description">Aucune œuvre au programme.</p>
      {% endif %}
    </article>
  {% endfor %}
{% endfor %}
{% if toutes %}
  <h2 id="oeuvres">Toutes les œuvres</h2>
  <table>
    <thead><tr><th data-tri aria-sort="ascending">Titre</th><th>Concerts</th><th>Action</th></tr></thead>
    <tbody>
      {% for o in toutes %}
        <tr><td><a href="{{ o.url }}">{{ o.titre }}</a></td><td>{{ o.concerts ? o.concerts|join(', ') : '–' }}</td><td><a href="{{ o.modifier }}" aria-label="Modifier {{ o.titre }}">Modifier</a></td></tr>
      {% endfor %}
    </tbody>
  </table>
{% endif %}
TWIG,
      '#context' => ['venir' => $venir, 'permanents' => $permanents, 'passes' => $passes, 'seules' => $seules, 'toutes' => $toutes],
      '#attached' => ['library' => $toutes ? ['ohape_partitions/tri'] : []],
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * Titre et lien vers les partitions de chaque œuvre, par titre.
   */
  private function liens(array $oeuvres): array {
    $liens = array_map(fn($oeuvre) => [
      'titre' => (string) $oeuvre->label(),
      'url' => $this->partitions(['titre' => $oeuvre->id()]),
    ], $oeuvres);
    uasort($liens, static fn($a, $b) => strnatcasecmp($a['titre'], $b['titre']));
    return $liens;
  }

  /**
   * Sans pupitre dans l'adresse : celui de la personne s'applique.
   */
  private function partitions(array $query): string {
    return Url::fromRoute('view.partitions.page', [], ['query' => $query + ['concert' => 'All', 'titre' => 'All']])->toString();
  }

}
