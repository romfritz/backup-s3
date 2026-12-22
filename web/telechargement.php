<?php
$page_title = 'Téléchargement';
require __DIR__ . '/inc/header.php';

// Liste les paquets déposés dans le dossier de téléchargement, du plus récent au plus ancien
$dir   = __DIR__ . '/' . $site['downloads'];
$types = ['rpm' => 'Fedora / RHEL (RPM)', 'deb' => 'Debian / Ubuntu (DEB)', 'zip' => 'Windows / sources (ZIP)', 'gz' => 'Sources (tar.gz)'];
$files = [];

if (is_dir($dir)) {
    foreach (scandir($dir) as $name) {
        $path = $dir . '/' . $name;
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($name[0] === '.' || !is_file($path) || !isset($types[$ext])) {
            continue;
        }
        $files[] = [
            'name'  => $name,
            'type'  => $types[$ext],
            'size'  => filesize($path),
            'mtime' => filemtime($path),
            'sha'   => hash_file('sha256', $path),
        ];
    }
    usort($files, function ($a, $b) {
        return $b['mtime'] - $a['mtime'];
    });
}

function human_size($bytes)
{
    $units = ['o', 'Ko', 'Mo', 'Go'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return number_format($bytes, $i ? 1 : 0, ',', ' ') . ' ' . $units[$i];
}
?>
<section class="page-head">
    <div class="container">
        <h1>Téléchargement</h1>
        <p class="lead">Version actuelle : <strong><?= e($site['version'] . '-' . $site['release']) ?></strong></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($files): ?>
            <div class="table-wrap">
                <table class="downloads">
                    <thead>
                        <tr><th>Fichier</th><th>Plateforme</th><th>Taille</th><th>Date</th><th>SHA-256</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($files as $f): ?>
                            <tr>
                                <td><a href="<?= e($site['downloads'] . '/' . rawurlencode($f['name'])) ?>" download><?= e($f['name']) ?></a></td>
                                <td><?= e($f['type']) ?></td>
                                <td><?= e(human_size($f['size'])) ?></td>
                                <td><?= e(date('d/m/Y', $f['mtime'])) ?></td>
                                <td><code class="hash" title="<?= e($f['sha']) ?>"><?= e(substr($f['sha'], 0, 16)) ?>…</code></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="note">Aucun paquet n'est disponible pour le moment. Revenez bientôt !</div>
        <?php endif; ?>

        <h2>Après le téléchargement</h2>
        <p>Suivez les instructions de la page <a href="installation.php">Installation</a>. Les paquets RPM sont signés : pensez à vérifier leur signature avec la clé publique
            <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a>.</p>

        <?php if ($site['source_url'] !== ''): ?>
            <h2>Code source</h2>
            <p>Le code source est disponible sur <a href="<?= e($site['source_url']) ?>"><?= e($site['source_url']) ?></a>.</p>
        <?php endif; ?>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
