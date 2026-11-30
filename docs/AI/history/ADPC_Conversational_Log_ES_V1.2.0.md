# ADPC Bitácora Conversacional — PHP_ViteJS_V1
**Versión:** V1.2.0  
**Fecha:** 2026-11-28  
**Idioma:** Español  
**Proyecto:** PHP_ViteJS_V1  
**Autor:** Adison Daniel Pérez Caraballo  
**Continúa:** V1.1.0

---

## Sesión V1.2.0 — 2026-11-27 / 2026-11-28

### Contexto

Sesión multiproyecto iniciada desde el workspace de VS Code de `I_Offertator_V1` (sesión 42 del historial de Docker). El usuario pidió revisar qué faltaba para que `PHP_ViteJS_V1` y `PHP_ViteJS_V2` funcionaran actualizados. Primero se probó sobre copias en contenedores temporales. Después el usuario creó los contenedores `adpc_nginx_php_46` (V1) y `adpc_nginx_php_47` (V2) en `Run_Custom_01.sh` (`VIRTUAL_TYPE=php`) y se trabajó dentro de ellos.

### 1. Revisión inicial

**Petición del usuario:** «¿está todo implementado o qué queda para que funcione todo actualizado?».

**Encontrado** (antes de los cambios):
- **Contenedor 46 sin instalar:** el `vendor` y el `node_modules` venían del Mac (kint 5.0.7, phpdotenv 5.5.0, Vite 4.4.9) y no existía `tmp/.env.run`, así que la página daba «Unable to read any of the environment file(s)». Este repositorio (GitHub) no tiene `Shell/Unix/Init.Docker.sh`, así que nada se instala al arrancar.
- **Fallos compartidos con V2:**
  - El requisito `TEMPLATE_PROVIDER` de `config/dotenv.php`, que es de los Slim.
  - `public/index.php` daba Vite por arrancado siempre que `APP_ENV=devel`.
  - El `public/build` de 2023 no tenía `.vite/manifest.json`.
  - `d($_ENV, …)` mostraba la contraseña de la base de datos en la página.
  - Los 3 fallos de `Tool_ViteJS.php` (`$this->strEntry`, un array en `file_exists()`, `$strEnvironment` sin recibirse).
- **Solo en V1:**
  - El bloque `COMMAND` de `vite.config.js` seguía diciendo `--mode development|production` (esos modos solo cargan `.env`).
  - `src/js/app.js` hacía `console.log` de `__DB_USERNAME__` / `__DB_PASSWORD__`.
- **`.env` / `.env.dev`:**
  - Vite en el 8288 (es el de `Slim_Wipei_V1`) y host `php.devel.docker.com`.
  - Base de datos antigua (`192.168.1.111:3344`, `db_test`).

### 2. Decisiones del usuario

- Host `*.localhost`.
- Los mismos arreglos que en V2.
- Instalar dentro del 46.
- Base de datos de V2.
- Actualizar dependencias.
- No tocar la imagen Docker.

### 3. Cambios en este proyecto

- **`.env` / `.env.dev`** (`.env.prod`, `.env.init` y `.env.example` sin tocar):
  - `APP_URL=http://site-php-vite-01.localhost` y `VITE_SERVER_HMR_HOST=site-php-vite-01.localhost`.
  - `VITE_SERVER_ORIGIN_PORT` y `VITE_SERVER_HMR_CLIENT_PORT` 8288 → **8318** (puerto publicado del 3000 del contenedor 46), con un comentario.
  - `DB_HOST` / `DB_PORT` / `DB_DATABASE` → `192.168.1.253` / `6627` / `DB_SLM_TEST_V1`, igual que V2.
  - **El usuario y la contraseña de prueba se mantienen a propósito:** los `.env*` de V1 están versionados en GitHub, y copiar las credenciales de V2 las publicaría. Este proyecto no se conecta a la base de datos (los `DB_*` solo llegan a `define` en Vite).
