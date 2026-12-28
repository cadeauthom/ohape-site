<?php

declare(strict_types=1);

namespace Drupal\partotheque;

/**
 * Déduit titre, partie et pupitres d'un nom de fichier.
 */
final class PupitreGuesser {

  /**
   * Clés fixes des pupitres « fourre-tout » et « conducteur ».
   */
  public const AUTRE = 'other';

  public const CONDUCTEUR = 'score';

  /**
   * Pupitres reconnus d'office (clé fixe => noms que ALIASES reconnaît).
   *
   * Les clés sont celles de pupitres.yml ; le nom affiché y est libre.
   */
  public const BASE = [
    'flutes' => 'flûte, flûte alto, flûte basse, flute, alto flute, bass flute, flute bass, flut, fl, piccolo, picc',
    'oboes' => 'hautbois, htb, oboe, cor anglais, english horn',
    'bassoons' => 'basson, contrebasson, bassoon, contrabassoon',
    'clarinets' => 'clarinette, clarinette alto, clarinette basse, clarinette contrebasse, clarinet, bass clarinet, clarinet bass, alto clarinet, clar, cl, cor de basset',
    'saxophones' => 'saxophone, sax, sax soprano, sax alto, sax ténor, sax baryton, sax basse, sax bass, alto sax, tenor sax, baritone sax',
    'trumpets' => 'trompette, trumpet, tpt, trp, cornet, bugle, flugelhorn',
    'horns' => 'cor, horn, french horn',
    'trombones' => 'trombone, trombone alto, trombone ténor, trombone basse, bass trombone, tb, tbn',
    'low_brass' => 'tuba, basse, contrebasse, basse électrique, guitare basse, bass guitar, cb, bass, string bass, euphonium, euph, saxhorn, saxhorn basse, baryton, bariton, baritone, sousaphone',
    'percussion' => 'percussions, percu, percus, perc, batterie, drums, drum set, bass drum, timbales, timpani, xylophone, xylo, glockenspiel, glock, vibraphone, marimba, mallets, caisse claire, grosse caisse, cymbales, tambour, tambourin, tambourine, conga, bongo, triangle, claves, maracas, shaker, wood block, temple block, cloches, tubular bells',
    'piano' => 'piano, pno',
    self::CONDUCTEUR => 'conducteur, cond, direction, score, full score',
    self::AUTRE => 'harpe, harp, célesta, violoncelle, cello, guitare, chœur, choeur, chorale, chorus, chor, choir, voix, orgue, parties additionnelles, parties supplémentaires, additional parts, extra parts',
  ];

