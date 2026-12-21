# Copyright (C) 2025-2026 Romain FRITZ
# SPDX-License-Identifier: GPL-3.0-or-later
#
# Created by Romain FRITZ. This file is part of backup-s3, free software
# distributed under the GNU General Public License, version 3 or later,
# without any warranty. See the LICENSE file for details.

import os
import stat
import tarfile

from utilsrfritz.platform_utils import source_name


def _total_size(source):
    """Total size of the regular files in source (file or folder)."""
    if not os.path.isdir(source):
        return os.path.getsize(source)
    total = 0
    for root, _dirs, files in os.walk(source):
        for name in files:
            try:
                st = os.lstat(os.path.join(root, name))
            except OSError:
                continue
            if stat.S_ISREG(st.st_mode):
                total += st.st_size
    return total


def tar_gz_file(source, filename_out, progress=None):
    """Create a tar.gz archive of source.

    progress(done, total), if given, is called as files are added (in bytes).
    """
    tar_filter = None
    if progress is not None:
        total = _total_size(source)
        done = 0

        def tar_filter(tarinfo):
            nonlocal done
            if tarinfo.isfile():
                done += tarinfo.size
                progress(done, total)
            return tarinfo

    with tarfile.open(filename_out, "w:gz") as tar:
        tar.add(source, arcname=source_name(source), filter=tar_filter)
