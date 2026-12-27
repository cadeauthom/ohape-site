<?php

declare(strict_types=1);

namespace Drupal\ohape_partitions\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\BubbleableMetadata;
use Drupal\ohape_partitions\Identite;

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
      '#value' => ':root{--orange:' . Identite::couleur() . ';--on-orange:' . Identite::texteSurCouleur() . '}',
    ], 'partotheque_couleur'];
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
