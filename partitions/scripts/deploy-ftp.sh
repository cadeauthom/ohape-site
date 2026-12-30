#!/usr/bin/env bash
# Deploy a tagged version of the partothèque to a shared host over FTP (lftp), without SSH.
# Run `scripts/deploy-ftp.sh --help` for usage.

set -euo pipefail

PROJECT="$(cd "$(dirname "$0")/.." && pwd)"
# Production files of the orchestra, never versioned (prod/ is ignored by git):
# prod/partitions/ at the top of the repository, next to partitions/.
PROD="$(cd "$PROJECT/.." && pwd)/prod/$(basename "$PROJECT")"

usage() {
  cat <<'EOF'
Usage:
  scripts/deploy-ftp.sh init
  scripts/deploy-ftp.sh install TAG [--settings FILE] [--dry-run] [--force]
  scripts/deploy-ftp.sh update TAG [--with-settings] [--dry-run] [--force]
  scripts/deploy-ftp.sh settings [FILE] [--dry-run]
  scripts/deploy-ftp.sh version
  scripts/deploy-ftp.sh --help
  Connection options, for every command: [--host HOST] [--user USER] [--dir DIR] [--no-tls]
  Production folder, for every command: [--prod DIR]

The production files of the orchestra are kept together, outside git, in
prod/partitions/ at the top of the repository (or --prod DIR):
  settings.local.php   production settings (database, hash_salt, identity),
                       uploaded as web/sites/default/settings.local.php;
  logo.png, favicon.png  the files named by 'logo' and 'favicon' in it;
  deploy-ftp.conf      FTP_HOST, FTP_USER, FTP_DIR, FTP_TLS.
`init` creates the folder from the templates.

Only a git tag is deployed, never the working copy: the tag is extracted
(git archive) into .deploy/TAG/, its dependencies installed there
(composer install --no-dev, in DDEV), and that folder is uploaded. A VERSION
file (tag, commit, date) is written next to web/ on the host, last. A version
is a tag AND its commit: if the tag is moved to another commit, it is no longer
the version installed (the script says so and refuses to treat them as equal).

Commands:
  init       Creates the production folder: settings.local.php (from
             scaffold/settings.local.example.php), deploy-ftp.conf (from
             scripts/deploy-ftp.example.conf), and copies of the logo and
             favicon of the local site if any. Never overwrites a file. No FTP.
  install    First upload: code (config/, vendor/, web/, composer.json,
             composer.lock), the production settings uploaded as
             web/sites/default/settings.local.php, the logo and favicon they
             name (from the same folder), creates private/tmp/,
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
  settings   Production settings only (orchestra name, color, logo, contact,
             emails, database…): uploads the settings as web/sites/default/
             settings.local.php (permissions reopened for the transfer, then
             444/555 again), plus the logo and favicon they name (from the
             same folder). No code, no database. Then clear the caches
             (Configuration > Développement > Performances).
  version    Show the version installed on the host.

Options:
  --settings FILE   (install) production settings.local.php to upload
                    (default: settings.local.php of the production folder).
  --prod DIR        Production folder (default: prod/partitions/ at the top
                    of the repository).
  --with-settings   (update) also upload web/sites/default/settings.php,
                    reopening its permissions for the transfer.
  --dry-run         Show what would be uploaded or deleted; change nothing.
  --force           Skip the version checks (reinstall, downgrade).
  --host HOST       FTP server (else FTP_HOST of the configuration file).
  --user USER       FTP login (else FTP_USER).
  --dir DIR         Project folder on the host, the one containing web/
                    (else FTP_DIR).
  --no-tls          Plain FTP (else FTP_TLS, yes by default).
  -h, --help        Show this help.

Configuration: deploy-ftp.conf of the production folder (optional when --host,
--user and --dir are given; scripts/deploy-ftp.local.conf is still read if it
is missing): FTP_HOST, FTP_USER, FTP_DIR, FTP_TLS.
The password is asked each time (or read from FTP_PASSWORD), never stored.

Requirements: git, lftp (macOS: brew install lftp), DDEV running (not for init).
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
  settings) shift; if [ -n "${1:-}" ] && [ "${1#-}" = "$1" ]; then SETTINGS="$1"; shift; fi ;;
  init|version) shift ;;
  -h|--help) usage 0 ;;
  *) usage 1 ;;
