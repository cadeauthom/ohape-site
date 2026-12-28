<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Component\Datetime\TimeInterface;
use Drupal\Core\Datetime\DateFormatterInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Concerts;
use Drupal\partotheque\Form\OeuvresForm;

/**
 * Tous les concerts : nom, date et programme. Sans date : permanent.
 *
 * Les œuvres rendues visibles sans concert sont listées à part. L'archiviste
 * voit en plus l'état, « Modifier », les concerts désactivés, les œuvres sans
 * concert et le tableau de toutes les œuvres (modifiables par lot).
 */
final class ConcertsController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    private readonly Concerts $concerts,
    private readonly FormBuilderInterface $formBuilder,
    private readonly AccountInterface $currentUser,
    private readonly TimeInterface $time,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  public function page(): array {
    $gere = $this->currentUser->hasPermission('edit terms in concert');
    $today = $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d');
    $retour = ['query' => ['destination' => Url::fromRoute('partotheque.concerts')->toString()]];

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

    // Visibles sans concert activé : pour tous.
    $autres = array_values($this->liens($this->concerts->visiblesSansConcert()));
    $seules = [];
    $toutes = NULL;
    if ($gere) {
      $oeuvres = $this->concerts->sansConcert();
      foreach ($this->liens($oeuvres) as $id => $lien) {
        $seules[] = $lien + [
          'modifier' => $oeuvres[$id]->toUrl('edit-form', $retour)->toString(),
          'visible' => Concerts::visibleSeule($oeuvres[$id]),
        ];
      }
      $toutes = $this->formBuilder->getForm(OeuvresForm::class);
    }

    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
{% if seules %}
  <section class="concert concert--seules">
    <h2>Œuvres sans concert</h2>
    <p class="description">Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.</p>
    <ul>{% for o in seules %}<li><a href="{{ o.url }}">{{ o.titre }}</a>{% if o.visible %} <span class="etat">visible</span>{% endif %} <a class="action" href="{{ o.modifier }}" aria-label="Choisir les concerts de {{ o.titre }}">Choisir un concert</a></li>{% endfor %}</ul>
  </section>
{% endif %}
{% if toutes %}<p><a href="#oeuvres">Toutes les œuvres, à modifier par lot</a></p>{% endif %}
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
{% if autres %}
  <section class="concert concert--autres">
    <h2>Autres œuvres disponibles</h2>
    <ul>{% for o in autres %}<li><a href="{{ o.url }}">{{ o.titre }}</a></li>{% endfor %}</ul>
  </section>
{% endif %}
{{ toutes }}
TWIG,
      '#context' => ['venir' => $venir, 'permanents' => $permanents, 'passes' => $passes, 'seules' => $seules, 'autres' => $autres, 'toutes' => $toutes],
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
