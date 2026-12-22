<?php
require_once __DIR__ . '/../config.php';

$current = basename($_SERVER['SCRIPT_NAME']);
$title   = isset($page_title) ? $page_title . ' – ' . $site['name'] : $site['name'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="Backup S3 : sauvegarde compressée et chiffrée de fichiers et dossiers vers un stockage objet S3 (Scaleway), en ligne de commande ou avec une interface graphique.">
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
        <nav class="main-nav" aria-label="Navigation principale">
            <?php foreach ($pages as $file => $label): ?>
                <a href="<?= e($file) ?>"<?= $file === $current ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main>
