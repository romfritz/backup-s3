# backup-s3

Python script that backs up files or folders to S3 object storage (designed for **Scaleway Object Storage**).

For each file or folder given as an argument, the script:

1. **compresses** the source into a `.tar.gz` archive;
2. **encrypts** the archive with symmetric GPG (`.tar.gz.gpg`) using a password, then deletes the unencrypted archive;
3. **uploads** the encrypted file to an S3 bucket, using "hot" storage (default class) or "cold" storage (`GLACIER`);
4. **deletes** the local encrypted file once the upload has succeeded (unless `-k` is given).

Files are prefixed with the current date: `YYYYMMDD_<name>.tar.gz.gpg`.

It can be used from the command line (`backup-s3`) or through a graphical interface (`backup-s3-gui`), on Linux or Windows.

---

## Layout

```
backup_s3/
├── backup.py                    # Core (configuration, backup_one) and command-line entry point
├── backup_gui.py                # Graphical interface (Tkinter)
├── backup-s3, backup-s3-gui     # Shell launchers installed in /usr/bin by the packages
├── backup-s3.bat, backup-s3-gui.bat  # Windows launchers
├── backup-s3.desktop            # Application menu entry
├── icons/                       # Logo: backup-s3.svg (source) and 32 to 256 px PNGs
├── config.yaml                  # Configuration template (empty), copied to ~/.config_s3.yaml
├── confparserrfritz/
│   └── parser_conf.py           # parse_conf_file(): reads the YAML
├── utilsrfritz/
│   ├── compression_utils.py     # tar_gz_file(): creates the .tar.gz archive
│   └── platform_utils.py        # Linux/Windows differences (file permissions, archive names)
├── cryptutilrfritz/
│   └── gpg_utils.py             # encrypt_gpg_symetric(): symmetric GPG encryption
├── s3rfritz/
│   ├── s3_utils.py              # create_s3_conf_file() and send2s3(): upload to S3 with boto3
│   └── s3cfg_skel               # ~/.s3cfg template (s3cmd format)
├── rpmbuild/                    # RPM packaging (Makefile + .spec)
└── debbuild/                    # DEB packaging (Makefile + DEBIAN/control)
```

---

## Installation

### From a package (recommended)

```bash
sudo dnf install ./backup-s3-1.6-5.x86_64.rpm      # Fedora / RHEL
sudo apt install ./backup-s3_1.6-5_all.deb         # Debian / Ubuntu
```

The packages install the code in `/usr/lib/backup-s3/`, the `backup-s3` and `backup-s3-gui` commands in `/usr/bin/`, and a "Backup S3" entry in the application menu. Dependencies are installed automatically.

> **Upgrading from 1.0**: version 1.0 installed a *folder* `/usr/bin/backup-s3/`, whereas later versions install a *file* there. RPM cannot replace a folder with a file during an upgrade: first uninstall the old version (`sudo dnf remove backup-s3`), then install the new one. Your `~/.config_s3.yaml` is left untouched.

### From source

Requirements:

- Python 3.7 or newer
- GnuPG (`gpg`)
- Python modules: `boto3`, `python-gnupg`, `PyYAML`
- Tkinter, for the graphical interface only
- Optional: `zenity` (or `kdialog`) for the native file and folder chooser, which lets you pick a folder without entering it and select several items at once

```bash
sudo dnf install python3-boto3 python3-gnupg python3-pyyaml python3-tkinter gnupg2 zenity   # Fedora
sudo apt install python3-boto3 python3-gnupg python3-yaml python3-tk gnupg zenity           # Debian
# or: pip install boto3 python-gnupg pyyaml   (Tkinter comes from the system package)
```

The scripts are then run with `python3 backup.py ...` or `python3 backup_gui.py`, from any folder.

### On Windows

#### Ready-made executables (recommended)

