<?php

declare(strict_types=1);

namespace Drupal\partotheque;

/**
 * Infers title, part and sections from a file name.
 */
final class SectionGuesser {

  /**
   * Fixed key of the catch-all section, mandatory in the sections file.
   */
  public const OTHER = 'other';

  /**
   * Recognized instruments (fixed key => recognized names, shown in the help).
   *
   * The sections file puts these instruments into its sections.
   */
  public const INSTRUMENTS = [
    'score' => 'conducteur, cond, direction, score, full score',
    'flute' => 'flûte, flûte alto, flûte basse, flute, alto flute, bass flute, flute bass, flut, fl, piccolo, picc',
    'oboe' => 'hautbois, htb, oboe, cor anglais, english horn',
    'clarinet' => 'clarinette, clarinette alto, clarinette basse, clarinette contrebasse, clarinet, bass clarinet, clarinet bass, alto clarinet, clar, cl, cor de basset',
    'bassoon' => 'basson, contrebasson, bassoon, contrabassoon',
    'saxophone' => 'saxophone, sax, sax soprano, sax alto, sax ténor, sax baryton, sax basse, sax bass, alto sax, tenor sax, baritone sax',
    'cornet' => 'cornet, cornet soprano',
    'flugelhorn' => 'bugle, flugelhorn',
    'trumpet' => 'trompette, trumpet, tpt, trp',
    'horn' => 'cor, horn, french horn',
    'alto_horn' => 'saxhorn alto, alto horn, tenor horn',
    'baritone' => 'baryton, bariton, baritone, saxhorn baryton',
    'euphonium' => 'euphonium, euph, saxhorn, saxhorn basse',
    'trombone' => 'trombone, trombone alto, trombone ténor, trombone basse, bass trombone, tb, tbn',
    'tuba' => 'tuba, basse, bass, sousaphone',
    'double_bass' => 'contrebasse, contrebasse à cordes, cb, string bass, double bass',
    'bass_guitar' => 'basse électrique, guitare basse, bass guitar, electric bass',
    'percussion' => 'percussions, percu, percus, perc, batterie, drums, drum set, bass drum, timbales, timpani, xylophone, xylo, glockenspiel, glock, vibraphone, marimba, mallets, caisse claire, grosse caisse, cymbales, tambour, tambourin, tambourine, conga, bongo, triangle, claves, maracas, shaker, wood block, temple block, cloches, tubular bells, claviers, keyboards',
    'piano' => 'piano, pno, clavier, keyboard',
    'synth' => 'synthé, synthétiseur, synth',
    'organ' => 'célesta, orgue, organ',
    'harp' => 'harpe, harp',
    'violin' => 'violon, violin',
    'viola' => 'alto, viola',
    'cello' => 'violoncelle, cello',
    'guitar' => 'guitare, guitar',
    'voice' => 'chœur, choeur, chorale, chorus, chor, choir, voix, vocal',
    'extra_parts' => 'parties additionnelles, parties supplémentaires, additional parts, extra parts',
  ];

