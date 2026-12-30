<?php

/**
 * Production settings: template, without secrets.
 *
 * scripts/deploy-ftp.sh init copies it to prod/partitions/settings.local.php
 * (ignored by git), next to the logo and favicon it names; replace the
 * placeholders there. The script uploads it to the host as
 * web/sites/default/settings.local.php (install, settings).
 * Never version the filled-in copy.
 */

// Hosting control panel > Databases.
$databases['default']['default'] = [
  'driver' => 'mysql',
  'database' => 'TO_FILL',
  'username' => 'TO_FILL',
  'password' => 'TO_FILL',
  'host' => 'TO_FILL.mysql.db',
  'port' => '3306',
  'prefix' => '',
  'init_commands' => [
    'isolation_level' => 'SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED',
  ],
];

// Long random string, specific to production: openssl rand -base64 55
$settings['hash_salt'] = 'TO_FILL';

$settings['trusted_host_patterns'] = ['^partitions\\.TO_FILL\\.fr$'];

// No technical detail shown to visitors on errors.
$config['system.logging']['error_level'] = 'hide';

// Orchestra identity: none of it is in the shared code.
// Everything is optional; without settings, the site stays neutral.
$settings['partotheque'] = [
  // Short name, shown in the header and the privacy note.
  'orchestra' => 'TO_FILL',
  // Address musicians can write to (login page, emails).
  'contact' => 'TO_FILL@example.org',
  // Main color (#rrggbb); the text on it adapts.
  'color' => '#2a6f97',
  // Logo, relative to web/: put it once in web/sites/default/files/
  // (a folder the deployment never overwrites).
  'logo' => 'sites/default/files/logo.png',
  // Browser tab icon (ICO, PNG, SVG), in the same folder.
  'favicon' => 'sites/default/files/favicon.ico',
  // Hosting provider, named in the privacy note.
  'host' => 'OVHcloud',
  // Sections: 'wind-band' (default), 'symphony-orchestra', 'brass-band',
  // or the path of a custom file from the project folder, outside web/
  // (e.g. 'sections.yml'). Choose it before adding sheets.
  'sections' => 'wind-band',
  // Total space of the share link zips, in GB (1 by default).
  'share_space_gb' => 1,
  // Administrators log in only with a link sent by email (page /password):
  // their password is refused on the login form. If emails no longer work,
  // set it to FALSE (deploy-ftp.sh settings), log in, then set it back.
  'admin_link_only' => TRUE,
];
// Site name (page and email titles) and sender address of the emails.
$config['system.site']['name'] = 'Partothèque TO_FILL';
$config['system.site']['mail'] = 'TO_FILL@example.org';
// Drupal security alerts.
$config['update.settings']['notification']['emails'] = ['TO_FILL@example.org'];
