<?php
// Quick test, without Drupal: ddev exec php web/modules/custom/partotheque/tests/guesser.php
// Wind band sections (sections/wind-band.yml), except the cases of the other lists at the end of the file.
require __DIR__ . '/../../../../../vendor/autoload.php';
require_once __DIR__ . '/../src/Identity.php';
require_once __DIR__ . '/../src/SectionGuesser.php';
require_once __DIR__ . '/../src/SectionsFile.php';
use Drupal\partotheque\SectionGuesser as G;
use Drupal\partotheque\SectionsFile as F;
$map = F::map(F::read(__DIR__ . '/../sections/wind-band.yml'));
$C = ['clarinets'];
// File => [title, part, sections].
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
  // Instrument then English qualifier, abbreviated percussion, parts over two segments.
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
  // Real file names.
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
  // Small unknown words after the instrument, and reverse order.
  'Carmen - Clarinette 2 version simplifiée.pdf' => ['Carmen', 'Clarinette 2 version simplifiée', $C],
  'Carmen - Tuba (remplace basson).pdf' => ['Carmen', 'Tuba (remplace basson)', ['low_brass']],
  'Carmen - Tuba - Euphonium.pdf' => ['Carmen', 'Tuba Euphonium', ['low_brass']],
  'Carmen - Flûte + Hautbois.pdf' => ['Carmen', 'Flûte + Hautbois', ['flutes', 'oboes']],
  'Carmen - 01 Flûte.pdf' => ['Carmen', '01 Flûte', ['flutes']],
  'Clarinette 1 - Trumpet Voluntary.pdf' => ['Trumpet Voluntary', 'Clarinette 1', $C],
  'Clarinette Sib 1 Marche slave.pdf' => ['Marche slave', 'Clarinette Sib 1', $C],
  'Clarinettes 1 & 2.pdf' => ['', 'Clarinettes 1 & 2', $C], 'Trp2.pdf' => ['', 'Trp2', ['trumpets']],
  // Instrument followed by markings, dashes without spaces: the title is at the end.
  '0343-Bass Flut-cb-1-Arpege.pdf' => ['Arpege', 'Bass Flut-cb-1', ['flutes']],
  '10-OVER_THE_RAINBOW-VOCAL_PIANO.pdf' => ['OVER THE RAINBOW', 'VOCAL PIANO', ['other', 'piano']],
  // Recognizable arranger and composer: removed from the title.
  '0227_Chant_des_Partisans-Anna_Marly-Arr_J.M.Ballada.pdf' => ['Chant des Partisans', '', []],
  'CONCERTO EN UT_A.VIVALDI_Score Vivaldi.pdf' => ['CONCERTO EN UT', 'Score Vivaldi', ['score']],
  'Marche slave - Tuba - Arr. Dupont.pdf' => ['Marche slave', 'Tuba', ['low_brass']],
  'Adagio Albinoni Clavier.pdf' => ['Adagio Albinoni', 'Clavier', ['piano']],
  'Danse - Claviers.pdf' => ['Danse', 'Claviers', ['percussion']],
  'Danse - Synthé.pdf' => ['Danse', 'Synthé', ['other']],
  'Danse - Keyboard.pdf' => ['Danse', 'Keyboard', ['piano']],
  'Danse - Keyboards.pdf' => ['Danse', 'Keyboards', ['percussion']],
  'Adagio - Orgue.pdf' => ['Adagio', 'Orgue', ['other']],
  '9-BEAUTY_AND_THE_BEAST-PERCUSSIONS.pdf' => ['BEAUTY AND THE BEAST', 'PERCUSSIONS', ['percussion']],
  '10a-BEAUTY_AND_THE_BEAST-ELECTRIC_BASS.pdf' => ['BEAUTY AND THE BEAST', 'ELECTRIC BASS', ['low_brass']],
  '10c-BEAUTY_AND_THE_BEAST-FLUGEL-HORN1_2.pdf' => ['BEAUTY AND THE BEAST', 'FLUGELHORN1 2', ['trumpets']],
  '10_Marche slave - Tuba.pdf' => ['Marche slave', 'Tuba', ['low_brass']],
  '76 Trombones - Tuba.pdf' => ['76 Trombones', 'Tuba', ['low_brass']],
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
  $got = G::parse($f, [], $map); $p = $got['sections']; sort($p); sort($want);
  if ($p !== $want || ($title !== NULL && [$got['title'], $got['part']] !== [$title, $part])) { $ko++; echo "KO $f : ", json_encode($got, JSON_UNESCAPED_UNICODE), "\n"; }
}
// Everything shown as recognized must be.
foreach (G::INSTRUMENTS as $instrument => $names) {
  foreach (explode(', ', $names) as $name) {
    $cases["=$name"] = 1;
    if (G::parse("Marche slave - $name.pdf")['sections'] !== [$instrument]) { $ko++; echo "KO shown $name ($instrument)\n"; }
  }
}
// Other bundled lists.
foreach (['symphony-orchestra' => ['Danse - Violon 1.pdf' => ['Danse', 'Violon 1', ['violins']], 'Danse - Alto.pdf' => ['Danse', 'Alto', ['violas']],
    'Danse - Violoncelle 2.pdf' => ['Danse', 'Violoncelle 2', ['cellos']], 'Danse - Contrebasse.pdf' => ['Danse', 'Contrebasse', ['double_basses']],
    'Danse - Cor 3 en Fa.pdf' => ['Danse', 'Cor 3 en Fa', ['brass']], 'Danse - Sax alto.pdf' => ['Danse', 'Sax alto', ['other']], 'Danse - Clarinette alto.pdf' => ['Danse', 'Clarinette alto', ['clarinets']]],
  'brass-band' => ['Fanfare - Cornet Sib 1.pdf' => ['Fanfare', 'Cornet Sib 1', ['cornets']], 'Fanfare - Soprano Cornet Mib.pdf' => ['Fanfare', 'Soprano Cornet Mib', ['cornets']],
    'Fanfare - Bugle.pdf' => ['Fanfare', 'Bugle', ['flugelhorn']], 'Fanfare - Saxhorn alto Mib 1.pdf' => ['Fanfare', 'Saxhorn alto Mib 1', ['saxhorns']],
    'Fanfare - Saxhorn baryton Sib.pdf' => ['Fanfare', 'Saxhorn baryton Sib', ['saxhorns']], 'Fanfare - Euphonium.pdf' => ['Fanfare', 'Euphonium', ['euphoniums']],
    'Fanfare - Basse Mib.pdf' => ['Fanfare', 'Basse Mib', ['tubas']], 'Fanfare - Tenor Horn 2.pdf' => ['Fanfare', 'Tenor Horn 2', ['saxhorns']]],
] as $list => $files) {
  $otherMap = F::map(F::read(__DIR__ . "/../sections/$list.yml"));
  foreach ($files as $f => [$title, $part, $want]) {
    $got = G::parse($f, [], $otherMap);
    $cases["$list:$f"] = 1;
    if ([$got['title'], $got['part'], $got['sections']] !== [$title, $part, $want]) { $ko++; echo "KO $list $f : ", json_encode($got, JSON_UNESCAPED_UNICODE), "\n"; }
  }
}
// Instruments added by the administrator.
$extras = ['accordions' => ['Accordéon', 'accordion'], 'harps' => ['harpe'], 'flutes' => ['flûte à bec', 'whistles']];
foreach (['Carmen - Accordéons 1.pdf' => ['Carmen', ['accordions']], 'Carmen_ACCORDION_2.pdf' => ['Carmen', ['accordions']], 'Carmen - Accordéon basse.pdf' => ['Carmen', ['accordions']],
  'Carmen - Harpe.pdf' => ['Carmen', ['harps']], 'Carmen - Flûtes à bec.pdf' => ['Carmen', ['flutes']], 'Carmen - Tin whistle.pdf' => ['Carmen - Tin', ['flutes']],
  'Accord parfait - Clarinette basse.pdf' => ['Accord parfait', ['clarinets']]] as $f => [$title, $want]) {
  $got = G::parse($f, $extras, $map);
  $cases["+$f"] = 1;
  if ([$got['title'], $got['sections']] !== [$title, $want]) { $ko++; echo "KO extra $f : ", json_encode($got, JSON_UNESCAPED_UNICODE), "\n"; }
}
if (G::key('L’Arlésienne, n°2') !== G::key("l'arlesienne N° 2")) { $ko++; echo "KO key\n"; }
foreach (['RABBI JACOB' => 'Rabbi Jacob', 'footloose' => 'Footloose', 'Danses Arméniennes' => 'Danses Arméniennes'] as $t => $want) {
  if (G::proposedTitle($t) !== $want) { $ko++; echo "KO title $t\n"; }
}
echo count($cases) + 1 - $ko, '/', count($cases) + 1, " OK\n";
exit($ko ? 1 : 0);
