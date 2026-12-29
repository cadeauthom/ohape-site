#!/usr/bin/env bash
# Envoi de la partothèque sur l'hébergement par FTP (lftp), sans SSH.
#
#   scripts/deploy-ftp.sh installation --reglages CHEMIN [--dry-run]
#   scripts/deploy-ftp.sh mise-a-jour [--avec-settings] [--dry-run]
#
# installation : premier envoi. Code, configuration, réglages de production
#   (fichier CHEMIN, envoyé sous web/sites/default/settings.local.php), logo et
#   favicon (fichiers du premier niveau de web/sites/default/files/), dossiers
#   private/ et private/tmp/, puis droits en lecture seule. La base s'importe à
#   part (phpMyAdmin).
# mise-a-jour : code et configuration seulement ; les fichiers supprimés en
#   local le sont aussi en ligne. Jamais : private/, web/sites/default/
#   (réglages et fichiers envoyés). --avec-settings renvoie aussi settings.php.
# --dry-run : affiche ce qui serait envoyé ou supprimé, sans rien changer.
#
# Hôte, utilisateur et dossier : scripts/deploy-ftp.local.conf (ignoré par git),
# sur le modèle de scripts/deploy-ftp.exemple.conf. Le mot de passe est demandé
# à chaque fois (ou variable FTP_MOT_DE_PASSE), jamais écrit dans un fichier.
# Prérequis : lftp (macOS : brew install lftp), et `ddev composer install --no-dev`.

set -euo pipefail

PROJET="$(cd "$(dirname "$0")/.." && pwd)"
CONF="$PROJET/scripts/deploy-ftp.local.conf"

usage() {
  sed -n '4,5p' "$0" | sed 's/^# *//'
  exit 1
}

MODE="${1:-}"
[ "$MODE" = installation ] || [ "$MODE" = mise-a-jour ] || usage
shift
ESSAI=""
REGLAGES=""
AVEC_SETTINGS=""
while [ $# -gt 0 ]; do
  case "$1" in
    --dry-run) ESSAI="--dry-run" ;;
    --reglages) REGLAGES="${2:-}"; shift ;;
    --avec-settings) AVEC_SETTINGS=1 ;;
    *) usage ;;
  esac
  shift
done

command -v lftp >/dev/null || { echo "lftp introuvable (macOS : brew install lftp)." >&2; exit 1; }
[ -f "$CONF" ] || { echo "Créer $CONF sur le modèle de scripts/deploy-ftp.exemple.conf." >&2; exit 1; }
# shellcheck source=/dev/null
. "$CONF"
: "${FTP_HOTE:?FTP_HOTE manquant dans $CONF}"
: "${FTP_UTILISATEUR:?FTP_UTILISATEUR manquant dans $CONF}"
: "${FTP_DOSSIER:?FTP_DOSSIER manquant dans $CONF}"
FTP_TLS="${FTP_TLS:-oui}"

# Contrôles avant envoi.
[ -f "$PROJET/vendor/autoload.php" ] && [ -f "$PROJET/web/core/lib/Drupal.php" ] \
  || { echo "vendor/ ou web/core/ absent : lancer ddev composer install --no-dev." >&2; exit 1; }
if [ -d "$PROJET/vendor/phpstan" ] || [ -d "$PROJET/vendor/drupal/coder" ]; then
  echo "vendor/ contient les outils de développement : lancer d'abord ddev composer install --no-dev." >&2
  [ -n "$ESSAI" ] || exit 1
fi
if [ "$MODE" = installation ]; then
  [ -n "$REGLAGES" ] && [ -f "$REGLAGES" ] || { echo "installation : --reglages CHEMIN du settings.local.php de production." >&2; exit 1; }
  if grep -q "A_REMPLIR" "$REGLAGES"; then
    echo "$REGLAGES contient encore des A_REMPLIR." >&2
    exit 1
  fi
fi

if [ -z "${FTP_MOT_DE_PASSE:-}" ]; then
  read -r -s -p "Mot de passe FTP de $FTP_UTILISATEUR : " FTP_MOT_DE_PASSE
  echo
