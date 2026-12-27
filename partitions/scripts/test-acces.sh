#!/usr/bin/env bash
# Essais d'accès de la partothèque sur le site LOCAL (DDEV) — voir SECURITY.md.
#
# Sauvegarde la base, crée 2 concerts (activé / désactivé), 2 œuvres, publie
# 2 partitions existantes et crée 2 comptes de test, fait les essais en HTTP,
# puis RESTAURE la base dans tous les cas.
# Prérequis : site local démarré (ddev start) avec au moins 2 partitions.
# Usage (dans partitions/) : bash scripts/test-acces.sh

set -u
cd "$(dirname "$0")/.."

B=$(ddev describe -j 2>/dev/null | grep -o '"primary_url": *"[^"]*"' | head -1 | cut -d'"' -f4)
B=${B:-http://ohape-partitions.ddev.site:30000}
TMP=private/tmp/test-acces
SNAP=test-acces-$(date +%s)
PASS='Zz-test-acces-9'
KO=0

mkdir -p "$TMP"
echo "Site : $B"
ddev snapshot --name="$SNAP" >/dev/null || { echo "Sauvegarde impossible, arrêt."; exit 1; }
restaurer() {
  ddev snapshot restore "$SNAP" >/dev/null 2>&1 && ddev drush cr >/dev/null 2>&1
  ddev snapshot --cleanup --name="$SNAP" -y >/dev/null 2>&1
  rm -rf "$TMP"
  echo "Base restaurée."
}
trap restaurer EXIT

URLS=$(ddev drush php:eval '
use Drupal\taxonomy\Entity\Term; use Drupal\node\Entity\Node; use Drupal\user\Entity\User;
$s = \Drupal::entityTypeManager()->getStorage("media");
$ids = array_values($s->getQuery()->accessCheck(FALSE)->condition("bundle", "partition")->range(0, 2)->execute());
if (count($ids) < 2) { echo "MANQUE"; return; }
$on = Term::create(["vid" => "concert", "name" => "ZZ actif", "field_date" => date("Y-m-d", strtotime("+30 days")), "field_actif" => 1]); $on->save();
$off = Term::create(["vid" => "concert", "name" => "ZZ désactivé", "field_date" => date("Y-m-d", strtotime("+60 days")), "field_actif" => 0]); $off->save();
$o1 = Node::create(["type" => "oeuvre", "title" => "ZZ Visible", "field_concerts" => [$on->id()]]); $o1->save();
$o2 = Node::create(["type" => "oeuvre", "title" => "ZZ Cachée", "field_concerts" => [$off->id()]]); $o2->save();
$u = \Drupal::service("file_url_generator");
foreach ([$ids[0] => $o1, $ids[1] => $o2] as $mid => $o) {
  $m = $s->load($mid); $m->set("field_oeuvre", $o->id()); $m->setPublished(); $m->save();
  echo $mid, " ", $u->generateString($m->field_media_document->entity->getFileUri()), "\n";
}
foreach (["zz_musicien" => "musicien", "zz_archiviste" => "archiviste"] as $n => $r) {
  User::create(["name" => $n, "mail" => "$n@example.invalid", "pass" => "'"$PASS"'", "status" => 1, "roles" => [$r]])->save();
}')
if [ "$URLS" = "MANQUE" ] || [ -z "$URLS" ]; then echo "Il faut au moins 2 partitions dans la base locale."; exit 1; fi
read -r M1 U1 <<<"$(sed -n 1p <<<"$URLS")"
read -r M2 U2 <<<"$(sed -n 2p <<<"$URLS")"

verifier() { # libellé, attendu, obtenu
  if [ "$3" = "$2" ]; then echo "  OK  $1 ($3)"; else echo "  KO  $1 : attendu $2, obtenu $3"; KO=$((KO + 1)); fi
}
code() { curl -s -o /dev/null -w '%{http_code}' "$@"; }
connecter() {
  local J="$TMP/$1.jar" FB
  FB=$(curl -s -c "$J" "$B/user/login" | grep -o 'name="form_build_id" value="[^"]*"' | cut -d'"' -f4)
  curl -s -b "$J" -c "$J" -o /dev/null --data-urlencode "name=$1" --data-urlencode "pass=$PASS" \
    --data-urlencode "form_build_id=$FB" --data-urlencode form_id=user_login_form --data-urlencode "op=Se connecter" "$B/user/login"
  echo "$J"
}

echo "Anonyme"
# Page 403 = page de connexion (system.site page.403) : formulaire affiché avec un 403.
verifier "accueil : accès refusé" 403 "$(code "$B/")"
verifier "accueil : formulaire de connexion affiché" 1 "$(curl -s "$B/" | grep -c 'id="user-login-form"')"
verifier "PDF refusé" 403 "$(code "$B$U1")"
verifier "zip refusé" 403 "$(code -X POST -d "ids[]=$M1" "$B/partitions/zip")"
verifier "installeur bloqué" 403 "$(code "$B/core/install.php")"

echo "Musicien"
J=$(connecter zz_musicien)
verifier "PDF d'un concert activé" 200 "$(code -b "$J" "$B$U1")"
verifier "PDF d'un concert désactivé refusé" 403 "$(code -b "$J" "$B$U2")"
PAGE=$(curl -s -b "$J" "$B/partitions?concert=All")
verifier "liste : partition cachée absente" 0 "$(grep -c "data-media=\"$M2\"\|value=\"$M2\" aria-label" <<<"$PAGE")"
TOK=$(grep -o 'name="jeton" value="[^"]*"' <<<"$PAGE" | cut -d'"' -f4)
curl -s -b "$J" -o "$TMP/z.zip" -X POST --data-urlencode "jeton=$TOK" -d "ids[]=$M1&ids[]=$M2" "$B/partitions/zip"
NB=$(ddev exec "php -r '\$z = new ZipArchive; echo \$z->open(\"$TMP/z.zip\") === TRUE ? \$z->numFiles : -1;'")
verifier "zip : seule la partition visible" 1 "$NB"
verifier "zip sans jeton refusé" 303 "$(code -b "$J" -X POST -d "ids[]=$M1" "$B/partitions/zip")"
for p in /gestion/envoyer /gestion/valider /gestion/dossier /gestion/musiciens/importer \
  "/gestion/partitions/supprimer?ids[]=$M1" "/gestion/partitions/modifier?ids[]=$M1" /admin/people "/media/$M1/edit" /user/1; do
  verifier "gestion refusée $p" 403 "$(code -b "$J" "$B$p")"
done

echo "Archiviste"
J=$(connecter zz_archiviste)
for p in /gestion/envoyer /gestion/valider /gestion/dossier /gestion/aide "/gestion/partitions/modifier?ids[]=$M1"; do
  verifier "accès $p" 200 "$(code -b "$J" "$B$p")"
done
verifier "comptes refusés" 403 "$(code -b "$J" "$B/gestion/musiciens/importer")"
verifier "PDF d'un concert désactivé (archiviste)" 200 "$(code -b "$J" "$B$U2")"

echo "Entêtes"
H=$(curl -s -D - -o /dev/null -b "$J" "$B/")
for h in X-Content-Type-Options X-Frame-Options X-Robots-Tag Referrer-Policy; do
  verifier "entête $h" 1 "$(grep -ci "^$h:" <<<"$H")"
done

echo
if [ "$KO" -eq 0 ]; then echo "Tous les essais sont OK."; else echo "$KO essai(s) KO."; fi
exit "$KO"
