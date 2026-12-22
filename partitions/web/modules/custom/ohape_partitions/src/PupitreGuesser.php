<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

/**
 * Déduit titre, partie et pupitres d'un nom de fichier.
 */
final class PupitreGuesser {

  public const AUTRE = 'Autre';

  /**
   * Motifs par pupitre, du plus précis au plus général.
   *
   * Le texte reconnu est retiré avant de tester les motifs suivants :
   * « clarinette basse » ne donne donc pas aussi « Basses ».
   */
  private const ALIASES = [
    ['Conducteur', 'conducteur|cond|full score|score|direction'],
    ['Euphoniums/Saxhorns', 'sax ?horns?(?: (?:basses?|barytons?|altos?))?|euph(?:onium)?s?'],
    ['Clarinettes', 'cl(?:ar(?:inettes?)?)?s? (?:contre ?(?:basses?|altos?)|b(?:asses?)?|altos?)|(?:contra ?)?(?:bass|alto) cl(?:arinets?)?|cors? de basset|clarinettes?|clarinets?|clars?|cl'],
    ['Saxophones', 'sax(?:o(?:phone)?)?s? (?:sopran(?:ino|o)s?|altos?|tenors?|bar(?:y(?:tons?)?|itones?)?|basses?)|(?:soprano|alto|tenor|baritone|bass)s? sax(?:o(?:phone)?)?s?|sax(?:o(?:phone)?)?s?'],
    ['Hautbois', 'hautbois|htb|oboes?|cors? anglais|english horns?'],
    ['Basson', '(?:contre ?)?bassons?|(?:contra ?)?bassoons?'],
    ['Trompettes', 'trompettes?|trumpets?|tpt?e?s?|cornets?|bugles?|flugel ?horns?'],
    ['Cors', 'cors?|(?:french )?horns?'],
    ['Trombones', '(?:trombones?|tbn?s?)(?: (?:basses?|altos?|tenors?))?|bass trombones?'],
    ['Flûtes', '(?:flutes?|fl)(?: (?:altos?|basses?))?|piccolos?|picc'],
    ['Percussions', 'perc(?:ussions?)?|batterie|drums?(?: ?set)?|bass drum|timbales|timpani|xylo(?:phone)?|glock(?:enspiel)?|vibraphone|marimba|mallets?|caisse claire|grosse caisse|cymbales?'],
    ['Basses', 'tubas?|(?:contre ?)?basses?(?: (?:a cordes?|cordes?|electriques?))?|cb|(?:(?:string|double|electric) )?bass|sousaphones?'],
    ['Euphoniums/Saxhorns', 'barytons?|baritones?'],
    ['Piano', 'pianos?|pno'],
    [self::AUTRE, 'harpes?|harps?|celesta|violoncelles?|cellos?|guitares?|chours?|choirs?|voix|orgues?'],
  ];

  /**
   * Précisions qui suivent un instrument : « 1 & 2 », « en fa », « Sib ».
   */
  private const AFTER = '/^(?:[ ]*(?:(?:en|in) +(?:si|mi|la|re|sol|fa|ut|do|[a-g])(?: *(?:b|bemol|flat))?|(?:si|mi) *(?:b|bemol)|bb|eb|fa|ut|[&+,\/] *\d+|et +\d+|\d+(?:ere?|e|eme|nde?|st|rd|th)?|solo|principale?|cle de (?:sol|fa))(?![a-z0-9]))+/';

  /**
   * Précisions qui précèdent : « 1ère », « Petite », « Solo ».
   */
  private const BEFORE = '/(?:(?:\d+(?:ere?|e|eme|nde?|st|rd|th)|petites?|solo) +)+$/';

  /**
   * Sépare « Marche slave - Clarinette 1.pdf » en titre et partie.
   *
   * @return array{titre: string, partie: string, pupitres: string[]}
   */
  public static function parse(string $filename): array {
    $segments = preg_split('/\s+-\s+/u', self::clean($filename), -1, PREG_SPLIT_NO_EMPTY);
    $chosen = $cut = NULL;
    foreach ($segments as $i => $segment) {
      $found = self::extract($segment);
      // Le dernier morceau qui n'est qu'un instrument l'emporte : dans
      // « Concerto pour clarinette - Tuba », c'est « Tuba ».
      if ($found && ($chosen === NULL || $found['reste'] === '' || $cut['reste'] !== '')) {
        $chosen = $i;
        $cut = $found;
      }
    }
    if ($chosen === NULL) {
      return ['titre' => implode(' - ', $segments), 'partie' => '', 'pupitres' => [self::AUTRE]];
    }
    $title = [];
    $part = $cut['partie'];
    foreach ($segments as $i => $segment) {
      if ($i === $chosen) {
        $title[] = $cut['reste'];
      }
      elseif ($i > $chosen && preg_match(self::AFTER, self::fold($segment), $match) && strlen($match[0]) === mb_strlen($segment)) {
        $part .= ' ' . $segment;
      }
      else {
        $title[] = $segment;
      }
    }
    return [
      'titre' => implode(' - ', array_filter($title, static fn($s) => $s !== '')),
      'partie' => mb_strtoupper(mb_substr($part, 0, 1)) . mb_substr($part, 1),
      'pupitres' => $cut['pupitres'],
    ];
  }

