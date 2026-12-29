<?php

// phpcs:ignoreFile

/**
 * @file
 * Réglages de la partothèque, versionnés : AUCUN secret ici.
 *
 * Base de données, hash_salt et trusted_host_patterns :
 * - en local : settings.ddev.php (généré par DDEV) ;
 * - en production : settings.local.php (jamais versionné).
 * Toutes les options sont décrites dans default.settings.php.
 */

$databases = [];
$settings['update_free_access'] = FALSE;
$settings['container_yamls'][] = $app_root . '/' . $site_path . '/services.yml';
$settings['file_scan_ignore_directories'] = ['node_modules', 'bower_components'];
$settings['entity_update_batch_size'] = 50;
$settings['entity_update_backup'] = TRUE;
// Champs obligatoires vérifiés par Drupal (message après l'envoi), pas par le
// navigateur : futur comportement par défaut de Drupal 12.
$settings['enable_html5_validation'] = FALSE;

// Hors de la racine web : la configuration et les PDF ne sont pas
// accessibles par une URL directe.
$settings['config_sync_directory'] = dirname($app_root) . '/config/sync';
$settings['file_private_path'] = dirname($app_root) . '/private';
// Fichiers temporaires (zips de partitions) dans le dossier privé, pas dans
// le /tmp de l'hébergement mutualisé.
$settings['file_temp_path'] = dirname($app_root) . '/private/tmp';

// Textes que les modules ne traduisent pas.
$settings['locale_custom_strings_fr'][''] = [
  '@count media item(s) have been created.' => '@count partition(s) ajoutée(s).',
  'You have used a one-time login link.' => 'Vous êtes connecté.',
  'You have used a one-time login link. You can set your new password now.' => 'Vous êtes connecté. Choisissez maintenant votre mot de passe.',
];

if (getenv('IS_DDEV_PROJECT') == 'true' && file_exists(__DIR__ . '/settings.ddev.php')) {
  include __DIR__ . '/settings.ddev.php';
}
if (file_exists(__DIR__ . '/settings.local.php')) {
  include __DIR__ . '/settings.local.php';
}
