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
  'Concerto pour clarinette - Tuba.pdf' => ['Concerto pour clarinette', 'Tuba', ['Basses/Euphoniums']],
  'Concerto pour clarinette - Clarinette 2.pdf' => ['Concerto pour clarinette', 'Clarinette 2', $C],
  'Trumpet Voluntary - Cor en fa 2.pdf' => ['Trumpet Voluntary', 'Cor en fa 2', ['Cors']],
  'Suite - Allegro - Flûte 1.pdf' => ['Suite - Allegro', 'Flûte 1', ['Flûtes']],
  'Ouverture 1812 - Tuba.pdf' => ['Ouverture 1812', 'Tuba', ['Basses/Euphoniums']],
  '1812 - Tuba.pdf' => ['1812', 'Tuba', ['Basses/Euphoniums']],
  // Instrument puis précision en anglais, percussions abrégées, parties sur deux morceaux.
  'DANZON_2_ClarinetBass_Bb_A4.pdf' => ['DANZON 2', 'Clarinet Bass Bb', $C],
  '0486_RABBI_JACOB_Clarinet1-2-3_Bb_ClarinetBass_Bb_A4.pdf' => ['RABBI JACOB', 'Clarinet1-2-3 Bb Clarinet Bass Bb', $C],
  'DANZON_2_Flute1-2-Piccolo_A4.pdf' => ['DANZON 2', 'Flute1-2 Piccolo', ['Flûtes']],
  'Marche - Flûte 1 - Piccolo.pdf' => ['Marche', 'Flûte 1 Piccolo', ['Flûtes']],
  'ARABESQUE- Percu Timbales.pdf' => ['ARABESQUE', 'Percu Timbales', ['Percussions']],
  'ARABESQUE- Percu 1.pdf' => ['ARABESQUE', 'Percu 1', ['Percussions']],
  'CELEBRATION-Percu Conga.pdf' => ['CELEBRATION', 'Percu Conga', ['Percussions']],
  'CELEBRATION-Percu Tambourin.pdf' => ['CELEBRATION', 'Percu Tambourin', ['Percussions']],
  'CELEBRATION-Percu.pdf' => ['CELEBRATION', 'Percu', ['Percussions']],
  'DANZON_2_Percus_A4.pdf' => ['DANZON 2', 'Percus', ['Percussions']],
  'CELEBRATION-Guitare Basse.pdf' => ['CELEBRATION', 'Guitare Basse', ['Basses/Euphoniums']],
  'Pirates - Bass Guitar.pdf' => ['Pirates', 'Bass Guitar', ['Basses/Euphoniums']],
  'Pirates - Bass Drum.pdf' => ['Pirates', 'Bass Drum', ['Percussions']],
  'Pirates - Sax Bass.pdf' => ['Pirates', 'Sax Bass', ['Saxophones']],
  'Pirates - Trombone Bass.pdf' => ['Pirates', 'Trombone Bass', ['Trombones']],
  'Tambourin chinois - Clarinette 1.pdf' => ['Tambourin chinois', 'Clarinette 1', $C],
  'DANZON-Parties_additionnelles.pdf' => ['DANZON', 'Parties additionnelles', ['Autre']],
  'Danzon - Additional parts.pdf' => ['Danzon', 'Additional parts', ['Autre']],
  "L'Arlésienne - Tuba + Euphonium.pdf" => ["L'Arlésienne", 'Tuba + Euphonium', ['Basses/Euphoniums']],
  'Carmen - Full Score.pdf' => ['Carmen', 'Full Score', ['Conducteur']],
  'Carmen - Piano.pdf' => ['Carmen', 'Piano', ['Piano']],
  'Carmen - Annexe.pdf' => ['Carmen - Annexe', '', []],
  'Carmen SaxAlto1.pdf' => ['Carmen', 'Sax Alto1', ['Saxophones']],
  // Noms réels de l'OHAPE.
  '0486_RABBI_JACOB_Euphonium_Tuba_A4.pdf' => ['RABBI JACOB', 'Euphonium Tuba', ['Basses/Euphoniums']],
  '0486_RABBI_JACOB_Tuba_Sib_BC.pdf' => ['RABBI JACOB', 'Tuba Sib BC', ['Basses/Euphoniums']],
  'ARABESQUE- Bariton BC clé Fa.pdf' => ['ARABESQUE', 'Bariton BC clé Fa', ['Basses/Euphoniums']],
  'ARABESQUE-Tuba-Sib-TC.pdf' => ['ARABESQUE', 'Tuba Sib TC', ['Basses/Euphoniums']],
  'CELEBRATION-Euphonium SiB clé Fa.pdf' => ['CELEBRATION', 'Euphonium Sib clé Fa', ['Basses/Euphoniums']],
  'COPACABANA-Basse en Ut.pdf' => ['COPACABANA', 'Basse en Ut', ['Basses/Euphoniums']],
  'Danses Arméniennes - Basse Bariton TC.pdf' => ['Danses Arméniennes', 'Basse Bariton TC', ['Basses/Euphoniums']],
  'DANZON_2_Euphonium_Baritone_1-2_Bb_Bass1-2_Bb_A4.pdf' => ['DANZON 2', 'Euphonium Baritone 1-2 Bb Bass1-2 Bb', ['Basses/Euphoniums']],
  'HAPPY - Tuba au choix.pdf' => ['HAPPY', 'Tuba au choix', ['Basses/Euphoniums']],
  'Happy Concert Band_Basse MiB clé Sol.pdf' => ['Happy Concert Band', 'Basse Mib clé Sol', ['Basses/Euphoniums']],
  // Petits mots inconnus après l'instrument, et ordre inverse.
  'Carmen - Clarinette 2 version simplifiée.pdf' => ['Carmen', 'Clarinette 2 version simplifiée', $C],
  'Carmen - Tuba (remplace basson).pdf' => ['Carmen', 'Tuba (remplace basson)', ['Basses/Euphoniums']],
  'Carmen - Tuba - Euphonium.pdf' => ['Carmen', 'Tuba Euphonium', ['Basses/Euphoniums']],
  'Carmen - Flûte + Hautbois.pdf' => ['Carmen', 'Flûte + Hautbois', ['Flûtes', 'Hautbois']],
  'Carmen - 01 Flûte.pdf' => ['Carmen', '01 Flûte', ['Flûtes']],
  'Clarinette 1 - Trumpet Voluntary.pdf' => ['Trumpet Voluntary', 'Clarinette 1', $C],
  'Clarinette Sib 1 Marche slave.pdf' => ['Marche slave', 'Clarinette Sib 1', $C],
  'Clarinettes 1 & 2.pdf' => ['', 'Clarinettes 1 & 2', $C], 'Trp2.pdf' => ['', 'Trp2', ['Trompettes']],
  // Instrument suivi d'indications, tirets collés : le titre est à la fin.
  '0343-Bass Flut-cb-1-Arpege.pdf' => ['Arpege', 'Bass Flut-cb-1', ['Flûtes']],
  'Arpege - Bass Flute.pdf' => ['Arpege', 'Bass Flute', ['Flûtes']], 'Arpege - Alto Flute 2.pdf' => ['Arpege', 'Alto Flute 2', ['Flûtes']],
  'Arpege - Flûte + cb.pdf' => ['Arpege', 'Flûte + cb', ['Flûtes', 'Basses/Euphoniums']],
  'Arpege - Choeur.pdf' => ['Arpege', 'Choeur', ['Autre']], 'Arpege - Chorale.pdf' => ['Arpege', 'Chorale', ['Autre']],
  'Arpege - Chorus.pdf' => ['Arpege', 'Chorus', ['Autre']], 'Arpege - Chor.pdf' => ['Arpege', 'Chor', ['Autre']], 'Marche - Trp 1.pdf' => ['Marche', 'Trp 1', ['Trompettes']], 'clar_1.pdf' => ['', 'Clar 1', $C], 'Cl. 3.PDF' => ['', 'Cl. 3', $C],
];
foreach (['Clarinette basse' => 'Clarinettes', 'Cl. basse' => 'Clarinettes', 'Bass Clarinet' => 'Clarinettes', 'Saxhorn basse' => 'Basses/Euphoniums',
  'Sax ténor' => 'Saxophones', "Sax te\u{301}nor" => 'Saxophones', 'Saxophone baryton' => 'Saxophones', 'Piccolo' => 'Flûtes', 'Cor anglais' => 'Hautbois', 'Basson' => 'Basson',
  'Contrebasse à cordes' => 'Basses/Euphoniums', 'Trompette_2' => 'Trompettes', 'Flugelhorn' => 'Trompettes', 'Trombone 1' => 'Trombones', 'Timbales' => 'Percussions',
  'Conducteur' => 'Conducteur', 'Clarinette alto' => 'Clarinettes', 'Clarinette contrebasse' => 'Clarinettes', 'Cor de basset' => 'Clarinettes', 'Petite clarinette Mib' => 'Clarinettes',
  'Sax' => 'Saxophones', 'Sax soprano' => 'Saxophones', 'Saxophone basse' => 'Saxophones', 'Tenor Sax 2' => 'Saxophones', 'Trombone basse' => 'Trombones', 'Bass Trombone' => 'Trombones',
  'Flûte alto' => 'Flûtes', 'Basse' => 'Basses/Euphoniums', 'Basse Sib' => 'Basses/Euphoniums', 'Basse électrique' => 'Basses/Euphoniums', 'String Bass' => 'Basses/Euphoniums', 'Tuba + Contrebasse' => 'Basses/Euphoniums', 'Bass Drum' => 'Percussions',
  'Contrebasson' => 'Basson', 'Baryton' => 'Basses/Euphoniums', 'Bariton' => 'Basses/Euphoniums', 'Sax bariton' => 'Saxophones', 'Harpe' => 'Autre', 'Accord' => ''] as $f => $p) { $cases["$f.pdf"] = [NULL, NULL, $p ? [$p] : []]; }
