<?php

declare(strict_types=1);

namespace Drupal\partotheque\Form;

use Drupal\Core\DependencyInjection\AutowireTrait;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\partotheque\Drafts;
use Drupal\partotheque\Sections;
use Drupal\partotheque\SectionGuesser;

/**
 * Sections and instruments recognized in file names.
 *
 * Sections and their instruments come from the sections file chosen at
 * installation (see partitions/CONFIGURATION.md). Other instrument names can
 * be added here, stored in the database (field_site_aliases).
 */
final class SectionsForm extends FormBase {

  use AutowireTrait;

  public function __construct(
    protected EntityTypeManagerInterface $entityTypeManager,
    protected Sections $sections,
    protected Drafts $drafts,
  ) {}

  public function getFormId(): string {
    return 'partotheque_sections';
  }

  public function buildForm(array $form, FormStateInterface $form_state): array {
    $form['#attributes']['class'][] = 'sections';
    $form['#attached']['library'][] = 'partotheque/sections';
    $form['#attached']['library'][] = 'partotheque/sort';
    $form['help'] = [
      '#markup' => '<p>Quand un PDF est envoyé, le site cherche un nom d’instrument dans le nom du fichier pour choisir le pupitre.</p>'
        . '<p>Un nom manque ? Ajoutez-le dans « Personnalisés » de son pupitre. Exemple : « tambour » sur la ligne Percussions, et « Carmen - Tambour 1.pdf » ira dans Percussions. '
        . 'Inutile d’écrire les pluriels en « s », les majuscules ou les accents. Un nom personnalisé passe avant les noms par défaut : écrit sur une autre ligne, il y déplace l’instrument (le nom par défaut apparaît alors barré). '
        . 'Cliquer sur un nom par défaut le neutralise (« -nom » dans les personnalisés) : l’instrument est repéré mais le pupitre est à choisir dans « Import » ; cliquer à nouveau le rétablit.</p>'
        . '<p>Après l’enregistrement, les nouveaux PDF sans pupitre sont relus ; les partitions déjà classées ne changent pas. '
        . 'Les pupitres et les noms par défaut viennent du fichier des pupitres choisi à l’installation : pour ajouter ou changer un pupitre, voir l’administrateur du site.</p>',
    ];
    $form['sections'] = [
      '#type' => 'table',
      '#tree' => TRUE,
      // Score order (sections file) at first; Pupitre and Partitions sortable (sort.js).
      '#header' => [['data' => 'Pupitre', 'data-sort' => 'text'], 'Noms d’instruments', ['data' => 'Partitions', 'data-sort' => 'number']],
      '#empty' => 'Aucun pupitre : videz les caches pour appliquer la liste des pupitres.',
    ];
    $rows = $this->sections->recognized();
    // Custom names of all rows: they change how default names are shown.
    $neutral = $places = [];
    foreach ($rows as $row) {
      foreach (Sections::splitList($row['site']) as $word) {
        if (str_starts_with($word, '-')) {
          $neutral[SectionGuesser::word($word)] = TRUE;
        }
        else {
          $places[SectionGuesser::word($word)] = $row['name'];
        }
      }
    }
    foreach ($rows as $id => $row) {
      $chips = [];
      foreach ($row['defaults'] as $word) {
        $simple = SectionGuesser::word($word);
        $elsewhere = ($places[$simple] ?? $row['name']) !== $row['name'] ? $places[$simple] : NULL;
        $chips[] = [
          'text' => $word,
          'word' => $simple,
          'state' => isset($neutral[$simple]) ? 'neutral' : ($elsewhere ? 'replaced' : ''),
          'note' => isset($neutral[$simple]) ? 'Neutralisé : cliquer pour le rétablir' : ($elsewhere ? '→ ' . $elsewhere : 'Cliquer pour neutraliser'),
        ];
      }
      $form['sections'][$id] = [
        'name' => ['#plain_text' => $row['name']],
        'names' => [
          'defaults' => [
            '#type' => 'inline_template',
            '#template' => '<div class="defaults" data-section="{{ section }}"><span class="heading">Par défaut :</span> {% for c in chips %}<button type="button" class="chip chip--default{{ c.state ? " chip--" ~ c.state }}" data-default="{{ c.text }}" data-word="{{ c.word }}" title="{{ c.note }}"><span class="chip__word">{{ c.text }}</span></button> {% else %}–{% endfor %}</div>',
            '#context' => ['chips' => $chips, 'section' => $row['name']],
          ],
          'site' => [
            '#type' => 'textfield',
            '#title' => 'Personnalisés',
            '#default_value' => $row['site'],
            '#maxlength' => 1000,
            '#attributes' => [
              'aria-label' => 'Noms personnalisés : ' . $row['name'],
              'data-custom' => $row['name'],
            ],
            '#parents' => ['sections', $id, 'site'],
          ],
        ],
        'sheets' => ['#plain_text' => (string) $this->entityTypeManager->getStorage('media')->getQuery()
          ->accessCheck(FALSE)->condition('field_sections', $id)->count()->execute()],
      ];
    }
    if ($this->sections->sections()) {
      $form['actions'] = ['#type' => 'actions', 'submit' => ['#type' => 'submit', '#value' => 'Enregistrer']];
    }
    return $form;
  }

