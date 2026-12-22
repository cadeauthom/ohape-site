<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

/**
 * Déduit les pupitres et un libellé à partir d'un nom de fichier.
 */
final class PupitreGuesser {

  public const AUTRE = 'Autre';

  /**
   * Motifs par pupitre, du plus précis au plus général.
   *
   * Le texte reconnu est retiré avant de tester les motifs suivants :
   * « clarinette basse » ne donne donc pas aussi « Clarinettes ».
   */
  private const ALIASES = [
    ['Conducteur', 'conducteur|cond|full score|score|direction'],
    ['Clarinette basse', 'cl(?:ar(?:inettes?)?)? b(?:asses?)?|bass cl(?:arinets?)?'],
    ['Euphoniums/Saxhorns', 'sax ?horns?(?: (?:basses?|barytons?|altos?))?|euph(?:onium)?s?'],
    ['Saxes alto', 'sax(?:o(?:phone)?)?s? altos?|altos? sax(?:o(?:phone)?)?s?'],
    ['Sax ténor', 'sax(?:o(?:phone)?)?s? tenors?|tenors? sax(?:o(?:phone)?)?s?'],
    ['Sax baryton', 'sax(?:o(?:phone)?)?s? bar(?:y(?:tons?)?|itones?)?|baritones? sax(?:o(?:phone)?)?s?'],
    ['Hautbois', 'hautbois|htb|oboes?|cors? anglais|english horns?'],
    ['Basson', '(?:contre ?)?bassons?|(?:contra ?)?bassoons?'],
    ['Contrebasse', 'contre ?basses?(?: a cordes?)?|cb|(?:string|double) bass'],
    ['Trompettes', 'trompettes?|trumpets?|tpt?e?s?|cornets?|bugles?|flugel ?horns?'],
    ['Cors', 'cors?|(?:french )?horns?'],
    ['Trombones', 'trombones?|tbn?s?'],
    ['Tubas', 'tubas?'],
    ['Euphoniums/Saxhorns', 'barytons?|baritones?'],
    ['Flûtes', 'flutes?|fl|piccolos?|picc'],
    ['Clarinettes', 'clarinettes?|clarinets?|clar|cl'],
    ['Percussions', 'perc(?:ussions?)?|batterie|drums?(?: ?set)?|timbales|timpani|xylo(?:phone)?|glock(?:enspiel)?|vibraphone|marimba|mallets?|caisse claire|grosse caisse|cymbales?'],
  ];

  /**
   * Renvoie les noms des pupitres reconnus, ou « Autre ».
   *
   * @return string[]
   */
  public static function guess(string $filename): array {
    $text = self::normalize($filename);
    $found = [];
    foreach (self::ALIASES as [$pupitre, $pattern]) {
      $text = preg_replace('/\b(?:' . $pattern . ')\b/', '|', $text, -1, $count);
      if ($count) {
        $found[$pupitre] = $pupitre;
      }
    }
    return $found ? array_values($found) : [self::AUTRE];
  }

  /**
   * Libellé lisible : nom de fichier sans extension ni tirets bas.
   */
  public static function label(string $filename): string {
    $name = preg_replace('/\.pdf$/i', '', $filename);
    return trim(preg_replace('/[\s_]+/u', ' ', $name)) ?: $filename;
  }

  /**
   * Minuscules sans accents ; tout ce qui n'est pas une lettre devient espace.
   */
  private static function normalize(string $filename): string {
    $name = preg_replace('/\.pdf$/i', '', $filename);
    // Forme décomposée : gère aussi les noms de fichiers venant de macOS.
    $name = \Normalizer::normalize($name, \Normalizer::FORM_D) ?: $name;
    $name = preg_replace('/\p{Mn}+/u', '', $name);
    // Sépare « SaxAlto » en « Sax Alto ».
    $name = preg_replace('/(?<=[a-z])(?=[A-Z])/', ' ', $name);
    return trim(preg_replace('/[^a-z]+/', ' ', mb_strtolower($name)));
  }

}
