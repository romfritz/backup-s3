<?php
$features = [
    ['📦', 'Compresión tar.gz', "Cada archivo o carpeta se archiva por separado. Solo se conserva el nombre base en el archivo, sin ruta absoluta."],
    ['🔐', 'Cifrado GPG simétrico', "Cifrado con contraseña, sin claves públicas que gestionar. La contraseña puede pedirse en cada ejecución en lugar de guardarse."],
    ['☁️', 'Envío S3 con boto3', "Compatible con cualquier almacenamiento S3, pensado para Scaleway (fr-par, nl-ams, pl-waw). Envío multiparte en bloques de 500 MB: hasta unos 4,8 TB por archivo."],
    ['🧊', 'Almacenamiento caliente o frío', "Clase Standard para un acceso inmediato, o GLACIER para el archivado a largo plazo a menor coste."],
    ['🖥️', 'Interfaz gráfica', "Selección múltiple de archivos y carpetas, barras de progreso, registro en color, parada limpia tras el archivo en curso, pestaña de configuración."],
    ['⌨️', 'Línea de comandos', "Opciones sencillas (-s3, -st, -sf, -k) y un código de salida aprovechable en scripts, cron o temporizadores systemd."],
    ['🛡️', 'Tolerante a errores', "Cada origen se procesa por separado. Si falla el envío, el archivo cifrado se conserva para reenviarlo a mano."],
    ['🐧', 'Linux y Windows', "Paquetes RPM firmados y DEB para Linux; en Windows se ejecuta desde el código fuente con Gpg4win."],
    ['🔑', 'Archivos de configuración protegidos', "~/.config_s3.yaml y ~/.s3cfg se crean con permisos 600 (o con una ACL restringida en Windows)."],
];
?>
<section class="page-head">
    <div class="container">
        <h1>Funcionalidades</h1>
        <p class="lead">Una herramienta sencilla, que hace una sola cosa y la hace bien: poner tus datos a salvo.</p>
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
        <h2>La interfaz gráfica</h2>
        <div class="two-cols">
            <div>
                <h3>Pestaña Backup</h3>
                <ul>
                    <li>Añadir archivos y carpetas con el selector nativo (selección múltiple).</li>
                    <li>Elección del bucket, de la carpeta S3 y del tipo de almacenamiento; se recuerda el último destino.</li>
                    <li>Casilla «Keep a local encrypted copy» (conservar una copia cifrada local).</li>
                    <li>Progreso detallado: compresión y envío en bytes y en porcentaje.</li>
                    <li>Registro con fecha y hora, éxitos en verde, errores en rojo, resumen final.</li>
                </ul>
            </div>
            <div>
                <h3>Pestaña Configuration</h3>
                <ul>
                    <li>Formulario para editar <code>~/.config_s3.yaml</code>.</li>
                    <li>Secretos ocultos, con una casilla «Show».</li>
                    <li>Guardado con permisos 600 y aviso de los campos obligatorios aún vacíos.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
