#!/bin/bash

READLINK=$(readlink -f ${0});
ROOT_PATH=$(dirname $(dirname $(dirname ${READLINK})));

echo 'ROOT_PATH = '${ROOT_PATH};

cd ${ROOT_PATH};

# Load Node LTS (v26) through nvm when available.
export NVM_DIR="${HOME}/.nvm";
[ -s "${NVM_DIR}/nvm.sh" ] && . "${NVM_DIR}/nvm.sh" && nvm use 26 > /dev/null 2>&1;

if ! command -v node > /dev/null; then
    echo 'ERROR: Node is not installed.';
    exit 1;
fi;

if [ "$(node -p 'process.versions.node.split(".")[0]')" != '26' ]; then
    echo "WARNING: Node 26 LTS expected, found $(node -v).";
fi;

echo "node: $(node -v) | npm: $(npm -v)";

# Backup with timestamp before any changes.
TIMESTAMP=$(date +%Y%m%d_%H%M%S);

echo "Creating backups with timestamp: ${TIMESTAMP}";

[ -f composer.json     ] && cp composer.json     composer.json.backup_${TIMESTAMP};
[ -f composer.lock     ] && cp composer.lock     composer.lock.backup_${TIMESTAMP};
[ -f package.json      ] && cp package.json      package.json.backup_${TIMESTAMP};
[ -f package-lock.json ] && cp package-lock.json package-lock.json.backup_${TIMESTAMP};

echo 'Backups created:';

[ -f composer.json.backup_${TIMESTAMP}     ] && echo "  -  composer.json.backup_${TIMESTAMP}";
[ -f composer.lock.backup_${TIMESTAMP}     ] && echo "  -  composer.lock.backup_${TIMESTAMP}";
[ -f package.json.backup_${TIMESTAMP}      ] && echo "  -  package.json.backup_${TIMESTAMP}";
[ -f package-lock.json.backup_${TIMESTAMP} ] && echo "  -  package-lock.json.backup_${TIMESTAMP}";

# Clean previous installation to avoid conflicts.
rm -rf vendor node_modules composer.lock package-lock.json;

# Composer versions are limited to the current major (^N) to avoid breaking changes.
composer require -W \
    kint-php/kint:^6 \
    vlucas/phpdotenv:^5;

# npm versions are limited to the current major (^N) to avoid breaking changes.
# Overrides live in package.json.
npm install --no-audit --no-fund \
    vite-plugin-live-reload@^4 \
    vite-plugin-static-copy@^4;

npm install --save-dev --no-audit --no-fund \
    postcss@^8 \
    sass@^1 \
    vite@^8;

# npm >= 11.19 blocks install scripts that are not approved (allowScripts in package.json).
# Only the packages that are actually installed and pending are approved.
if npm install-scripts ls > /dev/null 2>&1; then
    PENDING=$(npm install-scripts ls 2>/dev/null | sed -nE "s/^  (@?[^@ ]+)@[0-9].*/\1/p");

    for PKG in @parcel/watcher fsevents; do
        echo "${PENDING}" | grep -qx "${PKG}" && npm install-scripts approve "${PKG}";
    done;
fi;

echo 'composer: Installation completed. Checking vulnerabilities...';

composer audit;

echo 'npm: Installation completed. Checking vulnerabilities...';

npm audit --audit-level=moderate;
