# Variables de los scripts `Shell` — PHP_ViteJS_V1

Versión: V1.0.0
Fecha: 2026-11-28 (actualizada el 2026-11-30: script `Init.Shell-Env.sh` y usuarios fuera de los scripts)
Idioma: Español

## Qué ha cambiado

Los scripts de `Shell/Unix` llevaban escritos los usuarios y la contraseña (`USER_*`, `GROUP`, `PASSWORD`). Desde el 2026-11-28 **la contraseña ya no está en el repositorio**: cada máquina la guarda en `~/.adpc/shell.env`, un archivo que nunca va a git y que los scripts cargan solos.

Este repositorio es público (GitHub): tampoco lleva nombres de usuario. Desde el 2026-11-30 los usuarios (`USER_ROOT`, `USER_SSH`, `USER_FTP`) ya no tienen valor por defecto (antes `$(id -un)`): igual que en el resto de proyectos, se guardan como la contraseña en `~/.adpc/shell.env`, y los scripts que los usan paran con un error claro si faltan.

## De dónde sale cada valor

Cada variable toma el **primer** valor que encuentre:

| Orden | De dónde | Ejemplo |
|---|---|---|
| 1 | Al lanzar el script | `USER_SSH=<usuario> bash Shell/Unix/Init.Remote.sh` |
| 2 | `~/.adpc/shell.env` de esa máquina | `PASSWORD=${PASSWORD:-'…'}` |
| 3 | El valor por defecto del script | `GROUP=${GROUP:-www-data}` |

Para usar otro archivo en una ejecución: `SHELL_ENV_FILE=/ruta/otro.env bash Shell/Unix/<script>.sh`.

## Scripts de este proyecto

| Script | Variables que usa | Valor por defecto |
|---|---|---|
| `Shell/Unix/Init.Devel.sh` | `USER_SSH`, `GROUP` | `GROUP` = `www-data` |
| `Shell/Unix/Init.Docker.sh` | `GROUP` | `GROUP` = `www-data` |
| `Shell/Unix/Init.Remote.sh` | `USER_SSH`, `GROUP` | `GROUP` = `www-data` |

`USER_ROOT`, `USER_SSH`, `USER_FTP` y `PASSWORD` no tienen valor por defecto en ningún script: solo salen de `~/.adpc/shell.env` o de la variable de entorno.

## Instalar en un Mac o servidor nuevo

Se hace **una vez por máquina** y sirve para todos los proyectos. El modelo está en `Shell/Unix/shell.env.example` (sin valores reales).

```bash
bash Shell/Unix/Init.Shell-Env.sh
```

El script `Shell/Unix/Init.Shell-Env.sh` (el mismo en todos los proyectos y en `Docker/AI/Scripts/Shell-Env`):

1. Crea `~/.adpc` (permisos `700`) y copia el modelo a `~/.adpc/shell.env` (permisos `600`).
2. Pregunta los usuarios de esa máquina (`USER_ROOT`, `USER_SSH`, `USER_FTP`). Con Enter acepta el valor propuesto entre corchetes (`root`, tu usuario actual y el mismo que `USER_SSH`).
3. Pide la contraseña dos veces **sin mostrarla** y la guarda en `PASSWORD` con las comillas correctas, aunque lleve `'`, `$` o espacios. Si la dejas vacía, el archivo queda creado sin contraseña y la puedes poner después.
4. Comprueba el resultado (permisos, usuarios y si `PASSWORD` tiene valor) sin enseñar la contraseña.

No usa `sudo`, no escribe nada dentro del proyecto y, si `~/.adpc/shell.env` ya existe, no lo cambia.

| Opción | Qué hace |
|---|---|
| (ninguna) | Crea el archivo y pide los usuarios y la contraseña. Si ya existe, solo lo comprueba |
| `--users` | Cambia solo los usuarios del archivo que ya existe (también sirve para un archivo creado antes del 2026-11-30) |
| `--password` | Cambia solo la contraseña del archivo que ya existe |
| `--check` | Comprueba el archivo sin cambiar nada |
| `--force` | Lo vuelve a crear desde el modelo (antes guarda una copia `shell.env.backup_<fecha>` junto a él) |
| `--help` | Muestra la ayuda |

Para otra ruta: `SHELL_ENV_FILE=/ruta/shell.env bash Shell/Unix/Init.Shell-Env.sh`.

A mano, sin el script:

```bash
mkdir -p ~/.adpc
cp Shell/Unix/shell.env.example ~/.adpc/shell.env
chmod 600 ~/.adpc/shell.env
nano ~/.adpc/shell.env      # escribe los usuarios y la contraseña entre las comillas
```

