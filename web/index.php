<?php
$page_title = 'Sauvegardes chiffrées vers S3';
require __DIR__ . '/inc/header.php';
?>
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Vos sauvegardes, compressées, chiffrées et envoyées sur S3.</h1>
            <p class="lead">
                <?= e($site['name']) ?> archive vos fichiers et dossiers, les chiffre avec GPG
                puis les envoie vers un stockage objet S3 (conçu pour
                <strong>Scaleway Object Storage</strong>), en stockage standard ou Glacier.
            </p>
            <p class="actions">
                <a class="btn btn-primary" href="telechargement.php">Télécharger la v<?= e($site['version']) ?></a>
                <a class="btn btn-ghost" href="utilisation.php">Voir la documentation</a>
            </p>
            <p class="small">Linux (RPM, DEB) et Windows &middot; Ligne de commande et interface graphique &middot; Licence GPL-3.0</p>
        </div>
        <div class="hero-logo">
            <img src="img/backup-s3.svg" alt="Logo Backup S3" width="220" height="220">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Comment ça marche</h2>
        <p class="section-intro">Pour chaque fichier ou dossier donné, le logiciel enchaîne quatre étapes :</p>
        <ol class="steps">
            <li>
                <span class="step-num">1</span>
                <h3>Compression</h3>
                <p>La source est archivée au format <code>.tar.gz</code>.</p>
            </li>
            <li>
                <span class="step-num">2</span>
                <h3>Chiffrement</h3>
                <p>L'archive est chiffrée avec GPG symétrique (<code>.tar.gz.gpg</code>). L'archive en clair est supprimée.</p>
            </li>
            <li>
                <span class="step-num">3</span>
                <h3>Envoi</h3>
                <p>Le fichier chiffré est envoyé dans votre bucket S3, en stockage « chaud » ou « froid » (<code>GLACIER</code>).</p>
            </li>
            <li>
                <span class="step-num">4</span>
                <h3>Nettoyage</h3>
                <p>La copie locale est supprimée une fois l'envoi réussi, sauf si vous demandez à la conserver.</p>
            </li>
        </ol>
        <p class="center">Les fichiers sont préfixés par la date : <code>YYYYMMDD_&lt;nom&gt;.tar.gz.gpg</code></p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>En une commande</h2>
        <pre><code>backup-s3 -s3 mon-bucket -st cold -sf photos ~/Images/2025 ~/Images/2026</code></pre>
        <p>Résultat :</p>
        <pre><code>s3://mon-bucket/photos/20261218_2025.tar.gz.gpg
s3://mon-bucket/photos/20261218_2026.tar.gz.gpg</code></pre>
        <p>Vous préférez cliquer ? Lancez <code>backup-s3-gui</code> ou l'entrée « Backup S3 » du menu des applications.</p>
    </div>
</section>

<section class="section">
    <div class="container cards">
        <div class="card">
            <h3>🔒 Chiffré avant l'envoi</h3>
            <p>Vos données quittent votre machine déjà chiffrées. Seul votre mot de passe permet de les relire.</p>
        </div>
        <div class="card">
            <h3>🧊 Stockage froid</h3>
            <p>L'option <code>cold</code> utilise la classe <code>GLACIER</code> pour un archivage longue durée à faible coût.</p>
        </div>
        <div class="card">
            <h3>⏱️ Automatisable</h3>
            <p>Code de sortie <code>0</code> ou <code>1</code> : idéal pour cron ou un timer systemd.</p>
        </div>
    </div>
    <p class="center"><a href="fonctionnalites.php">Toutes les fonctionnalités &rarr;</a></p>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