  /**
   * Patterns per instrument, from the most specific to the most general.
   *
   * Matched text is removed before testing the next patterns, so
   * "clarinette basse" does not also give "tuba".
   */
  private const ALIASES = [
    ['score', 'conducteur|cond|full score|score|direction'],
    ['alto_horn', 'sax ?horns? altos?|(?:alto|tenor) horns?'],
    ['baritone', 'sax ?horns? bar[iy]tons?'],
    ['euphonium', 'sax ?horns?(?: basses?)?|euph(?:onium)?s?'],
    ['bass_guitar', 'guitares? basses?|(?:electric )?bass guitars?|basses? electriques?|electric bass(?:es)?'],
    ['clarinet', 'cl(?:ar(?:inet(?:te)?)?)?s? (?:contr[ae] ?(?:bass(?:es?)?|altos?)|b(?:ass(?:es?)?)?|altos?)|(?:contra ?)?(?:bass|alto) cl(?:arinets?)?|cors? de basset|clarinettes?|clarinets?|clars?|cl'],
    ['saxophone', 'sax(?:o(?:phone)?)?s? (?:sopran(?:ino|o)s?|altos?|tenors?|bar(?:y(?:tons?)?|itones?|itons?)?|bass(?:es?)?)|(?:soprano|alto|tenor|baritone|bass)s? sax(?:o(?:phone)?)?s?|sax(?:o(?:phone)?)?s?'],
    ['oboe', 'hautbois|htb|oboes?|cors? anglais|english horns?'],
    ['bassoon', '(?:contre ?)?bassons?|(?:contra ?)?bassoons?'],
    ['cornet', '(?:soprano )?cornets?(?: soprano)?'],
    ['flugelhorn', 'bugles?|flugel ?horns?'],
    ['trumpet', 'trompettes?|trumpets?|tpt?e?s?|trps?'],
    ['horn', 'cors?|(?:french )?horns?'],
    ['trombone', '(?:trombones?|tbn?s?)(?: (?:bass(?:es?)?|altos?|tenors?))?|bass trombones?'],
    ['flute', '(?:(?:altos?|bass(?:es?)?) )?(?:flutes?|fluts?|fl)(?: (?:altos?|bass(?:es?)?))?|piccolos?|picc'],
    ['percussion', 'perc(?:u(?:s(?:sions?)?)?|s)?|batterie|drums?(?: ?set)?|bass drums?|timbales|timpani|xylo(?:phone)?|glock(?:enspiel)?|vibraphones?|marimbas?|mallets?|caisses? claires?|grosses? caisses?|cymbales?|tambour(?:in(?:e)?)?s?|congas?|bongos?|triangles?|claves|maracas|shakers?|(?:wood|temple) ?blocks?|cloches|tubular bells|claviers|keyboards'],
    ['double_bass', '(?:contre ?basses?|cb)(?: (?:a )?cordes?)?|(?:string|double) bass(?:es)?'],
    ['tuba', 'tubas?|basses?|bass|sousaphones?'],
    ['baritone', 'bar[iy]tons?|baritones?'],
    ['piano', 'pianos?|pno|clavier|keyboard'],
    ['synth', 'synth[ée]?s?|synth[ée]ti[sz]eurs?'],
    ['organ', 'celesta|orgues?|organs?'],
    ['harp', 'harpes?|harps?'],
    ['cello', 'violoncelles?|cellos?'],
    ['violin', 'violons?|violins?'],
    ['viola', 'violas?|altos?'],
    ['guitar', 'guitares?|guitars?'],
    ['voice', 'chours?|choeurs?|chorales?|chorus|chor|choirs?|voix|vocal(?:es?|s)?'],
    ['extra_parts', 'parties? (?:additionnelles?|supplementaires?)|(?:additional|extra) parts?'],
  ];

  /**
   * Part markings: "1 & 2", "en fa", "Sib", "BC", "clé de sol".
   */
  private const MARKINGS = '(?:(?:en|in) +)?(?:si|mi|la|re|sol|fa|ut|do) *(?:b|bemol|flat|diese)(?![a-z0-9])|(?:en|in) +(?:si|mi|la|re|sol|fa|ut|do|[a-g])|bb|eb|ut|fa|sol|bc|tc|cle(?: +(?:de|d))?(?: +(?:sol|fa|ut))?|(?:treble|bass) +clef|et +\d+|\d+(?:ere?|e|eme|nde?|st|rd|th)?|solo|principale?';

  private const AFTER = '/^(?:[ +&,\/]*(?:' . self::MARKINGS . ')(?![a-z0-9]))+/';

  /**
   * What may separate two instruments of the same part.
   */
  private const BETWEEN = '/^(?:[ +&,\/]+|(?:et|and|ou|or)(?![a-z0-9])|(?:' . self::MARKINGS . ')(?![a-z0-9]))*$/';

  /**
   * Qualifiers that come before: "1ère", "Petite", "Solo".
   */
  private const BEFORE = '/(?:(?:\d+(?:ere?|e|eme|nde?|st|rd|th)|petites?|solo) +)+$/';

