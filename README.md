# php_vitejs_v1
PHP_ViteJS_V1

## 🐳 Ports & Development in Docker

| On the Mac (`Run_Custom_01.sh`) | Value |
|---|---|
| Container | `adpc_nginx_php_46` (`VIRTUAL_TYPE=php`, web root `public/`) |
| Web | `http://site-php-vite-01.localhost:8316` or `http://localhost:8316` |
| Vite (`npm run dev`) | 3000 inside → **8318** on the Mac (`VITE_SERVER_ORIGIN_PORT` / `VITE_SERVER_HMR_CLIENT_PORT`) |

The browser resolves `*.localhost` by itself: no `/etc/hosts` entry or Traefik rule is needed.

On every container start, `Shell/Unix/Init.Docker.sh` runs `npm ci` (Linux binaries of the container), `composer install` (`vendor` in sync with `composer.lock`, also creates `tmp/`) and `composer run-script env-dev` (`tmp/.env.run` = `.env.dev`). To run it again by hand: `docker exec adpc_nginx_php_46 bash /var/www/html/Shell/Unix/Init.Docker.sh`.

Steps:

1. `docker exec -it adpc_nginx_php_46 bash` → `cd /var/www/html`.
2. `npm run dev` → open the site; JS, CSS and images come from Vite (8318) and changes refresh by themselves. `Ctrl+C` to stop.
3. Without Vite running, the page uses the compiled files of `public/build`: PHP checks port 3000 inside the container. To rebuild them: `npm run build`.
4. `composer run-script env-prod` / `env-dev` switch the environment PHP reads (`tmp/.env.run`). Starting the container sets `env-dev` again.

`Shell/Unix/Init.{Docker,Devel,Remote}.sh` are the same as in V2, but this public repository has no user names or password: `USER_ROOT` / `USER_SSH` / `USER_FTP` (no default since 2026-11-30, before `$(id -un)`) and `PASSWORD` only come from `~/.adpc/shell.env` (see the next section).

## 🔑 `Shell` script variables (users and password)

The `Shell/Unix` scripts no longer have the password or the users (`USER_ROOT`, `USER_SSH`, `USER_FTP`) written in them: each machine keeps them in `~/.adpc/shell.env`, which never goes to git. Model: `Shell/Unix/shell.env.example`. Guide: `docs/AI/guides/ADPC_Shell_Env_Guide_EN_V1.0.0.md`.

| Where | What to do |
|---|---|
| New Mac or server (once) | `bash Shell/Unix/Init.Shell-Env.sh`: creates `~/.adpc/shell.env` (mode 600), asks for the users and for the password without showing it |
| Change the users or the password, or check | `bash Shell/Unix/Init.Shell-Env.sh --users` / `--password` / `--check` |
| Docker | Nothing: `Init.Docker.sh` uses the defaults (`GROUP` = `www-data`) |
| `Init`, `Clean`, `Backup_SQL` | They need the users; without them they stop with a clear error (`--users` adds them) |
| A value for one run only | `USER_SSH=other bash Shell/Unix/Init.Remote.sh` |

## 🔧 Maintenance & Dependencies

> Last update: 2026-11-28

- **Node.js:** 26 LTS on the Mac and in the Docker container; `Shell/Unix/Update.sh` only warns if the version is not 26.
- **Dependency policy:** every package tracks its latest version. `Shell/Unix/Update.sh` installs `^N` of the current major; new majors are migrated one by one after testing them. Never run `npm audit fix`.
- **Reinstall from scratch (inside Docker):** `bash Shell/Unix/Update.sh` — backs up `composer.json` / `composer.lock` / `package.json` / `package-lock.json`, reinstalls composer (`:^N`) and npm (`@^N`, `--no-audit`) dependencies limited to their current major, approves pending npm install scripts and ends with `composer audit` and `npm audit --audit-level=moderate` (reports only).
- **Install scripts:** approved in `allowScripts` (`@parcel/watcher`, `fsevents`). After upgrading one of them, approve it again with `npm install-scripts approve <pkg>`.
- **Vite config:** uses `import.meta.dirname` instead of `__dirname`, as required by Vite's native config loader. Vite 8 (Rolldown): `build.rolldownOptions` instead of the deprecated `rollupOptions`; no `css.preprocessorOptions.scss.api` (removed). `vite-plugin-static-copy` 4 targets use `rename: { stripBase: N }` to keep the previous output layout; `vite-plugin-live-reload` 4 uses Vite's watcher.
- **Vite commands:** `--mode dev` loads `.env.dev` and `--mode prod` loads `.env.prod` (there is no `.env.development` / `.env.production`). See the `COMMAND` block of `vite.config.js`.
- **Development server:** `composer serve` starts PHP's built-in server on `0.0.0.0:8000` (docroot `public/`) with 4 workers (`PHP_CLI_SERVER_WORKERS=4`), `memory_limit=256M` and `max_execution_time=60`. It is meant for development only; production uses NGiNX + PHP-FPM.
- **Credentials (GitHub repository):** the tracked `.env*` files only hold the local test database credentials, and the `Shell/Unix` scripts have no user names or password written in them (`~/.adpc/shell.env`, see "Shell script variables"). Never commit real credentials here. `src/js/app.js` no longer logs `__DB_USERNAME__` / `__DB_PASSWORD__` and `public/index.php` no longer dumps `$_ENV` with Kint.
- **Vite build:** static-copy targets whose source folder is missing are skipped with a console warning (`funcExistingTargets` in `vite.config.js`), and output file names no longer carry a build-order counter (`asset-[name]-[hash]`), so two builds of the same code produce the same files.
- **License:** MIT (`LICENSE`), now also declared in `composer.json` (`"license": "MIT"`), so `composer validate` no longer warns about it.
- **Change log:** see `docs/AI/history/ADPC_Conversational_Log_{EN,ES}_V1.3.0.md`.