- **`config/dotenv.php`, `public/index.php`, `app/Tool/Tool_ViteJS.php`:**
  - Los mismos cambios que en V2 (los archivos quedan idénticos).
  - Sin `TEMPLATE_PROVIDER`.
  - Detección real de Vite por el puerto interno 3000, con vuelta al build.
  - Método nuevo `mtdAssetSource()` para las imágenes.
  - Sin `$_ENV` en `d()`.
  - Los 3 fallos corregidos.
  - `mtdManifest()` sin aviso cuando no hay build.
- **`vite.config.js`:** bloque `COMMAND` igual que V2 (`--mode dev|prod` y notas de npm 12).
- **`src/js/app.js`:** los dos `console.log` de las credenciales quedan comentados, con la explicación.
- **Instalación y dependencias** (dentro del 46):
  - Comandos: `composer update -W`, `npm ci` y actualización `@^N`.
  - Instalado ahora: kint 6.1.1, phpdotenv 5.8.1 y Vite 8.4.0, más postcss 8.5.34, sass 1.108.2, `vite-plugin-live-reload` 4.0.0 y `vite-plugin-static-copy` 4.1.1.
  - `package.json` pasa a `vite` `^8.4.0` y `postcss` `^8.5.34`.
  - `allowScripts` conserva `@parcel/watcher` y `fsevents`.
  - `composer run-script env-dev` crea `tmp/.env.run`.
- **`public/build`:** recompilado con `npm run build` dentro del 46. Ahora tiene `.vite/manifest.json`.
- **README:** sección nueva «Ports & Development in Docker», con los pasos para instalar a mano después de recrear el contenedor, y actualizadas las credenciales, los comandos de Vite, la fecha y la bitácora. Se mantiene solo en inglés, como el resto de repos V1 de GitHub.

### 4. Comprobación (contenedor 46)

- `php -l` correcto.
- **`devel` sin Vite:** 200; todo sale de `/build/...` (200).
- **`devel` con `npm run dev`:** todo sale de `http://site-php-vite-01.localhost:8318` (200). CORS permitido y WebSocket HMR 101.
- **`prod`:** usa el build (200).
- La contraseña no aparece en `public/build` ni en la página.
- Sin avisos nuevos en el log de PHP.
- Al terminar: Vite parado y `env-dev`.

### 5. Queda

- **`tmp/default.txt`** aparece como archivo nuevo en git (lo crea `composer install`; `.gitignore` lo permite a propósito).
- **Rutas:** una ruta inexistente devuelve la página principal (200).

### 6. Scripts de `Shell/Unix` sin credenciales (pendiente 7.2)

**Petición del usuario:** replicar el `Shell` de V2 en V1, pero sin los valores de `USER_*` ni la contraseña, para que no se suban al repositorio.

- `Init.Docker.sh`, `Init.Devel.sh` e `Init.Remote.sh` copiados de V2. Se mantienen las variables `USER_ROOT`, `USER_SSH`, `USER_FTP` y `PASSWORD` (el usuario puede necesitarlas en el futuro), pero con el valor vacío (`''`) y un comentario: se rellenan solo en la copia local y nunca se suben. `GROUP='www-data'` se mantiene, porque es solo el grupo del servidor web.
- Con `USER_SSH` vacío, el `chown` de `Init.Devel.sh` / `Init.Remote.sh` solo cambia el grupo (`:www-data`). Está indicado en un comentario.
- Permisos 644, como en V2 (se ejecutan con `bash`).
- **Comprobación:** `bash -n` correcto en los 4 scripts, sin credenciales ni usuarios (`grep`). `Init.Docker.sh` dentro del 46 termina con código 0, la web responde 200 y `tmp/.env.run` queda en `env-dev`. Git no ve cambios de modo.
- **Efecto:** el contenedor 46 ya se instala solo al arrancar, como el 47. El README de V1 está actualizado.

### 7. Variables de los scripts `Shell` sin la contraseña en el repositorio

**Petición del usuario:** aplicar en todos los `Shell` con estas variables el patrón `${VAR:-valor}`, documentarlo en cada proyecto de forma clara y dejar un modelo del archivo de cada máquina para instalar un Mac o servidor nuevo.

**Decisiones del usuario:** proyectos del workspace + plantillas `Site/Scripts`; los usuarios siguen escritos como valores por defecto y solo sale la contraseña; archivo de cada máquina `~/.adpc/shell.env`, con un modelo documentado.