  /**
   * Splits "Marche slave - Clarinette 1 en Sib.pdf" into title and part.
   *
   * The title is what comes before the instrument; everything after describes
   * the part. If the instrument comes first, the title is what follows it.
   *
   * @param array<string, string[]> $extras
   *   Added instruments: section key => words.
   * @param array<string, string>|null $map
   *   Section of each instrument (instrument key => section key), read from
   *   the sections file. NULL: the instrument keys themselves. An instrument
   *   missing from the map is recognized (the title is cut correctly) but
   *   gives no section.
   *
   * @return array{title: string, part: string, sections: string[]}
   *   "sections": section keys, empty if no instrument is found.
   */
  public static function parse(string $filename, array $extras = [], ?array $map = NULL): array {
    $aliases = self::patterns($extras);
    foreach (self::ALIASES as [$instrument, $pattern]) {
      $aliases[] = [$map === NULL ? $instrument : ($map[$instrument] ?? ''), $pattern];
    }
    $segments = preg_split('/\s+-\s+/u', self::clean($filename), -1, PREG_SPLIT_NO_EMPTY);
    $found = [];
    foreach ($segments as $i => $segment) {
      if ($instrument = self::extract($segment, $i > 0, $aliases)) {
        $found[$i] = $instrument;
      }
    }
    if (!$found) {
      return ['title' => implode(' - ', self::withoutAuthors($segments)), 'part' => '', 'sections' => []];
    }

    // In "Concerto pour clarinette - Tuba", the segment starting with an
    // instrument wins; the last one if there are several.
    $leading = array_keys(array_filter($found, static fn($f) => $f['start'] === 0));
    $pure = array_keys(array_filter($found, static fn($f) => $f['alone']));
    $chosen = $leading ? end($leading) : array_key_last($found);
    if ($found[0]['alone'] ?? FALSE) {
      // « Clarinette 1 - Trumpet Voluntary ».
      $chosen = count($pure) > 1 ? end($pure) : 0;
    }
    elseif ($chosen === 0) {
      // « Trumpet Voluntary - 2e voix de cor ».
      $chosen = array_key_last($found);
    }
    ['start' => $start, 'end' => $end, 'sections' => $sections] = $found[$chosen];
    $first = $chosen;
    // Start of the part in segment $first.
    $cut = $start;
    // "LEGACY_HAUTBOIS-BASSON": words joined by "_", no space; the dash
    // between two instruments links them, it does not separate the title.
    $name = preg_replace('/\.pdf$/i', '', $filename);
    $joined = !str_contains($name, ' ') && str_contains($name, '_');
    while ($first > 0 && $start === 0 && isset($found[$first - 1])) {
      $previous = $found[$first - 1];
      if ($previous['alone'] && $first > 1) {
        // "Marche - Tuba - Euphonium": two instruments.
        $first--;
        $cut = 0;
        $sections = array_merge($previous['sections'], $sections);
        continue;
      }
      if ($previous['start'] > 0 && ($previous['ends'] || ($joined && $previous['atEnd']))) {
        // "Danzon 2 Flute 1-2 - Piccolo", "Legacy Hautbois - Basson": the
        // part starts in the previous segment.
        $first--;
        $cut = $previous['start'];
        $sections = array_merge($previous['sections'], $sections);
      }
      break;
    }

    $segment = $segments[$chosen];
    $title = array_slice($segments, 0, $first);
    $title[] = self::trim(mb_substr($segments[$first], 0, $cut));
    $title = array_filter($title, static fn($text) => $text !== '');
    if ($title) {
      $part = array_merge([mb_substr($segments[$first], $cut)], array_slice($segments, $first + 1));
    }
    else {
      $part = [mb_substr($segment, $start, $end - $start)];
      $title = [self::trim(mb_substr($segment, $end))];
      foreach (array_slice($segments, $chosen + 1) as $next) {
        if (array_filter($title) === [] && preg_match(self::AFTER, self::fold($next), $match) && strlen($match[0]) === mb_strlen($next)) {
          $part[] = $next;
        }
        else {
          $title[] = $next;
        }
      }
      $title = array_filter($title, static fn($text) => $text !== '');
    }
    $part = trim(implode(' ', $part), " \t.,;:-+&/");
    // The arranger is not a part marking.
    $part = trim(preg_replace('/(^|\s)(arr(angement|gt)?|orch(estration)?|transcr(iption)?|adapt(ation)?)(\.|\s).*$/iu', '', $part));
    if (!str_contains($part, '(')) {
      $part = rtrim($part, ')');
    }
    return [
      'title' => implode(' - ', self::withoutAuthors($title)),
      'part' => mb_strtoupper(mb_substr($part, 0, 1)) . mb_substr($part, 1),
      'sections' => array_values(array_unique(array_filter($sections, static fn($key) => $key !== ''))),
    ];
  }

  /**
   * Removes the recognizable arranger and composer from the title.
   *
   * "Chant des Partisans - Anna Marly - Arr J.M.Ballada" → "Chant des
   * Partisans": a segment starting with "Arr", "Orch", "Transcr"... is removed
   * with what follows, along with the person's name just before. A name in
   * initials ("A.VIVALDI") is removed wherever it is, except at the start.
   */
  private static function withoutAuthors(array $title): array {
    $title = array_values($title);
    foreach ($title as $i => $segment) {
      if ($i > 0 && preg_match('/^(arr(angement|ang[ée]|gt)?|orch(estration)?|transcr(iption|it)?|adapt(ation|[ée])?|harmoni[sz]ation)(\.|\s|$)/iu', $segment)) {
        $title = array_slice($title, 0, $i);
        if ($i > 1 && preg_match('/^\p{Lu}[\p{L}\'’-]+(\s+(de|da|di|van|von|le|la|\p{Lu}[\p{L}\'’-]+)){1,2}$/u', $title[$i - 1])) {
          array_pop($title);
        }
        break;
      }
    }
    $kept = array_filter($title, static fn($segment, $i) => $i === 0 || !preg_match('/^(\p{L}\.\s?){1,3}\p{L}{2,}$/u', $segment), ARRAY_FILTER_USE_BOTH);
    return array_values($kept);
  }

