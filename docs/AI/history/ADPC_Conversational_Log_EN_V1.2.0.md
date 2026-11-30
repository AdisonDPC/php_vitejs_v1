# ADPC Conversational Log — PHP_ViteJS_V1
**Version:** V1.2.0  
**Date:** 2026-11-28  
**Language:** English  
**Project:** PHP_ViteJS_V1  
**Author:** Adison Daniel Pérez Caraballo  
**Follows:** V1.1.0

---

## Session V1.2.0 — 2026-11-27 / 2026-11-28

### Context

Multi-project session started from the `I_Offertator_V1` VS Code workspace (session 42 of the Docker history). The user asked what was missing for `PHP_ViteJS_V1` and `PHP_ViteJS_V2` to work up to date. It was first tested on copies in temporary containers. Then the user created containers `adpc_nginx_php_46` (V1) and `adpc_nginx_php_47` (V2) in `Run_Custom_01.sh` (`VIRTUAL_TYPE=php`) and the work moved inside them.

### 1. Initial review

**User request:** "is everything implemented, or what is left for it all to work up to date?".

**Found** (before the changes):
- **Container 46 not installed:** `vendor` and `node_modules` came from the Mac (kint 5.0.7, phpdotenv 5.5.0, Vite 4.4.9) and there was no `tmp/.env.run`, so the page showed "Unable to read any of the environment file(s)". This (GitHub) repository has no `Shell/Unix/Init.Docker.sh`, so nothing is installed on start-up.
- **Bugs shared with V2:**
  - The Slim-only `TEMPLATE_PROVIDER` requirement in `config/dotenv.php`.
  - `public/index.php` assumed Vite was running whenever `APP_ENV=devel`.
  - The 2023 `public/build` had no `.vite/manifest.json`.
  - `d($_ENV, …)` printed the database password in the page.
  - The 3 bugs in `Tool_ViteJS.php` (`$this->strEntry`, an array in `file_exists()`, `$strEnvironment` never received).
- **V1 only:**
  - The `COMMAND` block of `vite.config.js` still said `--mode development|production` (those modes only load `.env`).
  - `src/js/app.js` ran `console.log` on `__DB_USERNAME__` / `__DB_PASSWORD__`.
- **`.env` / `.env.dev`:**
  - Vite on 8288 (it belongs to `Slim_Wipei_V1`) and host `php.devel.docker.com`.
  - Old database (`192.168.1.111:3344`, `db_test`).

### 2. User decisions

- `*.localhost` host.
- The same fixes as V2.
- Install inside 46.
- V2's database.
- Update dependencies.
- Don't touch the Docker image.

### 3. Changes in this project

