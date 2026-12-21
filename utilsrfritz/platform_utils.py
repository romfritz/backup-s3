# Copyright (C) 2025-2026 Romain FRITZ
# SPDX-License-Identifier: GPL-3.0-or-later
#
# Created by Romain FRITZ. This file is part of backup-s3, free software
# distributed under the GNU General Public License, version 3 or later,
# without any warranty. See the LICENSE file for details.

"""Helpers that hide the differences between Linux and Windows."""
import getpass
import os
import re
import subprocess
import sys

IS_WINDOWS = sys.platform == "win32"


def restrict_permissions(path):
    """Make path readable and writable by the current user only.

    POSIX: mode 600. Windows: chmod only toggles the read-only flag, so the
    ACL is replaced with icacls (inheritance removed, full control for the
    current user). Best effort: a failure there leaves the default ACL.
    """
    if not IS_WINDOWS:
        os.chmod(path, 0o600)
        return
    user = getpass.getuser()
    domain = os.environ.get("USERDOMAIN")
    account = f"{domain}\\{user}" if domain else user
    try:
        subprocess.run(["icacls", str(path), "/inheritance:r", "/grant:r", f"{account}:F"],
                       capture_output=True, check=False,
                       creationflags=subprocess.CREATE_NO_WINDOW)
    except OSError:
        pass


def source_name(path):
    """Name used for the archive of path: its base name, or something
    meaningful for a drive or filesystem root (C:\\ -> "C", / -> "root")."""
    full = os.path.normpath(os.path.abspath(path))
    name = os.path.basename(full)
    if not name:
        drive = os.path.splitdrive(full)[0]
        name = re.sub(r"[^\w.-]+", "_", drive).strip("_") or "root"
    return name