  /**
   * Title to propose: "RABBI JACOB" and "rabbi jacob" → "Rabbi Jacob".
   */
  public static function proposedTitle(string $title): string {
    if (mb_strtoupper($title) === $title) {
      return mb_convert_case(mb_strtolower($title), MB_CASE_TITLE_SIMPLE);
    }
    return mb_strtoupper(mb_substr($title, 0, 1)) . mb_substr($title, 1);
  }

  /**
   * Comparison key for titles, without accents, case or punctuation.
   */
  public static function key(string $title): string {
    return preg_replace('/[^a-z0-9]+/', '', self::fold($title));
  }

  /**
   * Reduced title to spot two spellings of the same piece: without accents,
   * numbers, articles or punctuation ("10 - La Marche Slave" → "marcheslave").
   */
  public static function fuzzyKey(string $title): string {
    $words = preg_split('/[^a-z0-9]+/', self::fold($title), -1, PREG_SPLIT_NO_EMPTY);
    $stopWords = ['l', 'le', 'la', 'les', 'de', 'du', 'des', 'd', 'un', 'une', 'et', 'the', 'a', 'an', 'of', 'and', 'op', 'no', 'n'];
    return implode('', array_filter($words, static fn($word) => !ctype_digit($word) && !in_array($word, $stopWords, TRUE)));
  }

  /**
   * Similar titles: same key, one contains the other, or one or two letters apart.
   */
  public static function similar(string $a, string $b): bool {
    [$a, $b] = [self::fuzzyKey($a), self::fuzzyKey($b)];
    if ($a === '' || $b === '') {
      return FALSE;
    }
    if ($a === $b) {
      return TRUE;
    }
    [$short, $long] = strlen($a) <= strlen($b) ? [$a, $b] : [$b, $a];
    if (strlen($short) >= 6 && str_contains($long, $short) && strlen($short) / strlen($long) >= .6) {
      return TRUE;
    }
    return strlen($short) >= 5 && strlen($long) <= 255 && levenshtein($a, $b) <= max(1, intdiv(strlen($long), 8));
  }

  /**
   * Added instrument, as it will be searched: "Accordéons" → "accordeon".
   */
  public static function word(string $word): string {
    $word = trim(preg_replace('/[^a-z]+/', ' ', self::fold($word)));
    return preg_replace('/(?<=[a-z]{2})s\b/', '', $word);
  }

  /**
   * Patterns of the added instruments, from longest to shortest.
   */
  private static function patterns(array $extras): array {
    $patterns = [];
    foreach ($extras as $section => $words) {
      foreach (array_filter(array_map(self::word(...), $words)) as $word) {
        $patterns[$word] = [$section, str_replace(' ', 's? ', $word) . 's?(?: (?:sopranos?|altos?|tenors?|bar[iy]tons?|basses?|contre ?basses?))?'];
      }
    }
    uksort($patterns, static fn($a, $b) => strlen((string) $b) <=> strlen((string) $a));
    return array_values($patterns);
  }

