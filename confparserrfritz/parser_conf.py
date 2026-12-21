# Copyright (C) 2025-2026 Romain FRITZ
# SPDX-License-Identifier: GPL-3.0-or-later
#
# Created by Romain FRITZ. This file is part of backup-s3, free software
# distributed under the GNU General Public License, version 3 or later,
# without any warranty. See the LICENSE file for details.

import yaml

def parse_conf_file(configfile):
    with open(configfile, 'r', encoding='utf-8') as f:
        config = yaml.safe_load(f)
    return config
