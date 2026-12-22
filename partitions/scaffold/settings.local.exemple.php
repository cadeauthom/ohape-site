<?php

/**
 * Réglages de production : modèle, sans secret.
 *
 * Copier sous un autre nom hors du dépôt, compléter les valeurs « A_REMPLIR »,
 * puis envoyer sur l'hébergement dans partitions/web/sites/default/ sous le
 * nom settings.local.php. Ne jamais versionner la version complétée.
 */

// Espace client OVH > Bases de données.
$databases['default']['default'] = [
  'driver' => 'mysql',
  'database' => 'A_REMPLIR',
  'username' => 'A_REMPLIR',
  'password' => 'A_REMPLIR',
  'host' => 'A_REMPLIR.mysql.db',
  'port' => '3306',
  'prefix' => '',
  'collation' => 'utf8mb4_general_ci',
  'init_commands' => [
    'isolation_level' => 'SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED',
  ],
];

// Longue chaîne aléatoire, propre à la production : openssl rand -base64 55
$settings['hash_salt'] = 'A_REMPLIR';

$settings['trusted_host_patterns'] = ['^partitions\\.ohape\\.fr$'];

// Aucun détail technique affiché aux visiteurs en cas d'erreur.
$config['system.logging']['error_level'] = 'hide';
