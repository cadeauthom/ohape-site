<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Site\Settings;

/**
 * Identité de l'orchestre, réglée dans settings.local.php (jamais versionné).
 *
 * @code
 * $settings['partotheque'] = [
 *   'orchestre' => 'Harmonie municipale',
 *   'contact' => 'contact@exemple.fr',
 *   'couleur' => '#2a6f97',
 *   'logo' => 'sites/default/files/logo.png',
 *   'favicon' => 'sites/default/files/favicon.ico',
 *   'hebergeur' => 'OVHcloud',
 *   'pupitres' => 'harmonie',
 *   'partage_place' => 1,
 * ];
 * @endcode
 *
 * Tout est facultatif : sans réglage, le site reste neutre (pas de nom
 * d'orchestre ni de logo, couleur grise, contact = adresse du site).
 */
final class Identite {

  /**
   * Couleur sans réglage : neutre.
   */
  public const COULEUR = '#7a8794';

  private static function reglage(string $nom): string {
    try {
      $valeur = Settings::get('partotheque', [])[$nom] ?? '';
    }
    catch (\Throwable) {
      // Hors de Drupal (tests en ligne de commande).
      return '';
    }
    return is_string($valeur) ? trim($valeur) : '';
  }

  /**
   * Réglage numérique (0 s'il manque ou n'est pas un nombre).
   */
  public static function nombre(string $nom): float {
    try {
      $valeur = Settings::get('partotheque', [])[$nom] ?? 0;
    }
    catch (\Throwable) {
      return 0;
    }
    return is_numeric($valeur) ? (float) $valeur : 0;
  }

  /**
   * Nom court de l'orchestre (bandeau, note sur les données).
   */
  public static function orchestre(): string {
    return self::reglage('orchestre');
  }

  /**
   * Adresse à écrire aux musiciens ; par défaut, celle du site.
   */
  public static function contact(): string {
    $contact = self::reglage('contact');
    if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
      return $contact;
    }
    return (string) \Drupal::config('system.site')->get('mail');
  }

  /**
   * Couleur principale, en hexadécimal (#rgb ou #rrggbb).
   */
  public static function couleur(): string {
    $couleur = self::reglage('couleur');
    return preg_match('/^#(?:[0-9a-f]{3}){1,2}$/i', $couleur) ? strtolower($couleur) : self::COULEUR;
  }

  /**
   * Texte lisible sur la couleur : sombre sur une couleur claire, blanc sinon.
   */
  public static function texteSurCouleur(): string {
    $hex = ltrim(self::couleur(), '#');
    if (strlen($hex) === 3) {
      $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    $lin = static function (string $c): float {
      $v = hexdec($c) / 255;
      return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    };
    $l = 0.2126 * $lin(substr($hex, 0, 2)) + 0.7152 * $lin(substr($hex, 2, 2)) + 0.0722 * $lin(substr($hex, 4, 2));
    // Contraste avec le presque noir #1a1206 (luminance 0,0072) plus fort
    // qu'avec le blanc ?
    return ($l + 0.05) / 0.0572 > 1.05 / ($l + 0.05) ? '#1a1206' : '#ffffff';
  }

  /**
   * Logo : chemin depuis la racine web, s'il existe ; sinon NULL.
   */
  public static function logo(): ?string {
    $logo = ltrim(self::reglage('logo'), '/');
    if ($logo === '' || str_contains($logo, '..') || !preg_match('/\.(?:png|jpe?g|gif|svg|webp)$/i', $logo)) {
      return NULL;
    }
    return is_file(DRUPAL_ROOT . '/' . $logo) ? $logo : NULL;
  }

  /**
   * Icône de l'onglet du navigateur (chemin depuis web/), ou NULL.
   */
  public static function favicon(): ?string {
    $icone = ltrim(self::reglage('favicon'), '/');
    if ($icone === '' || str_contains($icone, '..') || !preg_match('/\.(?:ico|png|svg|gif)$/i', $icone)) {
      return NULL;
    }
    return is_file(DRUPAL_ROOT . '/' . $icone) ? $icone : NULL;
  }

  /**
   * Hébergeur cité dans la note sur les données (facultatif).
   */
  public static function hebergeur(): string {
    return self::reglage('hebergeur');
  }

  /**
   * Fichier des pupitres choisi, ou NULL (harmonie).
   *
   * Nom d'une liste fournie (pupitres/NOM.yml du module), ou chemin d'un
   * fichier propre : absolu, ou relatif au dossier du projet (composer.json).
   */
  public static function pupitres(): ?string {
    $chemin = self::reglage('pupitres');
    if ($chemin === '') {
      return NULL;
    }
    // Liste fournie : « harmonie », « orchestre-symphonique », « brass-band ».
    if (preg_match('/^[a-z0-9-]+$/', $chemin)) {
      return dirname(__DIR__) . '/pupitres/' . $chemin . '.yml';
    }
    if (!str_starts_with($chemin, '/')) {
      $chemin = dirname(__DIR__, 5) . '/' . $chemin;
    }
    return $chemin;
  }


}