  public function validateForm(array &$form, FormStateInterface $form_state): void {
    // A custom name goes into one section only; the default names it
    // replaces are reported on save, without blocking.
    $words = $neutral = [];
    foreach ($this->sections->recognized() as $id => $row) {
      $element = "sections][$id][site";
      $defaults = array_map(SectionGuesser::word(...), $row['defaults']);
      foreach (Sections::splitList((string) $form_state->getValue(['sections', $id, 'site'])) as $word) {
        $isNeutral = str_starts_with($word, '-');
        $simple = SectionGuesser::word($word);
        if (strlen($simple) < 2) {
          $form_state->setErrorByName($element, "« $word » est trop court pour être reconnu.");
          continue;
        }
        if ($isNeutral) {
          $neutral[$simple] = $element;
          continue;
        }
        if (in_array($simple, $defaults, TRUE)) {
          $form_state->setErrorByName($element, "« $word » est déjà reconnu par défaut dans " . $row['name'] . '.');
          continue;
        }
        if (isset($words[$simple])) {
          $form_state->setErrorByName($element, "« $word » est déjà personnalisé dans " . $words[$simple] . '.');
          continue;
        }
        $words[$simple] = $row['name'];
      }
    }
    foreach (array_intersect_key($neutral, $words) as $simple => $element) {
      $form_state->setErrorByName($element, "« $simple » ne peut pas être à la fois neutralisé et personnalisé dans " . $words[$simple] . '.');
    }
  }

  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $rows = $this->sections->recognized();
    // Before saving: where does each name go by default?
    $byDefault = [];
    foreach ($rows as $row) {
      foreach (Sections::splitList($row['extras']) as $word) {
        $byDefault[SectionGuesser::word($word)][] = $row['key'];
      }
    }
    $warnings = [];
    $changed = FALSE;
    foreach ($this->sections->sections() as $id => $section) {
      $words = Sections::splitList((string) $form_state->getValue(['sections', $id, 'site']));
      $before = Sections::splitList((string) $section->get('field_site_aliases')->value);
      $key = (string) $section->get('field_key')->value;
      // Only new names are reported.
      foreach (array_diff($words, $before) as $word) {
        $simple = SectionGuesser::word($word);
        $bare = ltrim($word, '- ');
        $keys = array_unique([...($byDefault[$simple] ?? []), ...SectionGuesser::parse($bare, [], $this->sections->map())['sections']]);
        if (str_starts_with($word, '-')) {
          $warnings[] = "« $bare » ne donne plus de pupitre : il sera à choisir dans « Import ».";
        }
        elseif ($others = array_diff($keys, [$key])) {
          $names = array_map(fn($k) => $this->name($rows, $k), $others);
          $warnings[] = "« $bare » allait dans " . implode(', ', $names) . ' : il ira désormais dans ' . $section->label() . '.';
        }
      }
      $text = implode(', ', $words) ?: NULL;
      if (($section->get('field_site_aliases')->value ?: NULL) !== $text) {
        $section->set('field_site_aliases', $text)->save();
        $changed = TRUE;
      }
    }
    if (!$changed) {
      $this->messenger()->addStatus('Rien à enregistrer.');
      return;
    }
    foreach ($warnings as $warning) {
      $this->messenger()->addWarning($warning);
    }
    $n = $this->drafts->reread();
    $this->messenger()->addStatus('Instruments enregistrés.' . ($n ? ($n > 1 ? " $n partitions sans pupitre ont été reconnues." : ' 1 partition sans pupitre a été reconnue.') : ''));
  }

  /**
   * Display name of a section, from its key.
   */
  private function name(array $rows, string $key): string {
    foreach ($rows as $row) {
      if ($row['key'] === $key) {
        return $row['name'];
      }
    }
    return $key;
  }

}
