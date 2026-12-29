#!/usr/bin/env bash
# Access tests of the partothèque on the LOCAL site (DDEV) — see SECURITY.md.
#
# Snapshots the database, creates 2 concerts (active / inactive), 2 pieces,
# publishes 2 existing sheets and creates 3 test accounts, runs the HTTP tests,
# then RESTORES the database in every case.
# Requirements: local site started (ddev start) with at least 2 sheets.
# Usage (in partitions/): bash scripts/test-access.sh

set -u
cd "$(dirname "$0")/.."

B=$(ddev describe -j 2>/dev/null | grep -o '"primary_url": *"[^"]*"' | head -1 | cut -d'"' -f4)
B=${B:-http://partotheque.ddev.site:30000}
TMP=private/tmp/test-access
SNAP=test-access-$(date +%s)
PASS='Zz-test-access-9'
KO=0

mkdir -p "$TMP"
echo "Site: $B"
ddev snapshot --name="$SNAP" >/dev/null || { echo "Snapshot failed, stopping."; exit 1; }
restore() {
  ddev snapshot restore "$SNAP" >/dev/null 2>&1 && ddev drush cr >/dev/null 2>&1
  ddev snapshot --cleanup --name="$SNAP" -y >/dev/null 2>&1
  rm -rf "$TMP"
  echo "Database restored."
}
trap restore EXIT

URLS=$(ddev drush php:eval '
use Drupal\taxonomy\Entity\Term; use Drupal\node\Entity\Node; use Drupal\user\Entity\User;
$s = \Drupal::entityTypeManager()->getStorage("media");
$ids = array_values($s->getQuery()->accessCheck(FALSE)->condition("bundle", "sheet")->range(0, 2)->execute());
if (count($ids) < 2) { echo "MISSING"; return; }
$on = Term::create(["vid" => "concert", "name" => "ZZ active", "field_date" => date("Y-m-d", strtotime("+30 days")), "field_active" => 1]); $on->save();
$off = Term::create(["vid" => "concert", "name" => "ZZ inactive", "field_date" => date("Y-m-d", strtotime("+60 days")), "field_active" => 0]); $off->save();
$p1 = Node::create(["type" => "piece", "title" => "ZZ Visible", "field_concerts" => [$on->id()]]); $p1->save();
$p2 = Node::create(["type" => "piece", "title" => "ZZ Hidden", "field_concerts" => [$off->id()]]); $p2->save();
$u = \Drupal::service("file_url_generator");
foreach ([$ids[0] => $p1, $ids[1] => $p2] as $mid => $p) {
  $m = $s->load($mid); $m->set("field_piece", $p->id()); $m->setPublished(); $m->save();
  echo $mid, " ", $u->generateString($m->field_media_document->entity->getFileUri()), "\n";
}
foreach (["zz_musician" => "musician", "zz_archivist" => "archivist", "zz_admin" => "administrator"] as $n => $r) {
  User::create(["name" => $n, "mail" => "$n@example.invalid", "pass" => "'"$PASS"'", "status" => 1, "roles" => [$r]])->save();
}')
if [ "$URLS" = "MISSING" ] || [ -z "$URLS" ]; then echo "The local database needs at least 2 sheets."; exit 1; fi
read -r M1 U1 <<<"$(sed -n 1p <<<"$URLS")"
read -r M2 U2 <<<"$(sed -n 2p <<<"$URLS")"

check() { # label, expected, actual
  if [ "$3" = "$2" ]; then echo "  OK  $1 ($3)"; else echo "  KO  $1: expected $2, got $3"; KO=$((KO + 1)); fi
}
code() { curl -s -o /dev/null -w '%{http_code}' "$@"; }
login() {
  local J="$TMP/$1.jar" FB
  FB=$(curl -s -c "$J" "$B/login" | grep -o 'name="form_build_id" value="[^"]*"' | cut -d'"' -f4)
  curl -s -b "$J" -c "$J" -o /dev/null --data-urlencode "name=$1" --data-urlencode "pass=$PASS" \
    --data-urlencode "form_build_id=$FB" --data-urlencode form_id=user_login_form --data-urlencode "op=Se connecter" "$B/login"
  echo "$J"
}

echo "Anonymous"
# 403 page = login page (system.site page.403): form shown with a 403.
check "home: access denied" 403 "$(code "$B/")"
check "home: login form shown" 1 "$(curl -s "$B/" | grep -c 'id="user-login-form"')"
check "PDF refused" 403 "$(code "$B$U1")"
check "zip refused" 403 "$(code -X POST -d "ids[]=$M1" "$B/sheets/zip")"
check "installer blocked" 403 "$(code "$B/core/install.php")"
check "old /user/login gone" 404 "$(code "$B/user/login")"

echo "Musician"
J=$(login zz_musician)
check "PDF of an active concert" 200 "$(code -b "$J" "$B$U1")"
check "PDF of an inactive concert refused" 403 "$(code -b "$J" "$B$U2")"
PAGE=$(curl -s -b "$J" "$B/sheets?concert=All")
check "list: hidden sheet absent" 0 "$(grep -c "data-media=\"$M2\"\|value=\"$M2\" aria-label" <<<"$PAGE")"
TOK=$(grep -o 'name="token" value="[^"]*"' <<<"$PAGE" | cut -d'"' -f4)
curl -s -b "$J" -o "$TMP/z.zip" -X POST --data-urlencode "token=$TOK" -d "ids[]=$M1&ids[]=$M2" "$B/sheets/zip"
NB=$(ddev exec "php -r '\$z = new ZipArchive; echo \$z->open(\"$TMP/z.zip\") === TRUE ? \$z->numFiles : -1;'")
check "zip: only the visible sheet" 1 "$NB"
check "zip without token refused" 303 "$(code -b "$J" -X POST -d "ids[]=$M1" "$B/sheets/zip")"
for p in /manage/upload /manage/import /manage/folder /manage/musicians/import /manage/shares /manage/sections \
  "/manage/sheets/delete?ids[]=$M1" "/manage/sheets/edit?ids[]=$M1" /admin/people "/media/$M1/edit" /user/1; do
  check "management refused $p" 403 "$(code -b "$J" "$B$p")"
done

echo "Archivist"
J=$(login zz_archivist)
for p in /manage/import /manage/folder /manage/shares /programs "/manage/sheets/edit?ids[]=$M1"; do
  check "access $p" 200 "$(code -b "$J" "$B$p")"
done
check "accounts refused" 403 "$(code -b "$J" "$B/manage/musicians/import")"
check "PDF of an inactive concert (archivist)" 200 "$(code -b "$J" "$B$U2")"

echo "Administrator"
# admin_link_only setting: the password is refused, right or wrong, with the
# same message (the form never tells whether the password is right).
if ddev drush php:eval 'echo (int) !empty(\Drupal\Core\Site\Settings::get("partotheque", [])["admin_link_only"]);' | grep -q 1; then
  J=$(login zz_admin)
  check "password login refused" 403 "$(code -b "$J" "$B/manage/musicians")"
  for pw in "$PASS" wrong; do
    FB=$(curl -s -c "$TMP/a.jar" "$B/login" | grep -o 'name="form_build_id" value="[^"]*"' | cut -d'"' -f4)
    check "link-only message ($pw)" 1 "$(curl -s -b "$TMP/a.jar" --data-urlencode name=zz_admin --data-urlencode "pass=$pw" \
      --data-urlencode "form_build_id=$FB" --data-urlencode form_id=user_login_form --data-urlencode "op=Se connecter" "$B/login" \
      | grep -c 'seulement par un lien')"
  done
else
  J=$(login zz_admin)
  check "password login" 200 "$(code -b "$J" "$B/manage/musicians")"
fi

echo "Headers"
H=$(curl -s -D - -o /dev/null -b "$J" "$B/")
for h in X-Content-Type-Options X-Frame-Options X-Robots-Tag Referrer-Policy; do
  check "header $h" 1 "$(grep -ci "^$h:" <<<"$H")"
done

echo
if [ "$KO" -eq 0 ]; then echo "All tests OK."; else echo "$KO test(s) KO."; fi
exit "$KO"
