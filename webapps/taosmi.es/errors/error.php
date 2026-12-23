<?php $this->pattern('/head', array('title' => 'Algo ha fallado')) ?>
<body class="message">
    <main>
        <img src="/webapps/taosmi.es/statics/imgs/brain.svg" alt="" width="1680" height="1800">
        <h1>Algo ha fallado</h1>
        <p>El problema es nuestro. Vuelve a intentarlo dentro de un rato.</p>
        <?php if (!empty($error['data'])) { ?>
        <pre><?php echo htmlspecialchars(print_r($error['data'], true)) ?></pre>
        <?php } ?>
        <a class="button" href="/">Ir al inicio</a>
    </main>
</body>
</html>
