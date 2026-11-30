#!/bin/bash

# BEGIN - SHELL VARIABLES.
# The values of each machine (users and the password) live in ~/.adpc/shell.env, never in git.
# Model of that file: Shell/Unix/shell.env.example. Priority: value given when calling the script
# (USER_SSH=x bash ...) > ~/.adpc/shell.env > default below (users and PASSWORD have none).
# Another file: SHELL_ENV_FILE=<path>.

SHELL_ENV_FILE=${SHELL_ENV_FILE:-${HOME}/.adpc/shell.env};

[ -f "${SHELL_ENV_FILE}" ] && . "${SHELL_ENV_FILE}";

USER_ROOT=${USER_ROOT:-};
USER_SSH=${USER_SSH:-};
USER_FTP=${USER_FTP:-};
GROUP=${GROUP:-www-data};
PASSWORD=${PASSWORD:-};

# END - SHELL VARIABLES.

READLINK=$(readlink -f ${0});
ROOT_PATH=$(dirname $(dirname $(dirname ${READLINK})));

echo 'ROOT_PATH = '${ROOT_PATH};

echo 'Set access permissions in Slim folders.';

find ${ROOT_PATH} -type d -exec chmod 755 {} +;

echo 'Set access permissions in Slim files.';

find ${ROOT_PATH} -type f -exec chmod 644 {} +;

echo 'Set access permissions in Shell folders.';

find ${ROOT_PATH}/Shell -type d -exec chmod 770 {} +;

echo 'Set Owners and Groups in Laravel folders.';

chown -R :${GROUP} ${ROOT_PATH};

echo 'Set access permissions in "Init.sh" file.';

# find ${ROOT_PATH}/Shell/Unix -name "*.sh" -exec chmod 700 {} +;

# rm -Rf ${ROOT_PATH}/vendor;

# Reinstall node_modules from package-lock.json on every start ("npm ci" deletes it first),
# so the host (macOS) binaries never mix with the container (Linux) ones.

if [ -f ${ROOT_PATH}/package-lock.json ]; then

    (cd ${ROOT_PATH} && npm ci --no-audit --no-fund);

fi

composer self-update;

# Install the packages locked in composer.lock, so vendor never drifts from the lock.
# No "composer clear-cache" here: it would force a full re-download on every start.

composer install --no-interaction;
composer dump-autoload;

composer run-script env-dev;
