<?php
$v = $site['version'];
$r = $site['release'];
?>
<section class="page-head">
    <div class="container">
        <h1>Instalación</h1>
        <p class="lead">Paquetes para Fedora/RHEL y Debian/Ubuntu, o ejecución desde el código fuente (Linux y Windows).</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Desde un paquete (recomendado)</h2>
        <p>Descarga el paquete en la <a href="telechargement.php">página de descarga</a> y luego:</p>
        <h3>Fedora / RHEL</h3>
        <pre><code>sudo dnf install ./backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install ./backup-s3_<?= e("$v-$r") ?>_all.deb</code></pre>
        <p>
            Las dependencias se instalan automáticamente. Los paquetes proporcionan los comandos
            <code>backup-s3</code> y <code>backup-s3-gui</code>, además de una entrada
            «Backup S3» en el menú de aplicaciones.
        </p>
        <div class="note">
            <strong>Actualización desde la 1.0:</strong> desinstala primero la versión antigua
            (<code>sudo dnf remove backup-s3</code>) y luego instala la nueva.
            Tu <code>~/.config_s3.yaml</code> se conserva.
        </div>

        <h3>Verificar la firma del RPM</h3>
        <p>Los paquetes RPM están firmados con la clave <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a>. Impórtala y luego verifica el paquete:</p>
        <pre><code>sudo rpmkeys --import <?= e($site['gpg_key_url']) . "\n" ?>
rpmkeys --checksig -v backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>Desde el código fuente</h2>
        <p>Requisitos: Python 3.7+, GnuPG, los módulos <code>boto3</code>, <code>python-gnupg</code> y <code>PyYAML</code>, y Tkinter para la interfaz gráfica. Se recomienda <code>zenity</code> (o <code>kdialog</code>) para el selector de archivos nativo.</p>
        <h3>Fedora</h3>
        <pre><code>sudo dnf install python3-boto3 python3-gnupg python3-pyyaml python3-tkinter gnupg2 zenity</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install python3-boto3 python3-gnupg python3-yaml python3-tk gnupg zenity</code></pre>
        <p>Después ejecuta <code>python3 backup.py ...</code> o <code>python3 backup_gui.py</code>.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>En Windows</h2>
        <h3>Ejecutables listos para usar (recomendado)</h3>
        <ol>
            <li>Instala <a href="https://gpg4win.org">Gpg4win</a>, que proporciona el programa <code>gpg</code>.</li>
            <li>Descarga <code>backup-s3-<?= e("$v-$r") ?>-windows.zip</code> en la <a href="telechargement.php">página de descarga</a> y descomprímelo donde quieras. Conserva la carpeta completa: los archivos <code>.exe</code> necesitan la carpeta <code>_internal</code> a su lado.</li>
            <li>Ejecuta <code>backup-s3-gui.exe</code> (doble clic) para la interfaz gráfica, o <code>backup-s3.exe -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> desde un terminal.</li>
        </ol>
        <p>No se necesita Python.</p>
        <div class="note">Los ejecutables no están firmados: en el primer arranque, Windows SmartScreen puede mostrar un aviso. Haz clic en «Más información» y luego en «Ejecutar de todas formas».</div>

        <h3>Desde el código fuente</h3>
        <ol>
            <li>Instala <a href="https://www.python.org/downloads/windows/">Python 3</a> (Tkinter incluido) y <a href="https://gpg4win.org">Gpg4win</a>.</li>
            <li>Instala los módulos de Python:
                <pre><code>py -3 -m pip install boto3 python-gnupg pyyaml</code></pre>
            </li>
            <li>Copia la carpeta <code>backup_s3</code> donde quieras y utiliza:
                <ul>
                    <li><code>backup-s3-gui.bat</code> (doble clic) para la interfaz gráfica;</li>
                    <li><code>backup-s3.bat -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> en la línea de comandos.</li>
                </ul>
            </li>
        </ol>
        <p>La configuración se encuentra en <code>%USERPROFILE%\.config_s3.yaml</code>.</p>
    </div>
</section>
