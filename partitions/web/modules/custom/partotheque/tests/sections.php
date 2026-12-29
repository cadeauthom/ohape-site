<?php
// Checks the section lists before a deployment, without Drupal:
// ddev exec php web/modules/custom/partotheque/tests/sections.php [file]
// Without a file: the bundled lists (sections/*.yml). With one: the orchestra's own list.
require __DIR__ . '/../../../../../vendor/autoload.php';
require_once __DIR__ . '/../src/Identity.php';
require_once __DIR__ . '/../src/SectionGuesser.php';
require_once __DIR__ . '/../src/SectionsFile.php';
use Drupal\partotheque\SectionGuesser as G;
use Drupal\partotheque\SectionsFile as F;

$total = 0;
foreach (isset($argv[1]) ? [$argv[1]] : F::bundled() as $path) {
  $name = basename($path);
  try {
    $list = F::read($path);
  }
  catch (\Throwable $e) {
    echo "KO $name unreadable: ", $e->getMessage(), "\n";
    $total++;
    continue;
  }
  $errors = F::errors($list);

  // Extra names are recognized in a file name (if the list is valid).
  foreach ($errors ? [] : $list as $key => ['extra' => $extra]) {
    foreach ($extra as $word) {
      $read = G::parse("Carmen - $word 1.pdf", F::extras($list), F::map($list))['sections'];
      if ($read !== [$key]) {
        $errors[] = "$key: \"Carmen - $word 1.pdf\" gives " . (implode(', ', $read) ?: 'no section') . '.';
      }
    }
  }

  foreach ($errors as $e) {
    echo "KO $name: $e\n";
  }
  $unplaced = array_diff(array_keys(G::INSTRUMENTS), array_keys(F::map($list)));
  echo $errors ? "$name: " . count($errors) . " error(s)\n"
    : "$name: " . count($list) . ' sections, ' . count(array_merge(...array_column($list, 'extra'))) . ' extra name(s): OK'
      . ($unplaced ? ' (instruments without a section, to choose by hand: ' . implode(', ', $unplaced) . ')' : '') . "\n";
  $total += count($errors);
}
exit($total ? 1 : 0);
