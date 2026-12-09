# ADPC Bitácora Conversacional — PHP_ViteJS_V1
**Versión:** V1.3.0  
**Fecha:** 2026-12-09  
**Idioma:** Español  
**Proyecto:** PHP_ViteJS_V1  
**Autor:** Adison Daniel Pérez Caraballo  
**Continúa:** V1.2.0

---

## Sesión V1.3.0 — 2026-12-09

### 1. Comprobar si hay actualizaciones nuevas y aplicarlas

**Petición del usuario:** comprobar si hay versiones nuevas desde la última actualización (hace una o dos semanas) y, si las hay, actualizar sin romper el proyecto.

**Cambio (dentro de `adpc_nginx_php_46`):** `composer update` sin cambiar de versión mayor (1 paquetes del lock, directos abajo) y `npm update --save` + `npm ci` desde cero.

**Composer (directos):**

- (ninguno)

**npm (directos):**

- `sass` 1.108.2 → 1.109.0
- `vite` 8.4.0 → 8.4.2

- `public/build`: el build nuevo sale idéntico al versionado (mismo contenido), no se toca.

**Comprobación:** mismos códigos HTTP en las 5 URL recorridas (rutas GET y recursos enlazados); `composer audit` limpio; `npm ci` desde cero sin avisos, `npm audit` sin vulnerabilidades. Con MariaDB arrancada.

- Ninguna versión mayor nueva pendiente.

- No se hizo ningún commit.

---

### Fin de Sesión: 2026-12-09
