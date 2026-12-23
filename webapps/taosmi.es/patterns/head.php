<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title) ?></title>
    <?php if (isset($description)) { ?>
    <meta name="description" content="<?php echo htmlspecialchars($description) ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($title) ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($description) ?>">
    <meta property="og:image" content="https://www.taosmi.es/webapps/taosmi.es/statics/imgs/brainTaosmiLogoBig.png">
    <?php } ?>
    <link rel="icon" type="image/svg+xml" href="/webapps/taosmi.es/statics/imgs/brain.svg">
    <link rel="stylesheet" href="/webapps/taosmi.es/statics/main.css?v=2">
</head>
