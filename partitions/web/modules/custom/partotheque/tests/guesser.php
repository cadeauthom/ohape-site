<?php
// Test rapide, sans Drupal : php tests/guesser.php
require __DIR__ . '/../src/PupitreGuesser.php';
use Drupal\partotheque\PupitreGuesser as G;
$C = ['clarinets'];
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
  'Concerto pour clarinette - Tuba.pdf' => ['Concerto pour clarinette', 'Tuba', ['low_brass']],
  'Concerto pour clarinette - Clarinette 2.pdf' => ['Concerto pour clarinette', 'Clarinette 2', $C],
  'Trumpet Voluntary - Cor en fa 2.pdf' => ['Trumpet Voluntary', 'Cor en fa 2', ['horns']],
  'Suite - Allegro - Flûte 1.pdf' => ['Suite - Allegro', 'Flûte 1', ['flutes']],
  'Ouverture 1812 - Tuba.pdf' => ['Ouverture 1812', 'Tuba', ['low_brass']],
  '1812 - Tuba.pdf' => ['1812', 'Tuba', ['low_brass']],
  // Instrument puis précision en anglais, percussions abrégées, parties sur deux morceaux.
  'DANZON_2_ClarinetBass_Bb_A4.pdf' => ['DANZON 2', 'Clarinet Bass Bb', $C],
  '0486_RABBI_JACOB_Clarinet1-2-3_Bb_ClarinetBass_Bb_A4.pdf' => ['RABBI JACOB', 'Clarinet1-2-3 Bb Clarinet Bass Bb', $C],
  'DANZON_2_Flute1-2-Piccolo_A4.pdf' => ['DANZON 2', 'Flute1-2 Piccolo', ['flutes']],
  'LEGACY_HAUTBOIS-BASSON.pdf' => ['LEGACY', 'HAUTBOIS BASSON', ['oboes', 'bassoons']],
  'LEGACY_HAUTBOIS-BASSON-1.pdf' => ['LEGACY', 'HAUTBOIS BASSON 1', ['oboes', 'bassoons']],
  'LEGACY_2_Flute-Hautbois_A4.pdf' => ['LEGACY 2', 'Flute Hautbois', ['flutes', 'oboes']],
  'Marche - Flûte 1 - Piccolo.pdf' => ['Marche', 'Flûte 1 Piccolo', ['flutes']],
  'ARABESQUE- Percu Timbales.pdf' => ['ARABESQUE', 'Percu Timbales', ['percussion']],
  'ARABESQUE- Percu 1.pdf' => ['ARABESQUE', 'Percu 1', ['percussion']],
  'CELEBRATION-Percu Conga.pdf' => ['CELEBRATION', 'Percu Conga', ['percussion']],
  'CELEBRATION-Percu Tambourin.pdf' => ['CELEBRATION', 'Percu Tambourin', ['percussion']],
  'CELEBRATION-Percu.pdf' => ['CELEBRATION', 'Percu', ['percussion']],
  'DANZON_2_Percus_A4.pdf' => ['DANZON 2', 'Percus', ['percussion']],
  'CELEBRATION-Guitare Basse.pdf' => ['CELEBRATION', 'Guitare Basse', ['low_brass']],
  'Pirates - Bass Guitar.pdf' => ['Pirates', 'Bass Guitar', ['low_brass']],
  'Pirates - Bass Drum.pdf' => ['Pirates', 'Bass Drum', ['percussion']],
  'Pirates - Sax Bass.pdf' => ['Pirates', 'Sax Bass', ['saxophones']],
  'Pirates - Trombone Bass.pdf' => ['Pirates', 'Trombone Bass', ['trombones']],
  'Tambourin chinois - Clarinette 1.pdf' => ['Tambourin chinois', 'Clarinette 1', $C],
  'DANZON-Parties_additionnelles.pdf' => ['DANZON', 'Parties additionnelles', ['other']],
  'Danzon - Additional parts.pdf' => ['Danzon', 'Additional parts', ['other']],
  "L'Arlésienne - Tuba + Euphonium.pdf" => ["L'Arlésienne", 'Tuba + Euphonium', ['low_brass']],
  'Carmen - Full Score.pdf' => ['Carmen', 'Full Score', ['score']],
  'Carmen - Piano.pdf' => ['Carmen', 'Piano', ['piano']],
  'Carmen - Annexe.pdf' => ['Carmen - Annexe', '', []],
  'Carmen SaxAlto1.pdf' => ['Carmen', 'Sax Alto1', ['saxophones']],
  // Noms de fichiers réels.
  '0486_RABBI_JACOB_Euphonium_Tuba_A4.pdf' => ['RABBI JACOB', 'Euphonium Tuba', ['low_brass']],
  '0486_RABBI_JACOB_Tuba_Sib_BC.pdf' => ['RABBI JACOB', 'Tuba Sib BC', ['low_brass']],
  'ARABESQUE- Bariton BC clé Fa.pdf' => ['ARABESQUE', 'Bariton BC clé Fa', ['low_brass']],
  'ARABESQUE-Tuba-Sib-TC.pdf' => ['ARABESQUE', 'Tuba Sib TC', ['low_brass']],
  'CELEBRATION-Euphonium SiB clé Fa.pdf' => ['CELEBRATION', 'Euphonium Sib clé Fa', ['low_brass']],
  'COPACABANA-Basse en Ut.pdf' => ['COPACABANA', 'Basse en Ut', ['low_brass']],
  'Danses Arméniennes - Basse Bariton TC.pdf' => ['Danses Arméniennes', 'Basse Bariton TC', ['low_brass']],
  'DANZON_2_Euphonium_Baritone_1-2_Bb_Bass1-2_Bb_A4.pdf' => ['DANZON 2', 'Euphonium Baritone 1-2 Bb Bass1-2 Bb', ['low_brass']],
  'HAPPY - Tuba au choix.pdf' => ['HAPPY', 'Tuba au choix', ['low_brass']],
  'Happy Concert Band_Basse MiB clé Sol.pdf' => ['Happy Concert Band', 'Basse Mib clé Sol', ['low_brass']],
  // Petits mots inconnus après l'instrument, et ordre inverse.
  'Carmen - Clarinette 2 version simplifiée.pdf' => ['Carmen', 'Clarinette 2 version simplifiée', $C],
  'Carmen - Tuba (remplace basson).pdf' => ['Carmen', 'Tuba (remplace basson)', ['low_brass']],
  'Carmen - Tuba - Euphonium.pdf' => ['Carmen', 'Tuba Euphonium', ['low_brass']],
  'Carmen - Flûte + Hautbois.pdf' => ['Carmen', 'Flûte + Hautbois', ['flutes', 'oboes']],
  'Carmen - 01 Flûte.pdf' => ['Carmen', '01 Flûte', ['flutes']],
  'Clarinette 1 - Trumpet Voluntary.pdf' => ['Trumpet Voluntary', 'Clarinette 1', $C],
  'Clarinette Sib 1 Marche slave.pdf' => ['Marche slave', 'Clarinette Sib 1', $C],
  'Clarinettes 1 & 2.pdf' => ['', 'Clarinettes 1 & 2', $C], 'Trp2.pdf' => ['', 'Trp2', ['trumpets']],
  // Instrument suivi d'indications, tirets collés : le titre est à la fin.
  '0343-Bass Flut-cb-1-Arpege.pdf' => ['Arpege', 'Bass Flut-cb-1', ['flutes']],
  'Arpege - Bass Flute.pdf' => ['Arpege', 'Bass Flute', ['flutes']], 'Arpege - Alto Flute 2.pdf' => ['Arpege', 'Alto Flute 2', ['flutes']],
  'Arpege - Flûte + cb.pdf' => ['Arpege', 'Flûte + cb', ['flutes', 'low_brass']],
  'Arpege - Choeur.pdf' => ['Arpege', 'Choeur', ['other']], 'Arpege - Chorale.pdf' => ['Arpege', 'Chorale', ['other']],
  'Arpege - Chorus.pdf' => ['Arpege', 'Chorus', ['other']], 'Arpege - Chor.pdf' => ['Arpege', 'Chor', ['other']], 'Marche - Trp 1.pdf' => ['Marche', 'Trp 1', ['trumpets']], 'clar_1.pdf' => ['', 'Clar 1', $C], 'Cl. 3.PDF' => ['', 'Cl. 3', $C],
];
foreach (['Clarinette basse' => 'clarinets', 'Cl. basse' => 'clarinets', 'Bass Clarinet' => 'clarinets', 'Saxhorn basse' => 'low_brass',
  'Sax ténor' => 'saxophones', "Sax te\u{301}nor" => 'saxophones', 'Saxophone baryton' => 'saxophones', 'Piccolo' => 'flutes', 'Cor anglais' => 'oboes', 'Basson' => 'bassoons',
  'Contrebasse à cordes' => 'low_brass', 'Trompette_2' => 'trumpets', 'Flugelhorn' => 'trumpets', 'Trombone 1' => 'trombones', 'Timbales' => 'percussion',
  'Conducteur' => 'score', 'Clarinette alto' => 'clarinets', 'Clarinette contrebasse' => 'clarinets', 'Cor de basset' => 'clarinets', 'Petite clarinette Mib' => 'clarinets',
  'Sax' => 'saxophones', 'Sax soprano' => 'saxophones', 'Saxophone basse' => 'saxophones', 'Tenor Sax 2' => 'saxophones', 'Trombone basse' => 'trombones', 'Bass Trombone' => 'trombones',
  'Flûte alto' => 'flutes', 'Basse' => 'low_brass', 'Basse Sib' => 'low_brass', 'Basse électrique' => 'low_brass', 'String Bass' => 'low_brass', 'Tuba + Contrebasse' => 'low_brass', 'Bass Drum' => 'percussion',
  'Contrebasson' => 'bassoons', 'Baryton' => 'low_brass', 'Bariton' => 'low_brass', 'Sax bariton' => 'saxophones', 'Harpe' => 'other', 'Accord' => ''] as $f => $p) { $cases["$f.pdf"] = [NULL, NULL, $p ? [$p] : []]; }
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
$ajouts = ['accordions' => ['Accordéon', 'accordion'], 'harps' => ['harpe'], 'flutes' => ['flûte à bec', 'whistles']];
foreach (['Carmen - Accordéons 1.pdf' => ['Carmen', ['accordions']], 'Carmen_ACCORDION_2.pdf' => ['Carmen', ['accordions']], 'Carmen - Accordéon basse.pdf' => ['Carmen', ['accordions']],
  'Carmen - Harpe.pdf' => ['Carmen', ['harps']], 'Carmen - Flûtes à bec.pdf' => ['Carmen', ['flutes']], 'Carmen - Tin whistle.pdf' => ['Carmen - Tin', ['flutes']],
  'Accord parfait - Clarinette basse.pdf' => ['Accord parfait', ['clarinets']]] as $f => [$titre, $want]) {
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
