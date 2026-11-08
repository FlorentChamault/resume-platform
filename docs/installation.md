# Installation and operations

## Requirements

- Docker with the Compose plugin
- `openssl`
- For production: a server, two domain names and a reverse proxy for HTTPS

## Install

From a clone of the repository, or from the `resume-platform-<version>.tar.gz` bundle attached to each [release](https://github.com/FloChams/resume-platform/releases):

```bash
./install.sh
```

The script asks for your domains and administrator account. It writes `.env`, starts the containers and creates the account. It pulls the published images, and builds them locally if they are unavailable. Running it again keeps your existing `.env` and accounts.

For unattended installs:

```bash
NONINTERACTIVE=1 ADMIN_EMAIL=you@example.com ADMIN_PASSWORD='a long password' \
SITE_DOMAIN=cv.example.com BO_DOMAIN=bo.example.com ./install.sh
```

If `ADMIN_PASSWORD` is omitted, a password is generated and printed once. Add `BUILD=1` to force a local build.

## Production deployment

nginx listens on `127.0.0.1:8085` by default and does not handle TLS, so put a reverse proxy in front of it. Point both domains to your server, then, with [Caddy](https://caddyserver.com/):

```caddyfile
cv.example.com, bo.example.com {
    reverse_proxy 127.0.0.1:8085
}
```

Any domain outside `*.localhost` makes `install.sh` set HTTPS URLs and `TRUST_PROXY=true`. Keep `TRUST_PROXY=true` only if a reverse proxy really is in front. See [SECURITY.md](../SECURITY.md) for the hardening checklist.

## Managing accounts

To add an account or reset a password:

```bash
docker compose exec -e ADMIN_EMAIL=you@example.com -e ADMIN_PASSWORD='a long password' \
  php php /var/www/bin/create-admin.php
```

Passwords must be at least 12 characters.

## Backups

Your data lives in two Docker volumes: the database and the uploaded images.

```bash
# Database
docker compose exec -T db sh -c 'mariadb-dump -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' \
  | gzip > backup.sql.gz

# Uploads
docker compose exec -T php tar -czf - -C /var/www/site uploads > uploads.tar.gz
```

To restore:

```bash
gunzip -c backup.sql.gz | docker compose exec -T db sh -c 'mariadb -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"'
docker compose exec -T -u root php tar -xzf - -C /var/www/site < uploads.tar.gz
docker compose exec -T -u root php chown -R www-data:www-data /var/www/site/uploads
```

Also keep a copy of `.env`.

## Upgrading

1. Back up, as described above.
2. Read the [changelog](../CHANGELOG.md).
3. Set `VERSION` in `.env` to the new version.
4. Run `docker compose pull && docker compose up -d`.

Database migrations in `db/init/` run automatically only on a brand-new database. On an existing instance, apply each new file by hand, in order:

```bash
docker compose exec -T db sh -c 'mariadb -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' < db/init/NN-name.sql
```

## Troubleshooting

| Symptom | Check |
|---|---|
| A container will not start | `docker compose logs` |
| "An error occurred when connecting to the database" | Passwords in `.env` must match the ones used when the database was first created |
| Links or previews point to the wrong address | `CV_BASE_URL` and `BO_BASE_URL` in `.env`, then `docker compose up -d` |
| Redirects to a `http://` page, or wrong client IPs | Reverse proxy headers and `TRUST_PROXY` |

To start over and **erase all data**: `docker compose down -v`, then delete `.env`.
