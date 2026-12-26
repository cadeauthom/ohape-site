<?php
// Vérifie pupitres.yml avant un déploiement, sans Drupal :
// ddev exec php web/modules/custom/ohape_partitions/tests/pupitres.php
require __DIR__ . '/../../../../../vendor/autoload.php';
require_once __DIR__ . '/../src/PupitreGuesser.php';
require_once __DIR__ . '/../src/Instruments.php';
require_once __DIR__ . '/../src/PupitresFichier.php';
use Drupal\ohape_partitions\PupitreGuesser as G;
use Drupal\ohape_partitions\PupitresFichier as F;

try {
  $liste = F::lire();
}
catch (\Throwable $e) {
  echo "KO pupitres.yml illisible : ", $e->getMessage(), "\n";
  exit(1);
}
$erreurs = F::erreurs($liste);

// Les commentaires « Reconnus d'office » doivent refléter le code.
$texte = file_get_contents(F::chemin());
foreach (G::BASE as $nom => $reconnus) {
  if (!str_contains($texte, "$nom:\n  # Reconnus d'office : $reconnus\n")) {
    $erreurs[] = "Commentaire « Reconnus d'office » de $nom différent du code (attendu : $reconnus).";
  }
}

// Les ajouts sont bien reconnus dans un nom de fichier (si la liste est juste).
foreach ($erreurs ? [] : $liste as $nom => $ajouts) {
  foreach ($ajouts as $mot) {
    $lu = G::parse("Carmen - $mot 1.pdf", array_filter($liste))['pupitres'];
    if ($lu !== [$nom]) {
      $erreurs[] = "$nom : « Carmen - $mot 1.pdf » donne " . (implode(', ', $lu) ?: 'aucun pupitre') . '.';
    }
  }
}

foreach ($erreurs as $e) {
  echo "KO $e\n";
}
echo $erreurs ? count($erreurs) . " erreur(s)\n" : count($liste) . " pupitres, " . count(array_merge(...array_values($liste))) . " ajout(s) : OK\n";
exit($erreurs ? 1 : 0);
