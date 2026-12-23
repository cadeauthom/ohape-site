<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Controller;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Access\AccessResultInterface;
use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Url;
use Drupal\ohape_partitions\Concerts;
use Drupal\taxonomy\TermInterface;

/**
 * Page d'un concert : nom, date et programme.
 */
final class ConcertController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(private readonly Concerts $concerts) {}

  public function title(TermInterface $taxonomy_term): string {
    return (string) $taxonomy_term->label();
  }

  /**
   * Un concert désactivé n'est montré qu'à ceux qui gèrent les partitions.
   */
  public function access(TermInterface $taxonomy_term, AccountInterface $account): AccessResultInterface {
    return AccessResult::allowedIf($taxonomy_term->bundle() === 'concert'
      && $account->hasPermission('view media')
      && (Concerts::actif($taxonomy_term) || $account->hasPermission('edit any partition media')))
      ->cachePerPermissions()->addCacheableDependency($taxonomy_term);
  }

  public function page(TermInterface $taxonomy_term): array {
    $list = static fn(array $query): string => Url::fromRoute('view.partitions.page', [], ['query' => $query + ['concert' => 'All', 'titre' => 'All', 'pupitre' => 'All']])->toString();
    $oeuvres = [];
    foreach ($this->concerts->programme($taxonomy_term->id()) as $id => $oeuvre) {
      $oeuvres[] = ['titre' => $oeuvre->label(), 'url' => $list(['titre' => $id])];
    }
    usort($oeuvres, static fn($a, $b) => strnatcasecmp($a['titre'], $b['titre']));
    $edit = $taxonomy_term->toUrl('edit-form');
    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<p><strong>Date :</strong> {{ date }}{% if not actif %} <strong>(désactivé, invisible pour les musiciens)</strong>{% endif %}</p>
<h2>Programme</h2>
{% if oeuvres %}
  <ul class="liste-programme">{% for o in oeuvres %}<li><a href="{{ o.url }}">{{ o.titre }}</a></li>{% endfor %}</ul>
{% else %}
  <p>Aucune œuvre au programme pour le moment.</p>
{% endif %}
<p class="form-actions">
  {% if oeuvres %}<a class="button" href="{{ toutes }}">Toutes les partitions du concert</a>{% endif %}
  {% if modifier %}<a class="button button--secondary" href="{{ modifier }}">Modifier</a>{% endif %}
</p>
TWIG,
      '#context' => [
        'date' => implode('/', array_reverse(explode('-', (string) $taxonomy_term->get('field_date')->value))),
        'actif' => Concerts::actif($taxonomy_term),
        'oeuvres' => $oeuvres,
        'toutes' => $list(['concert' => $taxonomy_term->id()]),
        'modifier' => $edit->access() ? $edit->toString() : NULL,
      ],
      '#cache' => ['max-age' => 0],
    ];
  }

}
