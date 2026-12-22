<section class="page-head">
    <div class="container">
        <h1>Uso</h1>
        <p class="lead">Configurar, hacer la copia de seguridad, restaurar.</p>
        <nav class="toc" aria-label="Índice">
            <a href="#configuration">Configuración</a>
            <a href="#gui">Interfaz gráfica</a>
            <a href="#cli">Línea de comandos</a>
            <a href="#restauration">Restauración</a>
        </nav>
    </div>
</section>

<section class="section" id="configuration">
    <div class="container">
        <h2>1. Configuración</h2>
        <p>
            La configuración se lee de <code>~/.config_s3.yaml</code>. En la primera ejecución por línea de comandos,
            el archivo se crea a partir de una plantilla (permisos 600): rellénalo y vuelve a ejecutar.
            También puedes editarlo desde la pestaña <em>Configuration</em> de la interfaz gráfica.
        </p>
<pre><code>local:
  backup_folder: /ruta/a/carpeta/local        # carpeta de trabajo temporal
  password: ''                                # vacía = contraseña pedida en cada ejecución
s3:
  access_key: &lt;ACCESS_KEY&gt;
  bucket_location: fr-par                     # región
  host_base: s3.fr-par.scw.cloud              # endpoint S3 (sin https://)
  host_bucket: "%(bucket)s.s3.fr-par.scw.cloud"
  secret_key: &lt;SECRET_KEY&gt;</code></pre>
        <div class="note warn">
            Este archivo contiene secretos. Dejar <code>password</code> vacía es más seguro que guardarla en texto plano.
            En cada ejecución se regenera <code>~/.s3cfg</code> (formato s3cmd): un archivo existente se sobrescribe.
        </div>
    </div>
</section>

<section class="section section-alt" id="gui">
    <div class="container">
        <h2>2. Interfaz gráfica</h2>
        <pre><code>backup-s3-gui</code></pre>
        <ol>
            <li>Añade los archivos y carpetas que quieres guardar.</li>
            <li>Elige el bucket, opcionalmente una carpeta S3, y el tipo de almacenamiento (frío o caliente).</li>
            <li>Introduce dos veces la contraseña de cifrado si no está en la configuración.</li>
            <li>Inicia la copia de seguridad y sigue su progreso en el registro.</li>
        </ol>
    </div>
</section>

<section class="section" id="cli">
    <div class="container">
        <h2>3. Línea de comandos</h2>
        <pre><code>backup-s3 -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; [-sf &lt;carpeta&gt;] [-k] &lt;archivo_o_carpeta&gt; [...]</code></pre>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Opción</th><th>Obligatoria</th><th>Descripción</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>-s3</code>, <code>--storage-s3</code></td><td>sí</td><td>Nombre del bucket S3 de destino.</td></tr>
                    <tr><td><code>-st</code>, <code>--storage-type</code></td><td>sí</td><td><code>cold</code>: clase GLACIER; <code>hot</code>: clase Standard.</td></tr>
                    <tr><td><code>-sf</code>, <code>--storage-folder</code></td><td>no</td><td>Prefijo («carpeta») en el bucket.</td></tr>
                    <tr><td><code>-k</code>, <code>--keep-local</code></td><td>no</td><td>Conserva el <code>.tar.gz.gpg</code> local después del envío.</td></tr>
                </tbody>
            </table>
        </div>
        <p>Las opciones deben ir antes de la lista de archivos.</p>

        <h3>Ejemplos</h3>
        <pre><code># Dos carpetas en almacenamiento frío, con el prefijo «fotos/»
backup-s3 -s3 mi-bucket -st cold -sf fotos ~/Imágenes/2025 ~/Imágenes/2026

# Un archivo en almacenamiento estándar, conservando una copia cifrada local
backup-s3 -s3 mi-bucket -st hot -k ~/documentos/cuentas.ods</code></pre>

        <h3>Automatizar con cron</h3>
        <p>El script devuelve <code>0</code> si todo ha ido bien y <code>1</code> en caso contrario. Rellena <code>local.password</code> para un uso desatendido.</p>
        <pre><code># Todos los domingos a las 3:00
0 3 * * 0  backup-s3 -s3 mi-bucket -st cold -sf semanal ~/documentos</code></pre>
    </div>
</section>

<section class="section section-alt" id="restauration">
    <div class="container">
        <h2>4. Restauración</h2>
        <ol>
            <li>Si el objeto está en la clase <code>GLACIER</code>, solicita primero su restauración a Standard (consola de Scaleway o <code>s3cmd restore</code>) y espera a que termine.</li>
            <li>Descarga el archivo:
                <pre><code>s3cmd get s3://mi-bucket/fotos/20261218_2025.tar.gz.gpg</code></pre>
            </li>
            <li>Descifra y después extrae:
                <pre><code>gpg --output 20261218_2025.tar.gz --decrypt 20261218_2025.tar.gz.gpg
tar xzf 20261218_2025.tar.gz</code></pre>
            </li>
        </ol>
    </div>
</section>
