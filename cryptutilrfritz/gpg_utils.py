# Copyright (C) 2025-2026 Romain FRITZ
# SPDX-License-Identifier: GPL-3.0-or-later
#
# Created by Romain FRITZ. This file is part of backup-s3, free software
# distributed under the GNU General Public License, version 3 or later,
# without any warranty. See the LICENSE file for details.

import os
import shutil

import gnupg

from utilsrfritz.platform_utils import IS_WINDOWS


def find_gpg():
    """Return the path of the gpg program. Raise RuntimeError if it is not installed."""
    path = shutil.which("gpg")
    if path:
        return path
    if IS_WINDOWS:
        # Gpg4win default locations, in case its folder is not on PATH
        for base in (os.environ.get("ProgramFiles(x86)"), os.environ.get("ProgramFiles")):
            if base:
                candidate = os.path.join(base, "GnuPG", "bin", "gpg.exe")
                if os.path.isfile(candidate):
                    return candidate
        raise RuntimeError("gpg not found: install Gpg4win (https://gpg4win.org)")
    raise RuntimeError("gpg not found: install GnuPG (gnupg2 / gnupg package)")


def encrypt_gpg_symetric(file_path, passphrase, output_path):
    """Encrypt file_path with symmetric GPG into output_path. Raise RuntimeError on failure."""
    gpg = gnupg.GPG(gpgbinary=find_gpg())
    with open(file_path, 'rb') as f:
        status = gpg.encrypt_file(
            f,
            recipients=None,
            symmetric=True,
            armor=False,
            passphrase=passphrase,
            output=output_path
        )
    if not status.ok:
        raise RuntimeError(f"GPG encryption failed: {status.status} {status.stderr.strip()}")
    return status.ok
