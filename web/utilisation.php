<?php
$page_title = 'Utilisation';
require __DIR__ . '/inc/header.php';
?>
<section class="page-head">
    <div class="container">
        <h1>Utilisation</h1>
        <p class="lead">Configurer, sauvegarder, restaurer.</p>
        <nav class="toc" aria-label="Sommaire">
            <a href="#configuration">Configuration</a>
            <a href="#gui">Interface graphique</a>
            <a href="#cli">Ligne de commande</a>
            <a href="#restauration">Restauration</a>
        </nav>
    </div>
</section>

<section class="section" id="configuration">
    <div class="container">
        <h2>1. Configuration</h2>
        <p>
            La configuration est lue dans <code>~/.config_s3.yaml</code>. Au premier lancement en ligne de commande,
            le fichier est créé à partir d'un modèle (mode 600) : remplissez-le puis relancez.
            Vous pouvez aussi l'éditer depuis l'onglet <em>Configuration</em> de l'interface graphique.
        </p>
<pre><code>local:
  backup_folder: /chemin/vers/dossier/local   # dossier de travail temporaire
  password: ''                                # vide = mot de passe demandé à chaque lancement
s3:
  access_key: &lt;ACCESS_KEY&gt;
  bucket_location: fr-par                     # région
  host_base: s3.fr-par.scw.cloud              # endpoint S3 (sans https://)
  host_bucket: "%(bucket)s.s3.fr-par.scw.cloud"
  secret_key: &lt;SECRET_KEY&gt;</code></pre>
        <div class="note warn">
            Ce fichier contient des secrets. Laisser <code>password</code> vide est plus sûr que de le stocker en clair.
            À chaque lancement, <code>~/.s3cfg</code> (format s3cmd) est régénéré : un fichier existant est écrasé.
        </div>
    </div>
</section>

<section class="section section-alt" id="gui">
    <div class="container">
        <h2>2. Interface graphique</h2>
        <pre><code>backup-s3-gui</code></pre>
        <ol>
            <li>Ajoutez les fichiers et dossiers à sauvegarder.</li>
            <li>Choisissez le bucket, éventuellement un dossier S3, et le type de stockage (froid ou chaud).</li>
            <li>Saisissez deux fois le mot de passe de chiffrement s'il n'est pas dans la configuration.</li>
            <li>Lancez la sauvegarde et suivez la progression dans le journal.</li>
        </ol>
    </div>
</section>

<section class="section" id="cli">
    <div class="container">
        <h2>3. Ligne de commande</h2>
        <pre><code>backup-s3 -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; [-sf &lt;dossier&gt;] [-k] &lt;fichier_ou_dossier&gt; [...]</code></pre>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Option</th><th>Obligatoire</th><th>Description</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>-s3</code>, <code>--storage-s3</code></td><td>oui</td><td>Nom du bucket S3 de destination.</td></tr>
                    <tr><td><code>-st</code>, <code>--storage-type</code></td><td>oui</td><td><code>cold</code> : classe GLACIER ; <code>hot</code> : classe Standard.</td></tr>
                    <tr><td><code>-sf</code>, <code>--storage-folder</code></td><td>non</td><td>Préfixe (« dossier ») dans le bucket.</td></tr>
                    <tr><td><code>-k</code>, <code>--keep-local</code></td><td>non</td><td>Conserve le <code>.tar.gz.gpg</code> local après l'envoi.</td></tr>
                </tbody>
            </table>
        </div>
        <p>Les options doivent précéder la liste des fichiers.</p>

        <h3>Exemples</h3>
        <pre><code># Deux dossiers en stockage froid, sous le préfixe « photos/ »
backup-s3 -s3 mon-bucket -st cold -sf photos ~/Images/2025 ~/Images/2026

# Un fichier en stockage standard, en gardant une copie chiffrée locale
backup-s3 -s3 mon-bucket -st hot -k ~/documents/comptes.ods</code></pre>

        <h3>Automatiser avec cron</h3>
        <p>Le script renvoie <code>0</code> si tout s'est bien passé et <code>1</code> sinon. Renseignez <code>local.password</code> pour un usage non interactif.</p>
        <pre><code># Tous les dimanches à 3 h
0 3 * * 0  backup-s3 -s3 mon-bucket -st cold -sf hebdo ~/documents</code></pre>
    </div>
</section>

<section class="section section-alt" id="restauration">
    <div class="container">
        <h2>4. Restauration</h2>
        <ol>
            <li>Si l'objet est en classe <code>GLACIER</code>, demandez d'abord sa restauration vers Standard (console Scaleway ou <code>s3cmd restore</code>) et attendez la fin.</li>
            <li>Téléchargez le fichier :
                <pre><code>s3cmd get s3://mon-bucket/photos/20261218_2025.tar.gz.gpg</code></pre>
            </li>
            <li>Déchiffrez puis extrayez :
                <pre><code>gpg --output 20261218_2025.tar.gz --decrypt 20261218_2025.tar.gz.gpg
tar xzf 20261218_2025.tar.gz</code></pre>
            </li>
        </ol>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