**Cambios en este proyecto:**
- **3 scripts** de `Shell/Unix`: el bloque `USER_ROOT` / `USER_SSH` / `USER_FTP` / `GROUP` / `PASSWORD` pasa a `VAR=${VAR:-valor}`, entre `# BEGIN - SHELL VARIABLES.` y `# END - SHELL VARIABLES.`, y primero carga `~/.adpc/shell.env` si existe (otra ruta: `SHELL_ENV_FILE=`). Valores por defecto: `USER_SSH` / `USER_FTP` = `$(id -un)` (repositorio público: sin nombres de usuario), `GROUP` = `www-data`. Esto sustituye a la versión con valores vacíos de la sección 6. `PASSWORD` queda sin valor por defecto: ya no está escrita en ningún script.
- **Nuevo `Shell/Unix/shell.env.example`:** modelo sin valores reales, con los pasos para instalarlo.
- **Nueva guía** `docs/AI/guides/ADPC_Shell_Env_Guide_ES_V1.0.0.md` (y EN): de dónde sale cada valor, tabla de scripts y variables de este proyecto, instalación en un Mac o servidor nuevo, uso, Docker, problemas típicos y seguridad.
- **README:** sección «Variables de los scripts `Shell` (usuarios y contraseña)».

**Comprobación:** `bash -n` correcto en todos los scripts y ninguno contiene ya la contraseña. Dentro de su contenedor, `Init.Docker.sh` resuelve las variables como antes (`GROUP` = `www-data`, sin `~/.adpc/shell.env`). Ejecutado completo en el contenedor: código 0 y web 200.

**Queda:** crear `~/.adpc/shell.env` en el Mac y en el servidor antes de usar los backups, y cambiar la contraseña (sigue en el historial de git).

- No se hizo ningún commit.

### 8. Ruta inexistente → 404 y HTTPS de `php.docker` (pendientes 7.3 y 7.1)

**Petición del usuario:** preparar las dos cosas y revisar si el cambio de NGiNX afecta a los demás `sites-available`.

- **`public/index.php` (V1 y V2, idénticos):**
  - Antes de cargar nada, si la ruta no es `/` ni `/index.php`, responde **404** (`text/plain`) y termina.
  - Antes, cualquier URL inexistente devolvía la página principal con 200.
  - Los archivos reales de `public/` los sigue sirviendo NGiNX.
- **Comprobado en los contenedores 46 y 47 (HTTP):**
  - `/`, `/index.php` y `/?a=1` → 200.
  - `/no-existe`, `/composer.json` y `/Shell/...` → 404.
  - Un JS inexistente de `build/` → 404 de NGiNX.
  - `php -l` correcto.
- **HTTPS (imagen `adpc/nginx/php:1.0`, `Config/NGiNX/sites-available/php.docker`):**
  - El bloque 443 pasa a `root /var/www/html/public`, igual que el 80, con un comentario.
  - Antes, por HTTPS, `/` daba 403 y se podían descargar `composer.json` y `Shell/Unix/Init.Docker.sh`.
  - Probado en un contenedor temporal sobre una copia de V2: HTTPS ya responde igual que HTTP.
  - **Para que se aplique, el usuario tiene que reconstruir la imagen y recrear los contenedores.**
- **Otros `sites-available`:** solo `php.docker` tenía distinta la raíz en HTTP y en HTTPS; los demás tipos ya coincidían. El cambio solo afecta a los sitios `php`:
  - En `Run_Custom_01.sh`: `SAO_Cloud_Panel_01_V1`, `SAO_Diver_01_V1` (carpeta vacía), `SAO_QR_Encuestas_Admin_01_V1` y los dos PHP_ViteJS.
  - En `Run_Devel_01.sh`: varios SAO que no están en este Mac.
  - Todos los que tienen `public/` daban 403 por HTTPS y pasarán a responder como por HTTP.

- No se hizo ningún commit.

---

### Fin de Sesión: 2026-11-28

## Continuación de la sesión: 2026-11-30

### 9. Script para crear `~/.adpc/shell.env`

