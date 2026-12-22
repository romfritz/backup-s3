Backup S3 for Windows
=====================

Compresses, encrypts (symmetric GPG) and uploads files and folders to S3
object storage (designed for Scaleway Object Storage).

Requirement
-----------
Install Gpg4win (https://gpg4win.org): backup-s3 uses its gpg.exe to encrypt.

Usage
-----
Keep this folder as a whole: the .exe files need the _internal folder next to them.

- backup-s3-gui.exe : graphical interface (double-click).
- backup-s3.exe     : command line, from a terminal:
      backup-s3.exe -s3 <bucket> -st <hot|cold> [-sf <folder>] [-k] <file_or_folder> ...

The configuration is stored in %USERPROFILE%\.config_s3.yaml. Fill it in from
the Configuration tab of the graphical interface, or by hand.

Documentation: https://github.com/romfritz/backup-s3

License: GPL-3.0-or-later (see LICENSE.txt).
