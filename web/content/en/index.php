<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Your backups, compressed, encrypted and sent to S3.</h1>
            <p class="lead">
                <?= e($site['name']) ?> archives your files and folders, encrypts them with GPG,
                then uploads them to S3 object storage (designed for
                <strong>Scaleway Object Storage</strong>), in Standard or Glacier storage.
            </p>
            <p class="actions">
                <a class="btn btn-primary" href="telechargement.php">Download v<?= e($site['version']) ?></a>
                <a class="btn btn-ghost" href="utilisation.php">Read the documentation</a>
            </p>
            <p class="small">Linux (RPM, DEB) and Windows &middot; Command line and graphical interface &middot; GPL-3.0 license</p>
        </div>
        <div class="hero-logo">
            <img src="img/backup-s3.svg" alt="Backup S3 logo" width="220" height="220">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>How it works</h2>
        <p class="section-intro">For each file or folder given, the software goes through four steps:</p>
        <ol class="steps">
            <li>
                <span class="step-num">1</span>
                <h3>Compression</h3>
                <p>The source is archived as <code>.tar.gz</code>.</p>
            </li>
            <li>
                <span class="step-num">2</span>
                <h3>Encryption</h3>
                <p>The archive is encrypted with symmetric GPG (<code>.tar.gz.gpg</code>). The unencrypted archive is deleted.</p>
            </li>
            <li>
                <span class="step-num">3</span>
                <h3>Upload</h3>
                <p>The encrypted file is uploaded to your S3 bucket, in "hot" or "cold" (<code>GLACIER</code>) storage.</p>
            </li>
            <li>
                <span class="step-num">4</span>
                <h3>Cleanup</h3>
                <p>The local copy is deleted once the upload has succeeded, unless you ask to keep it.</p>
            </li>
        </ol>
        <p class="center">Files are prefixed with the date: <code>YYYYMMDD_&lt;name&gt;.tar.gz.gpg</code></p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>One command</h2>
        <pre><code>backup-s3 -s3 my-bucket -st cold -sf photos ~/Pictures/2025 ~/Pictures/2026</code></pre>
        <p>Result:</p>
        <pre><code>s3://my-bucket/photos/20261218_2025.tar.gz.gpg
s3://my-bucket/photos/20261218_2026.tar.gz.gpg</code></pre>
        <p>Prefer clicking? Run <code>backup-s3-gui</code> or the "Backup S3" entry in the application menu.</p>
    </div>
</section>

<section class="section">
    <div class="container cards">
        <div class="card">
            <h3>🔒 Encrypted before upload</h3>
            <p>Your data leaves your machine already encrypted. Only your password can read it back.</p>
        </div>
        <div class="card">
            <h3>🧊 Cold storage</h3>
            <p>The <code>cold</code> option uses the <code>GLACIER</code> class for cheap long-term archiving.</p>
        </div>
        <div class="card">
            <h3>⏱️ Scriptable</h3>
            <p>Exit code <code>0</code> or <code>1</code>: a good fit for cron or a systemd timer.</p>
        </div>
    </div>
    <p class="center"><a href="fonctionnalites.php">All features &rarr;</a></p>
</section>
