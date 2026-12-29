<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Cache\Context\CacheContextInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Contexte de cache « partotheque_vue » : édition, musicien ou sans objet.
 */
final class VueCacheContext implements CacheContextInterface {

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly Vue $vue,
  ) {}

  public static function getLabel(): string {
    return 'Vue musicien ou édition';
  }

  public function getContext(): string {
    if (!Vue::gestionnaire($this->currentUser)) {
      return 'aucune';
    }
    return $this->vue->musicien() ? 'musicien' : 'edition';
  }

  public function getCacheableMetadata(): CacheableMetadata {
    return (new CacheableMetadata())->addCacheContexts(['user.permissions']);
  }

}
