# ADPC Bitácora Conversacional — PHP_ViteJS_V1
**Versión:** V1.1.0  
**Fecha:** 2026-11-20  
**Idioma:** Español  
**Proyecto:** PHP_ViteJS_V1  
**Autor:** Adison Daniel Pérez Caraballo  
**Continúa:** V1.0.0

---

## Sesión V1.1.0 — 2026-11-20

### Contexto

Sesión de mantenimiento multiproyecto lanzada desde el workspace de VS Code de `I_Offertator_V1`. Este proyecto (repositorio en GitHub) tiene el mismo código que `PHP_ViteJS_V2` (Bitbucket), que ya se había actualizado a la última versión. El usuario pidió actualizar también las V1 tomando como referencia las V2 y revisar si había contraseñas que no fueran de prueba.

### Solicitudes del Usuario

1. Revisar las V2 y actualizar las V1 para tener todo al día.
2. Indicar si existen contraseñas que no sean de prueba.

### Acciones del Asistente

#### Revisión de credenciales

- Los `.env`, `.env.dev`, `.env.init`, `.env.prod` y `.env.example` están en git (y por tanto en GitHub).
- Única credencial encontrada: el usuario y la contraseña de la base de datos local (`DB_USERNAME` / `DB_PASSWORD`). Son de prueba: un único valor en todo el historial de git, igual al actual y con «test» en el valor.
- El historial no contiene ni ha contenido scripts con contraseñas, claves privadas, `.sql`, `auth.json`, `.npmrc` ni similares.
- Los valores no se mostraron en la sesión (revisión enmascarada).

#### Actualización

- Nuevo `Shell/Unix/Update.sh` (`755`), copiado del de `PHP_ViteJS_V2` **sin** el bloque `USER_ROOT` / `USER_SSH` / `USER_FTP` / `GROUP` / `PASSWORD` (el script no lo usa y la contraseña de los scripts privados no debe estar en GitHub). Los `Init.*.sh` de V2 no se copiaron.
- `vite.config.js`: mismas transformaciones que en V2 (Vite 8 `rolldownOptions`, sin `scss.api`, static-copy 4 con `rename: { stripBase: 1 }` y sin `structured`); el resultado es idéntico al de V2.
- `composer.json` (restricciones `^N`, formato original) y `composer.lock` regenerados con `composer require -W` en PHP 8.5 ; `package.json` (mismo nombre y formato) y `package-lock.json` con Node 26.

| Paquete | Versión |
|---|---|
| `kint-php/kint` | 6.1.1 |
| `vlucas/phpdotenv` | 5.8.0 |
| `vite-plugin-live-reload` | 4.0.0 |
| `vite-plugin-static-copy` | 4.1.1 |
| `postcss` | 8.5.33 |
| `sass` | 1.108.2 |
| `vite` | 8.3.8 |

### Verificación

| Comprobación | Resultado |
|---|---|
| Versiones frente a `PHP_ViteJS_V2` | idénticas (Composer y npm) |
| `composer audit` / `npm audit` | sin avisos / 0 vulnerabilidades |
| Rutas GET (PHP 8.5) | mismos códigos HTTP que V2 en todas las rutas |

### Archivos Creados / Modificados

| Archivo | Cambio |
|---|---|
| `Shell/Unix/Update.sh` | Nuevo (sin credenciales) |
| `composer.json` | Restricciones `^N` |
| `package.json` | Versiones, `allowScripts` |
| `vite.config.js` | Vite 8 / static-copy 4 / live-reload 4 |
| `composer.lock` / `package-lock.json` | Regenerados (en `.gitignore`) |
| `README.md` | Sección de mantenimiento y nota de credenciales |
| `docs/AI/history/ADPC_Conversational_Log_{EN,ES}_V1.1.0.md` | Bitácora de esta sesión |

### Pendiente / Notas

- Ejecutar `bash Shell/Unix/Update.sh` dentro de Docker para regenerar `vendor/` y `node_modules/`.
- `vite build` falla porque falta `template/libs` (igual que en V2, ya existía antes).
- No se hizo ningún commit; todos los cambios quedan para que el usuario los revise.

### Continuación 2 (misma sesión): corrección de los fallos que ya existían

**Solicitud del usuario:** corregir todos los fallos previos listados al final de la sesión y actualizar la documentación (EN + ES).

**Cambios:**
- `vite.config.js`: `fnExistingTargets` salta (con aviso) los destinos de static-copy cuya carpeta no existe, en lugar de romper el build; nombres de salida sin contador (`asset-[name]-[hash]`, `chunk-…`, `entry-…`): dos builds del mismo código dan los mismos archivos.

**Verificación:** En `node:26` y PHP 8.5: build correcto y determinista (dos builds idénticos); todas las rutas GET con el mismo código que antes o mejor.


### Continuación 3 (misma sesión): revisión de coherencia

**Solicitud del usuario:** revisar todos los proyectos modificados en busca de incoherencias causadas por los cambios y actualizar la documentación y las bitácoras (EN + ES).

**Comprobado:** `Update.sh` ↔ `composer.json`/`package.json` ↔ locks coinciden (`composer validate`: lock al día; solo el aviso previo de «no license»); `php -l` (PHP 8.5) sin errores en todos los PHP modificados o nuevos de la sesión; `bash -n` sin errores en los scripts de `Shell`; sin menciones a Node 24 ni versiones mayores antiguas en README / análisis; bitácoras EN y ES con la misma estructura.

**Incoherencias corregidas:**
- `package.json` → `allowScripts`: faltaba `fsevents@2.3.3` (está en el lock y en el V2; el README ya lo daba por aprobado). Se perdió porque los scripts se aprobaron dentro de Docker (Linux), donde `fsevents` no se instala; en un Mac `npm install` lo habría dejado pendiente.

### Continuación 4 (misma sesión): licencia en `composer.json`

**Solicitud del usuario:** resolver el aviso «No license specified» de `composer validate`.

- `composer.json`: añadido `"license": "MIT"`, la licencia del archivo `LICENSE` del proyecto (igual que declaran los proyectos L11).
- `composer.lock` no cambia: la licencia no forma parte de su `content-hash`. `composer validate` sigue dando el lock por válido.
- `composer validate` ya no muestra ningún aviso.
- `README.md`: línea de licencia en «Maintenance & Dependencies».

### Continuación 5 (misma sesión): documento de pendientes

**Solicitud del usuario:** dejar apuntado todo lo pendiente en un documento EN + ES en `Docker/AI` y actualizar las bitácoras.

- Nuevo documento (fuera de este repo): `ADPC_Project/Docker/AI/Pending/ADPC_Docker_Pending_{EN,ES}_V1.0.0.md`, con casillas para marcar lo que se vaya haciendo. La sesión queda también como sesión 28 en `Docker/AI/Prompts/ADPC_Docker_History_{EN,ES}_V1.0.0.md`.
- Puntos que afectan a este proyecto (numeración del documento):
  - **1.1** `composer install` (o `Update.sh`) dentro del contenedor: el `vendor` actual es anterior al `composer.lock` nuevo.
  - **1.3** Revisar los cambios y hacer commit (no se hizo ninguno).
  - **2.3** `.env*` versionados en git (solo credenciales de pruebas).
- En este proyecto no se cambió ningún archivo, salvo esta bitácora.

---

### Fin de Sesión: 2026-11-20
