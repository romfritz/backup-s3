<?php
$v = $site['version'];
$r = $site['release'];
?>
<section class="page-head">
    <div class="container">
        <h1>Installation</h1>
        <p class="lead">Packages for Fedora/RHEL and Debian/Ubuntu, or run from source (Linux and Windows).</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>From a package (recommended)</h2>
        <p>Get the package from the <a href="telechargement.php">download page</a>, then:</p>
        <h3>Fedora / RHEL</h3>
        <pre><code>sudo dnf install ./backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install ./backup-s3_<?= e("$v-$r") ?>_all.deb</code></pre>
        <p>
            Dependencies are installed automatically. The packages provide the
            <code>backup-s3</code> and <code>backup-s3-gui</code> commands, and a
            "Backup S3" entry in the application menu.
        </p>
        <div class="note">
            <strong>Upgrading from 1.0:</strong> first uninstall the old version
            (<code>sudo dnf remove backup-s3</code>), then install the new one.
            Your <code>~/.config_s3.yaml</code> is left untouched.
        </div>

        <h3>Check the RPM signature</h3>
        <p>RPM packages are signed with the <a href="<?= e($site['gpg_key_url']) ?>">RPM-GPG-KEY-rfritz</a> key. Import it, then check the package:</p>
        <pre><code>sudo rpmkeys --import <?= e($site['gpg_key_url']) . "\n" ?>
rpmkeys --checksig -v backup-s3-<?= e("$v-$r") ?>.x86_64.rpm</code></pre>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>From source</h2>
        <p>Requirements: Python 3.7+, GnuPG, the <code>boto3</code>, <code>python-gnupg</code> and <code>PyYAML</code> modules, and Tkinter for the graphical interface. <code>zenity</code> (or <code>kdialog</code>) is recommended for the native file chooser.</p>
        <h3>Fedora</h3>
        <pre><code>sudo dnf install python3-boto3 python3-gnupg python3-pyyaml python3-tkinter gnupg2 zenity</code></pre>
        <h3>Debian / Ubuntu</h3>
        <pre><code>sudo apt install python3-boto3 python3-gnupg python3-yaml python3-tk gnupg zenity</code></pre>
        <p>Then run <code>python3 backup.py ...</code> or <code>python3 backup_gui.py</code>.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>On Windows</h2>
        <h3>Ready-made executables (recommended)</h3>
        <ol>
            <li>Install <a href="https://gpg4win.org">Gpg4win</a>, which provides the <code>gpg</code> program.</li>
            <li>Download <code>backup-s3-<?= e("$v-$r") ?>-windows.zip</code> from the <a href="telechargement.php">download page</a> and unzip it anywhere. Keep the folder as a whole: the <code>.exe</code> files need the <code>_internal</code> folder next to them.</li>
            <li>Run <code>backup-s3-gui.exe</code> (double-click) for the graphical interface, or <code>backup-s3.exe -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> from a terminal.</li>
        </ol>
        <p>Python is not needed.</p>
        <div class="note">The executables are not signed: on first launch, Windows SmartScreen may show a warning. Click "More info", then "Run anyway".</div>

        <h3>From source</h3>
        <ol>
            <li>Install <a href="https://www.python.org/downloads/windows/">Python 3</a> (Tkinter included) and <a href="https://gpg4win.org">Gpg4win</a>.</li>
            <li>Install the Python modules:
                <pre><code>py -3 -m pip install boto3 python-gnupg pyyaml</code></pre>
            </li>
            <li>Copy the <code>backup_s3</code> folder anywhere, then use:
                <ul>
                    <li><code>backup-s3-gui.bat</code> (double-click) for the graphical interface;</li>
                    <li><code>backup-s3.bat -s3 &lt;bucket&gt; -st &lt;hot|cold&gt; ...</code> on the command line.</li>
                </ul>
            </li>
        </ol>
        <p>The configuration is stored in <code>%USERPROFILE%\.config_s3.yaml</code>.</p>
    </div>
</section>
