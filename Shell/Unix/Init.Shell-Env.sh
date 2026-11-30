#!/bin/bash

# ADPC - Creates the per-machine file ~/.adpc/shell.env from the shell.env.example model that sits
# next to this script, asks for the users of this machine and the password (hidden).
#
# Run it once on each new Mac or server (it is the same script in every project and in
# Docker/AI/Scripts/Shell-Env, any copy works):
#
#     bash Shell/Unix/Init.Shell-Env.sh                 # create the file (asks users and password)
#     bash Shell/Unix/Init.Shell-Env.sh --users         # change only the users of the file
#     bash Shell/Unix/Init.Shell-Env.sh --password      # change only the password of the file
#     bash Shell/Unix/Init.Shell-Env.sh --force         # recreate it from the model (backup first)
#     bash Shell/Unix/Init.Shell-Env.sh --check         # check the file without changing it
#
# Another path: SHELL_ENV_FILE=/path/shell.env bash Shell/Unix/Init.Shell-Env.sh
# It never prints the password, never writes it in the project and never uses sudo.
# Guide: ADPC_Shell_Env_Guide_{EN,ES}_V1.0.0.md

set -u

SCRIPT_PATH=$(cd "$(dirname "${0}")" && pwd);
MODEL_FILE=${SCRIPT_PATH}/shell.env.example;
TARGET_FILE=${SHELL_ENV_FILE:-${HOME}/.adpc/shell.env};
TARGET_PATH=$(dirname "${TARGET_FILE}");

MODE=create;

procUsage() {
    sed -n '3,17p' "${0}" | sed 's/^# \{0,1\}//';
}

for ARGUMENT in "$@"; do
    case "${ARGUMENT}" in
        --users) MODE=users ;;
        --password) MODE=password ;;
        --force) MODE=force ;;
        --check) MODE=check ;;
        -h|--help) procUsage; exit 0 ;;
        *) echo "Unknown option: ${ARGUMENT}" >&2; procUsage; exit 1 ;;
    esac
done

# Returns the value that the file gives to one variable. It loads the file in a subshell without
# that variable in the environment, so nothing of the file stays in this shell.
funcReadValue() {

    local NAME=${1};

    ( unset "${NAME}"; source "${TARGET_FILE}" >/dev/null 2>&1; eval "printf '%s' \"\${${NAME}:-}\"" );

}

# Checks the file: permissions, the users and whether the password is set (it only says
# "set" / "empty" for the password, never shows it).
funcCheck() {

    if [ ! -f "${TARGET_FILE}" ]; then
        echo "MISSING: ${TARGET_FILE} does not exist. Run this script without options to create it.";
        return 1;
    fi

    local PERMISSIONS NAME VALUE;
    # GNU stat (Linux server) first: on Linux "stat -f" is valid too but means something else.
    PERMISSIONS=$(stat -c '%a' "${TARGET_FILE}" 2>/dev/null || stat -f '%Lp' "${TARGET_FILE}");

    echo "File:        ${TARGET_FILE}";
    echo "Permissions: ${PERMISSIONS} (expected 600)";

    for NAME in USER_ROOT USER_SSH USER_FTP; do
        VALUE=$(funcReadValue "${NAME}");
        if [ -n "${VALUE}" ]; then
            printf '%-12s %s\n' "${NAME}:" "${VALUE}";
        else
            printf '%-12s %s\n' "${NAME}:" 'EMPTY (the Init/Clean/Backup scripts that use it will stop; run --users)';
        fi
    done

    if [ -n "$(funcReadValue PASSWORD)" ]; then
        echo "PASSWORD:    set";
    else
        echo "PASSWORD:    EMPTY (the Backups/*.sh scripts will stop until you set it)";
    fi

    [ "${PERMISSIONS}" = "600" ] || echo "WARNING: run  chmod 600 ${TARGET_FILE}";

    return 0;

}

# Writes one NAME=${NAME:-'value'} line of the file with the value quoted for bash (a ' becomes
# '\''), keeping the ${NAME:-...} form so a value given when calling a script still wins. It
# replaces the line, also a commented one of the model ("# NAME="), or adds it at the end. The
# value travels through the environment, never through the command line (ps would show it).
procWriteValue() {

    local NAME=${1} VALUE=${2} TEMPORARY_FILE;

    TEMPORARY_FILE=$(mktemp "${TARGET_PATH}/.shell.env.XXXXXX") || exit 1;

    ADPC_NAME=${NAME} ADPC_VALUE=${VALUE} awk '
        BEGIN {
            name = ENVIRON["ADPC_NAME"];
            value = ENVIRON["ADPC_VALUE"];
            gsub(/\047/, "\047\\\047\047", value);
            line = name "=${" name ":-\047" value "\047}";
        }
        !done && $0 ~ ("^(# ?)?" name "=") { print line; done = 1; next }
        { print }
        END { if (!done) print line }
    ' "${TARGET_FILE}" > "${TEMPORARY_FILE}" || { rm -f "${TEMPORARY_FILE}"; exit 1; }

    chmod 600 "${TEMPORARY_FILE}";
    mv -f "${TEMPORARY_FILE}" "${TARGET_FILE}";

}