fi
# lftp le lit dans l'environnement (--env-password) : il n'apparaît pas dans la liste des processus.
export LFTP_PASSWORD="$FTP_MOT_DE_PASSE"

# Fichiers jamais envoyés, où qu'ils soient.
COMMUNS="-X .DS_Store -X .git/ -X .gitignore -X .ddev/"
# Mise en parallèle, sans toucher aux droits du serveur.
MIROIR="mirror -R $ESSAI --no-perms --parallel=4 --verbose=1 $COMMUNS"
SUPPRIMER=""
[ "$MODE" = mise-a-jour ] && SUPPRIMER="--delete"

{
  echo "set cmd:fail-exit yes"
  echo "set net:max-retries 3"
  echo "set net:timeout 30"
  if [ "$FTP_TLS" = oui ]; then
    echo "set ftp:ssl-force yes"
    echo "set ftp:ssl-protect-data yes"
  fi
  echo "open --env-password -u $FTP_UTILISATEUR ftp://$FTP_HOTE"
  [ -n "$ESSAI" ] || echo "mkdir -p -f $FTP_DOSSIER"
  echo "cd $FTP_DOSSIER"

  echo "$MIROIR $SUPPRIMER \"$PROJET/config\" config"
  echo "$MIROIR $SUPPRIMER \"$PROJET/vendor\" vendor"
  # web/ sans web/sites/default/ (réglages, fichiers envoyés par le site), traité à part.
  echo "$MIROIR $SUPPRIMER -x ^sites/default/ -x ^sites/simpletest/ \"$PROJET/web\" web"
  if [ -z "$ESSAI" ]; then
    echo "put -O . \"$PROJET/composer.json\" \"$PROJET/composer.lock\""
  fi

  if [ "$MODE" = installation ]; then
    echo "$MIROIR -x ^files/ -x ^settings\\.local\\.php\$ -x ^settings\\.ddev\\.php\$ \"$PROJET/web/sites/default\" web/sites/default"
    # Logo et favicon : premier niveau de files/, sans les sous-dossiers générés (css, js, styles…).
    echo "$MIROIR --no-recursion -x ^\\.htaccess\$ \"$PROJET/web/sites/default/files\" web/sites/default/files"
    if [ -z "$ESSAI" ]; then
      echo "put \"$REGLAGES\" -o web/sites/default/settings.local.php"
      echo "mkdir -p -f private/tmp"
      echo "chmod 444 web/sites/default/settings.php web/sites/default/settings.local.php"
      echo "chmod 555 web/sites/default"
    fi
  elif [ -n "$AVEC_SETTINGS" ] && [ -z "$ESSAI" ]; then
    # Le dossier et le fichier sont en lecture seule : ouverts le temps de l'envoi.
    echo "chmod 755 web/sites/default"
    echo "chmod 644 web/sites/default/settings.php"
    echo "put \"$PROJET/web/sites/default/settings.php\" -o web/sites/default/settings.php"
    echo "chmod 444 web/sites/default/settings.php"
    echo "chmod 555 web/sites/default"
  fi
  echo "bye"
} > "${TMPDIR:-/tmp}/deploy-ftp.$$.lftp"
trap 'rm -f "${TMPDIR:-/tmp}/deploy-ftp.$$.lftp"' EXIT

echo "$MODE${ESSAI:+ (essai)} vers $FTP_UTILISATEUR@$FTP_HOTE:$FTP_DOSSIER"
lftp -f "${TMPDIR:-/tmp}/deploy-ftp.$$.lftp"

if [ -z "$ESSAI" ]; then
  echo
  echo "Envoi terminé. À faire dans le navigateur (partitions/README.md) :"
  if [ "$MODE" = installation ]; then
    echo "  importer la base (phpMyAdmin), puis vérifier le site (§2, étapes 6 à 8)."
  else
    echo "  /update.php, import de la configuration, vider les caches, fin du mode maintenance (§7)."
  fi
fi
