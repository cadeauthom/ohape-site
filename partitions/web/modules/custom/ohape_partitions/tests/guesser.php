<?php
// Test rapide, sans Drupal : php tests/guesser.php
require __DIR__ . '/../src/PupitreGuesser.php';
use Drupal\ohape_partitions\PupitreGuesser as G;
$C = ['Clarinettes'];
// Fichier => [titre, partie, pupitres].
$cases = [
  'Marche slave - Clarinette 1.pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Marche_slave-Clarinette_1.pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Marche_slave_clarinette_1.pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Marche slave_Clarinette 1.pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Marche-slave-Clarinette-1.pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Marche slave clar 1 Sib.pdf' => ['Marche slave', 'Clar 1 Sib', $C],
  'Marche slave (Clarinette 1).pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Clarinette 1 - Marche slave.pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Marche slave - Clarinette - 1.pdf' => ['Marche slave', 'Clarinette 1', $C],
  'Marche slave - Clarinettes 1 _ 2.pdf' => ['Marche slave', 'Clarinettes 1 & 2', $C],
  'Marche slave - 1ère clarinette.pdf' => ['Marche slave', '1ère clarinette', $C],
  'Marche slave - Petite clarinette Mib.pdf' => ['Marche slave', 'Petite clarinette Mib', $C],
  'Concerto pour clarinette - Tuba.pdf' => ['Concerto pour clarinette', 'Tuba', ['Tubas']],
  'Concerto pour clarinette - Clarinette 2.pdf' => ['Concerto pour clarinette', 'Clarinette 2', $C],
  'Trumpet Voluntary - Cor en fa 2.pdf' => ['Trumpet Voluntary', 'Cor en fa 2', ['Cors']],
  'Suite - Allegro - Flûte 1.pdf' => ['Suite - Allegro', 'Flûte 1', ['Flûtes']],
  'Ouverture 1812 - Tuba.pdf' => ['Ouverture 1812', 'Tuba', ['Tubas']],
  '1812 - Tuba.pdf' => ['1812', 'Tuba', ['Tubas']],
  "L'Arlésienne - Tuba + Euphonium.pdf" => ["L'Arlésienne", 'Tuba + Euphonium', ['Tubas', 'Euphoniums/Saxhorns']],
  'Carmen - Full Score.pdf' => ['Carmen', 'Full Score', ['Conducteur']],
  'Carmen - Piano.pdf' => ['Carmen', 'Piano', ['Autre']],
  'Carmen - Annexe.pdf' => ['Carmen - Annexe', '', ['Autre']],
  'Carmen SaxAlto1.pdf' => ['Carmen', 'Sax Alto1', ['Saxes alto']],
  'Clarinettes 1 & 2.pdf' => ['', 'Clarinettes 1 & 2', $C], 'clar_1.pdf' => ['', 'Clar 1', $C], 'Cl. 3.PDF' => ['', 'Cl. 3', $C],
];
foreach (['Clarinette basse' => 'Clarinette basse', 'Cl. basse' => 'Clarinette basse', 'Bass Clarinet' => 'Clarinette basse', 'Saxhorn basse' => 'Euphoniums/Saxhorns',
  'Sax ténor' => 'Sax ténor', "Sax te\u{301}nor" => 'Sax ténor', 'Saxophone baryton' => 'Sax baryton', 'Piccolo' => 'Flûtes', 'Cor anglais' => 'Hautbois', 'Basson' => 'Basson',
  'Contrebasse à cordes' => 'Contrebasse', 'Trompette_2' => 'Trompettes', 'Flugelhorn' => 'Trompettes', 'Trombone 1' => 'Trombones', 'Timbales' => 'Percussions',
  'Conducteur' => 'Conducteur', 'Accord' => 'Autre'] as $f => $p) { $cases["$f.pdf"] = [NULL, NULL, [$p]]; }
$ko = 0;
foreach ($cases as $f => [$title, $part, $want]) {
  $got = G::parse($f); $p = $got['pupitres']; sort($p); sort($want);
  if ($p !== $want || ($title !== NULL && [$got['titre'], $got['partie']] !== [$title, $part])) { $ko++; echo "KO $f : ", json_encode($got, JSON_UNESCAPED_UNICODE), "\n"; }
}
if (G::key('L’Arlésienne, n°2') !== G::key("l'arlesienne N° 2")) { $ko++; echo "KO clé\n"; }
echo count($cases) + 1 - $ko, '/', count($cases) + 1, " OK\n";
exit($ko ? 1 : 0);
