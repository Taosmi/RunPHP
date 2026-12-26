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

Copia un `<a class="project">` de `webapps/taosmi.es/pages/index.php` y cambia el enlace, los textos y la imagen. En `statics/main.css`, las clases `game` y `film` eligen qué parte de la imagen se ve en el círculo. `--progress`, de 0 a 100, es la parte del anillo que se rellena. Si el proyecto está terminado, ponle también la clase `done` y la etiqueta "Done"; si no, "WIP". Caben unos cinco proyectos en el ordenador y tres en el móvil sin hacer scroll.

Los ficheros de `pages/` son HTML sin PHP. Lo que cambia, como la cita, lo pide `statics/js/main.js` a la API.

## Cambios que afectan a código anterior

- `eq()`, `ne()`, `gt()`, `lt()`, `ge()`, `le()` y `like()` devuelven una condición, no un texto SQL. Se usan igual en los filtros, pero ya no se pueden concatenar.
- La sesión se abre solo cuando hace falta. Usa la clase `Session` en lugar de `$_SESSION`.
- Los campos `fields`, `limit` y `offset` de una petición se ignoran si no son válidos.
