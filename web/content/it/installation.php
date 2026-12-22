<?php
$v = $site['version'];
$r = $site['release'];
?>
<section class="page-head">
    <div class="container">
        <h1>Installazione</h1>
        <p class="lead">Pacchetti per Fedora/RHEL e Debian/Ubuntu, oppure esecuzione dai sorgenti (Linux e Windows).</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Da un pacchetto (consigliato)</h2>
        <p>Scarica il pacchetto dalla <a href="telechargement.php">pagina di download</a>, poi:</p>
        <h3>Fedora / RHEL</h3>
        <pre><code>sudo dnf install ./backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install ./backup-s3_<?= e("$v-$r") ?>_all.deb</code></pre>
        <p>
            Le dipendenze vengono installate automaticamente. I pacchetti forniscono i comandi
            <code>backup-s3</code> e <code>backup-s3-gui</code>, oltre a una voce
            «Backup S3» nel menu delle applicazioni.
        </p>
        <div class="note">
            <strong>Aggiornamento dalla 1.0:</strong> disinstalla prima la vecchia versione
            (<code>sudo dnf remove backup-s3</code>), poi installa quella nuova.
            Il tuo <code>~/.config_s3.yaml</code> viene conservato.
        </div>

        <h3>Verificare la firma dell'RPM</h3>
        <p>I pacchetti RPM sono firmati con la chiave <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a>. Importala, poi verifica il pacchetto:</p>
        <pre><code>sudo rpmkeys --import <?= e($site['gpg_key_url']) . "\n" ?>
rpmkeys --checksig -v backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>Dai sorgenti</h2>
        <p>Requisiti: Python 3.7+, GnuPG, i moduli <code>boto3</code>, <code>python-gnupg</code> e <code>PyYAML</code>, e Tkinter per l'interfaccia grafica. Si consiglia <code>zenity</code> (o <code>kdialog</code>) per il selettore di file nativo.</p>
        <h3>Fedora</h3>
        <pre><code>sudo dnf install python3-boto3 python3-gnupg python3-pyyaml python3-tkinter gnupg2 zenity</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install python3-boto3 python3-gnupg python3-yaml python3-tk gnupg zenity</code></pre>
        <p>Poi avvia <code>python3 backup.py ...</code> o <code>python3 backup_gui.py</code>.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Su Windows</h2>
        <h3>Eseguibili pronti all'uso (consigliato)</h3>
        <ol>
            <li>Installa <a href="https://gpg4win.org">Gpg4win</a>, che fornisce il programma <code>gpg</code>.</li>
            <li>Scarica <code>backup-s3-<?= e("$v-$r") ?>-windows.zip</code> dalla <a href="telechargement.php">pagina di download</a> ed estrailo dove preferisci. Mantieni la cartella intera: i file <code>.exe</code> hanno bisogno della cartella <code>_internal</code> accanto a loro.</li>
            <li>Avvia <code>backup-s3-gui.exe</code> (doppio clic) per l'interfaccia grafica, oppure <code>backup-s3.exe -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> da un terminale.</li>
        </ol>
        <p>Python non è necessario.</p>
        <div class="note">Gli eseguibili non sono firmati: al primo avvio, Windows SmartScreen può mostrare un avviso. Fai clic su «Ulteriori informazioni», poi su «Esegui comunque».</div>

        <h3>Dai sorgenti</h3>
        <ol>
            <li>Installa <a href="https://www.python.org/downloads/windows/">Python 3</a> (Tkinter incluso) e <a href="https://gpg4win.org">Gpg4win</a>.</li>
            <li>Installa i moduli Python:
                <pre><code>py -3 -m pip install boto3 python-gnupg pyyaml</code></pre>
            </li>
            <li>Copia la cartella <code>backup_s3</code> dove preferisci, poi usa:
                <ul>
                    <li><code>backup-s3-gui.bat</code> (doppio clic) per l'interfaccia grafica;</li>
                    <li><code>backup-s3.bat -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> da riga di comando.</li>
                </ul>
            </li>
        </ol>
        <p>La configurazione si trova in <code>%USERPROFILE%\.config_s3.yaml</code>.</p>
    </div>
</section>
