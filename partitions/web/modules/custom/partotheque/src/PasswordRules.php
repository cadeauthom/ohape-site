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
    foreach ($personal as $word) {
      $word = self::simple($word);
      // A two-letter name is found everywhere by chance.
      if (strlen($word) >= 3 && str_contains($simple, $word)) {
        return 'Le mot de passe ne doit contenir ni votre prénom, ni votre nom, ni votre identifiant.';
      }
    }
    // The orchestra name (settings.local.php) is the first one tried.
    $orchestra = self::simple(Identity::orchestra());
    foreach (strlen($orchestra) >= 3 ? [...self::COMMON, $orchestra] : self::COMMON as $word) {
      if (str_contains($simple, $word)) {
        return 'Ce mot de passe est trop facile à deviner (« ' . $word . ' »).';
      }
    }
    return NULL;
  }

  /**
   * Lowercase without accents or separators.
   */
  private static function simple(string $text): string {
    $text = \Drupal::transliteration()->transliterate($text, 'fr', '');
    return preg_replace('/[^a-z0-9]+/', '', strtolower($text));
  }

}
