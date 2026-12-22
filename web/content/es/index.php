<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text">
            <h1>Tus copias de seguridad, comprimidas, cifradas y enviadas a S3.</h1>
            <p class="lead">
                <?= e($site['name']) ?> archiva tus archivos y carpetas, los cifra con GPG
                y los envía a un almacenamiento de objetos S3 (pensado para
                <strong>Scaleway Object Storage</strong>), en almacenamiento Standard o Glacier.
            </p>
            <p class="actions">
                <a class="btn btn-primary" href="telechargement.php">Descargar la v<?= e($site['version']) ?></a>
                <a class="btn btn-ghost" href="utilisation.php">Ver la documentación</a>
            </p>
            <p class="small">Linux (RPM, DEB) y Windows &middot; Línea de comandos e interfaz gráfica &middot; Licencia GPL-3.0</p>
        </div>
        <div class="hero-logo">
            <img src="img/backup-s3.svg" alt="Logotipo de Backup S3" width="220" height="220">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Cómo funciona</h2>
        <p class="section-intro">Para cada archivo o carpeta indicados, el programa realiza cuatro pasos:</p>
        <ol class="steps">
            <li>
                <span class="step-num">1</span>
                <h3>Compresión</h3>
                <p>El origen se archiva en formato <code>.tar.gz</code>.</p>
            </li>
            <li>
                <span class="step-num">2</span>
                <h3>Cifrado</h3>
                <p>El archivo se cifra con GPG simétrico (<code>.tar.gz.gpg</code>). El archivo sin cifrar se elimina.</p>
            </li>
            <li>
                <span class="step-num">3</span>
                <h3>Envío</h3>
                <p>El archivo cifrado se envía a tu bucket S3, en almacenamiento «caliente» o «frío» (<code>GLACIER</code>).</p>
            </li>
            <li>
                <span class="step-num">4</span>
                <h3>Limpieza</h3>
                <p>La copia local se elimina cuando el envío se completa, salvo que pidas conservarla.</p>
            </li>
        </ol>
        <p class="center">Los archivos llevan la fecha como prefijo: <code>YYYYMMDD_&lt;nombre&gt;.tar.gz.gpg</code></p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>Con un solo comando</h2>
        <pre><code>backup-s3 -s3 mi-bucket -st cold -sf fotos ~/Imágenes/2025 ~/Imágenes/2026</code></pre>
        <p>Resultado:</p>
        <pre><code>s3://mi-bucket/fotos/20261218_2025.tar.gz.gpg
s3://mi-bucket/fotos/20261218_2026.tar.gz.gpg</code></pre>
        <p>¿Prefieres hacer clic? Ejecuta <code>backup-s3-gui</code> o la entrada «Backup S3» del menú de aplicaciones.</p>
    </div>
</section>

<section class="section">
    <div class="container cards">
        <div class="card">
            <h3>🔒 Cifrado antes del envío</h3>
            <p>Tus datos salen de tu equipo ya cifrados. Solo tu contraseña permite leerlos.</p>
        </div>
        <div class="card">
            <h3>🧊 Almacenamiento frío</h3>
            <p>La opción <code>cold</code> usa la clase <code>GLACIER</code> para un archivado a largo plazo de bajo coste.</p>
        </div>
        <div class="card">
            <h3>⏱️ Automatizable</h3>
            <p>Código de salida <code>0</code> o <code>1</code>: ideal para cron o un temporizador systemd.</p>
        </div>
    </div>
    <p class="center"><a href="fonctionnalites.php">Todas las funcionalidades &rarr;</a></p>
</section>
