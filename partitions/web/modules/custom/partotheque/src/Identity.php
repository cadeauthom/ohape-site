<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Site\Settings;

/**
 * Orchestra identity, set in settings.local.php (never versioned).
 *
 * @code
 * $settings['partotheque'] = [
 *   'orchestra' => 'Harmonie municipale',
 *   'contact' => 'contact@exemple.fr',
 *   'color' => '#2a6f97',
 *   'logo' => 'sites/default/files/logo.png',
 *   'favicon' => 'sites/default/files/favicon.ico',
 *   'host' => 'OVHcloud',
 *   'sections' => 'wind-band',
 *   'share_space_gb' => 1,
 *   'admin_link_only' => TRUE,
 * ];
 * @endcode
 *
 * Everything is optional: without settings, the site stays neutral (no
 * orchestra name nor logo, blue color, contact = site address).
 */
final class Identity {

  /**
   * Color without a setting: neutral.
   */
  public const COLOR = '#2a6f97';

  private static function setting(string $name): string {
    try {
      $value = Settings::get('partotheque', [])[$name] ?? '';
    }
    catch (\Throwable) {
      // Outside Drupal (command-line tests).
      return '';
    }
    return is_string($value) ? trim($value) : '';
  }

  /**
   * Numeric setting (0 if missing or not a number).
   */
  public static function number(string $name): float {
    try {
      $value = Settings::get('partotheque', [])[$name] ?? 0;
    }
    catch (\Throwable) {
      return 0;
    }
    return is_numeric($value) ? (float) $value : 0;
  }

  /**
   * Yes/no setting (FALSE if missing).
   */
  public static function flag(string $name): bool {
    try {
      return !empty(Settings::get('partotheque', [])[$name]);
    }
    catch (\Throwable) {
      return FALSE;
    }
  }

  /**
   * Short orchestra name (header, data note).
   */
  public static function orchestra(): string {
    return self::setting('orchestra');
  }

  /**
   * Address musicians write to; by default, the site's.
   */
  public static function contact(): string {
    $contact = self::setting('contact');
    if (filter_var($contact, FILTER_VALIDATE_EMAIL)) {
      return $contact;
    }
    return (string) \Drupal::config('system.site')->get('mail');
  }

  /**
   * Main color, in hexadecimal (#rgb or #rrggbb).
   */
  public static function color(): string {
    $color = self::setting('color');
    return preg_match('/^#(?:[0-9a-f]{3}){1,2}$/i', $color) ? strtolower($color) : self::COLOR;
  }

  /**
   * Text readable on the color: dark on a light color, white otherwise.
   */
  public static function textOnColor(): string {
    $hex = ltrim(self::color(), '#');
    if (strlen($hex) === 3) {
      $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    $lin = static function (string $c): float {
      $v = hexdec($c) / 255;
      return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    };
    $l = 0.2126 * $lin(substr($hex, 0, 2)) + 0.7152 * $lin(substr($hex, 2, 2)) + 0.0722 * $lin(substr($hex, 4, 2));
    // Stronger contrast with the near black #1a1206 (luminance 0.0072) than
    // with white?
    return ($l + 0.05) / 0.0572 > 1.05 / ($l + 0.05) ? '#1a1206' : '#ffffff';
  }

  /**
   * Logo: path from the web root, if it exists; otherwise NULL.
   */
  public static function logo(): ?string {
    $logo = ltrim(self::setting('logo'), '/');
    if ($logo === '' || str_contains($logo, '..') || !preg_match('/\.(?:png|jpe?g|gif|svg|webp)$/i', $logo)) {
      return NULL;
    }
    return is_file(DRUPAL_ROOT . '/' . $logo) ? $logo : NULL;
  }

  /**
   * Browser tab icon (path from web/), or NULL.
   */
  public static function favicon(): ?string {
    $icon = ltrim(self::setting('favicon'), '/');
    if ($icon === '' || str_contains($icon, '..') || !preg_match('/\.(?:ico|png|svg|gif)$/i', $icon)) {
      return NULL;
    }
    return is_file(DRUPAL_ROOT . '/' . $icon) ? $icon : NULL;
  }

  /**
   * Host named in the data note (optional).
   */
  public static function host(): string {
    return self::setting('host');
  }

  /**
   * Chosen sections file, or NULL (wind band).
   *
   * Name of a bundled list (sections/NAME.yml in the module), or path of a
   * custom file: absolute, or relative to the project folder (composer.json).
   */
  public static function sections(): ?string {
    $path = self::setting('sections');
    if ($path === '') {
      return NULL;
    }
    // Bundled list: "wind-band", "symphony-orchestra", "brass-band".
    if (preg_match('/^[a-z0-9-]+$/', $path)) {
      return dirname(__DIR__) . '/sections/' . $path . '.yml';
    }
    if (!str_starts_with($path, '/')) {
      $path = dirname(__DIR__, 5) . '/' . $path;
    }
    return $path;
  }

}
