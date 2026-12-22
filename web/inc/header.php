<?php
$current = $page . '.php';
$title   = t('title.' . $page) . ' – ' . $site['name'];
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e(t('meta.description')) ?>">
    <?php foreach (LANGS as $code => $name): ?>
        <link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e($current . '?lang=' . $code) ?>">
    <?php endforeach; ?>
    <link rel="icon" type="image/svg+xml" href="img/backup-s3.svg">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <img src="img/backup-s3.svg" alt="" width="36" height="36">
            <span><?= e($site['name']) ?></span>
            <span class="badge">v<?= e($site['version']) ?></span>
        </a>
        <nav class="main-nav" aria-label="<?= e(t('nav.label')) ?>">
            <?php foreach ($pages as $file): ?>
                <a href="<?= e($file) ?>"<?= $file === $current ? ' class="active" aria-current="page"' : '' ?>><?= e(t('nav.' . basename($file, '.php'))) ?></a>
            <?php endforeach; ?>
        </nav>
        <nav class="lang-switch" aria-label="<?= e(t('lang.label')) ?>">
            <?php foreach (LANGS as $code => $name): ?>
                <a href="<?= e($current . '?lang=' . $code) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>" title="<?= e($name) ?>"<?= $code === $lang ? ' class="active" aria-current="true"' : '' ?>><?= e(strtoupper($code)) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main>
