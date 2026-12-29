<?php

declare(strict_types=1);

namespace Drupal\partotheque\Hook;

use Drupal\Core\Extension\Requirement\RequirementSeverity;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Installed version (VERSION file written by scripts/deploy-ftp.sh).
 */
final class VersionHooks {

  use StringTranslationTrait;

  /**
   * Shows the deployed tag in Reports > Status report.
   */
  #[Hook('runtime_requirements')]
  public function runtimeRequirements(): array {
    $file = dirname(DRUPAL_ROOT) . '/VERSION';
    $values = [];
    if (is_readable($file)) {
      foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $values[trim($key)] = trim($value);
      }
    }
    if (empty($values['tag'])) {
      $value = $this->t('Copie de développement (pas de fichier VERSION)');
    }
    else {
      $value = $this->t('@tag (commit @commit, envoyée le @date)', [
        '@tag' => $values['tag'],
        '@commit' => substr($values['commit'] ?? '', 0, 10),
        '@date' => $values['date'] ?? '?',
      ]);
    }
    return [
      'partotheque_version' => [
        'title' => $this->t('Version de la partothèque'),
        'value' => $value,
        'severity' => RequirementSeverity::Info,
      ],
    ];
  }

}