$ko = 0;
foreach ($cases as $f => [$title, $part, $want]) {
  $got = G::parse($f); $p = $got['pupitres']; sort($p); sort($want);
  if ($p !== $want || ($title !== NULL && [$got['titre'], $got['partie']] !== [$title, $part])) { $ko++; echo "KO $f : ", json_encode($got, JSON_UNESCAPED_UNICODE), "\n"; }
}
// Tout ce qui est affiché comme reconnu doit l'être.
foreach (G::BASE as $pupitre => $noms) {
  foreach (explode(', ', $noms) as $nom) {
    $cases["=$nom"] = 1;
    if (G::parse("Marche slave - $nom.pdf")['pupitres'] !== [$pupitre]) { $ko++; echo "KO affiché $nom ($pupitre)\n"; }
  }
}
// Instruments ajoutés par l'administrateur.
$ajouts = ['Accordéons' => ['Accordéon', 'accordion'], 'Harpes' => ['harpe'], 'Flûtes' => ['flûte à bec', 'whistles']];
foreach (['Carmen - Accordéons 1.pdf' => ['Carmen', ['Accordéons']], 'Carmen_ACCORDION_2.pdf' => ['Carmen', ['Accordéons']], 'Carmen - Accordéon basse.pdf' => ['Carmen', ['Accordéons']],
  'Carmen - Harpe.pdf' => ['Carmen', ['Harpes']], 'Carmen - Flûtes à bec.pdf' => ['Carmen', ['Flûtes']], 'Carmen - Tin whistle.pdf' => ['Carmen - Tin', ['Flûtes']],
  'Accord parfait - Clarinette basse.pdf' => ['Accord parfait', ['Clarinettes']]] as $f => [$titre, $want]) {
  $got = G::parse($f, $ajouts);
  $cases["+$f"] = 1;
  if ([$got['titre'], $got['pupitres']] !== [$titre, $want]) { $ko++; echo "KO ajout $f : ", json_encode($got, JSON_UNESCAPED_UNICODE), "\n"; }
}
if (G::key('L’Arlésienne, n°2') !== G::key("l'arlesienne N° 2")) { $ko++; echo "KO clé\n"; }
foreach (['RABBI JACOB' => 'Rabbi Jacob', 'footloose' => 'Footloose', 'Danses Arméniennes' => 'Danses Arméniennes'] as $t => $want) {
  if (G::titrePropose($t) !== $want) { $ko++; echo "KO titre $t\n"; }
}
echo count($cases) + 1 - $ko, '/', count($cases) + 1, " OK\n";
exit($ko ? 1 : 0);
