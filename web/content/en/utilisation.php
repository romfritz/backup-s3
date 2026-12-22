<section class="page-head">
    <div class="container">
        <h1>Usage</h1>
        <p class="lead">Configure, back up, restore.</p>
        <nav class="toc" aria-label="Contents">
            <a href="#configuration">Configuration</a>
            <a href="#gui">Graphical interface</a>
            <a href="#cli">Command line</a>
            <a href="#restauration">Restoring</a>
        </nav>
    </div>
</section>

<section class="section" id="configuration">
    <div class="container">
        <h2>1. Configuration</h2>
        <p>
            The configuration is read from <code>~/.config_s3.yaml</code>. On the first command-line run,
            the file is created from a template (mode 600): fill it in, then run again.
            You can also edit it from the <em>Configuration</em> tab of the graphical interface.
        </p>
<pre><code>local:
  backup_folder: /path/to/local/folder        # temporary working folder
  password: ''                                # empty = password asked at each run
s3:
  access_key: &lt;ACCESS_KEY&gt;
  bucket_location: fr-par                     # region
  host_base: s3.fr-par.scw.cloud              # S3 endpoint (without https://)
  host_bucket: "%(bucket)s.s3.fr-par.scw.cloud"
  secret_key: &lt;SECRET_KEY&gt;</code></pre>
        <div class="note warn">
            This file contains secrets. Leaving <code>password</code> empty is safer than storing it in plain text.
            On every run, <code>~/.s3cfg</code> (s3cmd format) is regenerated: an existing file is overwritten.
        </div>
    </div>
</section>

<section class="section section-alt" id="gui">
    <div class="container">
        <h2>2. Graphical interface</h2>
        <pre><code>backup-s3-gui</code></pre>
        <ol>
            <li>Add the files and folders to back up.</li>
            <li>Choose the bucket, optionally an S3 folder, and the storage type (cold or hot).</li>
            <li>Enter the encryption password twice if it is not in the configuration.</li>
            <li>Start the backup and follow its progress in the log.</li>
        </ol>
    </div>
</section>

<section class="section" id="cli">
    <div class="container">
        <h2>3. Command line</h2>
        <pre><code>backup-s3 -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; [-sf &lt;folder&gt;] [-k] &lt;file_or_folder&gt; [...]</code></pre>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Option</th><th>Required</th><th>Description</th></tr>
                </thead>
                <tbody>
                    <tr><td><code>-s3</code>, <code>--storage-s3</code></td><td>yes</td><td>Name of the destination S3 bucket.</td></tr>
                    <tr><td><code>-st</code>, <code>--storage-type</code></td><td>yes</td><td><code>cold</code>: GLACIER class; <code>hot</code>: Standard class.</td></tr>
                    <tr><td><code>-sf</code>, <code>--storage-folder</code></td><td>no</td><td>Prefix ("folder") in the bucket.</td></tr>
                    <tr><td><code>-k</code>, <code>--keep-local</code></td><td>no</td><td>Keeps the local <code>.tar.gz.gpg</code> after upload.</td></tr>
                </tbody>
            </table>
        </div>
        <p>Options must come before the list of files.</p>

        <h3>Examples</h3>
        <pre><code># Two folders to cold storage, under the "photos/" prefix
backup-s3 -s3 my-bucket -st cold -sf photos ~/Pictures/2025 ~/Pictures/2026

# One file to standard storage, keeping a local encrypted copy
backup-s3 -s3 my-bucket -st hot -k ~/documents/accounts.ods</code></pre>

        <h3>Automating with cron</h3>
        <p>The script returns <code>0</code> if everything went well and <code>1</code> otherwise. Fill in <code>local.password</code> for unattended use.</p>
        <pre><code># Every Sunday at 3 am
0 3 * * 0  backup-s3 -s3 my-bucket -st cold -sf weekly ~/documents</code></pre>
    </div>
</section>

<section class="section section-alt" id="restauration">
    <div class="container">
        <h2>4. Restoring</h2>
        <ol>
            <li>If the object is in the <code>GLACIER</code> class, first request its restore to Standard (Scaleway console or <code>s3cmd restore</code>) and wait for it to complete.</li>
            <li>Download the file:
                <pre><code>s3cmd get s3://my-bucket/photos/20261218_2025.tar.gz.gpg</code></pre>
            </li>
            <li>Decrypt, then extract:
                <pre><code>gpg --output 20261218_2025.tar.gz --decrypt 20261218_2025.tar.gz.gpg
tar xzf 20261218_2025.tar.gz</code></pre>
            </li>
        </ol>
    </div>
</section>
