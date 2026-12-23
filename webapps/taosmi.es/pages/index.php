<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taosmi</title>
    <meta name="description" content="Los proyectos de Taosmi: videojuegos, cortos en 3D y software.">
    <meta property="og:title" content="Taosmi">
    <meta property="og:description" content="Los proyectos de Taosmi: videojuegos, cortos en 3D y software.">
    <meta property="og:image" content="https://www.taosmi.es/webapps/taosmi.es/statics/imgs/brainTaosmiLogoBig.png">
    <link rel="icon" type="image/svg+xml" href="/webapps/taosmi.es/statics/imgs/brain.svg">
    <link rel="stylesheet" href="/webapps/taosmi.es/statics/main.css?v=8">
    <script src="/webapps/taosmi.es/statics/js/main.js?v=6" defer></script>
</head>
<body>
    <svg id="trace" aria-hidden="true"><path></path></svg>
    <header class="hero" data-scene="home">
        <h1>
            <img class="brain" src="/webapps/taosmi.es/statics/imgs/brain.svg" alt="" width="1680" height="1800">
            <img src="/webapps/taosmi.es/statics/imgs/taosmi.svg" alt="Taosmi" width="3396" height="900">
        </h1>
        <figure class="saying" id="saying" hidden>
            <blockquote id="quote"></blockquote>
            <figcaption id="author"></figcaption>
        </figure>
    </header>
    <main id="projects"></main>
    <p class="notice" id="notice" hidden>No se han podido cargar los proyectos. Vuelve a intentarlo dentro de un rato.</p>
    <noscript><p class="notice">Activa JavaScript para ver los proyectos.</p></noscript>
    <footer>
        <a href="https://github.com/Taosmi">github.com/Taosmi</a>
    </footer>

    <!-- One project. The script fills a copy for each project of the API. -->
    <template id="project">
        <section>
            <div class="media">
                <img>
                <pre tabindex="0"><code></code></pre>
            </div>
            <div class="text">
                <h2><span class="name"></span> <small></small></h2>
                <p class="description"></p>
                <p class="link"><a></a></p>
            </div>
        </section>
    </template>
</body>
</html>
