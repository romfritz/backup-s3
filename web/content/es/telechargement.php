<section class="page-head">
    <div class="container">
        <h1>Descarga</h1>
        <p class="lead">Versión actual: <strong><?= e($site['version'] . '-' . $site['release']) ?></strong></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($files): ?>
            <div class="table-wrap">
                <table class="downloads">
                    <thead>
                        <tr><th>Archivo</th><th>Plataforma</th><th>Tamaño</th><th>Fecha</th><th>SHA-256</th></tr>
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
            <div class="note">Todavía no hay ningún paquete disponible. ¡Vuelve pronto!</div>
        <?php endif; ?>

        <h2>Después de la descarga</h2>
        <p>Sigue las instrucciones de la página <a href="installation.php">Instalación</a>. Los paquetes RPM están firmados: recuerda verificar su firma con la clave pública
            <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a>.</p>

        <?php if ($site['source_url'] !== ''): ?>
            <h2>Código fuente</h2>
            <p>El código fuente está disponible en <a href="<?= e($site['source_url']) ?>"><?= e($site['source_url']) ?></a>.</p>
        <?php endif; ?>
    </div>
</section>
