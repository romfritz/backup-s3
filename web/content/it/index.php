<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>I tuoi backup, compressi, cifrati e inviati su S3.</h1>
            <p class="lead">
                <?= e($site['name']) ?> archivia i tuoi file e cartelle, li cifra con GPG
                e poi li invia a uno storage a oggetti S3 (pensato per
                <strong>Scaleway Object Storage</strong>), in storage Standard o Glacier.
            </p>
            <p class="actions">
                <a class="btn btn-primary" href="telechargement.php">Scarica la v<?= e($site['version']) ?></a>
                <a class="btn btn-ghost" href="utilisation.php">Leggi la documentazione</a>
            </p>
            <p class="small">Linux (RPM, DEB) e Windows &middot; Riga di comando e interfaccia grafica &middot; Licenza GPL-3.0</p>
        </div>
        <div class="hero-logo">
            <img src="img/backup-s3.svg" alt="Logo di Backup S3" width="220" height="220">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Come funziona</h2>
        <p class="section-intro">Per ogni file o cartella indicati, il programma esegue quattro passaggi:</p>
        <ol class="steps">
            <li>
                <span class="step-num">1</span>
                <h3>Compressione</h3>
                <p>La sorgente viene archiviata in formato <code>.tar.gz</code>.</p>
            </li>
            <li>
                <span class="step-num">2</span>
                <h3>Cifratura</h3>
                <p>L'archivio viene cifrato con GPG simmetrico (<code>.tar.gz.gpg</code>). L'archivio in chiaro viene eliminato.</p>
            </li>
            <li>
                <span class="step-num">3</span>
                <h3>Invio</h3>
                <p>Il file cifrato viene inviato al tuo bucket S3, in storage «caldo» o «freddo» (<code>GLACIER</code>).</p>
            </li>
            <li>
                <span class="step-num">4</span>
                <h3>Pulizia</h3>
                <p>La copia locale viene eliminata dopo un invio riuscito, a meno che tu non chieda di conservarla.</p>
            </li>
        </ol>
        <p class="center">I file hanno come prefisso la data: <code>YYYYMMDD_&lt;nome&gt;.tar.gz.gpg</code></p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>Con un solo comando</h2>
        <pre><code>backup-s3 -s3 mio-bucket -st cold -sf foto ~/Immagini/2025 ~/Immagini/2026</code></pre>
        <p>Risultato:</p>
        <pre><code>s3://mio-bucket/foto/20261218_2025.tar.gz.gpg
s3://mio-bucket/foto/20261218_2026.tar.gz.gpg</code></pre>
        <p>Preferisci cliccare? Avvia <code>backup-s3-gui</code> o la voce «Backup S3» del menu delle applicazioni.</p>
    </div>
</section>

<section class="section">
    <div class="container cards">
        <div class="card">
            <h3>🔒 Cifrato prima dell'invio</h3>
            <p>I tuoi dati lasciano il computer già cifrati. Solo la tua password permette di rileggerli.</p>
        </div>
        <div class="card">
            <h3>🧊 Storage freddo</h3>
            <p>L'opzione <code>cold</code> usa la classe <code>GLACIER</code> per un'archiviazione a lungo termine a basso costo.</p>
        </div>
        <div class="card">
            <h3>⏱️ Automatizzabile</h3>
            <p>Codice di uscita <code>0</code> o <code>1</code>: ideale per cron o un timer systemd.</p>
        </div>
    </div>
    <p class="center"><a href="fonctionnalites.php">Tutte le funzionalità &rarr;</a></p>
</section>
