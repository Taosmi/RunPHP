<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taosmi</title>
    <meta name="description" content="Los proyectos de Taosmi: Last Oportunity, Cloe &amp; Dropi, RunPHP.">
    <meta property="og:title" content="Taosmi">
    <meta property="og:description" content="Los proyectos de Taosmi: Last Oportunity, Cloe &amp; Dropi, RunPHP.">
    <meta property="og:image" content="https://www.taosmi.es/webapps/taosmi.es/statics/imgs/brainTaosmiLogoBig.png">
    <link rel="icon" type="image/svg+xml" href="/webapps/taosmi.es/statics/imgs/brain.svg">
    <link rel="stylesheet" href="/webapps/taosmi.es/statics/main.css?v=20">
    <noscript><style>.later { opacity: 1; visibility: visible; }</style></noscript>
</head>
<body>
    <!-- First the logo alone, then the saying and then the projects. See main.js. -->
    <header>
        <h1>
            <img class="brain" src="/webapps/taosmi.es/statics/imgs/brain.svg" alt="" width="1680" height="1800">
            <img src="/webapps/taosmi.es/statics/imgs/taosmi.svg" alt="Taosmi" width="3396" height="732">
        </h1>
        <div class="later" id="saying">
            <figure>
                <blockquote id="quote"></blockquote>
                <figcaption id="author"></figcaption>
            </figure>
        </div>
    </header>
    <main class="later" id="projects">
        <!-- One link per project. --progress is how much of the ring is filled, and the class game or film places the image. -->
        <div class="projects">
            <a class="project game" style="--progress: 15" href="#">
                <div class="ring">
                    <div class="media">
                        <img src="/webapps/taosmi.es/statics/imgs/last-oportunity.webp" alt="Un caballero junto a una caravana y un enemigo con una antorcha que lo persigue, en pixel art" width="900" height="640">
                    </div>
                    <span class="status">WIP</span>
                </div>
                <div class="text">
                    <h2>Last Oportunity</h2>
                    <p>Un videojuego hecho con Godot.</p>
                </div>
            </a>
            <a class="project film" style="--progress: 25" href="#">
                <div class="ring">
                    <div class="media">
                        <img src="/webapps/taosmi.es/statics/imgs/cloe-dropi.webp" alt="Cloe y Dropi, con una linterna, en un aula de noche" width="1500" height="627">
                    </div>
                    <span class="status">WIP</span>
                </div>
                <div class="text">
                    <h2>Cloe &amp; Dropi <small>y el caso del niño de los deberes</small></h2>
                    <p>Un corto en 3D hecho con Blender.</p>
                </div>
            </a>
            <a class="project done" style="--progress: 100" href="https://github.com/Taosmi/RunPHP">
                <div class="ring">
                    <div class="media">
                        <div class="braces" aria-hidden="true">{ }</div>
                    </div>
                    <span class="status">Done</span>
                </div>
                <div class="text">
                    <h2>RunPHP</h2>
                    <p>Un framework web en PHP.</p>
                </div>
            </a>
        </div>
    </main>
    <script src="/webapps/taosmi.es/statics/js/main.js?v=8"></script>
</body>
</html>
