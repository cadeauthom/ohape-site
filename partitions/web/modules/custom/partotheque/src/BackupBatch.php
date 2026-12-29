<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Batch\BatchBuilder;

/**
 * Data import in steps, without exceeding the PHP time limit.
 *
 * Pieces find their concerts, and sheets their piece, on the site by name
 * and date or by title: imported in a previous step, or already there.
 */
final class BackupBatch {

  private const CHUNK = 25;

  /**
   * @param string[] $parts
   *   Parts to import (Backup::PARTS).
   */
  public static function batch(array $data, array $parts): array {
    $batch = (new BatchBuilder())
      ->setTitle('Import des données')
      ->setProgressMessage('Étape @current sur @total.')
      ->setFinishCallback([self::class, 'finished']);
    $batch->addOperation([self::class, 'prepare'], [Backup::references($data)]);
    $steps = ['sections' => 1000, 'concerts' => 50, 'pieces' => self::CHUNK, 'users' => 10, 'sheets' => self::CHUNK];
    foreach ($steps as $part => $size) {
      if (in_array($part, $parts, TRUE) && isset($data[$part])) {
        // Password hashing is slow: smaller steps for the accounts.
        foreach (array_chunk($data[$part], $size) as $chunk) {
          $batch->addOperation([self::class, $part], [$chunk]);
        }
      }
    }
    return $batch->toArray();
  }

  /**
   * What is needed to find the concerts and pieces on the site.
   */
  public static function prepare(array $references, &$context): void {
    [$context['results']['concert_info'], $context['results']['piece_titles']] = $references;
  }

  public static function sections(array $sections, &$context): void {
    $context['results']['sections'] = ($context['results']['sections'] ?? 0) + \Drupal::service(Backup::class)->importSections($sections);
  }

  public static function concerts(array $concerts, &$context): void {
    $backup = \Drupal::service(Backup::class);
    foreach ($concerts as $concert) {
      self::count($context, 'concerts', $backup->importConcert($concert)[1]);
    }
  }

  public static function pieces(array $pieces, &$context): void {
    $backup = \Drupal::service(Backup::class);
    $index = $backup->pieceIndex();
    foreach ($pieces as $piece) {
      self::count($context, 'pieces', $backup->importPiece($piece, $context['results']['concert_info'] ?? [], $index)[1]);
    }
  }

  public static function users(array $users, &$context): void {
    $backup = \Drupal::service(Backup::class);
    foreach ($users as $user) {
      self::count($context, 'users', $backup->importUser($user));
    }
  }

  public static function sheets(array $sheets, &$context): void {
    $backup = \Drupal::service(Backup::class);
    $index = $backup->pieceIndex();
    foreach ($sheets as $sheet) {
      $result = $backup->importSheet($sheet, $context['results']['piece_titles'] ?? [], $index);
      if ($result === 'missing') {
        $context['results']['missing'][] = $sheet['path'];
        continue;
      }
      if ($result === 'unfiled') {
        $context['results']['unfiled'] = ($context['results']['unfiled'] ?? 0) + 1;
      }
      self::count($context, 'sheets', $result !== 'existing');
    }
    \Drupal::entityTypeManager()->getStorage('media')->resetCache();
  }

  private static function count(array &$context, string $type, bool $created): void {
    $key = $created ? 'created' : 'existing';
    $context['results'][$key][$type] = ($context['results'][$key][$type] ?? 0) + 1;
  }

  public static function finished(bool $success, array $results): void {
    $messenger = \Drupal::messenger();
    $words = [
      'concerts' => ['concert', 'concerts'],
      'pieces' => ['œuvre', 'œuvres'],
      'users' => ['compte', 'comptes'],
      'sheets' => ['partition', 'partitions'],
    ];
    $list = static function (array $counts) use ($words): string {
      $parts = [];
      foreach ($words as $type => [$one, $many]) {
        $n = $counts[$type] ?? 0;
        if ($n) {
          $parts[] = $n . ' ' . ($n > 1 ? $many : $one);
        }
      }
      return implode(', ', $parts);
    };
    $created = $list($results['created'] ?? []);
    $messenger->addStatus(match (TRUE) {
      $created !== '' => 'Import terminé. Créés : ' . $created . '.',
      !empty($results['sections']) => 'Import terminé.',
      default => 'Import terminé : rien à créer, tout était déjà là.',
    });
    if ($existing = $list($results['existing'] ?? [])) {
      $messenger->addStatus('Déjà présents, laissés tels quels : ' . $existing . '.');
    }
    if ($n = $results['sections'] ?? 0) {
      $messenger->addStatus('Noms d’instruments personnalisés ajoutés à ' . ($n > 1 ? "$n pupitres" : '1 pupitre') . '.');
    }
    if ($n = $results['unfiled'] ?? 0) {
      $messenger->addWarning(($n > 1 ? "$n partitions importées sans œuvre" : '1 partition importée sans œuvre') . ' (aucune œuvre du même titre sur le site) : non publiées, à classer dans « Import ».');
    }
    if (!empty($results['created']['users'])) {
      $messenger->addWarning('Les comptes créés n’ont pas de mot de passe : envoyez les liens de connexion depuis la page Musiciens.');
    }
    if ($missing = $results['missing'] ?? []) {
      $n = count($missing);
      $messenger->addWarning(($n > 1 ? "$n partitions non créées" : '1 partition non créée') . ', PDF absent du dossier private/sheets/ : '
        . implode(', ', array_slice($missing, 0, 20)) . ($n > 20 ? ' et ' . ($n - 20) . ' autres' : '')
        . '. Déposez les PDF par FTP puis importez à nouveau le même fichier.');
    }
    if (!$success) {
      $messenger->addError('L’import s’est arrêté en route. Importez à nouveau le même fichier : ce qui est déjà créé ne sera pas recréé.');
    }
  }

}
