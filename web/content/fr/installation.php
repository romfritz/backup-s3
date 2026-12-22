<?php
$v = $site['version'];
$r = $site['release'];
?>
<section class="page-head">
    <div class="container">
        <h1>Installation</h1>
        <p class="lead">Paquets pour Fedora/RHEL et Debian/Ubuntu, ou exécution depuis les sources (Linux et Windows).</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Depuis un paquet (recommandé)</h2>
        <p>Téléchargez le paquet sur la <a href="telechargement.php">page de téléchargement</a>, puis :</p>
        <h3>Fedora / RHEL</h3>
        <pre><code>sudo dnf install ./backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install ./backup-s3_<?= e("$v-$r") ?>_all.deb</code></pre>
        <p>
            Les dépendances sont installées automatiquement. Les paquets fournissent les commandes
            <code>backup-s3</code> et <code>backup-s3-gui</code>, ainsi qu'une entrée
            « Backup S3 » dans le menu des applications.
        </p>
        <div class="note">
            <strong>Mise à jour depuis la 1.0 :</strong> désinstallez d'abord l'ancienne version
            (<code>sudo dnf remove backup-s3</code>) avant d'installer la nouvelle.
            Votre <code>~/.config_s3.yaml</code> est conservé.
        </div>

        <h3>Vérifier la signature du RPM</h3>
        <p>Les paquets RPM sont signés avec la clé <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a>. Importez-la, puis vérifiez le paquet :</p>
        <pre><code>sudo rpmkeys --import <?= e($site['gpg_key_url']) . "\n" ?>
rpmkeys --checksig -v backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>Depuis les sources</h2>
        <p>Prérequis : Python 3.7+, GnuPG, les modules <code>boto3</code>, <code>python-gnupg</code>, <code>PyYAML</code>, et Tkinter pour l'interface graphique. <code>zenity</code> (ou <code>kdialog</code>) est recommandé pour le sélecteur de fichiers natif.</p>
        <h3>Fedora</h3>
        <pre><code>sudo dnf install python3-boto3 python3-gnupg python3-pyyaml python3-tkinter gnupg2 zenity</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install python3-boto3 python3-gnupg python3-yaml python3-tk gnupg zenity</code></pre>
        <p>Puis lancez <code>python3 backup.py ...</code> ou <code>python3 backup_gui.py</code>.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Sous Windows</h2>
        <h3>Exécutables prêts à l'emploi (recommandé)</h3>
        <ol>
            <li>Installez <a href="https://gpg4win.org">Gpg4win</a>, qui fournit le programme <code>gpg</code>.</li>
            <li>Téléchargez <code>backup-s3-<?= e("$v-$r") ?>-windows.zip</code> sur la <a href="telechargement.php">page de téléchargement</a> et décompressez-le où vous voulez. Gardez le dossier entier : les <code>.exe</code> ont besoin du dossier <code>_internal</code> placé à côté.</li>
            <li>Lancez <code>backup-s3-gui.exe</code> (double-clic) pour l'interface graphique, ou <code>backup-s3.exe -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> dans un terminal.</li>
        </ol>
        <p>Python n'est pas nécessaire.</p>
        <div class="note">Les exécutables ne sont pas signés : au premier lancement, Windows SmartScreen peut afficher un avertissement. Cliquez sur « Informations complémentaires » puis « Exécuter quand même ».</div>

        <h3>Depuis les sources</h3>
        <ol>
            <li>Installez <a href="https://www.python.org/downloads/windows/">Python 3</a> (Tkinter inclus) et <a href="https://gpg4win.org">Gpg4win</a>.</li>
            <li>Installez les modules Python :
                <pre><code>py -3 -m pip install boto3 python-gnupg pyyaml</code></pre>
            </li>
            <li>Copiez le dossier <code>backup_s3</code> où vous voulez, puis utilisez :
                <ul>
                    <li><code>backup-s3-gui.bat</code> (double-clic) pour l'interface graphique ;</li>
                    <li><code>backup-s3.bat -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> en ligne de commande.</li>
                </ul>
            </li>
        </ol>
        <p>La configuration se trouve dans <code>%USERPROFILE%\.config_s3.yaml</code>.</p>
    </div>
</section>
