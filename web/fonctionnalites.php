<?php
$page_title = 'Fonctionnalités';
require __DIR__ . '/inc/header.php';

$features = [
    ['📦', 'Compression tar.gz', "Chaque fichier ou dossier est archivé séparément. Seul le nom de base est conservé dans l'archive, sans chemin absolu."],
    ['🔐', 'Chiffrement GPG symétrique', "Chiffrement par mot de passe, sans clé publique à gérer. Le mot de passe peut être demandé à chaque lancement plutôt que stocké."],
    ['☁️', 'Envoi S3 avec boto3', "Compatible avec tout stockage S3, pensé pour Scaleway (fr-par, nl-ams, pl-waw). Envoi multipart par blocs de 500 Mo : jusqu'à environ 4,8 To par fichier."],
    ['🧊', 'Stockage chaud ou froid', "Classe Standard pour un accès immédiat, ou GLACIER pour l'archivage longue durée à moindre coût."],
    ['🖥️', 'Interface graphique', "Sélection multiple de fichiers et dossiers, barres de progression, journal coloré, arrêt propre après le fichier en cours, onglet de configuration."],
    ['⌨️', 'Ligne de commande', "Options simples (-s3, -st, -sf, -k), code de sortie exploitable dans des scripts, cron ou timers systemd."],
    ['🛡️', 'Robuste aux erreurs', "Chaque source est traitée indépendamment. En cas d'échec d'envoi, le fichier chiffré est conservé pour un renvoi manuel."],
    ['🐧', 'Linux et Windows', "Paquets RPM signés et DEB pour Linux ; exécution depuis les sources sous Windows avec Gpg4win."],
    ['🔑', 'Fichiers de configuration protégés', "~/.config_s3.yaml et ~/.s3cfg sont créés en mode 600 (ou avec une ACL restreinte sous Windows)."],
];
?>
<section class="page-head">
    <div class="container">
        <h1>Fonctionnalités</h1>
        <p class="lead">Un outil simple, qui fait une chose et la fait bien : mettre vos données à l'abri.</p>
    </div>
</section>

<section class="section">
    <div class="container cards cards-3">
        <?php foreach ($features as [$icon, $name, $text]): ?>
            <div class="card">
                <h3><span aria-hidden="true"><?= $icon ?></span> <?= e($name) ?></h3>
                <p><?= e($text) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>L'interface graphique</h2>
        <div class="two-cols">
            <div>
                <h3>Onglet Sauvegarde</h3>
                <ul>
                    <li>Ajout de fichiers et de dossiers via le sélecteur natif (sélection multiple).</li>
                    <li>Choix du bucket, du dossier S3 et du type de stockage ; la dernière destination est mémorisée.</li>
                    <li>Case « Conserver une copie chiffrée locale ».</li>
                    <li>Progression détaillée : compression et envoi en octets et en pourcentage.</li>
                    <li>Journal horodaté, succès en vert, erreurs en rouge, récapitulatif final.</li>
                </ul>
            </div>
            <div>
                <h3>Onglet Configuration</h3>
                <ul>
                    <li>Formulaire d'édition de <code>~/.config_s3.yaml</code>.</li>
                    <li>Secrets masqués, avec une case « Afficher ».</li>
                    <li>Enregistrement en mode 600 et signalement des champs obligatoires manquants.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
