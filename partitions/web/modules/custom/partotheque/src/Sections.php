<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\State\StateInterface;
use Drupal\taxonomy\TermInterface;

/**
 * Sections and instruments, including those added by the administrator.
 *
 * In each section: its fixed key (field_key), the instruments added by the
 * sections file (field_file_aliases, rewritten on every alignment) and those
 * added on the site (field_site_aliases, never touched by the alignment).
 *
 * A name added on the site takes precedence over the default names (code
 * and file). "-orgue" neutralizes a default name: the instrument is
 * detected (the title is cut correctly) but the section is left to choose.
 */
final class Sections {

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly StateInterface $state,
  ) {}

  /**
   * Section of each instrument, according to the sections file.
   *
   * @return array<string, string>
   */
  public function map(): array {
    return (array) $this->state->get(SectionsFile::STATE_MAP, []);
  }

  /**
   * @return \Drupal\taxonomy\TermInterface[]
   */
  public function sections(): array {
    $storage = $this->entityTypeManager->getStorage('taxonomy_term');
    return $storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)
      ->condition('vid', 'section')->sort('weight')->sort('name')->execute());
  }

  /**
   * Title and sections read from a file name (sections: keys).
   */
  public function read(string $filename): array {
    return SectionGuesser::parse($filename, $this->extras(), $this->map());
  }

  /**
   * Added words, by section key ('': neutralized).
   *
   * Site words replace file words spelled the same way.
   *
   * @return array<string, string[]>
   */
  public function extras(): array {
    $file = $site = [];
    $taken = [];
    foreach ($this->sections() as $section) {
      $key = (string) $section->get('field_key')->value;
      if ($key === '') {
        continue;
      }
      $file[$key] = self::splitList((string) $section->get('field_file_aliases')->value);
      foreach (self::siteAliases($section) as $word) {
        $neutral = str_starts_with($word, '-');
        $word = ltrim($word, '- ');
        $site[$neutral ? '' : $key][] = $word;
        $taken[SectionGuesser::word($word)] = TRUE;
      }
    }
    foreach ($file as $key => $words) {
      $file[$key] = array_values(array_filter($words, static fn($word) => !isset($taken[SectionGuesser::word($word)])));
    }
    $extras = $file;
    foreach ($site as $key => $words) {
      $extras[$key] = [...($extras[$key] ?? []), ...$words];
    }
    return array_filter($extras);
  }

  /**
   * All recognized names: id => ['name', 'key', 'base', 'extras', 'site'].
   *
   * "defaults": default names (file extras then code names), one per chip;
   * "site": text of the custom names ("-name": neutralized).
   */
  public function recognized(): array {
    $base = [];
    foreach ($this->map() as $instrument => $key) {
      $base[$key][] = SectionGuesser::INSTRUMENTS[$instrument] ?? '';
    }
    $names = [];
    foreach ($this->sections() as $id => $section) {
      $key = (string) $section->get('field_key')->value;
      $names[$id] = [
        'name' => (string) $section->label(),
        'key' => $key,
        'base' => implode(', ', array_filter($base[$key] ?? [])),
        'extras' => implode(', ', self::splitList((string) $section->get('field_file_aliases')->value)),
        'site' => implode(', ', self::siteAliases($section)),
      ];
      $names[$id]['defaults'] = array_values(array_unique([...self::splitList($names[$id]['extras']), ...self::splitList($names[$id]['base'])]));
    }
    return $names;
  }

  /**
   * Instruments added on the site, minus those the sections file took over since.
   *
   * Neutralized ones keep their "-".
   *
   * @return string[]
   */
  public static function siteAliases(TermInterface $section): array {
    $file = array_map(SectionGuesser::word(...), self::splitList((string) $section->get('field_file_aliases')->value));
    return array_values(array_filter(
      self::splitList((string) $section->get('field_site_aliases')->value),
      static fn($word) => str_starts_with($word, '-') || !in_array(SectionGuesser::word($word), $file, TRUE),
    ));
  }

  /**
   * "Accordéon, bandonéon" → [Accordéon, bandonéon].
   */
  public static function splitList(string $text): array {
    return array_values(array_filter(array_map(trim(...), preg_split('/[,;\n]+/', $text)), static fn($word) => $word !== ''));
  }

}
