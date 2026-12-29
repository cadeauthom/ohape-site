#!/usr/bin/env bash
# Deploy the partothèque to a shared host over FTP (lftp), without SSH.
# Run `scripts/deploy-ftp.sh --help` for usage.

set -euo pipefail

PROJECT="$(cd "$(dirname "$0")/.." && pwd)"
CONF="$PROJECT/scripts/deploy-ftp.local.conf"

usage() {
  cat <<'EOF'
Usage:
  scripts/deploy-ftp.sh install --settings FILE [--dry-run]
  scripts/deploy-ftp.sh update [--with-settings] [--dry-run]
  scripts/deploy-ftp.sh --help

Commands:
  install    First upload: code (config/, vendor/, web/, composer.json,
             composer.lock), the production settings FILE uploaded as
             web/sites/default/settings.local.php, logo and favicon (top level
             of web/sites/default/files/), creates private/tmp/, then makes
             settings.php, settings.local.php (444) and web/sites/default (555)
             read-only. The database is imported separately (phpMyAdmin).
  update     Code and configuration only. Files deleted locally are deleted
             on the server too. Never touches private/ nor web/sites/default/
             (settings, uploaded files).

Options:
  --settings FILE   (install) production settings.local.php to upload.
  --with-settings   (update) also upload web/sites/default/settings.php,
                    reopening its permissions for the transfer.
  --dry-run         Show what would be uploaded or deleted; change nothing.
  -h, --help        Show this help.

Configuration: scripts/deploy-ftp.local.conf (ignored by git), copied from
scripts/deploy-ftp.example.conf: FTP_HOST, FTP_USER, FTP_DIR, FTP_TLS.
The password is asked each time (or read from FTP_PASSWORD), never stored.

Requirements: lftp (macOS: brew install lftp), and run
`ddev composer install --no-dev` first.
EOF
  exit "${1:-0}"
}

fail() {
  echo "Error: $*" >&2
  exit 1
}

COMMAND="${1:-}"
case "$COMMAND" in
  install|update) shift ;;
  -h|--help) usage 0 ;;
  *) usage 1 ;;
esac
DRY_RUN=""
SETTINGS=""
WITH_SETTINGS=""
while [ $# -gt 0 ]; do
  case "$1" in
    --dry-run) DRY_RUN="--dry-run" ;;
    --settings) SETTINGS="${2:-}"; shift ;;
    --with-settings) WITH_SETTINGS=1 ;;
    -h|--help) usage 0 ;;
    *) echo "Unknown option: $1" >&2; usage 1 ;;
  esac
  shift
done

command -v lftp >/dev/null || fail "lftp not found (macOS: brew install lftp)."
[ -f "$CONF" ] || fail "create $CONF from scripts/deploy-ftp.example.conf."
# shellcheck source=/dev/null
. "$CONF"
: "${FTP_HOST:?FTP_HOST missing in $CONF}"
: "${FTP_USER:?FTP_USER missing in $CONF}"
: "${FTP_DIR:?FTP_DIR missing in $CONF}"
FTP_TLS="${FTP_TLS:-yes}"

# Checks before uploading anything.
[ -f "$PROJECT/vendor/autoload.php" ] && [ -f "$PROJECT/web/core/lib/Drupal.php" ] \
  || fail "vendor/ or web/core/ missing: run ddev composer install --no-dev."
if [ -d "$PROJECT/vendor/phpstan" ] || [ -d "$PROJECT/vendor/drupal/coder" ]; then
  echo "vendor/ contains development tools: run ddev composer install --no-dev first." >&2
  [ -n "$DRY_RUN" ] || exit 1
fi
if [ "$COMMAND" = install ]; then
  [ -n "$SETTINGS" ] && [ -f "$SETTINGS" ] || fail "install needs --settings FILE (production settings.local.php)."
  ! grep -q "A_REMPLIR" "$SETTINGS" || fail "$SETTINGS still contains A_REMPLIR placeholders."
fi

if [ -z "${FTP_PASSWORD:-}" ]; then
  read -r -s -p "FTP password for $FTP_USER: " FTP_PASSWORD
  echo
fi
# lftp reads it from the environment (--env-password): it never shows in the process list.
export LFTP_PASSWORD="$FTP_PASSWORD"

# Never uploaded, wherever they are.
COMMON="-X .DS_Store -X .git/ -X .gitignore -X .ddev/"
# Parallel transfers, server permissions left alone.
MIRROR="mirror -R $DRY_RUN --no-perms --parallel=4 --verbose=1 $COMMON"
DELETE=""
[ "$COMMAND" = update ] && DELETE="--delete"

SCRIPT="${TMPDIR:-/tmp}/deploy-ftp.$$.lftp"
trap 'rm -f "$SCRIPT"' EXIT
{
  echo "set cmd:fail-exit yes"
  echo "set net:max-retries 3"
  echo "set net:timeout 30"
  if [ "$FTP_TLS" = yes ]; then
    echo "set ftp:ssl-force yes"
    echo "set ftp:ssl-protect-data yes"
  fi
  echo "open --env-password -u $FTP_USER ftp://$FTP_HOST"
  [ -n "$DRY_RUN" ] || echo "mkdir -p -f $FTP_DIR"
  echo "cd $FTP_DIR"

  echo "$MIRROR $DELETE \"$PROJECT/config\" config"
  echo "$MIRROR $DELETE \"$PROJECT/vendor\" vendor"
  # web/ without web/sites/default/ (settings, uploaded files), handled below.
  echo "$MIRROR $DELETE -x ^sites/default/ -x ^sites/simpletest/ \"$PROJECT/web\" web"
  [ -n "$DRY_RUN" ] || echo "put -O . \"$PROJECT/composer.json\" \"$PROJECT/composer.lock\""

  if [ "$COMMAND" = install ]; then
    echo "$MIRROR -x ^files/ -x ^settings\\.local\\.php\$ -x ^settings\\.ddev\\.php\$ \"$PROJECT/web/sites/default\" web/sites/default"
    # Logo and favicon: top level of files/, without generated subfolders (css, js, styles…).
    echo "$MIRROR --no-recursion -x ^\\.htaccess\$ \"$PROJECT/web/sites/default/files\" web/sites/default/files"
    if [ -z "$DRY_RUN" ]; then
      echo "put \"$SETTINGS\" -o web/sites/default/settings.local.php"
      echo "mkdir -p -f private/tmp"
      echo "chmod 444 web/sites/default/settings.php web/sites/default/settings.local.php"
      echo "chmod 555 web/sites/default"
    fi
  elif [ -n "$WITH_SETTINGS" ] && [ -z "$DRY_RUN" ]; then
    # The folder and the file are read-only: opened for the transfer only.
    echo "chmod 755 web/sites/default"
    echo "chmod 644 web/sites/default/settings.php"
    echo "put \"$PROJECT/web/sites/default/settings.php\" -o web/sites/default/settings.php"
    echo "chmod 444 web/sites/default/settings.php"
    echo "chmod 555 web/sites/default"
  fi
  echo "bye"
} > "$SCRIPT"

echo "$COMMAND${DRY_RUN:+ (dry run)} to $FTP_USER@$FTP_HOST:$FTP_DIR"
lftp -f "$SCRIPT"

if [ -z "$DRY_RUN" ]; then
  echo
  echo "Upload finished. Next steps in the browser (see INSTALL.md):"
  if [ "$COMMAND" = install ]; then
    echo "  import the database (phpMyAdmin), then check the site."
  else
    echo "  /update.php, configuration import, clear caches, leave maintenance mode."
  fi
fi