Rellena `USER_ROOT`, `USER_SSH` y `USER_FTP` con los usuarios de esa máquina. Deja comentada la línea de `GROUP`: cada script ya tiene su valor por defecto.

Comprobación (no muestra la contraseña):

```bash
bash Shell/Unix/Init.Shell-Env.sh --check
```

## Uso

- **Normal:** `bash Shell/Unix/Init.Devel.sh` (o el script que toque). Lánzalo con tu usuario, no con `sudo`: el script ya usa `sudo` por dentro.
- **Cambiar un valor solo esta vez:** `USER_SSH=otro bash Shell/Unix/Init.Remote.sh`.
- **Con `sudo` delante** (no recomendado): `sudo` cambia `HOME` y borra las variables, así que hay que indicar el archivo: `sudo SHELL_ENV_FILE=/home/<usuario>/.adpc/shell.env bash Shell/Unix/<script>.sh`.

## En Docker (automático)

El entrypoint de `Docker_NGiNX_PHP_V1` ejecuta `Shell/Unix/Init.Docker.sh` como `root` en cada arranque. Dentro del contenedor no existe `~/.adpc/shell.env`, así que usa los valores por defecto (`GROUP` = `www-data`). Es lo mismo que hacía antes: **no hay que configurar nada**.

Si algún día hiciera falta otro valor dentro de un contenedor:

- Una variable: añade `-e GROUP=otro` al `docker run` de ese sitio (`Run/Run_<Entorno>.sh`).
- Varias: `--env-file /ruta/fuera/de/git/shell.env` en el `docker run`.
- La contraseña, mejor en un archivo montado que con `-e`: lo que se pasa con `-e` se ve con `docker inspect`.

## Problemas típicos

| Síntoma | Causa | Solución |
|---|---|---|
| Un valor del archivo no se aplica | Lanzaste el script con `sudo` (otro `HOME`) | Lánzalo con tu usuario o usa `SHELL_ENV_FILE=` |
| `ERROR: USER_SSH … is empty` | `~/.adpc/shell.env` no tiene usuarios (creado antes del 2026-11-30 o sin rellenar) | `bash Shell/Unix/Init.Shell-Env.sh --users` |
| La contraseña se corta | Lleva una comilla simple | Guárdala con `bash Shell/Unix/Init.Shell-Env.sh --password`, que pone bien las comillas |

## Preguntas frecuentes

| Pregunta | Respuesta |
|---|---|
| ¿Dónde se ejecuta `Init.Shell-Env.sh`? | En la máquina (terminal del Mac o sesión SSH del servidor con tu usuario), **no dentro de los contenedores Docker**. Una sola vez por máquina: el archivo sirve para todos los proyectos |
| ¿Con `sudo`? | No. Con `sudo` el archivo se crearía en `/root/.adpc/shell.env` y los scripts, que se lanzan con tu usuario, no lo encontrarían |
| ¿Cambia la contraseña de mi equipo o de la base de datos? | No. Solo escribe un archivo de texto; no ejecuta `passwd` ni toca ninguna cuenta. Hay que escribir la contraseña **actual** del usuario de esa máquina. Si algún día la cambias en el sistema, actualízala aquí con `--password` |
| ¿Hay que reconstruir la imagen o los contenedores? | No. Docker no usa este archivo: `Init.Docker.sh` solo usa `GROUP`, con su valor por defecto |
| ¿Puedo ejecutarlo desde otra carpeta o moverlo? | Sí. Busca la plantilla en su propia carpeta, así que `shell.env.example` debe estar junto a él (sin ella, crear o `--force` fallan; `--users`, `--password` y `--check` funcionan). Lánzalo con `bash …` o `./…`, nunca con `source`, y no a través de un enlace simbólico. El destino siempre es `~/.adpc/shell.env` (o `SHELL_ENV_FILE`) |
| ¿Por qué los usuarios no están en los scripts? | Para no dar pistas: con el nombre de usuario solo falta adivinar la contraseña. Como la contraseña, solo están en `~/.adpc/shell.env` de cada máquina. `USER_SSH=x bash …` sigue sirviendo para una sola vez |
| ¿Dónde está fuera de los proyectos? | `Docker/AI/Scripts/Shell-Env/` (script y plantilla, separados de los manuales de `Docker/AI/Guides`) |

## Seguridad

- `~/.adpc/shell.env` con permisos `600` y fuera de cualquier repositorio.
- La contraseña antigua sigue en el **historial de git**: conviene cambiarla. Los nombres de usuario antiguos también siguen ahí.
