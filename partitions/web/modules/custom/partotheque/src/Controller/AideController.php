<?php

declare(strict_types=1);

namespace Drupal\partotheque\Controller;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\DependencyInjection\ContainerInjectionInterface;
use Drupal\Core\Url;
use Drupal\partotheque\Identite;
use Drupal\partotheque\Instruments;

/**
 * Mode d'emploi pour l'archiviste.
 */
final class AideController implements ContainerInjectionInterface {

  use AutowireTrait;

  public function __construct(private readonly Instruments $instruments) {}

  public function page(): array {
    $url = static fn(string $route): string => Url::fromRoute($route)->toString();
    return [
      '#type' => 'inline_template',
      '#template' => <<<'TWIG'
<div class="aide">
  <h2>Ajouter des partitions</h2>
  <ol>
    <li>Nommez les PDF avec le <strong>titre</strong>, un tiret, puis l’<strong>instrument</strong>.</li>
    <li>Dans <a href="{{ valider }}">Nouveaux PDF</a>, glissez les fichiers dans la zone d’envoi en haut de la page (ou choisissez-les). Ils s’affichent ensuite dans le tableau, par pages de 50. La pastille de l’onglet indique combien de partitions attendent.</li>
    <li>Vérifiez le titre et le pupitre proposés, puis validez.</li>
    <li>Dans <a href="{{ concerts }}">Concerts et œuvres</a>, créez ou modifiez le concert et cochez les œuvres de son programme. Les musiciens les voient à ce moment-là. Les œuvres sans concert sont affichées en haut de cette page.</li>
  </ol>

  <h2>Bien nommer les fichiers</h2>
  <table>
    <thead><tr><th>Nom du fichier</th><th>Titre lu</th><th>Pupitre</th></tr></thead>
    <tbody>
      {% for e in exemples %}<tr><td>{{ e.fichier }}</td><td>{{ e.titre }}</td><td>{{ e.pupitres ?: '– à choisir –' }}</td></tr>{% endfor %}
    </tbody>
  </table>
  <p>Le titre est tout ce qui précède l’instrument. Le nom du fichier est montré tel quel aux musiciens : gardez-y les précisions utiles (Sib, Ut, BC, TC, clé de Fa, « au choix »…).</p>
  <p>Les abréviations courantes et les noms anglais sont reconnus (« cl. », « sax alto », « horn »…). Si l’instrument n’est pas reconnu, le pupitre reste à choisir avant de valider. L’administrateur peut ajouter des instruments et des pupitres. Une partition sans pupitre revient toujours dans « Nouveaux PDF ». Si vous corrigez un titre, il est retenu pour les prochains envois du même morceau.</p>

  <details>
    <summary>Tous les noms d’instruments reconnus</summary>
    <table>
      <thead><tr><th>Pupitre</th><th>Noms reconnus</th></tr></thead>
      <tbody>{% for p in instruments %}<tr><td>{{ p.nom }}</td><td>{% if p.ajouts %}<strong>{{ p.ajouts }}</strong>{{ p.base ? ', ' }}{% endif %}{{ p.base }}</td></tr>{% endfor %}</tbody>
    </table>
  </details>

  <h2>Valider plusieurs lignes d’un coup</h2>
  <p>Cochez les lignes, ou le titre du groupe pour toutes les prendre. Une barre apparaît : le titre ou le pupitre choisi s’applique à toutes les lignes cochées. Utilisez ensuite le bouton de validation des lignes cochées. Ce que vous ne validez pas reste dans « Nouveaux PDF ».</p>

  <h2>Plusieurs écritures d’une même œuvre</h2>
  <p>Quand un nouveau titre ressemble beaucoup à une œuvre existante ou à un autre nouveau titre (« Avengers Suite » et « Avengers », « 10 - Carmen » et « Carmen », une faute de frappe…), son groupe affiche « Même œuvre que … ? ». « Rattacher » range ses partitions sous ce titre ; elles restent à valider. Si ce n’est pas la même œuvre, ignorez la proposition.</p>

  <h2>Beaucoup de fichiers à la fois</h2>
  <p>L’administrateur peut déposer les PDF par FTP (FileZilla…) dans le dossier <code>private/partitions/</code>. Dans « Nouveaux PDF », cliquez ensuite sur « Chercher des PDF déposés dans le dossier » pour les ajouter.</p>

  <h2>Rejouer une œuvre à un autre concert</h2>
  <p>N’envoyez pas les PDF une deuxième fois. Dans <a href="{{ concerts }}">Concerts et œuvres</a>, cochez l’œuvre dans le programme du nouveau concert : toutes ses partitions suivent.</p>

  <h2>Activer ou désactiver un concert</h2>
  <p>Les musiciens voient seulement le programme des concerts activés. Après un concert, décochez « Activé » : il disparaît de leur liste, mais rien n’est supprimé. Vous le voyez toujours (en édition). Une œuvre jouée aussi à un autre concert activé reste visible.</p>
  <p>Un concert sans date est permanent : il n’est jamais rangé dans les concerts passés (les cérémonies, par exemple).</p>

  <h2>Œuvre visible sans concert</h2>
  <p>Une œuvre au programme d’aucun concert activé est cachée aux musiciens. Pour la leur montrer quand même (répertoire, lecture à vue…), cochez-la dans le tableau « Toutes les œuvres » en bas de <a href="{{ concerts }}">Concerts et œuvres</a> et choisissez « Rendre visible sans concert ». Les musiciens la trouvent dans « Autres œuvres disponibles ». « Cacher » la retire, sauf si elle est au programme d’un concert activé.</p>
  <p>Ce même tableau ajoute ou retire d’un concert plusieurs œuvres d’un coup : cochez-les (Maj + clic pour une plage), choisissez le concert, puis « Ajouter au concert » ou « Retirer du concert » ; « Rendre visible sans concert » et « Cacher » ne demandent pas de concert.</p>

  <h2>Vue musicien et édition</h2>
  <p>Dans <a href="{{ partitions }}">Partitions</a> et <a href="{{ concerts }}">Concerts et œuvres</a>, vous voyez d’abord le site comme un musicien : seulement les concerts activés et les œuvres visibles, sans les liens de modification. « Passer en édition », dans le bandeau, montre tout : œuvres cachées, concerts désactivés, liens « Modifier », tableau de toutes les œuvres. Ce choix ne vaut que pour vous et jusqu’à la déconnexion. Les pages de gestion (Nouveaux PDF, Liens de partage…) montrent toujours tout.</p>

  <h2>Liens de partage</h2>
  <p>Pour donner des partitions à quelqu’un qui n’a pas de compte (chef invité, remplaçant…) : dans <a href="{{ partitions }}">Partitions</a>, cochez-les ou filtrez la liste, puis « Créer un lien de partage ». Choisissez la durée et le nombre de téléchargements, puis envoyez le lien. Toute personne qui a le lien peut télécharger le zip, sans se connecter. La liste des liens est dans <a href="{{ partages }}">Liens de partage</a> : « Copier » met le lien dans le presse-papiers. Un lien vaut 15 jours au plus ; « Prolonger les liens cochés » leur redonne jusqu’à 15 jours à partir d’aujourd’hui. Les liens expirés ou épuisés sont effacés automatiquement, comme ceux qui contiennent une partition supprimée ensuite, et vous pouvez en supprimer un à tout moment. L’administrateur peut donner ce droit à un musicien (case « Peut créer des liens de partage » de son compte).</p>

  <h2>Corriger ou supprimer</h2>
  <ul>
    <li><strong>Une partition :</strong> liens « Modifier » et « Supprimer » dans <a href="{{ partitions }}">Partitions</a>. Pour en traiter plusieurs, cochez-les puis « Modifier la sélection » (titre, pupitres) ou « Supprimer la sélection ». Le PDF est effacé aussi, définitivement. Une œuvre qui perd sa dernière partition est supprimée, donc retirée des programmes.</li>
    <li><strong>Une œuvre :</strong> dans le tableau en bas de <a href="{{ concerts }}">Concerts et œuvres</a>, « Modifier ». La supprimer efface aussi toutes ses partitions et leurs PDF, définitivement.</li>
    <li><strong>Un concert :</strong> dans <a href="{{ concerts }}">Concerts et œuvres</a>. Au moment de le supprimer, vous choisissez de garder son programme ou de supprimer aussi les œuvres et leurs PDF. Une œuvre jouée à un autre concert est toujours gardée.</li>
  </ul>

  <p>Un problème ? Écrivez à <a href="mailto:{{ contact }}">{{ contact }}</a>.</p>
</div>
TWIG,
      '#context' => [
        'instruments' => $this->instruments->reconnus(),
        'exemples' => $this->exemples(),
        'contact' => Identite::contact(),
        'valider' => $url('partotheque.valider'),
        'partitions' => $url('view.partitions.page'),
        'partages' => $url('partotheque.partages'),
        'concerts' => $url('partotheque.concerts'),
      ],
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * Noms de fichiers d'exemple, lus avec les pupitres de cet orchestre.
   */
  private function exemples(): array {
    $noms = [];
    foreach ($this->instruments->pupitres() as $pupitre) {
      $noms[(string) $pupitre->get('field_cle')->value] = (string) $pupitre->label();
    }
    $exemples = [];
    foreach (['Marche slave - Clarinette 1.pdf', 'Marche slave - Trompette 2 en Sib.pdf', 'Marche slave - Flûte + Hautbois.pdf', 'Marche slave - Violon 1.pdf', 'Marche slave - Conducteur.pdf'] as $fichier) {
      $lu = $this->instruments->lire($fichier);
      $exemples[] = [
        'fichier' => $fichier,
        'titre' => $lu['titre'],
        'pupitres' => implode(' et ', array_map(static fn($cle) => $noms[$cle] ?? $cle, $lu['pupitres'])),
      ];
    }
    return $exemples;
  }

}
