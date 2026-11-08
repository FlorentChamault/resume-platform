# Development

## Run locally

```bash
cp .env.example .env
docker compose -f docker-compose.yml -f docker-compose.dev.yml up -d --build
```

Or run `make dev`. Sources are mounted into the containers, so PHP changes appear on reload. The first run creates an empty database. Create an account as described in the [installation guide](installation.md#managing-accounts).

## Layout

```
bin/                 Command-line tools (outside the web roots)
db/init/             Numbered SQL migrations
nginx/               nginx configuration and vhost templates
php/php.ini          PHP settings
scripts/package.sh   Builds the release bundle
src/backoffice/admin/
  pages/             One view per screen, plus form partials (_*.php)
  functions/         Save logic per screen (views_*.func.php) and shared helpers
  ajax/              Endpoints called with fetch()
src/site/
  index.php          Entry point, renders the active template
  functions.php      Database reads for the public site
  inc/               Code shared by all templates
  templates/<name>/  One folder per design
```

## Back-office routing

Routing follows the file system. `index.php?page=views_experience` includes `pages/views_experience.php`, preceded by `functions/views_experience.func.php` if it exists, which handles form submissions. To add a screen, create those two files with the same stem and add a link in `body/dashboard.views.php`.

## Database

Each schema change is a new numbered file in `db/init/`. Files only run on an empty database, so existing instances apply them manually. See [upgrading](installation.md#upgrading). Never edit a migration that has been released, and never commit real data.

| Table | Purpose |
|---|---|
| `admin`, `login_attempts` | Accounts and login history |
| `profile` | The single profile record |
| `experience`, `experience_skills` | Jobs and the skills used in each |
| `education` | Degrees |
| `skill_group`, `skills` | Skill categories and skills |
| `competencies` | "Passions" section |
| `projects` | Portfolio entries, with Markdown content |
| `cv_profiles`, `profile_items` | Targeted resumes |
| `life_events` | Timeline events |
| `visits`, `visit_clicks` | Analytics |
| `blocked_ips`, `game_scores` | IP blocking and the game on the block page |
| `site_settings` | Key/value settings: colors, SEO, active template |

## Adding a template

1. Create `src/site/templates/<name>/` with `view.php` and `article-view.php`, using an existing template as a model. `view.php` receives the data already loaded, such as `$profile`.
2. Keep assets inside that folder, including a `css/` folder and a `favicon.png`.
3. Include a license file if the design comes from elsewhere, and add it to `THIRD_PARTY_NOTICES.md`.

The back office detects the new folder automatically. To show a custom label, add it to `$template_labels` in `pages/views_templates.php`.

In Kards, treat the original theme files `base.css`, `main.css` and `vendor.css` as read-only, and put changes in `custom.css`.

## Checks

```bash
make lint
```

CI runs a PHP syntax check, `shellcheck`, and a full installation with a smoke test.

## Releasing

1. Move the "Unreleased" entries of `CHANGELOG.md` under the new version.
2. Tag and push: `git tag v1.0.0 && git push origin v1.0.0`.

The release workflow publishes both Docker images to GHCR for amd64 and arm64, then creates a GitHub release with the install bundle. To build the bundle locally: `make package VERSION=1.0.0`.

After the first release, make the two GHCR packages public in your GitHub package settings, otherwise anonymous installs fall back to a local build, which only works from a full clone.
