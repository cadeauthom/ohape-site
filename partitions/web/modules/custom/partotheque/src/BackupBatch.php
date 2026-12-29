<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Batch\BatchBuilder;

/**
 * Data import in steps, without exceeding the PHP time limit.
 *
 * The new ids of the concerts and pieces are kept in the results, for the
 * following steps (pieces → concerts, sheets → piece).
 */
final class BackupBatch {

  private const CHUNK = 25;

  public static function batch(array $data): array {
    $batch = (new BatchBuilder())
      ->setTitle('Import des données')
      ->setProgressMessage('Étape @current sur @total.')
      ->setFinishCallback([self::class, 'finished']);
    $batch->addOperation([self::class, 'sections'], [$data['sections']]);
    foreach (array_chunk($data['concerts'], 50) as $chunk) {
      $batch->addOperation([self::class, 'concerts'], [$chunk]);
    }
    foreach (array_chunk($data['pieces'], self::CHUNK) as $chunk) {
      $batch->addOperation([self::class, 'pieces'], [$chunk]);
    }
    // Password hashing is slow: smaller steps.
    foreach (array_chunk($data['users'], 10) as $chunk) {
      $batch->addOperation([self::class, 'users'], [$chunk]);
    }
    foreach (array_chunk($data['sheets'], self::CHUNK) as $chunk) {
      $batch->addOperation([self::class, 'sheets'], [$chunk]);
    }
    return $batch->toArray();
  }

  public static function sections(array $sections, &$context): void {
    $context['results']['sections'] = \Drupal::service(Backup::class)->importSections($sections);
  }

  public static function concerts(array $concerts, &$context): void {
    $backup = \Drupal::service(Backup::class);
    foreach ($concerts as $concert) {
      [$id, $created] = $backup->importConcert($concert);
      $context['results']['concert_ids'][$concert['id']] = $id;
      self::count($context, 'concerts', $created);
    }
  }

  public static function pieces(array $pieces, &$context): void {
    $backup = \Drupal::service(Backup::class);
    $index = $backup->pieceIndex();
    foreach ($pieces as $piece) {
      [$id, $created] = $backup->importPiece($piece, $context['results']['concert_ids'] ?? [], $index);
      $context['results']['piece_ids'][$piece['id']] = $id;
      self::count($context, 'pieces', $created);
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
    foreach ($sheets as $sheet) {
      $result = $backup->importSheet($sheet, $context['results']['piece_ids'] ?? []);
      if ($result === 'missing') {
        $context['results']['missing'][] = $sheet['path'];
      }
      else {
        self::count($context, 'sheets', $result === 'created');
      }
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
