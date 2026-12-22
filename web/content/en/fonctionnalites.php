<?php
$features = [
    ['📦', 'tar.gz compression', "Each file or folder is archived separately. Only its base name is stored in the archive, with no absolute path."],
    ['🔐', 'Symmetric GPG encryption', "Password-based encryption, with no public key to manage. The password can be asked at each run instead of being stored."],
    ['☁️', 'S3 upload with boto3', "Works with any S3 storage, designed for Scaleway (fr-par, nl-ams, pl-waw). Multipart upload in 500 MB chunks: up to about 4.8 TB per file."],
    ['🧊', 'Hot or cold storage', "Standard class for immediate access, or GLACIER for cheaper long-term archiving."],
    ['🖥️', 'Graphical interface', "Multiple selection of files and folders, progress bars, coloured log, clean stop after the current file, configuration tab."],
    ['⌨️', 'Command line', "Simple options (-s3, -st, -sf, -k) and an exit code you can rely on in scripts, cron or systemd timers."],
    ['🛡️', 'Error tolerant', "Each source is processed on its own. If an upload fails, the encrypted file is kept so it can be re-uploaded by hand."],
    ['🐧', 'Linux and Windows', "Signed RPM and DEB packages for Linux; ready-made executables for Windows (with Gpg4win)."],
    ['🔑', 'Protected configuration files', "~/.config_s3.yaml and ~/.s3cfg are created with mode 600 (or a restricted ACL on Windows)."],
];
?>
<section class="page-head">
    <div class="container">
        <h1>Features</h1>
        <p class="lead">A simple tool that does one thing and does it well: keeping your data safe.</p>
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
        <h2>The graphical interface</h2>
        <div class="two-cols">
            <div>
                <h3>Backup tab</h3>
                <ul>
                    <li>Add files and folders with the native chooser (multiple selection).</li>
                    <li>Choose the bucket, the S3 folder and the storage type; the last destination is remembered.</li>
                    <li>"Keep a local encrypted copy" checkbox.</li>
                    <li>Detailed progress: compression and upload in bytes and percent.</li>
                    <li>Timestamped log, successes in green, errors in red, final summary.</li>
                </ul>
            </div>
            <div>
                <h3>Configuration tab</h3>
                <ul>
                    <li>Form to edit <code>~/.config_s3.yaml</code>.</li>
                    <li>Secrets hidden, with a "Show" checkbox.</li>
                    <li>Saved with mode 600; required fields still empty are reported.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
