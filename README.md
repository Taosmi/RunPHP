# RunPHP

Un framework web en PHP: la lógica vive en una API REST y el HTML queda lo más limpio posible.
Este repositorio incluye también la web [taosmi.es](https://www.taosmi.es), hecha con él.

## Requisitos

- PHP 8.1 o posterior, con `gettext` y `pdo_mysql`
- Apache con `mod_rewrite`

## Configuración

1. Copia `webapps/taosmi.es/app.local.cfg.example` como `app.local.cfg` y pon los datos de la base de datos. Ese archivo no se sube al repositorio.
2. La tabla `Saying` necesita los campos `id`, `quote` y `author`.
3. En tu ordenador puedes activar `console` y `debug` desde `app.local.cfg`, en la sección `[LOGS]`. No los actives en la web publicada.

## Añadir un proyecto a la web

Añade una entrada en `webapps/taosmi.es/data/projects.php`. Para enseñar una captura, indica su dirección en `image`.

Los ficheros de `pages/` son HTML sin PHP. Los datos los pide `statics/js/main.js` a la API: `/v1/projects` y `/v1/saying`.

## Cambios que afectan a código anterior

- `eq()`, `ne()`, `gt()`, `lt()`, `ge()`, `le()` y `like()` devuelven una condición, no un texto SQL. Se usan igual en los filtros, pero ya no se pueden concatenar.
- La sesión se abre solo cuando hace falta. Usa la clase `Session` en lugar de `$_SESSION`.
- Los campos `fields`, `limit` y `offset` de una petición se ignoran si no son válidos.
