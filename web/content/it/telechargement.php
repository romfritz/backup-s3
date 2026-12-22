<section class="page-head">
    <div class="container">
        <h1>Download</h1>
        <p class="lead">Versione attuale: <strong><?= e($site['version'] . '-' . $site['release']) ?></strong></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($files): ?>
            <div class="table-wrap">
                <table class="downloads">
                    <thead>
                        <tr><th>File</th><th>Piattaforma</th><th>Dimensione</th><th>Data</th><th>SHA-256</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $f): ?>
                            <tr>
                                <td><a href="<?= e($site['downloads'] . '/' . rawurlencode($f['name'])) ?>" download><?= e($f['name']) ?></a></td>
                                <td><?= e($f['type']) ?></td>
                                <td><?= e(human_size($f['size'])) ?></td>
                                <td><?= e(date(t('date.format'), $f['mtime'])) ?></td>
                                <td><code class="hash" title="<?= e($f['sha']) ?>"><?= e(substr($f['sha'], 0, 16)) ?>…</code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="note">Al momento non è disponibile nessun pacchetto. Torna presto!</div>
        <?php endif; ?>

        <h2>Dopo il download</h2>
        <p>Segui le istruzioni della pagina <a href="installation.php">Installazione</a>. I pacchetti RPM sono firmati: ricordati di verificarne la firma con la chiave pubblica
            <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a>.</p>

        <?php if ($site['source_url'] !== ''): ?>
            <h2>Codice sorgente</h2>
            <p>Il codice sorgente è disponibile su <a href="<?= e($site['source_url']) ?>"><?= e($site['source_url']) ?></a>.</p>
        <?php endif; ?>
    </div>
</section>
