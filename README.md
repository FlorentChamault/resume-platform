# resume-platform

Plateforme CV/portfolio personnelle : deux applications PHP (un back-office d'administration + un site public) servies par la même stack Docker, entièrement pilotables depuis le bo — aucun contenu n'est codé en dur côté front.

- **bo** — back-office d'administration (auth, CRUD sur tout le contenu du CV, monitoring des visites).
- **cv** — site public (CV/portfolio, template [Kards](https://www.styleshout.com/free-templates/kards/)), entièrement alimenté par la base de données via le bo.

Les noms de domaine utilisés dans ce dépôt (`bo.example.com`, `cv.example.com` — noms de dossiers, `server_name` nginx, valeurs par défaut de `CV_BASE_URL`/`BO_BASE_URL`) sont ceux du déploiement d'origine. Pour un déploiement personnel : adapter `server_name` dans `nginx/conf.d/*.conf`, et définir `CV_BASE_URL`/`BO_BASE_URL` dans `.env` avec vos propres domaines (les dossiers `src/backoffice`/`src/cv.example.com` peuvent rester tels quels, ce sont juste des chemins internes).

## Stack

- **nginx** 1.27-alpine — sert les deux vhosts (`nginx/conf.d/*.conf`).
- **PHP** 8.2-fpm (image custom, voir `php/Dockerfile`) — extensions : `pdo_mysql`, `mysqli`, `gd`, `zip`, `intl`, `bcmath`, `calendar`, `exif`, `soap`, `mbstring`, `curl`, `opcache`.
- **MariaDB** 10.11.

## Démarrage local

```bash
cp .env.example .env
docker compose up -d --build
```

- Le site est accessible sur `http://127.0.0.1:8085` (nginx route par `server_name` — passer par un reverse proxy local ou éditer son `/etc/hosts` pour tester les deux vhosts, sinon nginx sert le premier `server{}` par défaut).
- Au premier démarrage, MariaDB exécute tous les fichiers de `db/init/*.sql` dans l'ordre (schéma + données de base — vide pour le contenu du CV, à remplir depuis le bo). **Ces scripts ne sont rejoués que sur un volume `db_data` vide** — voir plus bas pour appliquer une migration sur une base déjà initialisée.
- `docker compose logs -f php` / `nginx` / `db` pour déboguer.
- Une fois le bo lancé, la toute première étape est de créer un compte admin directement en base (pas d'inscription publique) :
  ```bash
  docker compose exec db mariadb -u<user> -p<password> <database> -e \
    "INSERT INTO admin (name, email, password, token, role) VALUES ('admin', 'you@example.com', '\$2y\$10\$...', '', 'admin');"
  ```
  (le mot de passe doit être un hash bcrypt — `password_hash('votre_mdp', PASSWORD_BCRYPT)` en PHP — la connexion migre automatiquement les anciens hash SHA1 le cas échéant, mais un nouveau compte doit être créé directement en bcrypt.)
- Variables `CV_BASE_URL`/`BO_BASE_URL` (voir `.env.example`) : utilisées pour les aperçus/preview live dans le bo et la validation d'origine du `postMessage` de la preview live des couleurs. À adapter si vos domaines diffèrent.
- Le formulaire de contact du front (`inc/sendEmail.php`) envoie à l'adresse renseignée dans **Profile > Email** (bo) — laisser ce champ vide désactive le formulaire.

### Dépendances Composer (cv.example.com)

`dompdf/dompdf` (export PDF du CV) est listé dans `src/site/composer.json` mais **le dossier `vendor/` n'est pas versionné** (gitignore) et n'est pas installé automatiquement par l'image PHP. Après un `docker compose up` sur un environnement neuf :

```bash
docker compose exec php sh -c "cd /var/www/site && composer install"
```

(nécessite Composer dans le conteneur PHP — sinon l'installer ponctuellement, ou lancer `composer install` en local et copier `vendor/` dedans).

## Arborescence

```
db/init/              Migrations SQL numérotées (voir "Base de données" ci-dessous)
nginx/conf.d/          Un fichier de conf par vhost
php/                    Dockerfile + php.ini custom
src/backoffice/admin/
  pages/                Une vue par écran (views_*.php) + partiels de formulaire (_*.php)
  functions/            Logique de sauvegarde associée à chaque page (views_*.func.php) + helpers communs (main.func.php, auth.func.php)
  ajax/                 Endpoints appelés en fetch() depuis les pages (delete_*.php, block_ip.php...)
  body/dashboard.views.php   Layout + sidebar de navigation du bo
src/site/
  index.php, article.php     Pages publiques (orchestrateurs fins, includent inc/*.php)
  inc/                       Sections de la page (about.php, resume.php, skills.php...)
  functions.php               Toute la couche de lecture DB côté front (get_*())
  css/custom.css               Ajouts/overrides par-dessus le thème Kards (main.css/base.css/vendor.css ne sont quasi jamais touchés à la main, voir plus bas)
```

Le routing du bo est basé sur le système de fichiers : `index.php?page=views_experience` inclut `pages/views_experience.php`, et — s'il existe — `functions/views_experience.func.php` *avant* (traite le POST du formulaire). Ajouter un écran = créer ces deux fichiers avec le même radical, pas de registre central à éditer.

## Base de données

Schéma géré par migrations SQL numérotées dans `db/init/`, exécutées une seule fois par MariaDB au tout premier démarrage du conteneur (volume `db_data` vide). Sur un environnement déjà initialisé (dev de longue date ou prod), une nouvelle migration doit être rejouée manuellement :

```bash
docker compose exec -T db mariadb -u<user> -p<password> <database> < db/init/NN-nom.sql
```

Tables principales :

| Table | Rôle |
|---|---|
| `admin` | Comptes bo (bcrypt, migration transparente depuis l'ancien hash SHA1) |
| `login_attempts` | Historique des tentatives de connexion au bo (succès/échec, IP) |
| `profile` | Bloc "profil" unique (nom, titres, intro, photo, contacts) |
| `experience` | Expériences pro — `description` stocke des achievements en HTML, avec catégories optionnelles (`<li class="achv-group">`, voir `parse_achievement_groups()`/`build_achievement_description()`) ; `pinned_top` pour choisir laquelle afficher en premier si plusieurs postes sont "Présent" en même temps |
| `experience_skills` | Association N-N expérience ↔ skill (stack utilisée à ce poste) |
| `education` | Formations |
| `skill_group` / `skills` | Catégories de compétences (CRUD complet dans le bo) et compétences (niveau 0-100, `subcategory` texte libre optionnel) |
| `competencies` | Section "Passions" du front (icône + titre + description) |
| `projects` | Portfolio — `content` est du **Markdown**, rendu côté client (modal + `article.php`) via `marked.js` |
| `cv_profiles` / `profile_items` | Profils de CV filtrés (ex. `?profile=devops`) — association polymorphe (`item_type` + `item_id`) vers experience/education/skill/project |
| `life_events` | Voyages/loisirs/certifications — icône FA libre, intégrés chronologiquement avec Experience/Education dans la section "Changelog" du front |
| `visits` / `visit_clicks` | Analytics du front (IP, pays via ip-api.com, clics) |
| `blocked_ips` / `game_scores` | Blocage d'IP + page piège avec mini-jeu (voir `blocked.php`/`game.php`) |
| `site_settings` | Clé/valeur — couleurs personnalisables du front (bo > Couleurs) |

Toutes les tables historiques (import 2016) ont été migrées en `utf8mb4` (voir `08-utf8mb4.sql`) — les connexions PDO utilisent `SET NAMES utf8mb4`.

## Frontend (cv.example.com) — conventions

- Thème Kards : `css/base.css`, `css/main.css`, `css/vendor.css` sont le thème d'origine. **Ne pas les modifier directement** sauf raison impérative documentée en commentaire (ex. le passage des couleurs en `var(--accent-color, ...)` dans `main.css`, nécessaire pour la personnalisation des couleurs — fallback identique au rendu d'origine).
- `css/custom.css` contient tous les ajouts/écrasements, chargé en dernier. Définit aussi les variables CSS de couleur (`--accent-color`, `--dark-color`, `--bg-color`) surchargées par `inc/header.php` depuis `site_settings`.
- Contenu admin-authored (introduction, description, achievements, projects.content...) n'est **pas échappé** en sortie — c'est un choix délibéré (auteur de confiance unique), pas un oubli.
- Section "Changelog" (`inc/resume.php`) fusionne Experience + Education + Life events en une seule chronologie (`build_career_timeline()`), avec une règle explicite pour qu'un événement ponctuel tombant dans la période d'une expérience/formation soit positionné juste devant elle plutôt que traité comme plus ancien.

## Déploiement

`nginx/conf.d/*.conf` et `nginx/nginx.conf` sont montés `:ro` dans le conteneur nginx : toute modification de conf nginx nécessite une recréation du conteneur (`docker compose up -d`), pas un simple `docker cp` de fichier dans un conteneur déjà démarré.

Sur le déploiement d'origine, le checkout Git de référence et le bind-mount des conteneurs pointent vers le même répertoire hôte (pas de synchronisation manuelle des fichiers `src/` — un `git pull` à jour suffit). Adaptez selon votre propre méthode de déploiement (CI/CD, rsync, autre orchestrateur...).

## Licence

Projet personnel, fourni tel quel. Pensez à changer tous les identifiants (base de données, comptes admin) avant tout déploiement public.
