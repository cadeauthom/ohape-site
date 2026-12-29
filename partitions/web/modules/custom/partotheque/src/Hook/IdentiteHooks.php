<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\BubbleableMetadata;
use Drupal\partotheque\Identite;

/**
 * Identité de l'orchestre (settings.local.php) appliquée au site.
 */
final class IdentiteHooks {

  /**
   * Couleur principale : la feuille de style en déduit les autres teintes.
   */
  #[Hook('page_attachments')]
  public function pageAttachments(array &$attachments): void {
    $attachments['#attached']['html_head'][] = [[
      '#tag' => 'style',
      // html:root, plus prioritaire que le :root de la feuille de style
      // (chargée après) qui donne la couleur par défaut.
      '#value' => 'html:root{--couleur:' . Identite::couleur() . ';--sur-couleur:' . Identite::texteSurCouleur() . '}',
    ], 'partotheque_couleur'];
  }

  /**
   * Icône de l'onglet : celle de l'orchestre à la place de celle de Drupal.
   */
  #[Hook('page_attachments_alter')]
  public function pageAttachmentsAlter(array &$attachments): void {
    $icone = Identite::favicon();
    if ($icone === NULL) {
      return;
    }
    foreach ($attachments['#attached']['html_head_link'] ?? [] as $i => [$lien]) {
      if (in_array($lien['rel'] ?? '', ['icon', 'shortcut icon'], TRUE)) {
        unset($attachments['#attached']['html_head_link'][$i]);
      }
    }
    $types = ['ico' => 'image/vnd.microsoft.icon', 'png' => 'image/png', 'svg' => 'image/svg+xml', 'gif' => 'image/gif'];
    $attachments['#attached']['html_head_link'][] = [[
      'rel' => 'icon',
      'href' => base_path() . $icone,
      'type' => $types[strtolower(pathinfo($icone, PATHINFO_EXTENSION))],
    ], TRUE];
  }

  /**
   * Nom et logo du bandeau.
   */
  #[Hook('preprocess_page')]
  public function preprocessPage(array &$variables): void {
    $variables['orchestre'] = Identite::orchestre();
    $logo = Identite::logo();
    $variables['logo_orchestre'] = $logo ? base_path() . $logo : NULL;
  }

  #[Hook('token_info')]
  public function tokenInfo(): array {
    return [
      'types' => ['partotheque' => ['name' => 'Partothèque', 'description' => 'Identité de l’orchestre (settings.local.php).']],
      'tokens' => ['partotheque' => [
        'contact' => ['name' => 'Contact', 'description' => 'Adresse à écrire aux musiciens.'],
        'orchestre' => ['name' => 'Orchestre', 'description' => 'Nom court de l’orchestre.'],
      ]],
    ];
  }

  #[Hook('tokens')]
  public function tokens(string $type, array $tokens, array $data, array $options, BubbleableMetadata $metadata): array {
    if ($type !== 'partotheque') {
      return [];
    }
    $values = ['contact' => Identite::contact(), 'orchestre' => Identite::orchestre()];
    $replacements = [];
    foreach ($tokens as $name => $original) {
      if (isset($values[$name])) {
        $replacements[$original] = $values[$name];
      }
    }
    $metadata->addCacheTags(['config:system.site']);
    return $replacements;
  }

}