# Asks one user name. Enter keeps the proposed value (the current one of the file, or a sensible
# default). Only letters, digits, ".", "_" and "-" are accepted.
procAskUser() {

    local NAME=${1} TEXT=${2} PROPOSED=${3} ANSWER;

    while true; do

        read -r -p "${NAME} - ${TEXT} [${PROPOSED}]: " ANSWER;

        ANSWER=${ANSWER:-${PROPOSED}};

        if [[ "${ANSWER}" =~ ^[A-Za-z0-9._-]+$ ]]; then
            procWriteValue "${NAME}" "${ANSWER}";
            return 0;
        fi

        echo 'Not valid: use only letters, digits, ".", "_" and "-".';

    done

}

# Asks the three users of this machine and writes them in the file.
procAskUsers() {

    local CURRENT_ROOT CURRENT_SSH CURRENT_FTP;

    CURRENT_ROOT=$(funcReadValue USER_ROOT);
    CURRENT_SSH=$(funcReadValue USER_SSH);

    echo 'Users of THIS machine (Enter = value between brackets):';

    procAskUser USER_ROOT 'administrator user' "${CURRENT_ROOT:-root}";
    procAskUser USER_SSH 'owner of the project files and user of mysqldump' "${CURRENT_SSH:-$(id -un)}";

    CURRENT_SSH=$(funcReadValue USER_SSH);
    CURRENT_FTP=$(funcReadValue USER_FTP);

    procAskUser USER_FTP 'owner of storage/app/public/Media' "${CURRENT_FTP:-${CURRENT_SSH}}";

    echo 'Users saved.';

}

# Asks for the password twice without echo. An empty answer keeps the file without a password.
procAskPassword() {

    local FIRST SECOND;

    while true; do

        read -r -s -p 'Password for the backups (empty = leave it for later): ' FIRST; echo;

        [ -z "${FIRST}" ] && { NEW_PASSWORD=''; return 0; }

        read -r -s -p 'Repeat the password: ' SECOND; echo;

        [ "${FIRST}" = "${SECOND}" ] && { NEW_PASSWORD=${FIRST}; return 0; }

        echo 'They do not match, try again.';

    done

}

umask 077;

if [ "${MODE}" = "check" ]; then
    funcCheck;
    exit $?;
fi

if [ "${MODE}" = "password" ] || [ "${MODE}" = "users" ]; then

    if [ ! -f "${TARGET_FILE}" ]; then
        echo "${TARGET_FILE} does not exist yet. Run this script without options first." >&2;
        exit 1;
    fi

else

    if [ ! -f "${MODEL_FILE}" ]; then
        echo "Model not found: ${MODEL_FILE}" >&2;
        exit 1;
    fi

    if [ -f "${TARGET_FILE}" ]; then

        if [ "${MODE}" != "force" ]; then
            echo "${TARGET_FILE} already exists, it was not changed.";
            echo 'Use --users or --password to change them, or --force to recreate it from the model.';
            echo;
            funcCheck;
            exit 0;
        fi

        BACKUP_FILE=${TARGET_FILE}.backup_$(date +%Y%m%d_%H%M%S);
        cp -p "${TARGET_FILE}" "${BACKUP_FILE}";
        chmod 600 "${BACKUP_FILE}";
        echo "Backup of the old file: ${BACKUP_FILE} (delete it when you no longer need it)";

    fi

    mkdir -p "${TARGET_PATH}";
    chmod 700 "${TARGET_PATH}";

    cp "${MODEL_FILE}" "${TARGET_FILE}";
    chmod 600 "${TARGET_FILE}";

    echo "Created ${TARGET_FILE} from ${MODEL_FILE}";

fi

if [ "${MODE}" != "password" ]; then
    procAskUsers;
fi

if [ "${MODE}" != "users" ]; then

    NEW_PASSWORD='';
    procAskPassword;

    if [ -n "${NEW_PASSWORD}" ]; then
        procWriteValue PASSWORD "${NEW_PASSWORD}";
        echo 'Password saved.';
    elif [ "${MODE}" = "password" ]; then
        echo 'Password not changed.';
    else
        echo "No password saved. Run it later with --password, or edit ${TARGET_FILE}.";
    fi

    unset NEW_PASSWORD;

fi

echo;
funcCheck;
