<section class="page-head">
    <div class="container">
        <h1>Utilizzo</h1>
        <p class="lead">Configurare, fare il backup, ripristinare.</p>
        <nav class="toc" aria-label="Sommario">
            <a href="#configuration">Configurazione</a>
            <a href="#gui">Interfaccia grafica</a>
            <a href="#cli">Riga di comando</a>
            <a href="#restauration">Ripristino</a>
        </nav>
    </div>
</section>

<section class="section" id="configuration">
    <div class="container">
        <h2>1. Configurazione</h2>
        <p>
            La configurazione viene letta da <code>~/.config_s3.yaml</code>. Al primo avvio da riga di comando,
            il file viene creato a partire da un modello (permessi 600): compilalo e poi riavvia.
            Puoi anche modificarlo dalla scheda <em>Configuration</em> dell'interfaccia grafica.
        </p>
<pre><code>local:
  backup_folder: /percorso/cartella/locale    # cartella di lavoro temporanea
  password: ''                                # vuota = password richiesta a ogni avvio
s3:
  access_key: &lt;ACCESS_KEY&gt;
  bucket_location: fr-par                     # regione
  host_base: s3.fr-par.scw.cloud              # endpoint S3 (senza https://)
  host_bucket: "%(bucket)s.s3.fr-par.scw.cloud"
  secret_key: &lt;SECRET_KEY&gt;</code></pre>
        <div class="note warn">
            Questo file contiene dei segreti. Lasciare <code>password</code> vuota è più sicuro che salvarla in chiaro.
            A ogni avvio, <code>~/.s3cfg</code> (formato s3cmd) viene rigenerato: un file esistente viene sovrascritto.
        </div>
    </div>
</section>

<section class="section section-alt" id="gui">
    <div class="container">
        <h2>2. Interfaccia grafica</h2>
        <pre><code>backup-s3-gui</code></pre>
        <ol>
            <li>Aggiungi i file e le cartelle di cui fare il backup.</li>
            <li>Scegli il bucket, eventualmente una cartella S3, e il tipo di storage (freddo o caldo).</li>
            <li>Inserisci due volte la password di cifratura, se non è nella configurazione.</li>
            <li>Avvia il backup e segui l'avanzamento nel log.</li>
        </ol>
    </div>
</section>

<section class="section" id="cli">
    <div class="container">
        <h2>3. Riga di comando</h2>
        <pre><code>backup-s3 -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; [-sf &lt;cartella&gt;] [-k] &lt;file_o_cartella&gt; [...]</code></pre>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Opzione</th><th>Obbligatoria</th><th>Descrizione</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>-s3</code>, <code>--storage-s3</code></td><td>sì</td><td>Nome del bucket S3 di destinazione.</td></tr>
                    <tr><td><code>-st</code>, <code>--storage-type</code></td><td>sì</td><td><code>cold</code>: classe GLACIER; <code>hot</code>: classe Standard.</td></tr>
                    <tr><td><code>-sf</code>, <code>--storage-folder</code></td><td>no</td><td>Prefisso («cartella») nel bucket.</td></tr>
                    <tr><td><code>-k</code>, <code>--keep-local</code></td><td>no</td><td>Conserva il <code>.tar.gz.gpg</code> locale dopo l'invio.</td></tr>
                </tbody>
            </table>
        </div>
        <p>Le opzioni devono precedere l'elenco dei file.</p>

        <h3>Esempi</h3>
        <pre><code># Due cartelle in storage freddo, con il prefisso «foto/»
backup-s3 -s3 mio-bucket -st cold -sf foto ~/Immagini/2025 ~/Immagini/2026

# Un file in storage standard, conservando una copia cifrata locale
backup-s3 -s3 mio-bucket -st hot -k ~/documenti/conti.ods</code></pre>

        <h3>Automatizzare con cron</h3>
        <p>Lo script restituisce <code>0</code> se tutto è andato bene e <code>1</code> altrimenti. Compila <code>local.password</code> per un uso non interattivo.</p>
        <pre><code># Ogni domenica alle 3
0 3 * * 0  backup-s3 -s3 mio-bucket -st cold -sf settimanale ~/documenti</code></pre>
    </div>
</section>

<section class="section section-alt" id="restauration">
    <div class="container">
        <h2>4. Ripristino</h2>
        <ol>
            <li>Se l'oggetto è in classe <code>GLACIER</code>, richiedi prima il suo ripristino in Standard (console Scaleway o <code>s3cmd restore</code>) e attendi che sia completato.</li>
            <li>Scarica il file:
                <pre><code>s3cmd get s3://mio-bucket/foto/20261218_2025.tar.gz.gpg</code></pre>
            </li>
            <li>Decifra, poi estrai:
                <pre><code>gpg --output 20261218_2025.tar.gz --decrypt 20261218_2025.tar.gz.gpg
tar xzf 20261218_2025.tar.gz</code></pre>
            </li>
        </ol>
    </div>
</section>