esac
DRY_RUN=""
SETTINGS="${SETTINGS:-}"
OPT_HOST=""
OPT_USER=""
OPT_DIR=""
OPT_TLS=""
WITH_SETTINGS=""
FORCE=""
while [ $# -gt 0 ]; do
  case "$1" in
    --dry-run) DRY_RUN="--dry-run" ;;
    --settings) SETTINGS="${2:-}"; shift ;;
    --prod) PROD="${2:-}"; shift ;;
    --with-settings) WITH_SETTINGS=1 ;;
    --force) FORCE=1 ;;
    --host) OPT_HOST="${2:-}"; shift ;;
    --user) OPT_USER="${2:-}"; shift ;;
    --dir) OPT_DIR="${2:-}"; shift ;;
    --no-tls) OPT_TLS=no ;;
    -h|--help) usage 0 ;;
    *) echo "Unknown option: $1" >&2; usage 1 ;;
  esac
  shift
done

# init: the production folder from the templates, without overwriting anything.
if [ "$COMMAND" = init ]; then
  mkdir -p "$PROD"
  copy() { # source, target name
    if [ -e "$PROD/$2" ]; then
      echo "  kept     $PROD/$2"
    elif [ -f "$1" ]; then
      cp "$1" "$PROD/$2" && echo "  created  $PROD/$2"
    fi
  }
  echo "Production folder: $PROD"
  copy "$PROJECT/scaffold/settings.local.example.php" settings.local.php
  copy "$PROJECT/scripts/deploy-ftp.example.conf" deploy-ftp.conf
  for f in "$PROJECT"/web/sites/default/files/logo.* "$PROJECT"/web/sites/default/files/favicon.*; do
    [ -f "$f" ] && copy "$f" "$(basename "$f")"
  done
  chmod 600 "$PROD/settings.local.php" "$PROD/deploy-ftp.conf" 2>/dev/null || true
  TOP_DIR="$(cd "$PROJECT/.." && pwd)"
  if git -C "$TOP_DIR" rev-parse --git-dir >/dev/null 2>&1 && ! git -C "$TOP_DIR" check-ignore -q "$PROD/settings.local.php"; then
    echo "WARNING: $PROD is not ignored by git: add it to .gitignore before any commit." >&2
  fi
  echo "Next: fill in the TO_FILL values of settings.local.php and deploy-ftp.conf;"
  echo "the logo and favicon named in settings.local.php must be in this folder."
  exit 0
fi

SETTINGS="${SETTINGS:-$PROD/settings.local.php}"
CONF="$PROD/deploy-ftp.conf"
[ -f "$CONF" ] || CONF="$PROJECT/scripts/deploy-ftp.local.conf"

command -v lftp >/dev/null || fail "lftp not found (macOS: brew install lftp)."
FTP_HOST="" FTP_USER="" FTP_DIR="" FTP_TLS=""
if [ -f "$CONF" ]; then
  # shellcheck source=/dev/null
  . "$CONF"
