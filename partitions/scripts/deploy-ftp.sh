#!/usr/bin/env bash
# Deploy a tagged version of the partothèque to a shared host over FTP (lftp), without SSH.
# Run `scripts/deploy-ftp.sh --help` for usage.

set -euo pipefail

PROJECT="$(cd "$(dirname "$0")/.." && pwd)"
CONF="$PROJECT/scripts/deploy-ftp.local.conf"

usage() {
  cat <<'EOF'
Usage:
  scripts/deploy-ftp.sh install TAG --settings FILE [--dry-run] [--force]
  scripts/deploy-ftp.sh update TAG [--with-settings] [--dry-run] [--force]
  scripts/deploy-ftp.sh version
  scripts/deploy-ftp.sh --help

Only a git tag is deployed, never the working copy: the tag is extracted
(git archive) into .deploy/TAG/, its dependencies installed there
(composer install --no-dev, in DDEV), and that folder is uploaded. A VERSION
file (tag, commit, date) is written next to web/ on the host, last.

Commands:
  install    First upload: code (config/, vendor/, web/, composer.json,
             composer.lock), the production settings FILE uploaded as
             web/sites/default/settings.local.php, logo and favicon (top level
             of the local web/sites/default/files/), creates private/tmp/,
             then makes settings.php, settings.local.php (444) and
             web/sites/default (555) read-only. The database is imported
             separately (phpMyAdmin). Refused if a version is already there.
  update     Code and configuration only. Files absent from the tag are
             deleted on the server too. Never touches private/ nor
             web/sites/default/ (settings, uploaded files), nor the database.
             Shows the installed version; refused if TAG is that version or
             older. While it uploads, an UPDATING file next to web/ closes
             the site (503, see settings.php); it is removed at the end. If
             the upload stops, the site stays closed and the next run offers
             to finish (same TAG) or go back (previous TAG): both allowed
             without --force, the database being untouched.
  version    Show the version installed on the host.

Options:
  --settings FILE   (install) production settings.local.php to upload.
  --with-settings   (update) also upload web/sites/default/settings.php,
                    reopening its permissions for the transfer.
  --dry-run         Show what would be uploaded or deleted; change nothing.
  --force           Skip the version checks (reinstall, downgrade).
  -h, --help        Show this help.

Configuration: scripts/deploy-ftp.local.conf (ignored by git), copied from
scripts/deploy-ftp.example.conf: FTP_HOST, FTP_USER, FTP_DIR, FTP_TLS.
The password is asked each time (or read from FTP_PASSWORD), never stored.

Requirements: git, lftp (macOS: brew install lftp), DDEV running.
EOF
  exit "${1:-0}"
}

fail() {
  echo "Error: $*" >&2
  exit 1
}

COMMAND="${1:-}"
case "$COMMAND" in
  install|update) shift; TAG="${1:-}"; [ -n "$TAG" ] && [ "${TAG#-}" = "$TAG" ] || usage 1; shift ;;
  version) shift ;;
  -h|--help) usage 0 ;;
  *) usage 1 ;;
esac
DRY_RUN=""
SETTINGS=""
WITH_SETTINGS=""
FORCE=""
while [ $# -gt 0 ]; do
  case "$1" in
    --dry-run) DRY_RUN="--dry-run" ;;
    --settings) SETTINGS="${2:-}"; shift ;;
    --with-settings) WITH_SETTINGS=1 ;;
    --force) FORCE=1 ;;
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

# Checks before connecting.
if [ "$COMMAND" != version ]; then
  git -C "$PROJECT" rev-parse --verify --quiet "refs/tags/$TAG" >/dev/null \
    || fail "no tag $TAG (git tag -l lists them; create one with git tag -a)."
  COMMIT="$(git -C "$PROJECT" rev-parse "$TAG^{commit}")"
  # The project folder inside the repository (e.g. "partitions/").
  PREFIX="$(git -C "$PROJECT" rev-parse --show-prefix)"
  TOP="$(git -C "$PROJECT" rev-parse --show-toplevel)"
  git -C "$PROJECT" cat-file -e "$TAG:${PREFIX}composer.lock" 2>/dev/null \
    || fail "tag $TAG has no ${PREFIX}composer.lock."
fi
if [ "$COMMAND" = install ]; then
  [ -n "$SETTINGS" ] && [ -f "$SETTINGS" ] || fail "install needs --settings FILE (production settings.local.php)."
  ! grep -q "TO_FILL" "$SETTINGS" || fail "$SETTINGS still contains TO_FILL placeholders."