  /**
   * Locates the instrument(s) in a segment of the name.
   *
   * @param bool $numbered
   *   A number may precede the instrument: "Title - 01 Flûte".
   *
   * @return array{start: int, end: int, alone: bool, ends: bool, atEnd: bool, sections: string[]}|null
   */
  private static function extract(string $segment, bool $numbered, array $aliases): ?array {
    $fold = self::fold($segment);
    // Digits become spaces: "clar1" is recognized.
    $text = preg_replace('/[^a-z]/', ' ', $fold);
    $matches = [];
    foreach ($aliases as [$section, $pattern]) {
      $pattern = strtr($pattern, [' ?' => ' *', ' ' => ' +']);
      $text = preg_replace_callback('/\b(?:' . $pattern . ')\b/', static function (array $match) use (&$matches, $section): string {
        $matches[$match[0][1]] = [$match[0][1], $match[0][1] + strlen($match[0][0]), $section];
        return str_repeat('|', strlen($match[0][0]));
      }, $text, -1, $count, PREG_OFFSET_CAPTURE);
    }
    if (!$matches) {
      return NULL;
    }
    ksort($matches);
    // "Tuba + Euphonium", "Basse Bariton": instruments of the same group.
    $groups = [];
    // A one- or two-letter abbreviation next to an instrument without "+", "&",
    // "/" or "et": a mere marking ("Bass Flut-cb-1"), not a second
    // instrument. It stays in the part.
    $infos = [];
    foreach ($matches as $match) {
      $g = array_key_last($groups);
      $between = $g === NULL ? '' : substr($fold, $groups[$g][1], $match[0] - $groups[$g][1]);
      if ($g !== NULL && $match[1] - $match[0] <= 2 && trim($between) === '') {
        $infos[$match[0]] = $match[1];
        continue;
      }
      if ($g !== NULL && preg_match(self::BETWEEN, $between)) {
        $groups[$g][1] = $match[1];
        $groups[$g][2][] = $match[2];
      }
      else {
        $groups[] = [$match[0], $match[1], [$match[2]]];
      }
    }
    $result = [];
    foreach ($groups as [$start, $end, $sections]) {
      $raw = $end;
      // Markings that follow, including skipped abbreviations ("cb 1").
      do {
        $before = $end;
        if (preg_match(self::AFTER, substr($fold, $end), $match)) {
          $end += strlen($match[0]);
        }
        $next = $end + strspn($fold, ' ', $end);
        if (isset($infos[$next])) {
          $end = $infos[$next];
        }
      } while ($end !== $before);
      if (preg_match(self::BEFORE, substr($fold, 0, $start), $match)) {
        $start -= strlen($match[0]);
      }
      if (preg_match($numbered ? '/^[\d ]*$/' : '/^ *$/', substr($fold, 0, $start))) {
        $start = 0;
      }
      $result[] = [
        'start' => $start,
        'end' => $end,
        'alone' => $start === 0 && trim(substr($fold, $end)) === '',
        // Ends the segment, with markings: "Flute 1-2", not
        // "Concerto pour clarinette".
        'ends' => $end > $raw && trim(substr($fold, $end)) === '',
        'atEnd' => trim(substr($fold, $end)) === '',
        'sections' => $sections,
      ];
    }
    // At the start, the first group: the rest is only a comment.
    return $result[0]['start'] === 0 ? $result[0] : end($result);
  }

  private static function trim(string $text): string {
    $text = preg_replace(['/\(\s*\)|\[\s*\]/u', '/\s+/u'], ['', ' '], $text);
    return trim($text, " \t.,;:-+&/()");
  }

  /**
   * Readable name, with " - " between segments.
   */
  private static function clean(string $filename): string {
    $name = preg_replace('/\.pdf$/i', '', $filename);
    // Composed form: names coming from macOS are decomposed.
    $name = \Normalizer::normalize($name, \Normalizer::FORM_C) ?: $name;
    // Paper size, and filing number before the title: "0486",
    // "10-Over the rainbow". "76 Trombones" and "1812 - Tuba" stay.
    $name = preg_replace(['/[ _-]+A[345]$/i', '/^0\d+[ _-]+(?=\pL)/u', '/^\d{1,4}[a-z]?[_-](?=\pL)/u'], '', $name);
    // "Flugel-Horn" is a single instrument: the dash separates nothing.
    $name = preg_replace('/(?<!\pL)(flugel)[ _-](horn)/iu', '$1$2', $name);
    // "SiB" is a note, not two words.
    $name = preg_replace('/(?<!\pL)(Si|Mi|La|R[ée])B(?!\pL)/u', '$1b', $name);
    // Drupal replaces "&" with "_" on upload: "1 _ 2" was "1 & 2".
    $name = preg_replace('/(?<=\S) _ (?=\S)/u', ' & ', $name);
    if (str_contains($name, ' ')) {
      $name = str_replace('_', ' - ', $name);
    }
    elseif (str_contains($name, '_')) {
      $name = preg_replace(['/_/', '/(?<!\d)-|-(?!\d)/'], [' ', ' - '], $name);
    }
    else {
      $name = str_replace('-', ' ', $name);
    }
    $name = preg_replace('/\s*[–—]\s*|\s+-\s*|-\s+/u', ' - ', $name);
    // Splits "SaxAlto" into "Sax Alto".
    $name = preg_replace('/(?<=\p{Ll})(?=\p{Lu})/u', ' ', $name);
    return trim(preg_replace('/\s+/u', ' ', $name), ' -');
  }

  /**
   * Lowercase without accents, one byte per character: positions are kept.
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
