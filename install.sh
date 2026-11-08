#!/usr/bin/env bash
# Installs and starts resume-platform with Docker.
#
# Interactive by default. For unattended installs, set NONINTERACTIVE=1 and
# provide ADMIN_EMAIL, plus optionally ADMIN_PASSWORD, SITE_DOMAIN, BO_DOMAIN,
# HTTP_BIND. Set BUILD=1 to build the images instead of pulling them.
set -euo pipefail
cd "$(dirname "$0")"

die() { echo "Error: $*" >&2; exit 1; }
random_secret() { openssl rand -hex 24; }
set_env() { sed -i.bak "s|^$1=.*|$1=$2|" .env && rm -f .env.bak; }

ask() { # ask VAR "Question" default
  local value="${!1:-}"
  if [ -z "$value" ] && [ -z "${NONINTERACTIVE:-}" ]; then
    read -r -p "$2 [$3]: " value
  fi
  printf -v "$1" '%s' "${value:-$3}"
}

command -v docker >/dev/null || die "Docker is required: https://docs.docker.com/get-docker/"
docker compose version >/dev/null 2>&1 || die "The Docker Compose plugin is required."
command -v openssl >/dev/null || die "openssl is required."

if [ ! -f .env ]; then
  ask SITE_DOMAIN "Public site domain" cv.localhost
  ask BO_DOMAIN "Back-office domain" bo.localhost
  ask HTTP_BIND "Address and port to publish" 127.0.0.1:8085
  for value in "$SITE_DOMAIN" "$BO_DOMAIN"; do
    [[ "$value" =~ ^[A-Za-z0-9.-]+$ ]] || die "Invalid domain: $value"
  done
  [[ "$HTTP_BIND" =~ ^[0-9.]+:[0-9]+$ ]] || die "Invalid address: $HTTP_BIND"

  cp .env.example .env
  chmod 600 .env
  set_env MYSQL_PASSWORD "$(random_secret)"
  set_env MYSQL_ROOT_PASSWORD "$(random_secret)"
  set_env SITE_DOMAIN "$SITE_DOMAIN"
  set_env BO_DOMAIN "$BO_DOMAIN"
  set_env HTTP_BIND "$HTTP_BIND"

  if [[ "$SITE_DOMAIN" == *.localhost ]]; then
    port="${HTTP_BIND##*:}"
    set_env CV_BASE_URL "http://$SITE_DOMAIN:$port"
    set_env BO_BASE_URL "http://$BO_DOMAIN:$port"
  else
    set_env CV_BASE_URL "https://$SITE_DOMAIN"
    set_env BO_BASE_URL "https://$BO_DOMAIN"
    set_env TRUST_PROXY true
  fi
  echo "Created .env with random database passwords."
fi

if [ -n "${BUILD:-}" ] || ! docker compose pull --quiet nginx php 2>/dev/null; then
  echo "Building the images locally (this takes a few minutes)..."
  docker compose build
fi

docker compose up -d --wait

admin_exec() { docker compose exec -T "$@" php php /var/www/bin/create-admin.php; }

# MariaDB may still be applying the first-run schema just after it turns healthy.
for _ in $(seq 1 30); do
  count="$(docker compose exec -T php php /var/www/bin/create-admin.php --count 2>/dev/null | tr -d '[:space:]' || true)"
  [ -n "$count" ] && break
  sleep 2
done
[ -n "$count" ] || die "The database is not ready. See: docker compose logs db"

generated=""
if [ "$count" = "0" ]; then
  ask ADMIN_EMAIL "Administrator email" admin@example.com
  if [ -z "${ADMIN_PASSWORD:-}" ] && [ -z "${NONINTERACTIVE:-}" ]; then
    read -r -s -p "Administrator password (12+ characters, empty to generate): " ADMIN_PASSWORD
    echo
  fi
  if [ -z "${ADMIN_PASSWORD:-}" ]; then
    ADMIN_PASSWORD="$(random_secret)"
    generated=1
  fi
  export ADMIN_EMAIL ADMIN_PASSWORD
  admin_exec -e ADMIN_EMAIL -e ADMIN_PASSWORD
fi

# shellcheck disable=SC1091
. ./.env
echo
echo "resume-platform is running."
echo "  Public site: $CV_BASE_URL"
echo "  Back office: $BO_BASE_URL"
if [ -n "$generated" ]; then
  echo "  Login:       $ADMIN_EMAIL"
  echo "  Password:    $ADMIN_PASSWORD   (shown once, store it now)"
fi
