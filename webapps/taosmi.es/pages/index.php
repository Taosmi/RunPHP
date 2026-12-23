<?php
$projects = require(APP.'/data/projects.php');
$this->pattern('/head', array(
    'title' => 'Taosmi',
    'description' => 'Los proyectos de Taosmi: '.implode(', ', array_column($projects, 'name')).'.'
));
?>
<body>
    <svg id="trace" aria-hidden="true"><path></path></svg>
    <header class="hero" data-scene="home">
        <div>
            <h1><img src="/webapps/taosmi.es/statics/imgs/taosmi.svg" alt="Taosmi" width="3396" height="900"></h1>
            <figure class="saying" id="saying" hidden>
                <blockquote id="quote"></blockquote>
                <figcaption id="author"></figcaption>
            </figure>
        </div>
        <img class="brain" src="/webapps/taosmi.es/statics/imgs/brain.svg" alt="" width="1680" height="1800">
    </header>
    <main>
        <?php foreach ($projects as $project) { ?>
        <section<?php echo empty($project['image']) ? '' : ' class="wide"' ?> data-scene="<?php echo htmlspecialchars($project['scene']) ?>">
            <div class="media">
                <?php if (!empty($project['image'])) { ?>
                <img src="<?php echo htmlspecialchars($project['image']) ?>" alt="<?php echo htmlspecialchars($project['alt']) ?>" width="<?php echo $project['size'][0] ?>" height="<?php echo $project['size'][1] ?>">
                <?php } elseif (!empty($project['art'])) {
                    $this->pattern($project['art']);
                } elseif (!empty($project['code'])) { ?>
                <pre tabindex="0"><code><?php echo htmlspecialchars($project['code']) ?></code></pre>
                <?php } ?>
            </div>
            <div class="text">
                <h2>
                    <?php echo htmlspecialchars($project['name']) ?>
                    <?php if (!empty($project['subtitle'])) { ?>
                    <small><?php echo htmlspecialchars($project['subtitle']) ?></small>
                    <?php } ?>
                </h2>
                <p><?php echo htmlspecialchars($project['text']) ?></p>
                <?php if (!empty($project['url'])) { ?>
                <p><a href="<?php echo htmlspecialchars($project['url']) ?>"><?php echo htmlspecialchars($project['link']) ?></a></p>
                <?php } ?>
            </div>
        </section>
        <?php } ?>
    </main>
    <footer>
        <a href="https://github.com/Taosmi">github.com/Taosmi</a>
    </footer>
    <script src="/webapps/taosmi.es/statics/js/main.js?v=4"></script>
</body>
</html>
