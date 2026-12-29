<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Render\BubbleableMetadata;
use Drupal\partotheque\Identity;

/**
 * Orchestra identity (settings.local.php) applied to the site.
 */
final class IdentityHooks {

  /**
   * Main color: the stylesheet derives the other shades from it.
   */
  #[Hook('page_attachments')]
  public function pageAttachments(array &$attachments): void {
    $attachments['#attached']['html_head'][] = [[
      '#tag' => 'style',
      // html:root, more specific than the stylesheet's :root (loaded after)
      // which gives the default color.
      '#value' => 'html:root{--color:' . Identity::color() . ';--on-color:' . Identity::textOnColor() . '}',
    ], 'partotheque_color'];
  }

  /**
   * Tab icon: the orchestra's instead of Drupal's.
   */
  #[Hook('page_attachments_alter')]
  public function pageAttachmentsAlter(array &$attachments): void {
    $icon = Identity::favicon();
    if ($icon === NULL) {
      return;
    }
    foreach ($attachments['#attached']['html_head_link'] ?? [] as $i => [$link]) {
      if (in_array($link['rel'] ?? '', ['icon', 'shortcut icon'], TRUE)) {
        unset($attachments['#attached']['html_head_link'][$i]);
      }
    }
    $types = ['ico' => 'image/vnd.microsoft.icon', 'png' => 'image/png', 'svg' => 'image/svg+xml', 'gif' => 'image/gif'];
    $attachments['#attached']['html_head_link'][] = [[
      'rel' => 'icon',
      'href' => base_path() . $icon,
      'type' => $types[strtolower(pathinfo($icon, PATHINFO_EXTENSION))],
    ], TRUE];
  }

  /**
   * Header name and logo.
   */
  #[Hook('preprocess_page')]
  public function preprocessPage(array &$variables): void {
    $variables['orchestra'] = Identity::orchestra();
    $logo = Identity::logo();
    $variables['orchestra_logo'] = $logo ? base_path() . $logo : NULL;
  }

  #[Hook('token_info')]
  public function tokenInfo(): array {
    return [
      'types' => ['partotheque' => ['name' => 'Partothèque', 'description' => 'Identité de l’orchestre (settings.local.php).']],
      'tokens' => ['partotheque' => [
        'contact' => ['name' => 'Contact', 'description' => 'Adresse à écrire aux musiciens.'],
        'orchestra' => ['name' => 'Orchestre', 'description' => 'Nom court de l’orchestre.'],
      ]],
    ];
  }

  #[Hook('tokens')]
  public function tokens(string $type, array $tokens, array $data, array $options, BubbleableMetadata $metadata): array {
    if ($type !== 'partotheque') {
      return [];
    }
    $values = ['contact' => Identity::contact(), 'orchestra' => Identity::orchestra()];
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