**Petición del usuario:** preparar un comando de inicialización en bash para crear el archivo de cada máquina y ponerlo en todos los proyectos que tienen la plantilla `shell.env.example` y en `Docker/AI`.

**Cambios en este proyecto:**
- **Nuevo `Shell/Unix/Init.Shell-Env.sh`** (igual en los 17 proyectos, en las plantillas `Site/Scripts` y en `Docker/AI/Scripts/Shell-Env`): crea `~/.adpc` (permisos 700) y `~/.adpc/shell.env` (600) desde `shell.env.example`, pide la contraseña dos veces sin mostrarla y la guarda en `PASSWORD` con las comillas correctas. Opciones: `--password` (cambiar solo la contraseña), `--check` (comprobar sin cambiar), `--force` (recrear, con copia antes) y `--help`. No usa `sudo`, no escribe en el proyecto y no cambia un archivo que ya existe.
- **`Shell/Unix/shell.env.example`:** los pasos de instalación indican primero el script; los pasos a mano siguen debajo.
- **Guía** `docs/AI/guides/ADPC_Shell_Env_Guide_{ES,EN}_V1.0.0.md` (instalación, comprobación y problemas típicos) y **README**.

- **Guía `docs/AI/guides/ADPC_Shell_Env_Guide_{ES,EN}_V1.0.0.md`:** nueva sección «Preguntas frecuentes»: dónde se ejecuta (en la máquina, no en Docker), sin `sudo`, no cambia la contraseña del sistema, no hace falta reconstruir Docker, se puede mover si la plantilla va a su lado, y su copia fuera de los proyectos en `Docker/AI/Scripts/Shell-Env/`.

