<?php
$features = [
    ['📦', 'Compressione tar.gz', "Ogni file o cartella viene archiviato separatamente. Nell'archivio viene conservato solo il nome di base, senza percorso assoluto."],
    ['🔐', 'Cifratura GPG simmetrica', "Cifratura con password, senza chiavi pubbliche da gestire. La password può essere richiesta a ogni avvio invece di essere salvata."],
    ['☁️', 'Invio S3 con boto3', "Compatibile con qualsiasi storage S3, pensato per Scaleway (fr-par, nl-ams, pl-waw). Invio multipart a blocchi di 500 MB: fino a circa 4,8 TB per file."],
    ['🧊', 'Storage caldo o freddo', "Classe Standard per un accesso immediato, oppure GLACIER per l'archiviazione a lungo termine a costo ridotto."],
    ['🖥️', 'Interfaccia grafica', "Selezione multipla di file e cartelle, barre di avanzamento, log colorato, arresto pulito dopo il file in corso, scheda di configurazione."],
    ['⌨️', 'Riga di comando', "Opzioni semplici (-s3, -st, -sf, -k) e un codice di uscita utilizzabile in script, cron o timer systemd."],
    ['🛡️', 'Robusto agli errori', "Ogni sorgente viene elaborata in modo indipendente. Se l'invio fallisce, il file cifrato viene conservato per un nuovo invio manuale."],
    ['🐧', 'Linux e Windows', "Pacchetti RPM firmati e DEB per Linux; eseguibili pronti all'uso per Windows (con Gpg4win)."],
    ['🔑', 'File di configurazione protetti', "~/.config_s3.yaml e ~/.s3cfg vengono creati con permessi 600 (o con un'ACL ristretta su Windows)."],
];
?>
<section class="page-head">
    <div class="container">
        <h1>Funzionalità</h1>
        <p class="lead">Uno strumento semplice, che fa una cosa sola e la fa bene: mettere al sicuro i tuoi dati.</p>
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
        <h2>L'interfaccia grafica</h2>
        <div class="two-cols">
            <div>
                <h3>Scheda Backup</h3>
                <ul>
                    <li>Aggiunta di file e cartelle con il selettore nativo (selezione multipla).</li>
                    <li>Scelta del bucket, della cartella S3 e del tipo di storage; l'ultima destinazione viene ricordata.</li>
                    <li>Casella «Keep a local encrypted copy» (conserva una copia cifrata locale).</li>
                    <li>Avanzamento dettagliato: compressione e invio in byte e in percentuale.</li>
                    <li>Log con data e ora, successi in verde, errori in rosso, riepilogo finale.</li>
                </ul>
            </div>
            <div>
                <h3>Scheda Configuration</h3>
                <ul>
                    <li>Modulo per modificare <code>~/.config_s3.yaml</code>.</li>
                    <li>Segreti nascosti, con una casella «Show».</li>
                    <li>Salvataggio con permessi 600 e segnalazione dei campi obbligatori ancora vuoti.</li>
                </ul>
            </div>
        </div>
    </div>
</section>