  /**
   * Noms des pupitres reconnus, ou « Autre ».
   *
   * @return string[]
   */
  public static function guess(string $filename): array {
    return self::parse($filename)['pupitres'];
  }

  /**
   * Libellé d'une partition : l'instrument, sinon le nom du fichier.
   */
  public static function label(string $filename): string {
    return self::parse($filename)['partie'] ?: (self::clean($filename) ?: $filename);
  }

  /**
   * Clé de comparaison des titres, sans accents, casse ni ponctuation.
   */
  public static function key(string $title): string {
    return preg_replace('/[^a-z0-9]+/', '', self::fold($title));
  }

  /**
   * Isole l'instrument (le dernier cité) dans un morceau de nom.
   */
  private static function extract(string $segment): ?array {
    $fold = self::fold($segment);
    // Les chiffres deviennent des espaces : « clar1 » est reconnu.
    $text = preg_replace('/[^a-z]/', ' ', $fold);
    $matches = [];
    foreach (self::ALIASES as [$pupitre, $pattern]) {
      $pattern = strtr($pattern, [' ?' => ' *', ' ' => ' +']);
      $text = preg_replace_callback('/\b(?:' . $pattern . ')\b/', static function (array $match) use (&$matches, $pupitre): string {
        $matches[$match[0][1]] = [$match[0][1] + strlen($match[0][0]), $pupitre];
        return str_repeat('|', strlen($match[0][0]));
      }, $text, -1, $count, PREG_OFFSET_CAPTURE);
    }
    if (!$matches) {
      return NULL;
    }
    ksort($matches);
    $starts = array_keys($matches);
    $last = count($starts) - 1;
    $start = $starts[$last];
    $end = $matches[$start][0];
    $pupitres = [$matches[$start][1]];
    // « Tuba + Euphonium », « Flûte 1 & Hautbois » : tout fait partie du nom.
    for ($i = $last - 1; $i >= 0; $i--) {
      $gap = substr($fold, $matches[$starts[$i]][0], $start - $matches[$starts[$i]][0]);
      if (!preg_match('/^[ \d]*(?:[+&,\/]|\bet\b|\band\b)[ \d]*$/', $gap)) {
        break;
      }
      $start = $starts[$i];
      $pupitres[] = $matches[$start][1];
    }
    if (preg_match(self::AFTER, substr($fold, $end), $match)) {
      $end += strlen($match[0]);
    }
    if (preg_match(self::BEFORE, substr($fold, 0, $start), $match)) {
      $start -= strlen($match[0]);
    }
    $rest = mb_substr($segment, 0, $start) . ' ' . mb_substr($segment, $end);
    $rest = preg_replace(['/\(\s*\)|\[\s*\]/u', '/\s+/u'], ['', ' '], $rest);
    return [
      'partie' => trim(mb_substr($segment, $start, $end - $start)),
      'reste' => trim($rest, " \t.,;:-+&/()"),
      'pupitres' => array_values(array_unique(array_reverse($pupitres))),
    ];
  }

  /**
   * Nom lisible, avec « - » entre les morceaux.
   */
  private static function clean(string $filename): string {
    $name = preg_replace('/\.pdf$/i', '', $filename);
    // Forme composée : les noms venant de macOS sont décomposés.
    $name = \Normalizer::normalize($name, \Normalizer::FORM_C) ?: $name;
    // Drupal remplace « & » par « _ » à l'envoi : « 1 _ 2 » était « 1 & 2 ».
    $name = preg_replace('/(?<=\S) _ (?=\S)/u', ' & ', $name);
    if (str_contains($name, ' ')) {
      $name = str_replace('_', ' - ', $name);
    }
    elseif (str_contains($name, '_')) {
      $name = strtr($name, ['_' => ' ', '-' => ' - ']);
    }
    else {
      $name = str_replace('-', ' ', $name);
    }
    $name = preg_replace('/\s*[–—]\s*|\s+-\s*|-\s+/u', ' - ', $name);
    // Sépare « SaxAlto » en « Sax Alto ».
    $name = preg_replace('/(?<=\p{Ll})(?=\p{Lu})/u', ' ', $name);
    return trim(preg_replace('/\s+/u', ' ', $name), ' -');
  }

  /**
   * Minuscules sans accents, un octet par caractère : positions conservées.
   */
  private static function fold(string $text): string {
    $out = '';
    foreach (mb_str_split($text) as $char) {
      $base = mb_strtolower(mb_substr(\Normalizer::normalize($char, \Normalizer::FORM_D) ?: $char, 0, 1));
      $base = strtr($base, ['œ' => 'o', 'æ' => 'a']);
      $out .= preg_match('/^[a-z0-9+&,\/]$/', $base) ? $base : ' ';
    }
    return $out;
  }

}
