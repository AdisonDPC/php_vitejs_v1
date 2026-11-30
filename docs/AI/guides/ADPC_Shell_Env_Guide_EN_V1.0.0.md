# `Shell` script variables — PHP_ViteJS_V1

Version: V1.0.0
Date: 2026-11-28 (updated on 2026-11-30: `Init.Shell-Env.sh` script and users out of the scripts)
Language: English

## What changed

The `Shell/Unix` scripts had the users and the password written in them (`USER_*`, `GROUP`, `PASSWORD`). Since 2026-11-28 **the password is no longer in the repository**: each machine keeps it in `~/.adpc/shell.env`, a file that never goes to git and that the scripts load by themselves.

This repository is public (GitHub): it has no user names either. Since 2026-11-30 the users (`USER_ROOT`, `USER_SSH`, `USER_FTP`) have no default any more (before `$(id -un)`): like in the other projects, they are kept like the password in `~/.adpc/shell.env`, and the scripts that use them stop with a clear error if they are missing.

## Where each value comes from

Each variable takes the **first** value it finds:

| Order | From | Example |
|---|---|---|
| 1 | When calling the script | `USER_SSH=<user> bash Shell/Unix/Init.Remote.sh` |
| 2 | That machine's `~/.adpc/shell.env` | `PASSWORD=${PASSWORD:-'…'}` |
| 3 | The script's default | `GROUP=${GROUP:-www-data}` |

To use another file for one run: `SHELL_ENV_FILE=/path/other.env bash Shell/Unix/<script>.sh`.

## Scripts of this project

| Script | Variables it uses | Default |
|---|---|---|
| `Shell/Unix/Init.Devel.sh` | `USER_SSH`, `GROUP` | `GROUP` = `www-data` |
| `Shell/Unix/Init.Docker.sh` | `GROUP` | `GROUP` = `www-data` |
| `Shell/Unix/Init.Remote.sh` | `USER_SSH`, `GROUP` | `GROUP` = `www-data` |

`USER_ROOT`, `USER_SSH`, `USER_FTP` and `PASSWORD` have no default in any script: they only come from `~/.adpc/shell.env` or the environment variable.

## Install on a new Mac or server

It is done **once per machine** and serves every project. The model is `Shell/Unix/shell.env.example` (no real values).

```bash
bash Shell/Unix/Init.Shell-Env.sh
```

The script `Shell/Unix/Init.Shell-Env.sh` (the same in every project and in `Docker/AI/Scripts/Shell-Env`):

1. Creates `~/.adpc` (mode `700`) and copies the model to `~/.adpc/shell.env` (mode `600`).
2. Asks for the users of that machine (`USER_ROOT`, `USER_SSH`, `USER_FTP`). Enter accepts the value proposed between brackets (`root`, your current user and the same as `USER_SSH`).
3. Asks for the password twice **without showing it** and saves it in `PASSWORD` with the right quotes, even if it contains `'`, `$` or spaces. If you leave it empty, the file is created without a password and you can set it later.
4. Checks the result (permissions, users and whether `PASSWORD` has a value) without showing the password.

It does not use `sudo`, it writes nothing inside the project and, if `~/.adpc/shell.env` already exists, it does not change it.

| Option | What it does |
|---|---|
| (none) | Creates the file and asks for the users and the password. If it already exists, it only checks it |
| `--users` | Changes only the users of the existing file (also for a file created before 2026-11-30) |
| `--password` | Changes only the password of the existing file |
| `--check` | Checks the file without changing anything |
| `--force` | Creates it again from the model (first it keeps a copy `shell.env.backup_<date>` next to it) |
| `--help` | Shows the help |

Another path: `SHELL_ENV_FILE=/path/shell.env bash Shell/Unix/Init.Shell-Env.sh`.

By hand, without the script:

```bash
mkdir -p ~/.adpc
cp Shell/Unix/shell.env.example ~/.adpc/shell.env
chmod 600 ~/.adpc/shell.env
nano ~/.adpc/shell.env      # write the users and the password between the quotes
```

Fill `USER_ROOT`, `USER_SSH` and `USER_FTP` with the users of that machine. Leave the `GROUP` line commented: each script already has its default.

Check (it does not print the password):

```bash
bash Shell/Unix/Init.Shell-Env.sh --check
```

## Usage

- **Normal:** `bash Shell/Unix/Init.Devel.sh` (or the script you need). Run it as your user, not with `sudo`: the script already uses `sudo` inside.
- **Change one value only this time:** `USER_SSH=other bash Shell/Unix/Init.Remote.sh`.
- **With `sudo` in front** (not recommended): `sudo` changes `HOME` and drops the variables, so name the file: `sudo SHELL_ENV_FILE=/home/<user>/.adpc/shell.env bash Shell/Unix/<script>.sh`.

## In Docker (automatic)

The `Docker_NGiNX_PHP_V1` entrypoint runs `Shell/Unix/Init.Docker.sh` as `root` on every start. There is no `~/.adpc/shell.env` inside the container, so it uses the defaults (`GROUP` = `www-data`). It is what it already did: **nothing to configure**.

If a container ever needs another value:

- One variable: add `-e GROUP=other` to that site's `docker run` (`Run/Run_<Environment>.sh`).
- Several: `--env-file /path/outside/git/shell.env` in the `docker run`.
- The password is better in a mounted file than with `-e`: what is passed with `-e` shows in `docker inspect`.

## Common problems

| Symptom | Cause | Fix |
|---|---|---|
| A value of the file is not applied | The script was run with `sudo` (another `HOME`) | Run it as your user or use `SHELL_ENV_FILE=` |
| `ERROR: USER_SSH … is empty` | `~/.adpc/shell.env` has no users (created before 2026-11-30 or not filled) | `bash Shell/Unix/Init.Shell-Env.sh --users` |
| The password is cut | It contains a single quote | Save it with `bash Shell/Unix/Init.Shell-Env.sh --password`, which quotes it right |

## Frequently asked questions

| Question | Answer |
|---|---|
| Where is `Init.Shell-Env.sh` run? | On the machine (Mac terminal or SSH session on the server as your user), **not inside the Docker containers**. Only once per machine: the file serves every project |
| With `sudo`? | No. With `sudo` the file would be created in `/root/.adpc/shell.env` and the scripts, run as your user, would not find it |
| Does it change my computer's or the database password? | No. It only writes a text file; it does not run `passwd` or touch any account. Write the **current** password of that machine's user. If you ever change it in the system, update it here with `--password` |
| Must the image or the containers be rebuilt? | No. Docker does not use this file: `Init.Docker.sh` only uses `GROUP`, with its default |
| Can I run it from another folder or move it? | Yes. It looks for the model in its own folder, so `shell.env.example` must sit next to it (without it, creating or `--force` fail; `--users`, `--password` and `--check` work). Run it with `bash …` or `./…`, never with `source`, and not through a symlink. The target is always `~/.adpc/shell.env` (or `SHELL_ENV_FILE`) |
| Why are the users not in the scripts? | To give no hints: with the user name, only the password is left to guess. Like the password, they are only in each machine's `~/.adpc/shell.env`. `USER_SSH=x bash …` still works for one run |
| Where is it outside the projects? | `Docker/AI/Scripts/Shell-Env/` (script and model, apart from the manuals of `Docker/AI/Guides`) |

## Security

- `~/.adpc/shell.env` with mode `600` and outside any repository.
- The old password is still in the **git history**: consider changing it. The old user names are still there too.
