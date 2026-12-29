<?php

declare(strict_types=1);

namespace Drupal\partotheque;

/**
 * Password rules: long enough, and not guessable.
 *
 * The length stays reasonable: Drupal blocks an account for 6 hours
 * after 5 wrong passwords.
 */
final class PasswordRules {

  public const MIN = 8;

  private const COMMON = ['motdepasse', 'password', 'azerty', 'qwerty', 'abcdef', '123456', 'partotheque'];

  /**
   * Rules displayed under the field.
   */
  public static function rules(): string {
    $orchestra = Identity::orchestra();
    return self::MIN . ' caractères minimum, dont a-z, A-Z et 0-9. Ni prénom, ni nom, ni identifiant'
      . ($orchestra !== '' ? ', ni « ' . $orchestra . ' »' : '') . '.';
  }

  /**
   * What is wrong, or NULL.
   *
   * @param string[] $personal
   *   First name, last name, username.
   */
  public static function error(string $pass, array $personal): ?string {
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
    foreach (self::words($personal) as $word) {
      if (str_contains($simple, $word)) {
        return 'Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.';
      }
    }
    // The orchestra name (settings.local.php) is the first one tried.
    foreach ([...self::COMMON, ...self::words([Identity::orchestra()])] as $word) {
      if (str_contains($simple, $word)) {
        return 'Ce mot de passe est trop facile à deviner (« ' . $word . ' »).';
      }
    }
    return NULL;
  }

  /**
   * Each value whole, and each of its parts ("Marie-Claire Le Gall": marieclaire, marie, claire, legall, gall).
   *
   * A word of fewer than 3 letters is found everywhere by chance: ignored.
   *
   * @param string[] $values
   *
   * @return string[]
   */
  private static function words(array $values): array {
    $words = [];
    foreach ($values as $value) {
      $words[] = self::simple($value);
      foreach (preg_split('/[^\p{L}\p{N}]+/u', $value, -1, PREG_SPLIT_NO_EMPTY) as $part) {
        $words[] = self::simple($part);
      }
    }
    return array_values(array_unique(array_filter($words, static fn(string $word): bool => strlen($word) >= 3)));
  }

  /**
   * Lowercase without accents or separators.
   */
  private static function simple(string $text): string {
    $text = \Drupal::transliteration()->transliterate($text, 'fr', '');
    return preg_replace('/[^a-z0-9]+/', '', strtolower($text));
  }

}