- **`.env` / `.env.dev`** (`.env.prod`, `.env.init` and `.env.example` untouched):
  - `APP_URL=http://site-php-vite-01.localhost` and `VITE_SERVER_HMR_HOST=site-php-vite-01.localhost`.
  - `VITE_SERVER_ORIGIN_PORT` and `VITE_SERVER_HMR_CLIENT_PORT` 8288 → **8318** (published port of container 46's 3000), with a comment.
  - `DB_HOST` / `DB_PORT` / `DB_DATABASE` → `192.168.1.253` / `6627` / `DB_SLM_TEST_V1`, as in V2.
  - **The test user and password are kept on purpose:** V1's `.env*` files are tracked on GitHub, and copying V2's credentials would publish them. This project does not connect to the database (the `DB_*` values only reach Vite's `define`).
- **`config/dotenv.php`, `public/index.php`, `app/Tool/Tool_ViteJS.php`:**
  - The same changes as V2 (the files are now identical).
  - No `TEMPLATE_PROVIDER`.
  - Real Vite detection through internal port 3000, with fallback to the build.
  - New `mtdAssetSource()` method for images.
  - No `$_ENV` in `d()`.
  - The 3 bugs fixed.
  - `mtdManifest()` without a warning when there is no build.
- **`vite.config.js`:** `COMMAND` block as in V2 (`--mode dev|prod` and npm 12 notes).
- **`src/js/app.js`:** the two credential `console.log` lines are commented out, with the reason.
- **Install and dependencies** (inside 46):
  - Commands: `composer update -W`, `npm ci` and `@^N` update.
  - Installed now: kint 6.1.1, phpdotenv 5.8.1 and Vite 8.4.0, plus postcss 8.5.34, sass 1.108.2, `vite-plugin-live-reload` 4.0.0 and `vite-plugin-static-copy` 4.1.1.
  - `package.json` moves to `vite` `^8.4.0` and `postcss` `^8.5.34`.
  - `allowScripts` keeps `@parcel/watcher` and `fsevents`.
  - `composer run-script env-dev` creates `tmp/.env.run`.
- **`public/build`:** rebuilt with `npm run build` inside 46. It now has `.vite/manifest.json`.
- **README:** new "Ports & Development in Docker" section, with the manual install steps after recreating the container, and updated credentials, Vite commands, date and change log. It stays English-only, like the other V1 GitHub repositories.

### 4. Verification (container 46)

- `php -l` passes.
- **`devel` without Vite:** 200; everything comes from `/build/...` (200).
- **`devel` with `npm run dev`:** everything comes from `http://site-php-vite-01.localhost:8318` (200). CORS allowed and HMR WebSocket 101.
- **`prod`:** uses the build (200).
- The password does not appear in `public/build` or in the page.
- No new warnings in the PHP log.
- At the end: Vite stopped and `env-dev`.

### 5. Left

- **`tmp/default.txt`** shows up as a new file in git (`composer install` creates it; `.gitignore` allows it on purpose).
- **Routes:** an unknown route returns the home page (200).

### 6. `Shell/Unix` scripts without credentials (pending 7.2)

**User request:** replicate V2's `Shell` in V1, but without the `USER_*` values or the password, so they are not pushed to the repository.

- `Init.Docker.sh`, `Init.Devel.sh` and `Init.Remote.sh` copied from V2. The `USER_ROOT`, `USER_SSH`, `USER_FTP` and `PASSWORD` variables stay (the user may need them in the future), but with an empty value (`''`) and a comment: they are filled only in the local copy and never committed. `GROUP='www-data'` stays, since it is only the web server group.
- With `USER_SSH` empty, the `chown` of `Init.Devel.sh` / `Init.Remote.sh` only changes the group (`:www-data`). A comment says so.
- Mode 644, as in V2 (they run with `bash`).
- **Verification:** `bash -n` passes on the 4 scripts, with no credentials or user names (`grep`). `Init.Docker.sh` inside 46 exits with code 0, the site answers 200 and `tmp/.env.run` ends on `env-dev`. Git sees no mode changes.
- **Effect:** container 46 now installs by itself on start-up, like 47. The V1 README is updated.

### 7. `Shell` script variables without the password in the repository

**User request:** apply the `${VAR:-value}` pattern to every `Shell` script with these variables, document it clearly in each project and leave a model of the per-machine file for installing a new Mac or server.

**User decisions:** workspace projects + the `Site/Scripts` templates; the users stay written as defaults and only the password goes out; per-machine file `~/.adpc/shell.env`, with a documented model.

**Changes in this project:**
- **3 scripts** of `Shell/Unix`: the `USER_ROOT` / `USER_SSH` / `USER_FTP` / `GROUP` / `PASSWORD` block becomes `VAR=${VAR:-value}`, between `# BEGIN - SHELL VARIABLES.` and `# END - SHELL VARIABLES.`, and it first loads `~/.adpc/shell.env` if it exists (another path: `SHELL_ENV_FILE=`). Defaults: `USER_SSH` / `USER_FTP` = `$(id -un)` (public repository: no user names), `GROUP` = `www-data`. This replaces the empty-values version of section 6. `PASSWORD` has no default: it is no longer written in any script.
- **New `Shell/Unix/shell.env.example`:** model without real values, with the install steps.
- **New guide** `docs/AI/guides/ADPC_Shell_Env_Guide_EN_V1.0.0.md` (and ES): where each value comes from, table of this project's scripts and variables, install on a new Mac or server, usage, Docker, common problems and security.
- **README:** "`Shell` script variables (users and password)" section.

**Verification:** `bash -n` passes on every script and none of them contains the password any more. Inside its container, `Init.Docker.sh` resolves the variables as before (`GROUP` = `www-data`, no `~/.adpc/shell.env`). Run in full in the container: exit code 0 and site 200.

**Left:** create `~/.adpc/shell.env` on the Mac and on the server before using the backups, and change the password (it is still in the git history).

- No commit was made.

### 8. Unknown route → 404 and HTTPS of `php.docker` (pending 7.3 and 7.1)

**User request:** prepare both things and check whether the NGiNX change affects the other `sites-available`.

- **`public/index.php` (V1 and V2, identical):**
  - Before loading anything, if the path is not `/` or `/index.php`, it answers **404** (`text/plain`) and stops.
  - Before, any unknown URL returned the home page with 200.
  - The real files of `public/` are still served by NGiNX.
- **Checked in containers 46 and 47 (HTTP):**
  - `/`, `/index.php` and `/?a=1` → 200.
  - `/no-existe`, `/composer.json` and `/Shell/...` → 404.
  - A missing JS of `build/` → NGiNX 404.
  - `php -l` passes.
- **HTTPS (image `adpc/nginx/php:1.0`, `Config/NGiNX/sites-available/php.docker`):**
  - The 443 block now uses `root /var/www/html/public`, like the port 80 one, with a comment.
  - Before, over HTTPS, `/` gave 403 and `composer.json` and `Shell/Unix/Init.Docker.sh` could be downloaded.
  - Tested in a temporary container on a copy of V2: HTTPS now answers like HTTP.
  - **For it to apply, the user has to rebuild the image and recreate the containers.**
- **Other `sites-available`:** only `php.docker` had a different root for HTTP and HTTPS; the other types already matched. The change only affects `php` sites:
  - In `Run_Custom_01.sh`: `SAO_Cloud_Panel_01_V1`, `SAO_Diver_01_V1` (empty folder), `SAO_QR_Encuestas_Admin_01_V1` and the two PHP_ViteJS.
  - In `Run_Devel_01.sh`: several SAO sites that are not on this Mac.
  - All the ones with `public/` gave 403 over HTTPS and will answer as they do over HTTP.

- No commit was made.

---

### End of Session: 2026-11-28

## Session continued: 2026-11-30

### 9. Script to create `~/.adpc/shell.env`

**User request:** prepare a bash initialization command that creates the per-machine file, and put it in every project with the `shell.env.example` template and in `Docker/AI`.

**Changes in this project:**
- **New `Shell/Unix/Init.Shell-Env.sh`** (the same in the 17 projects, the `Site/Scripts` templates and `Docker/AI/Scripts/Shell-Env`): creates `~/.adpc` (mode 700) and `~/.adpc/shell.env` (600) from `shell.env.example`, asks for the password twice without showing it and saves it in `PASSWORD` with the right quotes. Options: `--password` (change only the password), `--check` (check without changing), `--force` (recreate, keeping a copy first) and `--help`. It does not use `sudo`, writes nothing in the project and does not change an existing file.
- **`Shell/Unix/shell.env.example`:** the install steps show the script first; the manual steps follow.
- **Guide** `docs/AI/guides/ADPC_Shell_Env_Guide_{EN,ES}_V1.0.0.md` (install, check and common problems) and **README**.

- **Guide `docs/AI/guides/ADPC_Shell_Env_Guide_{EN,ES}_V1.0.0.md`:** new "Frequently asked questions" section: where it is run (on the machine, not in Docker), no `sudo`, it does not change the system password, no Docker rebuild needed, it can be moved if the model goes with it, and its copy outside the projects in `Docker/AI/Scripts/Shell-Env/`.

**Verification:** tested on macOS and on Linux (inside a container, in `/tmp`, removed afterwards) with a temporary file: a password with `'`, `$`, `\`, quotes and spaces is read back exactly; a value given when calling a script still wins; modes 600 / 700; an existing file is not overwritten; an empty `--password` changes nothing; `--force` keeps a copy. The real `~/.adpc/shell.env` was not created: the user does it.

### 10. Nomenclatura: `func` / `proc` / `mtd`

**User request:** functions are named `funcName`, procedures `procName` and methods `mtdName` (never `fn`); review what was done and rename `Init.ShellEnv.sh` to `Init.Shell-Env.sh`.

**Changes in this project:**
- **`Shell/Unix/Init.Shell-Env.sh`:** the script is now named `Init.Shell-Env.sh` (formerly `Init.ShellEnv.sh`) and its internal functions follow the naming rule: `funcCheck` (returns a value), `procUsage`, `procAskPassword` and `procWritePassword` (return nothing). Documentation updated with the new name.
- **`vite.config.js`:** `fnExistingTargets` → `funcExistingTargets` (standalone function: `func` prefix, never `fn`). README updated.

**Verification:** `node --check` and loading `vite.config.js` pass; `bash -n` of the script passes.

### 11. Users out of the scripts (like the password)

**User's request:** the root user and the SSH user should not be written in the scripts either, like the password, because the user name can be found out too.

**Changes in this project:**
- **`Shell/Unix/*.sh`:** `USER_ROOT`, `USER_SSH` and `USER_FTP` have no default any more (`${VAR:-}`, before `$(id -un)`); they only come from `~/.adpc/shell.env` or the environment variable. The scripts that use them (`chown`, `mysqldump`) stop with `ERROR: USER_SSH … is empty` before touching anything (a `chown` with an empty user would only change the group).
- **`Shell/Unix/Init.Shell-Env.sh`:** asks for the users when it creates the file (Enter accepts the proposed value: `root`, your current user and the same as `USER_SSH`) and has the new option `--users`, which also works for a file created before. `--check` shows the users; the password is still never shown.
- **`Shell/Unix/shell.env.example`:** `USER_ROOT`, `USER_SSH` and `USER_FTP` uncommented and empty; `GROUP` stays commented.
- **Guide and README:** no real user names; script table regenerated, `--users` option, new error in "Common problems" and the FAQ "Why are the users not in the scripts?".

**Check:** `bash -n` of every script without errors and no user name written in them. Installer tested on macOS and Linux (create, `--users` on a file with the old format, `--check`, password with special characters). A script reads the users from the file, stops with the error if they are missing and `USER_SSH=x bash …` still wins. **Left to the user:** `bash Shell/Unix/Init.Shell-Env.sh --users` on the Mac and on the server.

### 12. Review after the user's test

**User's request:** tested (the Mac `~/.adpc/shell.env` with the three users); look for inconsistencies and update the EN + ES documentation.

**Changes in this project:**
- **Script header:** the priority comment states that the users and `PASSWORD` have no default.
- **Documentation:** `--users` added to the FAQ "Can I run it from another folder or move it?" and the `shell.env.example` model with the group text fixed.

**Check:** `bash -n` of every script; on the Mac, with the real file, `GROUP` = `staff`; on Linux (container 47) the user's primary group; unknown user → clear error. The 21 copies of `Init.Shell-Env.sh` and `shell.env.example` are identical.

### 13. Security check before the GitHub commit

**User's request:** check that the `php_vitejs_v1` commit is safe (no Shell user or password, `.env` with the test password) and fix `slim_vitejs_v1`.

**Changes in this project:** no code change. The pending commit is safe: no user name or Shell password in the files to push; the `.env` files use `testuser` with the test password (unchanged); the new build has no user or password (the two credential `console.log` were already commented). **But** `public/build/assets/js/entry-app-1-d05bddef.js`, on GitHub since the first commit (18/08/2023), has the **real** server user and password in two `console.log`: the pending commit deletes it, but it stays in the public history.

**For the user (urgent):** change that password on the server and in the database (it is published) and update it with `bash Shell/Unix/Init.Shell-Env.sh --password`. Pending 5.7 of `Docker/AI`.

### 14. GitHub history cleanup

**User's request:** clean the `php_vitejs_v1` history to remove the leak without deleting the repository; uninstall `git-filter-repo` when done.

**Changes:** on a separate clone, `git filter-repo --replace-text` replaces the real server password and user with `***REMOVED***` in the 25 commits (same messages and dates; new ids, `e886804` → `958eb81`). `git push --force` to `master` with the user's confirmation. The local folder was synced (`git reset --hard origin/master`, no pending changes) and its old objects pruned. The temporary file with the password was deleted right away; `git-filter-repo` was uninstalled.

**Check:** fresh GitHub clone and local folder without the server password or user in any object (checked without printing it).

**For the user:** change the password anyway; any other copy of the repo must be cloned again; optional, ask GitHub Support to purge the cache of the old commits.

- No commit was made.

---

### End of Session: 2026-11-30