fi

if [ -z "${FTP_PASSWORD:-}" ]; then
  read -r -s -p "FTP password for $FTP_USER: " FTP_PASSWORD
  echo
fi
# lftp reads it from the environment (--env-password): it never shows in the process list.
export LFTP_PASSWORD="$FTP_PASSWORD"

TMP="$(mktemp -d "${TMPDIR:-/tmp}/deploy-ftp.XXXXXX")"
trap 'rm -rf "$TMP"' EXIT

# Connection commands shared by every lftp session.
connect() {
  echo "set cmd:fail-exit yes"
  echo "set net:max-retries 3"
  echo "set net:timeout 30"
  if [ "$FTP_TLS" = yes ]; then
    echo "set ftp:ssl-force yes"
    echo "set ftp:ssl-protect-data yes"
  fi
  echo "open --env-password -u $FTP_USER ftp://$FTP_HOST"
}

# Content of a small file next to web/ on the host, empty if absent.
remote_cat() {
  { connect; echo "set cmd:fail-exit no"; echo "cat $FTP_DIR/$1"; echo "bye"; } > "$TMP/read.lftp"
  lftp -f "$TMP/read.lftp" 2>/dev/null || true
}
field() {
  printf '%s\n' "$1" | sed -n "s/^$2=//p" | head -n 1
}

INSTALLED="$(remote_cat VERSION)"
INSTALLED_TAG="$(field "$INSTALLED" tag)"
INSTALLED_COMMIT="$(field "$INSTALLED" commit)"
if [ -n "$INSTALLED_TAG" ]; then
  echo "Installed: $INSTALLED_TAG ($(field "$INSTALLED" date), commit ${INSTALLED_COMMIT:0:10})"
else
  echo "Installed: no version found on the host."
fi
# UPDATING: left by an update that stopped before the end (site closed, 503).
UPDATING="$(remote_cat UPDATING)"
STOPPED_FROM="$(field "$UPDATING" from)"
STOPPED_TO="$(field "$UPDATING" to)"
if [ -n "$UPDATING" ]; then
  echo "WARNING: an update from ${STOPPED_FROM:-?} to ${STOPPED_TO:-?} stopped before the end; the site is closed (503)."
  echo "  Finish it:   scripts/deploy-ftp.sh update ${STOPPED_TO:-TAG}"
  echo "  Or go back:  scripts/deploy-ftp.sh update ${STOPPED_FROM:-TAG}  (the database was not touched)"
fi
[ "$COMMAND" = version ] && exit 0
echo "To deploy: $TAG (commit ${COMMIT:0:10})"

# Version checks. After a stopped update, the two versions it was between are allowed.
RESUME=""
if [ -n "$UPDATING" ] && { [ "$TAG" = "$STOPPED_TO" ] || [ "$TAG" = "$STOPPED_FROM" ]; }; then
  RESUME=1
fi
if [ -z "$FORCE" ] && [ -z "$RESUME" ]; then
  [ -z "$UPDATING" ] || fail "finish ($STOPPED_TO) or undo ($STOPPED_FROM) the stopped update first (or --force)."
  if [ "$COMMAND" = install ] && [ -n "$INSTALLED_TAG" ]; then
    fail "a version is already installed: use update (or --force to reinstall)."
  fi
  if [ "$COMMAND" = update ]; then
    [ -n "$INSTALLED_TAG" ] || fail "no VERSION on the host: install first (or --force)."
    [ "$INSTALLED_COMMIT" != "$COMMIT" ] || fail "$TAG is already installed (--force to upload it again)."
    if git -C "$PROJECT" cat-file -e "$INSTALLED_COMMIT^{commit}" 2>/dev/null; then
      git -C "$PROJECT" merge-base --is-ancestor "$INSTALLED_COMMIT" "$COMMIT" \
        || fail "$TAG does not contain the installed version $INSTALLED_TAG (older or diverging; --force to deploy anyway)."
    else
      fail "installed commit $INSTALLED_COMMIT unknown locally (git fetch --tags; or --force)."
    fi
  fi
fi

# Build: the tag's files, then its dependencies.
BUILD_REL=".deploy/$TAG"
BUILD="$PROJECT/$BUILD_REL"
rm -rf "$BUILD"
mkdir -p "$BUILD"
git -C "$TOP" archive --format=tar "$TAG:${PREFIX%/}" | tar -x -C "$BUILD"
echo "Installing dependencies of $TAG (composer install --no-dev)…"
(cd "$PROJECT" && ddev exec -d "/var/www/html/$BUILD_REL" \
  composer install --no-dev --no-interaction --no-progress --optimize-autoloader --quiet) \
  || fail "composer install failed in $BUILD_REL."
