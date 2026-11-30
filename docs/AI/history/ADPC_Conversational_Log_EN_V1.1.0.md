# ADPC Conversational Log — PHP_ViteJS_V1
**Version:** V1.1.0  
**Date:** 2026-11-20  
**Language:** English  
**Project:** PHP_ViteJS_V1  
**Author:** Adison Daniel Pérez Caraballo  
**Follows:** V1.0.0

---

## Session V1.1.0 — 2026-11-20

### Context

Multi-project maintenance session started from the `I_Offertator_V1` VS Code workspace. This project (GitHub repository) has the same code as `PHP_ViteJS_V2` (Bitbucket), which had already been updated to the latest versions. The user asked to update the V1 projects too, using the V2 ones as reference, and to check for any non-test passwords.

### User Requests

1. Review the V2 projects and update the V1 ones so everything is up to date.
2. Report any password that is not a test one.

### Assistant Actions

#### Credential review

- `.env`, `.env.dev`, `.env.init`, `.env.prod` and `.env.example` are tracked in git (and therefore on GitHub).
- Only credential found: the local database user and password (`DB_USERNAME` / `DB_PASSWORD`). They are test values: a single value across the whole git history, the same as the current one, containing "test".
- The history does not and did not contain scripts with passwords, private keys, `.sql`, `auth.json`, `.npmrc` or similar files.
- Values were not displayed during the session (masked review).

#### Update

- New `Shell/Unix/Update.sh` (`755`), copied from `PHP_ViteJS_V2`'s **without** the `USER_ROOT` / `USER_SSH` / `USER_FTP` / `GROUP` / `PASSWORD` block (the script does not use it and the password of the private scripts must not be on GitHub). The V2 `Init.*.sh` scripts were not copied.
- `vite.config.js`: same transformations as in V2 (Vite 8 `rolldownOptions`, no `scss.api`, static-copy 4 with `rename: { stripBase: 1 }` and no `structured`); the result is identical to V2's.
- `composer.json` (`^N` constraints, original formatting) and `composer.lock` regenerated with `composer require -W` on PHP 8.5; `package.json` (same name and formatting) and `package-lock.json` with Node 26.

| Package | Version |
|---|---|
| `kint-php/kint` | 6.1.1 |
| `vlucas/phpdotenv` | 5.8.0 |
| `vite-plugin-live-reload` | 4.0.0 |
| `vite-plugin-static-copy` | 4.1.1 |
| `postcss` | 8.5.33 |
| `sass` | 1.108.2 |
| `vite` | 8.3.8 |

### Verification

| Check | Result |
|---|---|
| Versions vs `PHP_ViteJS_V2` | identical (Composer and npm) |
| `composer audit` / `npm audit` | no advisories / 0 vulnerabilities |
| GET routes (PHP 8.5) | same HTTP codes as V2 on every route |

### Files Created / Modified

| File | Change |
|---|---|
| `Shell/Unix/Update.sh` | New (no credentials) |
| `composer.json` | `^N` constraints |
| `package.json` | Versions, `allowScripts` |
| `vite.config.js` | Vite 8 / static-copy 4 / live-reload 4 |
| `composer.lock` / `package-lock.json` | Regenerated (in `.gitignore`) |
| `README.md` | Maintenance section and credentials note |
| `docs/AI/history/ADPC_Conversational_Log_{EN,ES}_V1.1.0.md` | This session's log |

### Pending / Notes

- Run `bash Shell/Unix/Update.sh` inside Docker to regenerate `vendor/` and `node_modules/`.
- `vite build` fails because `template/libs` is missing (same as in V2, pre-existing).
- No commit was made; all changes are left for the user to review.

### Continuation 2 (same session): fixing the pre-existing issues

**User request:** fix every pre-existing issue listed at the end of the session and update the documentation (EN + ES).

**Changes:**
- `vite.config.js`: `fnExistingTargets` skips (with a warning) static-copy targets whose folder is missing instead of breaking the build; output names without a counter (`asset-[name]-[hash]`, `chunk-…`, `entry-…`): two builds of the same code produce the same files.

**Verification:** In `node:26` and PHP 8.5: build succeeds and is deterministic (two identical builds); every GET route with the same code as before or better.


### Continuation 3 (same session): consistency review

**User request:** review every modified project for inconsistencies caused by the changes and update the documentation and the logs (EN + ES).

**Checked:** `Update.sh` ↔ `composer.json`/`package.json` ↔ locks match (`composer validate`: lock up to date; only the existing "no license" notice); `php -l` (PHP 8.5) with no errors in every PHP file modified or created this session; `bash -n` with no errors in the `Shell` scripts; no mentions of Node 24 or old majors in README / analysis; EN and ES logs with the same structure.

**Inconsistencies fixed:**
- `package.json` → `allowScripts`: `fsevents@2.3.3` was missing (it is in the lock and in V2; the README already listed it as approved). It was lost because scripts were approved inside Docker (Linux), where `fsevents` is not installed; on a Mac `npm install` would have left it pending.

### Continuation 4 (same session): license in `composer.json`

**User request:** solve the "No license specified" notice of `composer validate`.

- `composer.json`: added `"license": "MIT"`, the license of the project `LICENSE` file (as the L11 projects declare).
- `composer.lock` does not change: the license is not part of its `content-hash`. `composer validate` still reports the lock as valid.
- `composer validate` no longer shows any notice.
- `README.md`: license line in "Maintenance & Dependencies".

### Continuation 5 (same session): pending-items document

**User request:** write down everything pending in an EN + ES document in `Docker/AI` and update the logs.

- New document (outside this repo): `ADPC_Project/Docker/AI/Pending/ADPC_Docker_Pending_{EN,ES}_V1.0.0.md`, with checkboxes to tick as items get done. The session is also recorded as session 28 in `Docker/AI/Prompts/ADPC_Docker_History_{EN,ES}_V1.0.0.md`.
- Items that affect this project (document numbering):
  - **1.1** `composer install` (or `Update.sh`) inside the container: the current `vendor` is older than the new `composer.lock`.
  - **1.3** Review the changes and commit (none was made).
  - **2.3** `.env*` files tracked in git (test credentials only).
- No file of this project changed, except this log.

---

### End of Session: 2026-11-20
