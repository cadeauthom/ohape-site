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
use Drupal\partotheque\Form\PiecesForm;
use Drupal\partotheque\ViewMode;

/**
 * All concerts: name, date and program. Without a date: permanent.
 *
 * Pieces made visible without a concert are listed separately. The archivist
 * also sees the state, "Modifier", disabled concerts, pieces without a
 * concert and the table of all pieces (editable in batches).
 */
final class ProgramsController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(
    private readonly Concerts $concerts,
    private readonly FormBuilderInterface $formBuilder,
    private readonly ViewMode $viewMode,
    private readonly AccountInterface $currentUser,
    private readonly TimeInterface $time,
    private readonly DateFormatterInterface $dateFormatter,
  ) {}

  public function page(): array {
    $manages = $this->viewMode->editing() && $this->currentUser->hasPermission('edit terms in concert');
    $today = $this->dateFormatter->format($this->time->getRequestTime(), 'custom', 'Y-m-d');
    $back = ['query' => ['destination' => Url::fromRoute('partotheque.programs')->toString()]];

    $upcoming = $permanent = $past = [];
    foreach ($this->concerts->all() as $id => [$name, $date, $active]) {
      if (!$active && !$manages) {
        continue;
      }
      $concert = [
        'id' => $id,
        'name' => $name,
        'date' => implode('/', array_reverse(explode('-', $date))),
        'active' => $active,
        'pieces' => $this->links($this->concerts->program($id)),
        'all' => $this->sheets(['concert' => $id]),
        'edit' => $manages ? Url::fromRoute('entity.taxonomy_term.edit_form', ['taxonomy_term' => $id])->toString() : NULL,
      ];
      if ($date === '') {
        $permanent[] = $concert;
      }
      elseif ($date >= $today) {
        $upcoming[] = $concert;
      }
      else {
        array_unshift($past, $concert);
      }
    }

    // Visible without an active concert: for everyone.
    $others = array_values($this->links($this->concerts->visibleWithoutConcert()));
    $only = [];
    $all = NULL;
    if ($manages) {
      $pieces = $this->concerts->withoutConcert();
      foreach ($this->links($pieces) as $id => $link) {
        $only[] = $link + [
          'edit' => $pieces[$id]->toUrl('edit-form', $back)->toString(),
          'visible' => Concerts::visibleAlone($pieces[$id]),
        ];
      }
      $all = $this->formBuilder->getForm(PiecesForm::class);
    }

    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
{% if only %}
  <section class="concert concert--only">
    <h2>Œuvres sans concert</h2>
    <p class="description">Les musiciens ne les voient pas, sauf celles rendues visibles. Ajoutez-les au programme d’un concert, ou rendez-les visibles dans le tableau en bas de page.</p>
    <ul>{% for o in only %}<li><a href="{{ o.url }}">{{ o.title }}</a>{% if o.visible %} <span class="state">visible</span>{% endif %} <a class="action" href="{{ o.edit }}" aria-label="Choisir les concerts de {{ o.title }}">Choisir un concert</a></li>{% endfor %}</ul>
  </section>
{% endif %}
{% if not upcoming and not permanent and not past %}<p>Aucun concert pour le moment.</p>{% endif %}
{% for group in [{title: '', list: upcoming}, {title: '', list: permanent}, {title: 'Concerts passés', list: past}] %}
  {% if group.title and group.list %}<h2>{{ group.title }}</h2>{% endif %}
  {% for c in group.list %}
    <article class="concert" id="concert-{{ c.id }}">
      <h3>{{ c.name }} <span>{{ c.date ?: 'Permanent' }}</span></h3>
      {% if c.edit %}<p class="state">{{ c.active ? 'Activé' : 'Désactivé, invisible pour les musiciens' }} <a class="action" href="{{ c.edit }}" aria-label="Modifier {{ c.name }}">Modifier</a></p>{% endif %}
      {% if c.pieces %}
        <ul>{% for o in c.pieces %}<li><a href="{{ o.url }}">{{ o.title }}</a></li>{% endfor %}</ul>
        <p><a href="{{ c.all }}">Toutes les partitions du concert</a></p>
      {% else %}
        <p class="description">Aucune œuvre au programme.</p>
      {% endif %}
    </article>
  {% endfor %}
{% endfor %}
{% if others %}
  <section class="concert concert--others">
    <h2>Autres œuvres disponibles</h2>
    <ul>{% for o in others %}<li><a href="{{ o.url }}">{{ o.title }}</a></li>{% endfor %}</ul>
  </section>
{% endif %}
{{ all }}
TWIG,
      '#context' => ['upcoming' => $upcoming, 'permanent' => $permanent, 'past' => $past, 'only' => $only, 'others' => $others, 'all' => $all],
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * Title and link to the sheets of each piece, by title.
   */
  private function links(array $pieces): array {
    $links = array_map(fn($piece) => [
      'title' => (string) $piece->label(),
      'url' => $this->sheets(['title' => $piece->id()]),
    ], $pieces);
    uasort($links, static fn($a, $b) => strnatcasecmp($a['title'], $b['title']));
    return $links;
  }

  /**
   * No section in the address: the person's own applies.
   */
  private function sheets(array $query): string {
    return Url::fromRoute('view.sheets.page', [], ['query' => $query + ['concert' => 'All', 'title' => 'All']])->toString();
  }

}