[ -f "$BUILD/vendor/autoload.php" ] && [ -f "$BUILD/web/core/lib/Drupal.php" ] \
  || fail "vendor/ or web/core/ missing in $BUILD_REL."
[ ! -d "$BUILD/vendor/phpstan" ] || fail "$BUILD_REL/vendor contains development tools."
printf 'tag=%s\ncommit=%s\ndate=%s\n' "$TAG" "$COMMIT" "$(date -u +%Y-%m-%dT%H:%M:%SZ)" > "$BUILD/VERSION"
# Kept from a stopped update: "from" stays the version the database matches.
printf 'from=%s\nto=%s\n' "${STOPPED_FROM:-${INSTALLED_TAG:-none}}" "$TAG" > "$TMP/UPDATING"

# Never uploaded, wherever they are.
COMMON="-X .DS_Store -X .git/ -X .gitignore -X .ddev/"
# Parallel transfers, server permissions left alone.
MIRROR="mirror -R $DRY_RUN --no-perms --parallel=4 --verbose=1 $COMMON"
DELETE=""
[ "$COMMAND" = update ] && DELETE="--delete"

{
  connect
  [ -n "$DRY_RUN" ] || echo "mkdir -p -f $FTP_DIR"
  echo "cd $FTP_DIR"
  # Update: site closed (503, see settings.php) while the code is half old, half new.
  [ "$COMMAND" = update ] && [ -z "$DRY_RUN" ] && echo "put \"$TMP/UPDATING\" -o UPDATING"

  echo "$MIRROR $DELETE \"$BUILD/config\" config"
  echo "$MIRROR $DELETE \"$BUILD/vendor\" vendor"
  # web/ without web/sites/default/ (settings, uploaded files), handled below.
  echo "$MIRROR $DELETE -x ^sites/default/ -x ^sites/simpletest/ \"$BUILD/web\" web"
  [ -n "$DRY_RUN" ] || echo "put -O . \"$BUILD/composer.json\" \"$BUILD/composer.lock\""

  if [ "$COMMAND" = install ]; then
    echo "$MIRROR -x ^files/ -x ^settings\\.local\\.php\$ -x ^settings\\.ddev\\.php\$ \"$BUILD/web/sites/default\" web/sites/default"
    # Logo and favicon (not in git): top level of the local files/, without generated subfolders.
    if [ -d "$PROJECT/web/sites/default/files" ]; then
      echo "$MIRROR --no-recursion -x ^\\.htaccess\$ \"$PROJECT/web/sites/default/files\" web/sites/default/files"
    fi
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
    echo "put \"$BUILD/web/sites/default/settings.php\" -o web/sites/default/settings.php"
    echo "chmod 444 web/sites/default/settings.php"
    echo "chmod 555 web/sites/default"
  fi
  # Last: only a complete upload records the new version.
  [ -n "$DRY_RUN" ] || echo "put \"$BUILD/VERSION\" -o VERSION"
  [ "$COMMAND" = update ] && [ -z "$DRY_RUN" ] && echo "rm -f UPDATING"
  echo "bye"
} > "$TMP/deploy.lftp"

echo "$COMMAND $TAG${DRY_RUN:+ (dry run)} to $FTP_USER@$FTP_HOST:$FTP_DIR"
lftp -f "$TMP/deploy.lftp" || {
  echo >&2
  echo "Upload interrupted." >&2
  if [ "$COMMAND" = update ] && [ -z "$DRY_RUN" ]; then
    echo "The site stays closed (503) until the update is finished or undone; the database was not touched." >&2
    echo "  Finish it:   scripts/deploy-ftp.sh update $TAG" >&2
    echo "  Or go back:  scripts/deploy-ftp.sh update ${STOPPED_FROM:-$INSTALLED_TAG}" >&2
  else
    echo "Run the same command again: only the missing or different files are sent." >&2
  fi
  exit 1
}

if [ -z "$DRY_RUN" ]; then
  echo
  echo "Upload of $TAG finished. Next steps in the browser (see INSTALL.md):"
  if [ "$COMMAND" = install ]; then
    echo "  import the database (phpMyAdmin), then check the site."
  else
    echo "  /update.php, configuration import, clear caches, leave maintenance mode."
  fi
  echo "The installed version is shown in Reports > Status report."
fi