  /**
   * Motifs par pupitre, du plus précis au plus général.
   *
   * Le texte reconnu est retiré avant de tester les motifs suivants :
   * « clarinette basse » ne donne donc pas aussi « Basses/Euphoniums ».
   */
  private const ALIASES = [
    [self::CONDUCTEUR, 'conducteur|cond|full score|score|direction'],
    ['low_brass', 'sax ?horns?(?: (?:basses?|bar[iy]tons?|altos?))?|euph(?:onium)?s?|guitares? basses?|(?:electric )?bass guitars?'],
    ['clarinets', 'cl(?:ar(?:inet(?:te)?)?)?s? (?:contr[ae] ?(?:bass(?:es?)?|altos?)|b(?:ass(?:es?)?)?|altos?)|(?:contra ?)?(?:bass|alto) cl(?:arinets?)?|cors? de basset|clarinettes?|clarinets?|clars?|cl'],
    ['saxophones', 'sax(?:o(?:phone)?)?s? (?:sopran(?:ino|o)s?|altos?|tenors?|bar(?:y(?:tons?)?|itones?|itons?)?|bass(?:es?)?)|(?:soprano|alto|tenor|baritone|bass)s? sax(?:o(?:phone)?)?s?|sax(?:o(?:phone)?)?s?'],
    ['oboes', 'hautbois|htb|oboes?|cors? anglais|english horns?'],
    ['bassoons', '(?:contre ?)?bassons?|(?:contra ?)?bassoons?'],
    ['trumpets', 'trompettes?|trumpets?|tpt?e?s?|trps?|cornets?|bugles?|flugel ?horns?'],
    ['horns', 'cors?|(?:french )?horns?'],
    ['trombones', '(?:trombones?|tbn?s?)(?: (?:bass(?:es?)?|altos?|tenors?))?|bass trombones?'],
    ['flutes', '(?:(?:altos?|bass(?:es?)?) )?(?:flutes?|fluts?|fl)(?: (?:altos?|bass(?:es?)?))?|piccolos?|picc'],
    ['percussion', 'perc(?:u(?:s(?:sions?)?)?|s)?|batterie|drums?(?: ?set)?|bass drums?|timbales|timpani|xylo(?:phone)?|glock(?:enspiel)?|vibraphones?|marimbas?|mallets?|caisses? claires?|grosses? caisses?|cymbales?|tambour(?:in(?:e)?)?s?|congas?|bongos?|triangles?|claves|maracas|shakers?|(?:wood|temple) ?blocks?|cloches|tubular bells'],
    ['low_brass', 'tubas?|(?:contre ?)?basses?(?: (?:a cordes?|cordes?|electriques?))?|cb|(?:(?:string|double|electric) )?bass|sousaphones?'],
    ['low_brass', 'bar[iy]tons?|baritones?'],
    ['piano', 'pianos?|pno'],
    [self::AUTRE, 'harpes?|harps?|celesta|violoncelles?|cellos?|guitares?|chours?|choeurs?|chorales?|chorus|chor|choirs?|voix|orgues?|parties? (?:additionnelles?|supplementaires?)|(?:additional|extra) parts?'],
  ];

  /**
   * Indications d'écriture : « 1 & 2 », « en fa », « Sib », « BC », « clé de sol ».
   */
  private const INDICATIONS = '(?:(?:en|in) +)?(?:si|mi|la|re|sol|fa|ut|do) *(?:b|bemol|flat|diese)(?![a-z0-9])|(?:en|in) +(?:si|mi|la|re|sol|fa|ut|do|[a-g])|bb|eb|ut|fa|sol|bc|tc|cle(?: +(?:de|d))?(?: +(?:sol|fa|ut))?|(?:treble|bass) +clef|et +\d+|\d+(?:ere?|e|eme|nde?|st|rd|th)?|solo|principale?';

  private const AFTER = '/^(?:[ +&,\/]*(?:' . self::INDICATIONS . ')(?![a-z0-9]))+/';

  /**
   * Ce qui peut séparer deux instruments d'une même partie.
   */
  private const BETWEEN = '/^(?:[ +&,\/]+|(?:et|and|ou|or)(?![a-z0-9])|(?:' . self::INDICATIONS . ')(?![a-z0-9]))*$/';

  /**
   * Précisions qui précèdent : « 1ère », « Petite », « Solo ».
   */
  private const BEFORE = '/(?:(?:\d+(?:ere?|e|eme|nde?|st|rd|th)|petites?|solo) +)+$/';

