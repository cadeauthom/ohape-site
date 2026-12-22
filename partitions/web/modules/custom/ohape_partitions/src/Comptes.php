<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Password\PasswordGeneratorInterface;
use Drupal\user\UserInterface;

/**
 * Création des comptes : lecture d'une liste, identifiants automatiques.
 */
final class Comptes {

  private const MAIL = '/[^\s<>;,"\'|]+@[^\s<>;,"\'|]+/u';

  public function __construct(
    private readonly EntityTypeManagerInterface $entityTypeManager,
    private readonly PasswordGeneratorInterface $passwordGenerator,
  ) {}

  /**
   * Lit « prénom nom email », une personne par ligne.
   *
   * @return array<int, array{prenom: string, nom: string, mail: string}>
   */
  public static function lire(string $text): array {
    $people = [];
    $swap = FALSE;
    foreach (preg_split('/\R/u', $text) as $i => $line) {
      $line = trim($line, " \t\u{FEFF}");
      if ($line === '') {
        continue;
      }
      $mail = preg_match(self::MAIL, $line, $match) ? mb_strtolower($match[0]) : '';
      if ($mail === '' && !$people && preg_match('/\b(e-?mail|courriel|pr[ée]nom)\b/iu', $line)) {
        // Ligne de titres d'un tableur : elle donne l'ordre des colonnes.
        $swap = (bool) preg_match('/(?<!\pL)nom(?!\pL).*pr[ée]nom/iu', $line);
        continue;
      }
      $rest = $mail === '' ? $line : str_replace($match[0], '', $line);
      $rest = str_replace(['<', '>', '"'], '', $rest);
      $cells = array_values(array_filter(array_map(trim(...), preg_split('/[\t;,|]/u', $rest)), static fn($cell) => $cell !== ''));
      if (count($cells) >= 2) {
        [$prenom, $nom] = $cells;
        if ($swap || (self::capitales($prenom) && !self::capitales($nom))) {
          [$prenom, $nom] = [$nom, $prenom];
        }
      }
      else {
        $words = preg_split('/\s+/u', $cells[0] ?? '', -1, PREG_SPLIT_NO_EMPTY);
        $upper = array_filter($words, self::capitales(...));
        if ($upper && count($upper) < count($words)) {
          // « DUPONT Marie Claire » ou « Marie Claire DUPONT ».
          $prenom = implode(' ', array_diff_key($words, $upper));
          $nom = implode(' ', $upper);
        }
        else {
          if ($swap && count($words) > 1) {
            array_unshift($words, array_pop($words));
          }
          $prenom = (string) array_shift($words);
          $nom = implode(' ', $words);
        }
      }
      $people[] = ['prenom' => self::nomPropre($prenom), 'nom' => self::nomPropre($nom), 'mail' => $mail];
    }
    return $people;
  }

  /**
   * Prénom, sinon prénom + 1, 2, 3… lettres du nom, sinon un numéro.
   *
   * @param string[] $taken
   *   Identifiants déjà pris, en minuscules.
   */
  public static function identifiant(string $prenom, string $nom, array $taken): string {
    $base = trim(self::ascii($prenom), '-');
    $letters = str_replace('-', '', self::ascii($nom));
    if ($base === '') {
      [$base, $letters] = [$letters, ''];
    }
    if ($base === '') {
      return '';
    }
    $base = substr($base, 0, 30);
    for ($n = 0; $n <= strlen($letters); $n++) {
      if (!in_array($base . substr($letters, 0, $n), $taken, TRUE)) {
        return $base . substr($letters, 0, $n);
      }
    }
    for ($n = 2; in_array($base . $n, $taken, TRUE); $n++);
    return $base . $n;
  }

  /**
   * @return string[]
   */
  public function identifiants(): array {
    return array_values($this->existants('name'));
  }

  /**
   * Emails des comptes existants : uid => email.
   */
  public function emails(): array {
    return $this->existants('mail');
  }

  public function creer(string $prenom, string $nom, string $mail, string $identifiant): UserInterface {
    $account = $this->entityTypeManager->getStorage('user')->create([
      'name' => $identifiant,
      'mail' => $mail,
      'field_prenom' => $prenom,
      'field_nom' => $nom,
      // Inconnu de tous : chacun choisit le sien avec le lien reçu.
      'pass' => $this->passwordGenerator->generate(32),
      'status' => 1,
      'roles' => ['musicien'],
    ]);
    $account->save();
    return $account;
  }

  /**
   * Comptes actifs qui ne se sont jamais connectés.
   *
   * @return int[]
   */
  public function jamaisConnectes(): array {
    return array_map(intval(...), array_values($this->entityTypeManager->getStorage('user')->getQuery()->accessCheck(FALSE)
      ->condition('uid', 1, '>')->condition('status', 1)->condition('login', 0)->exists('mail')->sort('name')->execute()));
  }

  public function nom(int $uid): string {
    return (string) $this->entityTypeManager->getStorage('user')->load($uid)?->getAccountName();
  }

  private function existants(string $field): array {
    $storage = $this->entityTypeManager->getStorage('user');
    $values = [];
    foreach ($storage->loadMultiple($storage->getQuery()->accessCheck(FALSE)->condition('uid', 0, '>')->execute()) as $user) {
      $values[(int) $user->id()] = mb_strtolower((string) $user->get($field)->value);
    }
    return $values;
  }

  private static function capitales(string $text): bool {
    return mb_strlen($text) > 1 && preg_match('/\p{Lu}/u', $text) && mb_strtoupper($text) === $text;
  }

  /**
   * « DUPONT » et « dupont » deviennent « Dupont » ; « McCoy » reste tel quel.
   */
  private static function nomPropre(string $text): string {
    return self::capitales($text) || mb_strtolower($text) === $text
      ? mb_convert_case(mb_strtolower($text), MB_CASE_TITLE_SIMPLE)
      : $text;
  }

  private static function ascii(string $text): string {
    $text = strtr(mb_strtolower($text), ['œ' => 'oe', 'æ' => 'ae', 'ß' => 'ss', 'ø' => 'o', 'ł' => 'l']);
    $text = preg_replace('/\p{Mn}+/u', '', \Normalizer::normalize($text, \Normalizer::FORM_D) ?: $text);
    return trim(preg_replace(['/[\'’]+/u', '/[^a-z0-9]+/'], ['', '-'], $text), '-');
  }

}
