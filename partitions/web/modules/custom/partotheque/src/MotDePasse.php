<?php

declare(strict_types=1);

namespace Drupal\partotheque;

/**
 * Règles du mot de passe : assez long, et pas devinable.
 *
 * La longueur reste raisonnable : Drupal bloque un compte pendant 6 heures
 * après 5 mots de passe faux.
 */
final class MotDePasse {

  public const MIN = 8;

  private const COURANTS = ['motdepasse', 'password', 'azerty', 'qwerty', 'abcdef', '123456', 'partotheque'];

  /**
   * Règles affichées sous le champ.
   */
  public static function regles(): string {
    $orchestre = Identite::orchestre();
    return 'Au moins ' . self::MIN . ' caractères, avec une minuscule, une majuscule et un chiffre, sans votre prénom, votre nom, votre identifiant'
      . ($orchestre !== '' ? ' ni « ' . $orchestre . ' »' : '') . '. Évitez un mot de passe déjà utilisé ailleurs.';
  }

  /**
   * Ce qui ne va pas, ou NULL.
   *
   * @param string[] $personnels
   *   Prénom, nom, identifiant.
   */
  public static function erreur(string $pass, array $personnels): ?string {
    if (mb_strlen($pass) < self::MIN) {
      return 'Le mot de passe doit contenir au moins ' . self::MIN . ' caractères.';
    }
    if (!preg_match('/\p{Ll}/u', $pass) || !preg_match('/\p{Lu}/u', $pass) || !preg_match('/\d/', $pass)) {
      return 'Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.';
    }
    if (count(array_unique(mb_str_split($pass))) < 4) {
      return 'Le mot de passe répète trop les mêmes caractères.';
    }
    $simple = self::simple($pass);
    foreach ($personnels as $mot) {
      $mot = self::simple($mot);
      // Un nom de deux lettres se trouve partout par hasard.
      if (strlen($mot) >= 3 && str_contains($simple, $mot)) {
        return 'Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.';
      }
    }
    // Le nom de l'orchestre (settings.local.php) est le premier essayé.
    $orchestre = self::simple(Identite::orchestre());
    foreach (strlen($orchestre) >= 3 ? [...self::COURANTS, $orchestre] : self::COURANTS as $mot) {
      if (str_contains($simple, $mot)) {
        return 'Ce mot de passe est trop facile à deviner (« ' . $mot . ' »).';
      }
    }
    return NULL;
  }

  /**
   * Minuscules sans accents ni séparateurs.
   */
  private static function simple(string $texte): string {
    $texte = \Drupal::transliteration()->transliterate($texte, 'fr', '');
    return preg_replace('/[^a-z0-9]+/', '', strtolower($texte));
  }

}
