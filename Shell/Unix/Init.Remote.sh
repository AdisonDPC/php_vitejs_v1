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

# The users are only read from the environment or ~/.adpc/shell.env (no default here).

if [ -z "${USER_SSH}" ]; then
    echo 'ERROR: USER_SSH is empty. Set it in '${SHELL_ENV_FILE}' (bash Shell/Unix/Init.Shell-Env.sh --users).';
    exit 1;
fi

READLINK=$(readlink -f ${0});
ROOT_PATH=$(dirname $(dirname $(dirname ${READLINK})));

echo 'ROOT_PATH = '${ROOT_PATH};

echo 'Set access permissions in Slim folders.';

sudo find ${ROOT_PATH} -type d -exec chmod 755 {} +;

echo 'Set access permissions in Slim files.';

sudo find ${ROOT_PATH} -type f -exec chmod 644 {} +;

echo 'Set access permissions in Shell folders.';

sudo find ${ROOT_PATH}/Shell -type d -exec chmod 770 {} +;

echo 'Set Owners and Groups in Laravel folders.';

sudo chown -R ${USER_SSH}:${GROUP} ${ROOT_PATH};

echo 'Set access permissions in "Init.sh" file.';

# sudo find ${ROOT_PATH}/Shell/Unix -name "*.sh" -exec chmod 700 {} +;

# sudo rm -Rf ${ROOT_PATH}/vendor;
sudo rm -Rf ${ROOT_PATH}/node_modules;

sudo composer self-update;

sudo composer clear-cache;
sudo composer dump-autoload;

sudo composer run-script env-dev;
