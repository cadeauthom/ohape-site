<?php

declare(strict_types=1);

namespace Drupal\partotheque;

use Drupal\Core\Batch\BatchBuilder;
use Drupal\user\NotificationHandler;

/**
 * Account creation and email sending in steps, without exceeding the PHP time limit.
 */
final class AccountsBatch {

  public static function batchCreate(array $people, bool $notify): array {
    $batch = (new BatchBuilder())->setTitle('Création des comptes')->setFinishCallback([self::class, 'finished']);
    foreach ($people as $person) {
      $batch->addOperation([self::class, 'create'], [$person, $notify]);
    }
    return $batch->toArray();
  }

  public static function batchSend(array $uids): array {
    $batch = (new BatchBuilder())->setTitle('Envoi des emails')->setFinishCallback([self::class, 'finished']);
    foreach ($uids as $uid) {
      $batch->addOperation([self::class, 'mail'], [$uid]);
    }
    return $batch->toArray();
  }

  public static function create(array $person, bool $notify, &$context): void {
    $accounts = \Drupal::service(Accounts::class);
    // Page reloaded or account created in the meantime.
    if (in_array($person['mail'], $accounts->emails(), TRUE) || in_array($person['username'], $accounts->usernames(), TRUE)) {
      $context['results']['ignored'][] = $person['mail'];
      return;
    }
    $account = $accounts->create($person['first_name'], $person['last_name'], $person['mail'], $person['username']);
    $context['results']['created'][] = $account->id();
    if ($notify) {
      self::mail((int) $account->id(), $context);
    }
  }

  public static function mail(int $uid, &$context): void {
    $account = \Drupal::entityTypeManager()->getStorage('user')->load($uid);
    if ($account) {
      $notifications = \Drupal::service(NotificationHandler::class);
      // Never logged in: « Votre accès »; otherwise « Votre mot de passe ».
      $sent = $account->getLastLoginTime() ? $notifications->sendPasswordReset($account) : $notifications->sendRegisterAdminCreated($account);
      $context['results'][$sent ? 'sent' : 'failed'][] = $account->getEmail();
    }
  }

  public static function finished(bool $success, array $results): void {
    $messenger = \Drupal::messenger();
    $n = static fn(string $key): int => count($results[$key] ?? []);
    if ($n('created')) {
      $messenger->addStatus($n('created') > 1 ? $n('created') . ' comptes créés.' : '1 compte créé.');
    }
    if ($n('sent')) {
      $messenger->addStatus(($n('sent') > 1 ? $n('sent') . ' emails envoyés.' : '1 email envoyé.') . ' Le lien est valable 7 jours.');
    }
    if ($n('ignored')) {
      $messenger->addWarning('Compte déjà existant, non recréé : ' . implode(', ', $results['ignored']));
    }
    if ($n('failed')) {
      $messenger->addError('Email non envoyé : ' . implode(', ', $results['failed']));
    }
    if (!$success) {
      $messenger->addError('L’opération s’est arrêtée en route. Vérifiez la liste avant de recommencer.');
    }
  }

}
