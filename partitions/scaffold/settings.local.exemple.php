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
  'init_commands' => [
    'isolation_level' => 'SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED',
  ],
];

// Longue chaîne aléatoire, propre à la production : openssl rand -base64 55
$settings['hash_salt'] = 'A_REMPLIR';

$settings['trusted_host_patterns'] = ['^partitions\\.A_REMPLIR\\.fr$'];

// Aucun détail technique affiché aux visiteurs en cas d'erreur.
$config['system.logging']['error_level'] = 'hide';

// Identité de l'orchestre : rien de tout cela n'est dans le code partagé.
// Tout est facultatif ; sans réglage, le site reste neutre.
$settings['partotheque'] = [
  // Nom court, affiché dans le bandeau et la note sur les données.
  'orchestre' => 'A_REMPLIR',
  // Adresse à écrire aux musiciens (page de connexion, emails).
  'contact' => 'A_REMPLIR@exemple.fr',
  // Couleur principale (#rrggbb) ; le texte posé dessus s'adapte.
  'couleur' => '#7a8794',
  // Logo, depuis le dossier web/ : à déposer une fois dans
  // web/sites/default/files/ (dossier jamais écrasé par la synchronisation).
  'logo' => 'sites/default/files/logo.png',
  // Icône de l'onglet du navigateur (ICO, PNG, SVG), déposée au même endroit.
  'favicon' => 'sites/default/files/favicon.ico',
  // Hébergeur, cité dans la note sur les données.
  'hebergeur' => 'OVHcloud',
  // Pupitres : 'harmonie' (par défaut), 'orchestre-symphonique', 'brass-band',
  // ou le chemin d'un fichier propre depuis le dossier du projet, hors de web/
  // (par exemple 'pupitres.yml'). À choisir avant d'ajouter des partitions.
  'pupitres' => 'harmonie',
  // Place totale des zips des liens de partage, en Go (1 par défaut).
  'partage_place' => 1,
];
// Nom du site (titre des pages et des emails) et adresse d'envoi des emails.
$config['system.site']['name'] = 'Partothèque A_REMPLIR';
$config['system.site']['mail'] = 'A_REMPLIR@exemple.fr';
// Alertes de sécurité de Drupal.
$config['update.settings']['notification']['emails'] = ['A_REMPLIR@exemple.fr'];
