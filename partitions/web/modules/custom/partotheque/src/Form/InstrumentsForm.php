<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Brouillons;
use Drupal\partotheque\Instruments;
use Drupal\partotheque\PupitreGuesser;

/**
 * Pupitres et instruments reconnus dans les noms de fichiers.
 *
 * Les pupitres et leurs instruments viennent du fichier des pupitres choisi à
 * l'installation (voir partitions/CONFIGURATION.md). On peut ajouter ici d'autres noms
 * d'instruments, gardés en base (field_alias_site).
 */
final class InstrumentsForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Instruments $instruments,
    protected Brouillons $brouillons,
  ) {}

  public function getFormId(): string {
    return 'partotheque_instruments';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'instruments';
    $form['#attached']['library'][] = 'partotheque/instruments';
    $form['aide'] = [
      '#markup' => '<p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>'
        . '<p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions. '
        . 'Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré). '
        . 'Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Import » ; cliquer à nouveau le rétablit.</p>'
        . '<p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas. '
        . 'Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>',
    ];
    $form['pupitres'] = [
      '#type' => 'table',
      '#tree' => TRUE,
      '#header' => ['Pupitre', 'Noms d’instruments', 'Partitions'],
      '#empty' => 'Aucun pupitre : videz les caches pour appliquer la liste des pupitres.',
    ];
    $lignes = $this->instruments->reconnus();
    // Noms personnalisés de toutes les lignes : ils changent l'affichage des noms par défaut.
    $neutres = $places = [];
    foreach ($lignes as $ligne) {
      foreach (Instruments::liste($ligne['site']) as $mot) {
        if (str_starts_with($mot, '-')) {
          $neutres[PupitreGuesser::mot($mot)] = TRUE;
        }
        else {
          $places[PupitreGuesser::mot($mot)] = $ligne['nom'];
        }
      }
    }
    foreach ($lignes as $id => $ligne) {
      $cases = [];
      foreach ($ligne['defaut'] as $mot) {
        $simple = PupitreGuesser::mot($mot);
        $ailleurs = ($places[$simple] ?? $ligne['nom']) !== $ligne['nom'] ? $places[$simple] : NULL;
        $cases[] = [
          'texte' => $mot,
          'mot' => $simple,
          'etat' => isset($neutres[$simple]) ? 'neutre' : ($ailleurs ? 'remplace' : ''),
          'note' => isset($neutres[$simple]) ? 'Neutralisé : cliquer pour le rétablir' : ($ailleurs ? 'Remplacé : va dans ' . $ailleurs : 'Cliquer pour neutraliser'),
        ];
      }
      $form['pupitres'][$id] = [
        'nom' => ['#plain_text' => $ligne['nom']],
        'noms' => [
          'defaut' => [
            '#type' => 'inline_template',
            '#template' => '<div class="defaut" data-pupitre="{{ pupitre }}"><span class="intitule">Par défaut :</span> {% for c in cases %}<button type="button" class="case case--defaut{{ c.etat ? " case--" ~ c.etat }}" data-defaut="{{ c.texte }}" data-mot="{{ c.mot }}" title="{{ c.note }}"><span class="case__mot">{{ c.texte }}</span></button> {% else %}–{% endfor %}</div>',
            '#context' => ['cases' => $cases, 'pupitre' => $ligne['nom']],
          ],
          'site' => [
            '#type' => 'textfield',
            '#title' => 'Personnalisés',
            '#default_value' => $ligne['site'],
            '#maxlength' => 1000,
            '#attributes' => [
              'aria-label' => 'Noms personnalisés : ' . $ligne['nom'],
              'data-personnalises' => $ligne['nom'],
            ],
            '#parents' => ['pupitres', $id, 'site'],
          ],
        ],
        'partitions' => ['#plain_text' => (string) $this->entityTypeManager->getStorage('media')->getQuery()
          ->accessCheck(FALSE)->condition('field_pupitres', $id)->count()->execute()],
      ];
    }
    if ($this->instruments->pupitres()) {
      $form['actions'] = ['#type' => 'actions', 'submit' => ['#type' => 'submit', '#value' => 'Enregistrer']];
    }
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    // Un nom personnalisé ne va que dans un pupitre ; les noms par défaut
    // qu'il remplace sont signalés à l'enregistrement, sans bloquer.
    $mots = $neutres = [];
    foreach ($this->instruments->reconnus() as $id => $ligne) {
      $champ = "pupitres][$id][site";
      $defauts = array_map(PupitreGuesser::mot(...), $ligne['defaut']);
      foreach (Instruments::liste((string) $form_state->getValue(['pupitres', $id, 'site'])) as $mot) {
        $neutre = str_starts_with($mot, '-');
        $simple = PupitreGuesser::mot($mot);
        if (strlen($simple) < 2) {
          $form_state->setErrorByName($champ, "« $mot » est trop court pour être reconnu.");
          continue;
        }
        if ($neutre) {
          $neutres[$simple] = $champ;
          continue;
        }
        if (in_array($simple, $defauts, TRUE)) {
          $form_state->setErrorByName($champ, "« $mot » est déjà reconnu par défaut dans " . $ligne['nom'] . '.');
          continue;
        }
        if (isset($mots[$simple])) {
          $form_state->setErrorByName($champ, "« $mot » est déjà personnalisé dans " . $mots[$simple] . '.');
          continue;
        }
        $mots[$simple] = $ligne['nom'];
      }
    }
    foreach (array_intersect_key($neutres, $mots) as $simple => $champ) {
      $form_state->setErrorByName($champ, "« $simple » ne peut pas être à la fois neutralisé et personnalisé dans " . $mots[$simple] . '.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $lignes = $this->instruments->reconnus();
    // Avant l'enregistrement : où chaque nom va-t-il par défaut ?
    $parDefaut = [];
    foreach ($lignes as $ligne) {
      foreach (Instruments::liste($ligne['ajouts']) as $mot) {
        $parDefaut[PupitreGuesser::mot($mot)][] = $ligne['cle'];
      }
    }
    $avertissements = [];
    $change = FALSE;
    foreach ($this->instruments->pupitres() as $id => $pupitre) {
      $mots = Instruments::liste((string) $form_state->getValue(['pupitres', $id, 'site']));
      $avant = Instruments::liste((string) $pupitre->get('field_alias_site')->value);
      $cle = (string) $pupitre->get('field_cle')->value;
      // Seuls les noms nouveaux sont signalés.
      foreach (array_diff($mots, $avant) as $mot) {
        $simple = PupitreGuesser::mot($mot);
        $nu = ltrim($mot, '- ');
        $cles = array_unique([...($parDefaut[$simple] ?? []), ...PupitreGuesser::parse($nu, [], $this->instruments->carte())['pupitres']]);
        if (str_starts_with($mot, '-')) {
          $avertissements[] = "« $nu » ne donne plus de pupitre : il sera à choisir dans « Import ».";
        }
        elseif ($autres = array_diff($cles, [$cle])) {
          $noms = array_map(fn($c) => $this->nom($lignes, $c), $autres);
          $avertissements[] = "« $nu » allait dans " . implode(', ', $noms) . ' : il ira désormais dans ' . $pupitre->label() . '.';
        }
      }
      $texte = implode(', ', $mots) ?: NULL;
      if (($pupitre->get('field_alias_site')->value ?: NULL) !== $texte) {
        $pupitre->set('field_alias_site', $texte)->save();
        $change = TRUE;
      }
    }
    if (!$change) {
      $this->messenger()->addStatus('Rien à enregistrer.');
      return;
    }
    foreach ($avertissements as $avertissement) {
      $this->messenger()->addWarning($avertissement);
    }
    $n = $this->brouillons->relire();
    $this->messenger()->addStatus('Instruments enregistrés.' . ($n ? ($n > 1 ? " $n partitions sans pupitre ont été reconnues." : ' 1 partition sans pupitre a été reconnue.') : ''));
  }

  /**
   * Nom affiché d'un pupitre, d'après sa clé.
   */
  private function nom(array $lignes, string $cle): string {
    foreach ($lignes as $ligne) {
      if ($ligne['cle'] === $cle) {
        return $ligne['nom'];
      }
    }
    return $cle;
  }

}
