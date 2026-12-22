<section class="page-head">
    <div class="container">
        <h1>Download</h1>
        <p class="lead">Current version: <strong><?= e($site['version'] . '-' . $site['release']) ?></strong></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($files): ?>
            <div class="table-wrap">
                <table class="downloads">
                    <thead>
                        <tr><th>File</th><th>Platform</th><th>Size</th><th>Date</th><th>SHA-256</th></tr>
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
            <div class="note">No package is available yet. Check back soon!</div>
        <?php endif; ?>

        <h2>After downloading</h2>
        <p>Follow the instructions on the <a href="installation.php">Installation</a> page. RPM packages are signed: remember to check their signature with the
            <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a> public key.</p>

        <?php if ($site['source_url'] !== ''): ?>
            <h2>Source code</h2>
            <p>The source code is available at <a href="<?= e($site['source_url']) ?>"><?= e($site['source_url']) ?></a>.</p>
        <?php endif; ?>
    </div>
</section>
