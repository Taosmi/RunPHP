<?php
$projects = require(APP.'/data/projects.php');
$featured = array_shift($projects);
$this->pattern('/head', array(
    'title' => 'Taosmi, proyectos personales',
    'description' => 'Los proyectos personales de Taosmi, empezando por RunPHP, un framework web en PHP.'
));
?>
<body>
    <header class="hero">
        <div class="intro">
            <h1><img src="/webapps/taosmi.es/statics/imgs/taosmi.svg" alt="Taosmi" width="3396" height="900"></h1>
            <p class="lead">Proyectos personales</p>
            <nav>
                <a class="button" href="#proyectos">Ver proyectos</a>
                <a href="#contacto">Contacto</a>
            </nav>
            <figure class="saying" id="saying" hidden>
                <blockquote id="quote"></blockquote>
                <figcaption id="author"></figcaption>
            </figure>
        </div>
        <img class="brain" src="/webapps/taosmi.es/statics/imgs/brain.svg" alt="" width="1680" height="1800">
    </header>
    <main id="proyectos">
        <h2>Proyectos</h2>
        <article class="featured">
            <div>
                <h3><?php echo htmlspecialchars($featured['name']) ?></h3>
                <p><?php echo htmlspecialchars($featured['text']) ?></p>
                <?php if (!empty($featured['tags'])) { ?>
                <p class="tags"><?php echo htmlspecialchars(implode(', ', $featured['tags'])) ?></p>
                <?php } ?>
                <a class="button" href="<?php echo htmlspecialchars($featured['url']) ?>"><?php echo htmlspecialchars($featured['link']) ?></a>
            </div>
            <?php if (!empty($featured['code'])) { ?>
            <figure>
                <pre tabindex="0"><code><?php echo htmlspecialchars($featured['code']) ?></code></pre>
                <figcaption>La API que sirve la cita de esta página</figcaption>
            </figure>
            <?php } ?>
        </article>
        <?php if ($projects) { ?>
        <div class="projects">
            <?php foreach ($projects as $project) { ?>
            <article>
                <h3><?php echo htmlspecialchars($project['name']) ?></h3>
                <p><?php echo htmlspecialchars($project['text']) ?></p>
                <?php if (!empty($project['tags'])) { ?>
                <p class="tags"><?php echo htmlspecialchars(implode(', ', $project['tags'])) ?></p>
                <?php } ?>
                <a href="<?php echo htmlspecialchars($project['url']) ?>"><?php echo htmlspecialchars($project['link']) ?></a>
            </article>
            <?php } ?>
        </div>
        <?php } ?>
    </main>
    <footer id="contacto">
        <h2>Contacto</h2>
        <p>Encontrarás mi código en <a href="https://github.com/Taosmi">github.com/Taosmi</a>.</p>
    </footer>
    <script src="/webapps/taosmi.es/statics/js/main.js?v=2"></script>
</body>
</html>
