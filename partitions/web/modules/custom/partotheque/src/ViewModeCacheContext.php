<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Cache\CacheableMetadata;
use Drupal\Core\Cache\Context\CacheContextInterface;
use Drupal\Core\Session\AccountInterface;

/**
 * Cache context "partotheque_view_mode": edit, musician or not applicable.
 */
final class ViewModeCacheContext implements CacheContextInterface {

  public function __construct(
    private readonly AccountInterface $currentUser,
    private readonly ViewMode $viewMode,
  ) {}

  public static function getLabel(): string {
    return 'Vue musicien ou édition';
  }

  public function getContext(): string {
    if (!ViewMode::isManager($this->currentUser)) {
      return 'none';
    }
    return $this->viewMode->musicianView() ? 'musician' : 'edit';
  }

  public function getCacheableMetadata(): CacheableMetadata {
    return (new CacheableMetadata())->addCacheContexts(['user.permissions']);
  }

}
