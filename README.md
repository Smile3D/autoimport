# WordPress Docker Starter Kit

A starter kit for quickly spinning up new WP projects. One command gives you
a working environment with a configured WordPress, the plugins you need, and a
clean theme.

## Structure

```
wp-docker-starter/
├── docker-compose.yml       # WordPress + MariaDB + phpMyAdmin + WP-CLI
├── .env.example             # environment variables template (ports, DB, theme)
├── .env.deploy.example      # hosting credentials template for deployment
├── init.sh                  # start a new project with a single command
├── deploy.sh                # push to hosting via WP-CLI
├── setup.sh                 # install plugin composer dependencies
├── scripts/
│   ├── provision.sh         # plugins, cleanup, WP settings via WP-CLI
│   └── sync-acf-json.php    # import ACF Local JSON groups into the database
└── theme-template/          # theme template, copied under a new name
```

## Quick start for a new project

```bash
git clone <this repository> my-new-project
cd my-new-project
./init.sh my-theme-name
```

The script does everything itself:
1. creates `.env` from `.env.example`
2. copies `theme-template` to `wp-content/themes/my-theme-name`
3. installs plugin composer dependencies (`./setup.sh`)
4. starts Docker (`WordPress`, `MariaDB`, `phpMyAdmin`, `WP-CLI`)
5. installs WordPress
6. installs plugins and applies settings (`scripts/provision.sh`)

After that:

- Site: `http://localhost:8080`
- Admin: `http://localhost:8080/wp-admin`
- phpMyAdmin: `http://localhost:8081`

Ports and the admin login/password come from `.env` — change them there if
needed (for example, when several projects run locally at the same time).

## Initial setup after cloning

Some plugins in `wp-content/plugins/` (Query Monitor, Safe SVG) do not keep
their composer dependencies in git — the `vendor/` folders are ignored on
purpose, like any build artifacts. Without them the plugins fail on
activation.

`./init.sh` already calls `./setup.sh` itself at step 2.5, before starting
Docker — you don't need to run it by hand. If you need to reinstall the
dependencies separately (for example, after `git pull` when plugin versions
have changed):

```bash
./setup.sh
```

The script:
- installs Query Monitor dependencies via `composer install --no-dev`;
- for Safe SVG (this copy of the plugin is missing its `composer.json` — it's
  a dev checkout without a build) re-downloads the current release from
  wp.org, which already ships a built `vendor/`.

Requires `composer`, `curl` and `unzip` on the system.

## Working with ACF fields

ACF (Advanced Custom Fields) fields are defined via **Local JSON** — files in
`wp-content/themes/<theme>/acf-json/`. This folder is versioned in git, so the
field structure is part of the codebase, not just database state.

The `acf/settings/save_json` and `acf/settings/load_json` hooks (in the
theme's `functions.php`) point explicitly at the same `acf-json/` folder of
the active theme — for both saving and loading.

**Fields can be edited in two ways, both sync automatically:**
- through the UI (**Custom Fields → Field Groups**) — on save, the group is
  automatically exported back into the matching JSON file;
- directly in the JSON files (by hand or via Claude Code) — ACF picks up the
  changes on the next admin page load.

**After `git pull`, if someone else changed the fields:** open
**Custom Fields → Field Groups** — groups whose JSON has diverged from the
database will show a "Review changes (N)" badge. Click **Sync** on such a
group (or check several and apply the "Sync" bulk action) to pull the changes
from JSON into the database.

If a fresh clone of the repository shows "0 fields" for the field groups in
the list — that's expected: groups that have never been synced into the DB
exist only as JSON and have no field records until the first Sync. To avoid
doing this by hand, `scripts/provision.sh` runs `scripts/sync-acf-json.php`
via WP-CLI when the project starts (`wp acf sync` does not exist as a
separate command in the current ACF/ACF Pro version — we use
`acf_import_field_group()` directly). If you need to re-run the sync manually:

```bash
docker compose exec wpcli wp eval-file /scripts/sync-acf-json.php --path=/var/www/html
```

The script is idempotent — safe to run as many times as you like, it creates
no duplicates.

## What's already configured out of the box

**Plugins:** Advanced Custom Fields, Safe SVG, WP Mail SMTP, Redirection,
Yoast SEO, Query Monitor (dev only).

Yoast SEO (`wordpress-seo`) is installed and activated automatically from
`scripts/provision.sh` via `wp plugin install --activate` — the same way as
Safe SVG / WP Mail SMTP / Redirection. The plugin itself is not stored in git
(`wp-content/plugins/wordpress-seo/` is in `.gitignore`), so it survives
cloning and container rebuilds only thanks to this command — if you remove it
from `provision.sh`, the plugin will not appear on a new copy of the project.

**Settings:** pretty permalinks (`/%postname%/`), timezone, date formats,
comments disabled by default, search-engine indexing blocked, unique SALT
keys, `DISALLOW_FILE_EDIT`, default WP posts/themes/plugins removed.

The list of plugins and settings is edited in `scripts/provision.sh` — that's
the only place you need to change anything if the starter needs adjusting.

## Deployment to hosting

Requirements: SSH access and WP-CLI on the host.

```bash
cp .env.deploy.example .env.deploy
# fill in REMOTE_USER / REMOTE_HOST / REMOTE_PATH / REMOTE_URL
./deploy.sh
```

The script exports the DB from the container, syncs the theme files via
`rsync`, uploads the dump, and on the server runs `wp db import` +
`wp search-replace` (replacing the local URL with the production one) + theme
activation.

**Important:**
- `wp-config.php` on the host is not touched by the deploy — it keeps its own
  DB connection details.
- The first deploy to a new host requires a manual step: create the DB and
  configure `wp-config.php` (or via the hosting panel).
- `.env.deploy` must not end up in git (already in `.gitignore`).

## Useful commands

```bash
docker compose up -d               # start the stack
docker compose down                # stop (DB data is kept)
docker compose down -v             # stop and wipe the DB (clean start)
docker compose exec wpcli wp ...   # any WP-CLI command inside the container
docker compose logs -f wordpress   # WordPress logs
```
