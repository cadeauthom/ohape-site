<?php
// Test rapide, sans Drupal : php tests/guesser.php
require __DIR__ . '/../src/PupitreGuesser.php';
use Drupal\ohape_partitions\PupitreGuesser as G;
$cases = [
  'Clarinettes 1 & 2.pdf' => ['Clarinettes'], 'clar_1.pdf' => ['Clarinettes'], 'Cl. 3.PDF' => ['Clarinettes'],
  'Clarinette basse.pdf' => ['Clarinette basse'], 'Bass Clarinet.pdf' => ['Clarinette basse'],
  'Tuba + Euphonium.pdf' => ['Tubas', 'Euphoniums/Saxhorns'], 'Saxhorn basse.pdf' => ['Euphoniums/Saxhorns'],
  'SaxAlto1.pdf' => ['Saxes alto'], 'Sax ténor.pdf' => ['Sax ténor'], "Sax te\u{301}nor.pdf" => ['Sax ténor'],
  'Saxophone baryton.pdf' => ['Sax baryton'], 'Flûte 1.pdf' => ['Flûtes'], 'Piccolo.pdf' => ['Flûtes'],
  'Cor anglais.pdf' => ['Hautbois'], 'Cor en fa 2.pdf' => ['Cors'], 'Basson.pdf' => ['Basson'],
  'Contrebasse à cordes.pdf' => ['Contrebasse'], 'Trompette_2.pdf' => ['Trompettes'], 'Flugelhorn.pdf' => ['Trompettes'],
  'Trombone 1.pdf' => ['Trombones'], 'Timbales.pdf' => ['Percussions'], 'Conducteur.pdf' => ['Conducteur'],
  'Full Score.pdf' => ['Conducteur'], 'Piano.pdf' => ['Autre'], 'Accord.pdf' => ['Autre'],
];
$ko = 0;
foreach ($cases as $f => $want) {
  $got = G::guess($f); sort($got); sort($want);
  if ($got !== $want) { $ko++; echo "KO $f : " . implode(', ', $got) . "\n"; }
}
echo count($cases) - $ko, '/', count($cases), " OK\n";
exit($ko ? 1 : 0);
