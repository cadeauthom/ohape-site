<?php
// Vérifie la liste des pupitres avant un déploiement, sans Drupal :
// ddev exec php web/modules/custom/ohape_partitions/tests/pupitres.php [fichier]
// Sans fichier : le pupitres.yml du module. Avec : la liste propre de l'orchestre.
require __DIR__ . '/../../../../../vendor/autoload.php';
require_once __DIR__ . '/../src/Identite.php';
require_once __DIR__ . '/../src/PupitreGuesser.php';
require_once __DIR__ . '/../src/Instruments.php';
require_once __DIR__ . '/../src/PupitresFichier.php';
use Drupal\ohape_partitions\PupitreGuesser as G;
use Drupal\ohape_partitions\PupitresFichier as F;

$chemin = $argv[1] ?? F::chemin();
try {
  $liste = F::lire($chemin);
}
catch (\Throwable $e) {
  echo "KO $chemin illisible : ", $e->getMessage(), "\n";
  exit(1);
}
$erreurs = F::erreurs($liste);

// Les commentaires « Reconnus d'office » doivent refléter le code.
$texte = file_get_contents($chemin);
foreach (G::BASE as $cle => $reconnus) {
  $bloc = '/^' . preg_quote($cle, '/') . ":\n(?:  .*\n)*?  # Reconnus d'office : " . preg_quote($reconnus, '/') . "\n/m";
  if (!preg_match($bloc, $texte)) {
    $erreurs[] = "Commentaire « Reconnus d'office » de $cle différent du code (attendu : $reconnus).";
  }
}

// Les ajouts sont bien reconnus dans un nom de fichier (si la liste est juste).
foreach ($erreurs ? [] : $liste as $cle => ['ajouts' => $ajouts]) {
  foreach ($ajouts as $mot) {
    $lu = G::parse("Carmen - $mot 1.pdf", F::ajouts($liste))['pupitres'];
    if ($lu !== [$cle]) {
      $erreurs[] = "$cle : « Carmen - $mot 1.pdf » donne " . (implode(', ', $lu) ?: 'aucun pupitre') . '.';
    }
  }
}

foreach ($erreurs as $e) {
  echo "KO $e\n";
}
echo $erreurs ? count($erreurs) . " erreur(s)\n" : count($liste) . " pupitres, " . count(array_merge(...array_column($liste, 'ajouts'))) . " ajout(s) : OK\n";
exit($erreurs ? 1 : 0);
