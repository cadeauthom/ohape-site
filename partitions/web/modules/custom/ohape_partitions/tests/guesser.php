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
  'Concerto pour clarinette - Tuba.pdf' => ['Concerto pour clarinette', 'Tuba', ['Basses']],
  'Concerto pour clarinette - Clarinette 2.pdf' => ['Concerto pour clarinette', 'Clarinette 2', $C],
  'Trumpet Voluntary - Cor en fa 2.pdf' => ['Trumpet Voluntary', 'Cor en fa 2', ['Cors']],
  'Suite - Allegro - Flûte 1.pdf' => ['Suite - Allegro', 'Flûte 1', ['Flûtes']],
  'Ouverture 1812 - Tuba.pdf' => ['Ouverture 1812', 'Tuba', ['Basses']],
  '1812 - Tuba.pdf' => ['1812', 'Tuba', ['Basses']],
  "L'Arlésienne - Tuba + Euphonium.pdf" => ["L'Arlésienne", 'Tuba + Euphonium', ['Basses', 'Euphoniums/Saxhorns']],
  'Carmen - Full Score.pdf' => ['Carmen', 'Full Score', ['Conducteur']],
  'Carmen - Piano.pdf' => ['Carmen', 'Piano', ['Piano']],
  'Carmen - Annexe.pdf' => ['Carmen - Annexe', '', ['Autre']],
  'Carmen SaxAlto1.pdf' => ['Carmen', 'Sax Alto1', ['Saxophones']],
  // Noms réels de l'OHAPE.
  '0486_RABBI_JACOB_Euphonium_Tuba_A4.pdf' => ['RABBI JACOB', 'Euphonium Tuba', ['Basses', 'Euphoniums/Saxhorns']],
  '0486_RABBI_JACOB_Tuba_Sib_BC.pdf' => ['RABBI JACOB', 'Tuba Sib BC', ['Basses']],
  'ARABESQUE- Bariton BC clé Fa.pdf' => ['ARABESQUE', 'Bariton BC clé Fa', ['Euphoniums/Saxhorns']],
  'ARABESQUE-Tuba-Sib-TC.pdf' => ['ARABESQUE', 'Tuba Sib TC', ['Basses']],
  'CELEBRATION-Euphonium SiB clé Fa.pdf' => ['CELEBRATION', 'Euphonium Sib clé Fa', ['Euphoniums/Saxhorns']],
  'COPACABANA-Basse en Ut.pdf' => ['COPACABANA', 'Basse en Ut', ['Basses']],
  'Danses Arméniennes - Basse Bariton TC.pdf' => ['Danses Arméniennes', 'Basse Bariton TC', ['Basses', 'Euphoniums/Saxhorns']],
  'DANZON_2_Euphonium_Baritone_1-2_Bb_Bass1-2_Bb_A4.pdf' => ['DANZON 2', 'Euphonium Baritone 1-2 Bb Bass1-2 Bb', ['Basses', 'Euphoniums/Saxhorns']],
  'HAPPY - Tuba au choix.pdf' => ['HAPPY', 'Tuba au choix', ['Basses']],
  'Happy Concert Band_Basse MiB clé Sol.pdf' => ['Happy Concert Band', 'Basse Mib clé Sol', ['Basses']],
  // Petits mots inconnus après l'instrument, et ordre inverse.
  'Carmen - Clarinette 2 version simplifiée.pdf' => ['Carmen', 'Clarinette 2 version simplifiée', $C],
  'Carmen - Tuba (remplace basson).pdf' => ['Carmen', 'Tuba (remplace basson)', ['Basses']],
  'Carmen - Tuba - Euphonium.pdf' => ['Carmen', 'Tuba Euphonium', ['Basses', 'Euphoniums/Saxhorns']],
  'Carmen - 01 Flûte.pdf' => ['Carmen', '01 Flûte', ['Flûtes']],
  'Clarinette 1 - Trumpet Voluntary.pdf' => ['Trumpet Voluntary', 'Clarinette 1', $C],
  'Clarinette Sib 1 Marche slave.pdf' => ['Marche slave', 'Clarinette Sib 1', $C],
  'Clarinettes 1 & 2.pdf' => ['', 'Clarinettes 1 & 2', $C], 'clar_1.pdf' => ['', 'Clar 1', $C], 'Cl. 3.PDF' => ['', 'Cl. 3', $C],
];
foreach (['Clarinette basse' => 'Clarinettes', 'Cl. basse' => 'Clarinettes', 'Bass Clarinet' => 'Clarinettes', 'Saxhorn basse' => 'Euphoniums/Saxhorns',
  'Sax ténor' => 'Saxophones', "Sax te\u{301}nor" => 'Saxophones', 'Saxophone baryton' => 'Saxophones', 'Piccolo' => 'Flûtes', 'Cor anglais' => 'Hautbois', 'Basson' => 'Basson',
  'Contrebasse à cordes' => 'Basses', 'Trompette_2' => 'Trompettes', 'Flugelhorn' => 'Trompettes', 'Trombone 1' => 'Trombones', 'Timbales' => 'Percussions',
  'Conducteur' => 'Conducteur', 'Clarinette alto' => 'Clarinettes', 'Clarinette contrebasse' => 'Clarinettes', 'Cor de basset' => 'Clarinettes', 'Petite clarinette Mib' => 'Clarinettes',
  'Sax' => 'Saxophones', 'Sax soprano' => 'Saxophones', 'Saxophone basse' => 'Saxophones', 'Tenor Sax 2' => 'Saxophones', 'Trombone basse' => 'Trombones', 'Bass Trombone' => 'Trombones',
  'Flûte alto' => 'Flûtes', 'Basse' => 'Basses', 'Basse Sib' => 'Basses', 'Basse électrique' => 'Basses', 'String Bass' => 'Basses', 'Tuba + Contrebasse' => 'Basses', 'Bass Drum' => 'Percussions',
  'Contrebasson' => 'Basson', 'Baryton' => 'Euphoniums/Saxhorns', 'Bariton' => 'Euphoniums/Saxhorns', 'Sax bariton' => 'Saxophones', 'Harpe' => 'Autre', 'Accord' => 'Autre'] as $f => $p) { $cases["$f.pdf"] = [NULL, NULL, [$p]]; }
$ko = 0;
foreach ($cases as $f => [$title, $part, $want]) {
  $got = G::parse($f); $p = $got['pupitres']; sort($p); sort($want);
  if ($p !== $want || ($title !== NULL && [$got['titre'], $got['partie']] !== [$title, $part])) { $ko++; echo "KO $f : ", json_encode($got, JSON_UNESCAPED_UNICODE), "\n"; }
}
if (G::key('L’Arlésienne, n°2') !== G::key("l'arlesienne N° 2")) { $ko++; echo "KO clé\n"; }
foreach (['RABBI JACOB' => 'Rabbi Jacob', 'footloose' => 'Footloose', 'Danses Arméniennes' => 'Danses Arméniennes'] as $t => $want) {
  if (G::titrePropose($t) !== $want) { $ko++; echo "KO titre $t\n"; }
}
echo count($cases) + 1 - $ko, '/', count($cases) + 1, " OK\n";
exit($ko ? 1 : 0);