**Comprobación:** probado en macOS y en Linux (dentro de un contenedor, en `/tmp`, borrado después) con un archivo temporal: una contraseña con `'`, `$`, `\`, comillas y espacios se lee exactamente igual; un valor dado al lanzar un script sigue ganando; permisos 600 / 700; no sobrescribe un archivo existente; `--password` vacío no cambia nada; `--force` deja copia. No se ha creado el `~/.adpc/shell.env` real: lo hace el usuario.

### 10. Nomenclatura: `func` / `proc` / `mtd`

**Petición del usuario:** las funciones se llaman `funcNombre`, los procedimientos `procNombre` y los métodos `mtdNombre` (nunca `fn`); revisar lo hecho y renombrar `Init.ShellEnv.sh` a `Init.Shell-Env.sh`.

**Cambios en este proyecto:**
- **`Shell/Unix/Init.Shell-Env.sh`:** el script se llama ahora `Init.Shell-Env.sh` (antes `Init.ShellEnv.sh`) y sus funciones internas siguen la nomenclatura: `funcCheck` (devuelve un valor), `procUsage`, `procAskPassword` y `procWritePassword` (no devuelven nada). Documentación actualizada con el nombre nuevo.
- **`vite.config.js`:** `fnExistingTargets` → `funcExistingTargets` (función suelta: prefijo `func`, nunca `fn`). README actualizado.

**Comprobación:** `node --check` y carga del `vite.config.js` correctos; `bash -n` del script correcto.

### 11. Usuarios fuera de los scripts (como la contraseña)

**Petición del usuario:** que el usuario root y el usuario SSH tampoco estén escritos en los scripts, igual que la contraseña, porque el nombre de usuario también se puede averiguar.

**Cambios en este proyecto:**
- **`Shell/Unix/*.sh`:** `USER_ROOT`, `USER_SSH` y `USER_FTP` ya no tienen valor por defecto (`${VAR:-}`, antes `$(id -un)`); solo salen de `~/.adpc/shell.env` o de la variable de entorno. Los scripts que los usan (`chown`, `mysqldump`) paran con `ERROR: USER_SSH … is empty` antes de tocar nada (un `chown` con el usuario vacío cambiaría solo el grupo).
- **`Shell/Unix/Init.Shell-Env.sh`:** pregunta los usuarios al crear el archivo (Enter acepta el valor propuesto: `root`, tu usuario actual y el mismo que `USER_SSH`) y tiene la opción nueva `--users`, que también sirve para un archivo creado antes. `--check` enseña los usuarios; la contraseña sigue sin mostrarse.
- **`Shell/Unix/shell.env.example`:** `USER_ROOT`, `USER_SSH` y `USER_FTP` sin comentar y vacíos; `GROUP` sigue comentado.
- **Guía y README:** sin nombres de usuario reales; tabla de scripts regenerada, opción `--users`, error nuevo en «Problemas típicos» y pregunta frecuente «¿Por qué los usuarios no están en los scripts?».

**Comprobación:** `bash -n` de todos los scripts sin errores y ningún nombre de usuario escrito en ellos. Instalador probado en macOS y Linux (crear, `--users` sobre un archivo con el formato antiguo, `--check`, contraseña con caracteres especiales). Un script lee los usuarios del archivo, para con el error si faltan y `USER_SSH=x bash …` sigue ganando. **Pendiente del usuario:** `bash Shell/Unix/Init.Shell-Env.sh --users` en el Mac y en el servidor.

### 12. Revisión tras la prueba del usuario

**Petición del usuario:** probado (`~/.adpc/shell.env` del Mac con los tres usuarios); revisar incoherencias y actualizar la documentación EN + ES.

**Cambios en este proyecto:**
- **Cabecera de los scripts:** el comentario de prioridad aclara que los usuarios y `PASSWORD` no tienen valor por defecto.
- **Documentación:** `--users` añadido a la pregunta «¿Puedo ejecutarlo desde otra carpeta o moverlo?» y modelo `shell.env.example` con el texto del grupo corregido.

**Comprobación:** `bash -n` de todos los scripts; en el Mac, con el archivo real, `GROUP` = `staff`; en Linux (contenedor 47) el grupo principal del usuario; usuario inexistente → error claro. Las 21 copias de `Init.Shell-Env.sh` y de `shell.env.example` son iguales.

### 13. Revisión de seguridad antes del commit en GitHub

**Petición del usuario:** comprobar que el commit de `php_vitejs_v1` es seguro (sin usuario ni contraseña del Shell, `.env` con la contraseña de prueba) y arreglar `slim_vitejs_v1`.

**Cambios en este proyecto:** ninguno de código. El commit pendiente ya es seguro: ningún nombre de usuario ni la contraseña del Shell en los archivos que se suben; los `.env` usan `testuser` con la contraseña de prueba (sin cambios); el build nuevo no contiene usuario ni contraseña (los dos `console.log` de credenciales ya estaban comentados). **Pero** `public/build/assets/js/entry-app-1-d05bddef.js`, en GitHub desde el primer commit (18/08/2023), tiene el usuario y la contraseña **reales** del servidor en dos `console.log`: el commit pendiente lo borra, pero sigue en el historial público.

**Para el usuario (urgente):** cambiar esa contraseña en el servidor y en la base de datos (está publicada) y actualizarla con `bash Shell/Unix/Init.Shell-Env.sh --password`. Pendiente 5.7 de `Docker/AI`.

### 14. Limpieza del historial de GitHub

**Petición del usuario:** limpiar el historial de `php_vitejs_v1` para quitar la fuga sin eliminar el repositorio; desinstalar `git-filter-repo` al acabar.

**Cambios:** sobre un clon aparte, `git filter-repo --replace-text` sustituye la contraseña y el usuario reales del servidor por `***REMOVED***` en los 25 commits (mensajes y fechas iguales; nuevos identificadores, `e886804` → `958eb81`). `git push --force` a `master` con confirmación del usuario. La carpeta local se sincronizó (`git reset --hard origin/master`, sin cambios pendientes) y se limpiaron sus objetos antiguos. El archivo temporal con la contraseña se borró al momento; `git-filter-repo` se desinstaló.

**Comprobación:** clon nuevo de GitHub y carpeta local sin la contraseña ni el usuario del servidor en ningún objeto (comprobado sin mostrarla).

**Para el usuario:** cambiar la contraseña igualmente; cualquier otra copia del repo debe volver a clonarse; opcional, pedir a GitHub Support la purga de la caché de los commits antiguos.

- No se hizo ningún commit.

---

### Fin de Sesión: 2026-11-30
