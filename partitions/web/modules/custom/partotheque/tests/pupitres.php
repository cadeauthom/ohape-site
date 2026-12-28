<?php
// Vérifie les listes de pupitres avant un déploiement, sans Drupal :
// ddev exec php web/modules/custom/partotheque/tests/pupitres.php [fichier]
// Sans fichier : les listes fournies (pupitres/*.yml). Avec : la liste propre de l'orchestre.
require __DIR__ . '/../../../../../vendor/autoload.php';
require_once __DIR__ . '/../src/Identite.php';
require_once __DIR__ . '/../src/PupitreGuesser.php';
require_once __DIR__ . '/../src/PupitresFichier.php';
use Drupal\partotheque\PupitreGuesser as G;
use Drupal\partotheque\PupitresFichier as F;

$total = 0;
foreach (isset($argv[1]) ? [$argv[1]] : F::fournis() as $chemin) {
  $nom = basename($chemin);
  try {
    $liste = F::lire($chemin);
  }
  catch (\Throwable $e) {
    echo "KO $nom illisible : ", $e->getMessage(), "\n";
    $total++;
    continue;
  }
  $erreurs = F::erreurs($liste);

  // Les ajouts sont bien reconnus dans un nom de fichier (si la liste est juste).
  foreach ($erreurs ? [] : $liste as $cle => ['ajouts' => $ajouts]) {
    foreach ($ajouts as $mot) {
      $lu = G::parse("Carmen - $mot 1.pdf", F::ajouts($liste), F::carte($liste))['pupitres'];
      if ($lu !== [$cle]) {
        $erreurs[] = "$cle : « Carmen - $mot 1.pdf » donne " . (implode(', ', $lu) ?: 'aucun pupitre') . '.';
      }
    }
  }

  foreach ($erreurs as $e) {
    echo "KO $nom : $e\n";
  }
  $rien = array_diff(array_keys(G::INSTRUMENTS), array_keys(F::carte($liste)));
  echo $erreurs ? "$nom : " . count($erreurs) . " erreur(s)\n"
    : "$nom : " . count($liste) . ' pupitres, ' . count(array_merge(...array_column($liste, 'ajouts'))) . ' ajout(s) : OK'
      . ($rien ? ' (instruments sans pupitre, à choisir à la main : ' . implode(', ', $rien) . ')' : '') . "\n";
  $total += count($erreurs);
}
exit($total ? 1 : 0);