1. Install [Gpg4win](https://gpg4win.org) for the `gpg` program.
2. Unzip `backup-s3-<version>-windows.zip` anywhere and keep the folder as a whole (the `.exe` files need the `_internal` folder next to them).
3. Use `backup-s3-gui.exe` (double-click) for the graphical interface, or `backup-s3.exe -s3 <bucket> -st <hot|cold> ...` from a terminal.

Python is not needed. The executables are not signed: Windows SmartScreen may warn on first launch (*More info* → *Run anyway*).

#### From source

1. Install [Python 3](https://www.python.org/downloads/windows/) (Tkinter is included) and [Gpg4win](https://gpg4win.org) for the `gpg` program.
2. Install the Python modules:
   ```bat
   py -3 -m pip install boto3 python-gnupg pyyaml
   ```
3. Copy the `backup_s3` folder anywhere, then use:
   - `backup-s3-gui.bat` (double-click) for the graphical interface;
   - `backup-s3.bat -s3 <bucket> -st <hot|cold> ...` for the command line, with the same options as on Linux.

Differences from Linux:

- The configuration file is `%USERPROFILE%\.config_s3.yaml` (e.g. `C:\Users\<name>\.config_s3.yaml`), and `~/.s3cfg` becomes `%USERPROFILE%\.s3cfg`.
- Instead of mode 600, these two files get an ACL that only grants access to the current user (`icacls`).
- `gpg` is looked up on `PATH`, then in the Gpg4win default folder. If it is missing, the backup stops before doing anything, with an explicit message.
- The graphical interface uses the Windows file and folder dialogs. The folder dialog selects one folder at a time: click *Add folders…* again to add more.
- Backing up a whole drive (`C:\`) produces an archive named after the drive letter: `YYYYMMDD_C.tar.gz.gpg`.

---

## Configuration

The script reads its configuration from **`~/.config_s3.yaml`**.

It can be edited by hand or from the **Configuration** tab of the graphical interface.

On the first command-line run, this file does not exist: the script creates it from the `config.yaml` template (with mode `600`), prints its path, then exits. Fill it in before running the script again.
As long as a required key is empty, the script refuses to start and says which one.

```yaml
local:
  backup_folder: /path/to/local/folder        # temporary working folder
  password: ''                                # empty = password asked at each run
s3:
  access_key: <ACCESS_KEY>
  bucket_location: fr-par                     # region
  host_base: s3.fr-par.scw.cloud              # S3 endpoint (without https://)
  host_bucket: "%(bucket)s.s3.fr-par.scw.cloud"
  secret_key: <SECRET_KEY>
```

| Key | Required | Purpose |
|---|---|---|
| `local.backup_folder` | yes | Working folder where archives are created before upload. It is created if missing, and `~` is accepted. |
| `local.password` | no | GPG encryption password. If empty, the script asks for it at startup, with confirmation; an empty password is refused. |
| `s3.access_key` / `s3.secret_key` | yes | S3 API credentials. |
| `s3.bucket_location` | yes | Region (e.g. `fr-par`, `nl-ams`, `pl-waw`). |
| `s3.host_base` | yes | S3 endpoint; the script prepends `https://`. |
| `s3.host_bucket` | yes | Only used to generate `~/.s3cfg`. |
| `gui.*` | no | Written by the graphical interface: last destination used (`bucket`, `storage_folder`, `storage_type`). Ignored by the command line. |

> ⚠️ This file contains secrets. Leaving `password` empty is safer than storing it in plain text.

On every run, the script **also regenerates `~/.s3cfg`** (s3cmd format, mode `600`) from `s3rfritz/s3cfg_skel`.
The script does not use it (uploads go through boto3), but this file lets you use `s3cmd` with the same credentials, for example to list or download backups.
Warning: an existing `~/.s3cfg` is overwritten.

---

## Graphical interface

```bash
backup-s3-gui            # or from the application menu: "Backup S3"
python3 backup_gui.py    # from source
```

**Backup tab**
- **Files and folders to back up**: *Add files…* and *Add folders…* buttons (native chooser, multiple selection), then *Remove selected* or *Remove all*.
- **Destination**: bucket, S3 folder (optional), *Cold (GLACIER)* or *Hot (Standard)* storage, and a *Keep a local encrypted copy* checkbox (same as `-k`). The last destination used is remembered between runs.
- **Encryption password**: entered twice, only if `local.password` is empty in the configuration. Otherwise the fields are greyed out.
- **Progress**: the top bar follows the current file step by step (compression and upload in bytes and percent; encryption has no percentage and is shown as an animated bar). The bottom bar counts finished items.
- **Log**: timestamped messages, successes in green and errors in red. A summary is shown at the end, with an alert if anything failed.
- **Stop after current file**: cleanly finishes the current item, then stops. Closing the window during a backup asks for confirmation and interrupts the current upload.

**Configuration tab**
- Form for `~/.config_s3.yaml`. Secrets are hidden; the *Show* checkbox reveals them.
- *Save* writes the file (mode 600) and reports required fields that are still empty; *Reload* reads the file again.
- A backup uses the values shown in the form, even if they have not been saved.

The **Quit** button at the bottom of the window (or `Ctrl+Q`) closes the program, from either tab. Like closing the window, it asks for confirmation if a backup is running.

The interface relies on the same functions as the command line (`backup.backup_one`). The backup runs in a separate thread, which keeps the window responsive.

---

## Command line

```bash
backup-s3 -s3 <bucket> -st <hot|cold> [-sf <folder>] [-k] <file_or_folder> [<file_or_folder> ...]
# from source: python3 backup.py ...
```

| Option | Required | Description |
|---|---|---|
| `-s3`, `--storage-s3` | yes | Name of the destination S3 bucket. |
| `-st`, `--storage-type` | yes | `cold`: `GLACIER` storage class (Scaleway Glacier, cheap archiving, slow restore). `hot`: default class (Standard). Any other value is refused. |
| `-sf`, `--storage-folder` | no | Prefix ("folder") in the bucket. Without this option, files are uploaded to the root. |
| `-k`, `--keep-local` | no | Keeps the `.tar.gz.gpg` in `backup_folder` after upload. |
| remaining arguments | at least one | Files and/or folders to back up. |

Options must come **before** the list of files.

### Examples

```bash
# Back up two folders to cold storage, under the "photos/" prefix
backup-s3 -s3 my-bucket -st cold -sf photos ~/Pictures/2025 ~/Pictures/2026

# Back up a file to standard storage, keeping a local encrypted copy
backup-s3 -s3 my-bucket -st hot -k ~/documents/accounts.ods
```

Result on 2026-12-18 for `~/Pictures/2025` with `-sf photos`:

```
s3://my-bucket/photos/20261218_2025.tar.gz.gpg
```

### Errors and exit code

Each source is processed separately: if one fails (source not found, encryption failure, upload failure), the error is printed on standard error and the script moves on to the next one.

At the end, the script prints the list of failed sources and exits with **exit code 1**. It returns `0` if everything went well, which makes it usable from cron or a systemd timer.

If the upload fails, the `.tar.gz.gpg` file is **kept** in `backup_folder`, so it can be re-uploaded by hand.
The unencrypted `.tar.gz` archive is always deleted.

---

## How it works

`backup.py` holds the core, shared by the command line and the interface:

| Function | Purpose |
|---|---|
| `read_config()` / `save_config()` | Read and write (mode 600) `~/.config_s3.yaml`. |
| `missing_keys(conf)` | List of empty required keys. |
| `prepare_environment(conf)` | Creates the working folder and `~/.s3cfg`. |
| `backup_one(...)` | Backs up one source. Takes `log(message)` and `progress(step, done, total)` functions to report progress; raises an exception on failure. |

```
backup.py  main()
 │
 ├─ parse_arguments()                     argparse: bucket, storage type, folder, -k, files
 ├─ load_config()                         creates ~/.config_s3.yaml if missing, checks required keys
 ├─ ask_for_password()                    if local.password is empty (getpass, entered twice)
 ├─ prepare_environment()                 creates backup_folder, generates ~/.s3cfg (s3rfritz)
 │
 └─ for each file/folder: backup_one()
     ├─ tar_gz_file()                     utilsrfritz: tarfile, mode "w:gz"
     ├─ encrypt_gpg_symetric()            cryptutilrfritz: python-gnupg, symmetric=True
     ├─ delete the .tar.gz                always, even on error
     ├─ send2s3()                         s3rfritz: boto3 upload_file
     │                                      - cold → StorageClass=GLACIER
     │                                      - multipart upload in 500 MB chunks
     └─ delete the .tar.gz.gpg            if the upload succeeded and without -k
```

### Compression (`utilsrfritz`)
`tar_gz_file(source, filename_out, progress=None)` creates a gzip archive; the source is stored under its base name only (no absolute path). If `progress` is given, it is called with the number of bytes added so far and the total.

### Encryption (`cryptutilrfritz`)
`encrypt_gpg_symetric(file_path, passphrase, output_path)` encrypts with a passphrase (symmetric GPG, no public key), in binary format. Up to version 1.1 the output was ASCII-armored, about 33 % larger; both formats decrypt with the same command. On failure, the function raises a `RuntimeError` containing GPG's message.

### S3 upload (`s3rfritz`)
`send2s3(...)` opens a boto3 session on the `https://<host_base>` endpoint, then uploads the file to `<storage_folder>/<name>.tar.gz.gpg`.
Multipart chunks are 500 MB, whatever the storage class. This allows very large files to be uploaded without exceeding the 10,000-part limit of a multipart upload (about 4.8 TB at most).
The optional `callback` parameter receives the number of bytes sent as the upload progresses; it drives the progress bars. On failure, the boto3 exception is passed on to the caller.

---

## Restoring

1. If the object is in the `GLACIER` class, first request its restore to Standard (Scaleway console or `s3cmd restore`), then wait for it to complete.
2. Download the file:
   ```bash
   s3cmd get s3://my-bucket/photos/20261218_2025.tar.gz.gpg
   ```
3. Decrypt, then extract:
   ```bash
   gpg --output 20261218_2025.tar.gz --decrypt 20261218_2025.tar.gz.gpg
   tar xzf 20261218_2025.tar.gz
   ```

---

## Packaging

Both packages install the same files, apart from the license location:

```
/usr/bin/backup-s3                 # launcher: exec python3 /usr/lib/backup-s3/backup.py "$@"
/usr/bin/backup-s3-gui             # launcher: exec python3 /usr/lib/backup-s3/backup_gui.py "$@"
/usr/share/applications/backup-s3.desktop
/usr/share/icons/hicolor/{scalable,32x32,64x64,128x128,256x256}/apps/backup-s3.{svg,png}
/usr/lib/backup-s3/backup.py
/usr/lib/backup-s3/backup_gui.py
/usr/lib/backup-s3/config.yaml     # ~/.config_s3.yaml template
/usr/lib/backup-s3/icons/          # PNGs used for the window icon
/usr/lib/backup-s3/{confparserrfritz,cryptutilrfritz,s3rfritz,utilsrfritz}/
```

The license text is installed as `/usr/share/licenses/backup-s3/LICENSE` (RPM) or `/usr/share/doc/backup-s3/copyright` (DEB).

### RPM

```bash
cd rpmbuild
make          # prepare_env + tarball + rpmbuild → RPMS/x86_64/backup-s3-<version>-<release>.x86_64.rpm
make clean
```

Version and release are read from `SPECS/backup-s3.spec`, which also declares the dependencies (`python3-boto3`, `python3-botocore`, `python3-gnupg`, `python3-pyyaml`, `python3-tkinter`, `gnupg2`, `hicolor-icon-theme`; `zenity` recommended, `kdialog` suggested) and build requirements (`make`, `tar`, `gzip`).
GitLab CI (`.gitlab-ci.yml`, at the repository root) builds the RPM (signed, pushed to Nexus), the DEB (kept as a job artifact, and pushed to the Nexus APT repository named by `NEXUS_APT_REPO` if set) and the Windows zip (kept as a job artifact, and pushed to the Nexus raw repository folder named by `NEXUS_WINDOWS_REPO` if set). It only runs when a tag is pushed (e.g. `1.6-5`).

#### Signing

Signing needs `rpmsign` (`sudo dnf install rpm-sign`) and a GPG secret key:

```bash
cd rpmbuild
make
make sign RPM_SIGNING_ID=<fingerprint>
```

`RPM_SIGNING_ID` can be omitted if the key is set in `~/.rpmmacros` (`%_openpgp_sign_id <fingerprint>` for RPM 6, `%_gpg_name <fingerprint>` for RPM 4.x). `RPM_SIGNING_PASS` optionally names a file containing the passphrase, for unattended signing.

To check a package, import the public key, then verify:

```bash
sudo rpmkeys --import RPM-GPG-KEY-rfritz
rpmkeys --checksig -v RPMS/x86_64/*.rpm
```

The CI job needs `rpm-sign` and `gnupg2` in `$RPM_BUILD_IMAGE`, and these GitLab CI/CD variables (if they are protected, the release tags must be protected too):

| Variable | Type | Content |
|---|---|---|
| `RPM_SIGNING_KEY` | File | ASCII-armored secret key |
| `RPM_SIGNING_PASS` | File | passphrase of the key |
| `RPM_SIGNING_ID` | Variable | fingerprint of the key |

### DEB

```bash
cd debbuild
make          # prepare_env + dpkg-deb → backup-s3_<version>_all.deb
make clean
```

Version and dependencies (`python3-boto3`, `python3-botocore`, `python3-gnupg`, `python3-yaml`, `python3-tk`, `gnupg`, `hicolor-icon-theme`; `zenity` recommended, `kdialog` suggested) are read from `debbuild/backup-s3/DEBIAN/control`.

> For a new version, change the number in both `rpmbuild/SPECS/backup-s3.spec` and `debbuild/backup-s3/DEBIAN/control`.

### Windows

The executables are built with PyInstaller, in the Windows Python of a Wine container ([`tobix/pywine`](https://hub.docker.com/r/tobix/pywine)): no Windows machine is needed.

```bash
podman run --rm -v "$PWD":/src:Z -w /src/windows docker.io/tobix/pywine:3.12 \
    sh -c 'apt-get update -qq && apt-get install -y -qq make && make'
# → windows/backup-s3-<version>-<release>-windows.zip
```

`windows/backup-s3.spec` builds `backup-s3.exe` (console) and `backup-s3-gui.exe` (no console) into one folder, with `config.yaml`, the icons and `s3cfg_skel`. Version and release are read from `rpmbuild/SPECS/backup-s3.spec`; build dependencies are in `windows/requirements.txt`. GnuPG is not bundled: Gpg4win stays a requirement.

---

## License

Copyright (C) 2025-2026 Romain FRITZ

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version (`GPL-3.0-or-later`).

It is distributed without any warranty. See the [LICENSE](LICENSE) file for details.