  /**
   * Sépare « Marche slave - Clarinette 1 en Sib.pdf » en titre et partie.
   *
   * Le titre est ce qui précède l'instrument ; tout ce qui suit décrit la
   * partie. Si l'instrument vient en premier, le titre est ce qui le suit.
   *
   * @param array<string, string[]> $ajouts
   *   Instruments ajoutés : clé du pupitre => mots.
   *
   * @return array{titre: string, partie: string, pupitres: string[]}
   *   « pupitres » : clés des pupitres, vide si aucun instrument n'est trouvé.
   */
  public static function parse(string $filename, array $ajouts = []): array {
    $aliases = array_merge(self::motifs($ajouts), self::ALIASES);
    $segments = preg_split('/\s+-\s+/u', self::clean($filename), -1, PREG_SPLIT_NO_EMPTY);
    $found = [];
    foreach ($segments as $i => $segment) {
      if ($instrument = self::extract($segment, $i > 0, $aliases)) {
        $found[$i] = $instrument;
      }
    }
    if (!$found) {
      return ['titre' => implode(' - ', $segments), 'partie' => '', 'pupitres' => []];
    }

    // Dans « Concerto pour clarinette - Tuba », le morceau qui commence par
    // un instrument l'emporte ; le dernier s'il y en a plusieurs.
    $leading = array_keys(array_filter($found, static fn($f) => $f['debut'] === 0));
    $pure = array_keys(array_filter($found, static fn($f) => $f['seul']));
    $chosen = $leading ? end($leading) : array_key_last($found);
    if ($found[0]['seul'] ?? FALSE) {
      // « Clarinette 1 - Trumpet Voluntary ».
      $chosen = count($pure) > 1 ? end($pure) : 0;
    }
    elseif ($chosen === 0) {
      // « Trumpet Voluntary - 2e voix de cor ».
      $chosen = array_key_last($found);
    }
    ['debut' => $start, 'fin' => $end, 'pupitres' => $pupitres] = $found[$chosen];
    $first = $chosen;
    // Début de la partie dans le morceau $first.
    $cut = $start;
    // « LEGACY_HAUTBOIS-BASSON » : mots liés par « _ », sans espace ; le
    // tiret entre deux instruments les relie, il ne sépare pas le titre.
    $nom = preg_replace('/\.pdf$/i', '', $filename);
    $colle = !str_contains($nom, ' ') && str_contains($nom, '_');
    while ($first > 0 && $start === 0 && isset($found[$first - 1])) {
      $previous = $found[$first - 1];
      if ($previous['seul'] && $first > 1) {
        // « Marche - Tuba - Euphonium » : deux instruments.
        $first--;
        $cut = 0;
        $pupitres = array_merge($previous['pupitres'], $pupitres);
        continue;
      }
      if ($previous['debut'] > 0 && ($previous['finit'] || ($colle && $previous['auBout']))) {
        // « Danzon 2 Flute 1-2 - Piccolo », « Legacy Hautbois - Basson » : la
        // partie commence au morceau d'avant.
        $first--;
        $cut = $previous['debut'];
        $pupitres = array_merge($previous['pupitres'], $pupitres);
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
    if (!str_contains($part, '(')) {
      $part = rtrim($part, ')');
    }
    return [
      'titre' => implode(' - ', $title),
      'partie' => mb_strtoupper(mb_substr($part, 0, 1)) . mb_substr($part, 1),
      'pupitres' => array_values(array_unique($pupitres)),
    ];
  }

  /**
   * Titre à proposer : « RABBI JACOB » et « rabbi jacob » → « Rabbi Jacob ».
   */
  public static function titrePropose(string $title): string {
    if (mb_strtoupper($title) === $title) {
      return mb_convert_case(mb_strtolower($title), MB_CASE_TITLE_SIMPLE);
    }
    return mb_strtoupper(mb_substr($title, 0, 1)) . mb_substr($title, 1);
  }

  /**
   * Clé de comparaison des titres, sans accents, casse ni ponctuation.
   */
  public static function key(string $title): string {
    return preg_replace('/[^a-z0-9]+/', '', self::fold($title));
  }

  /**
   * Instrument ajouté, comme il sera cherché : « Accordéons » → « accordeon ».
   */
  public static function mot(string $mot): string {
    $mot = trim(preg_replace('/[^a-z]+/', ' ', self::fold($mot)));
    return preg_replace('/(?<=[a-z]{2})s\b/', '', $mot);
  }

  /**
   * Motifs des instruments ajoutés, du plus long au plus court.
   */
  private static function motifs(array $ajouts): array {
    $motifs = [];
    foreach ($ajouts as $pupitre => $mots) {
      foreach (array_filter(array_map(self::mot(...), $mots)) as $mot) {
        $motifs[$mot] = [$pupitre, str_replace(' ', 's? ', $mot) . 's?(?: (?:sopranos?|altos?|tenors?|bar[iy]tons?|basses?|contre ?basses?))?'];
      }
    }
    uksort($motifs, static fn($a, $b) => strlen((string) $b) <=> strlen((string) $a));
    return array_values($motifs);
  }

  /**
   * Situe le ou les instruments dans un morceau de nom.
   *
   * @param bool $numbered
   *   Un numéro peut précéder l'instrument : « Titre - 01 Flûte ».
   *
   * @return array{debut: int, fin: int, seul: bool, finit: bool, pupitres: string[]}|null
   */
  private static function extract(string $segment, bool $numbered, array $aliases): ?array {
    $fold = self::fold($segment);
    // Les chiffres deviennent des espaces : « clar1 » est reconnu.
    $text = preg_replace('/[^a-z]/', ' ', $fold);
    $matches = [];
    foreach ($aliases as [$pupitre, $pattern]) {
      $pattern = strtr($pattern, [' ?' => ' *', ' ' => ' +']);
      $text = preg_replace_callback('/\b(?:' . $pattern . ')\b/', static function (array $match) use (&$matches, $pupitre): string {
        $matches[$match[0][1]] = [$match[0][1], $match[0][1] + strlen($match[0][0]), $pupitre];
        return str_repeat('|', strlen($match[0][0]));
      }, $text, -1, $count, PREG_OFFSET_CAPTURE);
    }
    if (!$matches) {
      return NULL;
    }
    ksort($matches);
    // « Tuba + Euphonium », « Basse Bariton » : instruments d'un même groupe.
    $groups = [];
    // Abréviation d'une ou deux lettres collée à un instrument sans « + », « & »,
    // « / » ni « et » : une simple indication (« Bass Flut-cb-1 »), pas un
    // deuxième instrument. Elle reste dans la partie.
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
    foreach ($groups as [$start, $end, $pupitres]) {
      $brut = $end;
      // Indications qui suivent, abréviations écartées comprises (« cb 1 »).
      do {
        $avant = $end;
        if (preg_match(self::AFTER, substr($fold, $end), $match)) {
          $end += strlen($match[0]);
        }
        $debut = $end + strspn($fold, ' ', $end);
        if (isset($infos[$debut])) {
          $end = $infos[$debut];
        }
      } while ($end !== $avant);
      if (preg_match(self::BEFORE, substr($fold, 0, $start), $match)) {
        $start -= strlen($match[0]);
      }
      if (preg_match($numbered ? '/^[\d ]*$/' : '/^ *$/', substr($fold, 0, $start))) {
        $start = 0;
      }
      $result[] = [
        'debut' => $start,
        'fin' => $end,
        'seul' => $start === 0 && trim(substr($fold, $end)) === '',
        // Finit le morceau, avec des indications : « Flute 1-2 », pas
        // « Concerto pour clarinette ».
        'finit' => $end > $brut && trim(substr($fold, $end)) === '',
        'auBout' => trim(substr($fold, $end)) === '',
        'pupitres' => $pupitres,
      ];
    }
    // En tête, le premier groupe : la suite n'est qu'un commentaire.
    return $result[0]['debut'] === 0 ? $result[0] : end($result);
  }

  private static function trim(string $text): string {
    $text = preg_replace(['/\(\s*\)|\[\s*\]/u', '/\s+/u'], ['', ' '], $text);
    return trim($text, " \t.,;:-+&/()");
  }

  /**
   * Nom lisible, avec « - » entre les morceaux.
   */
  private static function clean(string $filename): string {
    $name = preg_replace('/\.pdf$/i', '', $filename);
    // Forme composée : les noms venant de macOS sont décomposés.
    $name = \Normalizer::normalize($name, \Normalizer::FORM_C) ?: $name;
    // Format du papier, et numéro de classement devant le titre (« 0486 »).
    $name = preg_replace(['/[ _-]+A[345]$/i', '/^0\d+[ _-]+(?=\pL)/u'], '', $name);
    // « SiB » est une note, pas deux mots.
    $name = preg_replace('/(?<!\pL)(Si|Mi|La|R[ée])B(?!\pL)/u', '$1b', $name);
    // Drupal remplace « & » par « _ » à l'envoi : « 1 _ 2 » était « 1 & 2 ».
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