fi
# The command line wins over the configuration file.
FTP_HOST="${OPT_HOST:-$FTP_HOST}"
FTP_USER="${OPT_USER:-$FTP_USER}"
FTP_DIR="${OPT_DIR:-$FTP_DIR}"
FTP_TLS="${OPT_TLS:-${FTP_TLS:-yes}}"
for v in FTP_HOST FTP_USER FTP_DIR; do
  [ -n "${!v}" ] && [ "${!v}" != TO_FILL ] \
    || fail "$v missing: --$(printf '%s' "${v#FTP_}" | tr 'A-Z' 'a-z') option or $PROD/deploy-ftp.conf (scripts/deploy-ftp.sh init)."
done

# Checks before connecting.
if [ "$COMMAND" = install ] || [ "$COMMAND" = update ]; then
  git -C "$PROJECT" rev-parse --verify --quiet "refs/tags/$TAG" >/dev/null \
    || fail "no tag $TAG (git tag -l lists them; create one with git tag -a)."
  COMMIT="$(git -C "$PROJECT" rev-parse "$TAG^{commit}")"
  # The project folder inside the repository (e.g. "partitions/").
  PREFIX="$(git -C "$PROJECT" rev-parse --show-prefix)"
  TOP="$(git -C "$PROJECT" rev-parse --show-toplevel)"
  git -C "$PROJECT" cat-file -e "$TAG:${PREFIX}composer.lock" 2>/dev/null \
    || fail "tag $TAG has no ${PREFIX}composer.lock."
fi
if [ "$COMMAND" = install ] || [ "$COMMAND" = settings ]; then
  [ -f "$SETTINGS" ] || fail "no production settings $SETTINGS (scripts/deploy-ftp.sh init, or --settings FILE)."
  # Placeholders left outside the comments.
  ! grep -v '^[[:space:]]*\(\*\|//\|#\|/\*\)' "$SETTINGS" | grep -q "TO_FILL" \
    || fail "$SETTINGS still contains TO_FILL placeholders."
  # Logo and favicon named in the settings ('sites/default/files/NAME'): the
  # file NAME next to the settings is uploaded to web/sites/default/files/.
  IDENTITY_FILES=""
  for key in logo favicon; do
    value="$(sed -n "s/^[[:space:]]*'$key'[[:space:]]*=>[[:space:]]*'\([^']*\)'.*/\1/p" "$SETTINGS" | head -n 1)"
    [ -n "$value" ] || continue
    case "$value" in
      sites/default/files/*) ;;
      *) fail "'$key' must be in sites/default/files/ (here: $value)." ;;
    esac
    file="$(dirname "$SETTINGS")/${value#sites/default/files/}"
    [ -f "$file" ] || fail "'$key' names $value: put ${value#sites/default/files/} next to $SETTINGS."
    IDENTITY_FILES="$IDENTITY_FILES$file
"
  done
fi
# Upload commands for the logo and favicon (web/sites/default/files/ exists).
identity_files() {
  local file
  printf '%s' "${IDENTITY_FILES:-}" | while IFS= read -r file; do
    [ -n "$file" ] || continue
    if [ -n "$DRY_RUN" ]; then
      echo "!echo 'would upload $file to web/sites/default/files/'"
    else
      echo "put \"$file\" -o \"web/sites/default/files/$(basename "$file")\""
    fi
  done
}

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
# Commit a tag points to locally, empty if unknown.
tag_commit() {
  git -C "$PROJECT" rev-parse -q --verify "refs/tags/$1^{commit}" 2>/dev/null || true
}
if [ -n "$INSTALLED_TAG" ]; then
  echo "Installed: $INSTALLED_TAG (commit ${INSTALLED_COMMIT:0:10}, uploaded $(field "$INSTALLED" date))"
  LOCAL_COMMIT="$(tag_commit "$INSTALLED_TAG")"
  if [ -n "$LOCAL_COMMIT" ] && [ "$LOCAL_COMMIT" != "$INSTALLED_COMMIT" ]; then
    echo "WARNING: the tag $INSTALLED_TAG was moved: here it is commit ${LOCAL_COMMIT:0:10}, the host runs ${INSTALLED_COMMIT:0:10}."
  fi
else
  echo "Installed: no version found on the host."
fi
# UPDATING: left by an update that stopped before the end (site closed, 503).
UPDATING="$(remote_cat UPDATING)"
STOPPED_FROM="$(field "$UPDATING" from)"
STOPPED_TO="$(field "$UPDATING" to)"
STOPPED_FROM_COMMIT="$(field "$UPDATING" from_commit)"
STOPPED_TO_COMMIT="$(field "$UPDATING" to_commit)"
if [ -n "$UPDATING" ]; then
  echo "WARNING: an update from ${STOPPED_FROM:-?} to ${STOPPED_TO:-?} stopped before the end; the site is closed (503)."
  echo "  Finish it:   scripts/deploy-ftp.sh update ${STOPPED_TO:-TAG}"
  echo "  Or go back:  scripts/deploy-ftp.sh update ${STOPPED_FROM:-TAG}  (the database was not touched)"
fi
[ "$COMMAND" = version ] && exit 0
if [ "$COMMAND" = settings ]; then
  [ -z "$UPDATING" ] || fail "finish or undo the stopped update first."
  {
    connect
    echo "cd $FTP_DIR"
    if [ -z "$DRY_RUN" ]; then
      # The folder and the file are read-only: opened for the transfer only.
      echo "chmod 755 web/sites/default"
      echo "chmod 644 web/sites/default/settings.local.php"
      echo "put \"$SETTINGS\" -o web/sites/default/settings.local.php"
      echo "chmod 444 web/sites/default/settings.local.php"
      echo "chmod 555 web/sites/default"
    fi
    identity_files
    echo "bye"
  } > "$TMP/settings.lftp"
  echo "settings${DRY_RUN:+ (dry run)}: $SETTINGS to $FTP_USER@$FTP_HOST:$FTP_DIR/web/sites/default/settings.local.php"
  lftp -f "$TMP/settings.lftp" || fail "upload interrupted: run the same command again."
  [ -n "$DRY_RUN" ] || echo "Done. Clear the caches in the browser (Configuration > Développement > Performances) to see the changes."
  exit 0
fi
echo "To deploy: $TAG (commit ${COMMIT:0:10})"

# Version checks. After a stopped update, the two versions it was between are allowed.
RESUME=""
if [ -n "$UPDATING" ]; then
  if { [ "$TAG" = "$STOPPED_TO" ] && [ "$COMMIT" = "${STOPPED_TO_COMMIT:-$COMMIT}" ]; } \
    || { [ "$TAG" = "$STOPPED_FROM" ] && [ "$COMMIT" = "${STOPPED_FROM_COMMIT:-$COMMIT}" ]; }; then
    RESUME=1
  elif [ "$TAG" = "$STOPPED_TO" ] || [ "$TAG" = "$STOPPED_FROM" ]; then
    [ -n "$FORCE" ] || fail "the tag $TAG was moved since the stopped update (other commit): use the original commit, or --force."
  fi
fi
if [ -z "$FORCE" ] && [ -z "$RESUME" ]; then
  [ -z "$UPDATING" ] || fail "finish ($STOPPED_TO) or undo ($STOPPED_FROM) the stopped update first (or --force)."
  if [ "$COMMAND" = install ] && [ -n "$INSTALLED_TAG" ]; then
    fail "a version is already installed: use update (or --force to reinstall)."
  fi
  if [ "$COMMAND" = update ]; then
    [ -n "$INSTALLED_TAG" ] || fail "no VERSION on the host: install first (or --force)."
    [ "$INSTALLED_COMMIT" != "$COMMIT" ] || fail "$TAG is already installed (--force to upload it again)."
    [ "$TAG" != "$INSTALLED_TAG" ] \
      || fail "the tag $TAG was moved (host: ${INSTALLED_COMMIT:0:10}, here: ${COMMIT:0:10}): create a new tag (or --force)."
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
if [ -n "$STOPPED_FROM" ]; then
  FROM="$STOPPED_FROM" FROM_COMMIT="$STOPPED_FROM_COMMIT"
else
  FROM="${INSTALLED_TAG:-none}" FROM_COMMIT="$INSTALLED_COMMIT"
fi
printf 'from=%s\nfrom_commit=%s\nto=%s\nto_commit=%s\n' "$FROM" "$FROM_COMMIT" "$TAG" "$COMMIT" > "$TMP/UPDATING"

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
    # Logo and favicon (not in git): from the production folder.
    [ -n "$DRY_RUN" ] || echo "mkdir -p -f web/sites/default/files"
    identity_files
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
