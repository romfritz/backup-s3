# -*- mode: python -*-
# PyInstaller spec: builds backup-s3.exe (console) and backup-s3-gui.exe (no console)
# into a single folder, dist/backup-s3/, sharing the same _internal/ directory.
# Run from this folder: python -m PyInstaller backup-s3.spec

import os

ROOT = os.path.abspath(os.path.join(SPECPATH, '..'))
ICON = os.path.join(ROOT, 'icons', 'backup-s3-256.png')

# Files read at run time next to the modules (see backup.py, backup_gui.py, s3rfritz/s3_utils.py)
DATAS = [
    (os.path.join(ROOT, 'config.yaml'), '.'),
    (os.path.join(ROOT, 'icons', '*.png'), 'icons'),
    (os.path.join(ROOT, 's3rfritz', 's3cfg_skel'), 's3rfritz'),
]


def analysis(script):
    return Analysis([os.path.join(ROOT, script)], pathex=[ROOT], datas=DATAS)


cli = analysis('backup.py')
gui = analysis('backup_gui.py')

cli_exe = EXE(PYZ(cli.pure), cli.scripts, exclude_binaries=True,
              name='backup-s3', icon=ICON, console=True)
gui_exe = EXE(PYZ(gui.pure), gui.scripts, exclude_binaries=True,
              name='backup-s3-gui', icon=ICON, console=False)

COLLECT(cli_exe, cli.binaries, cli.datas,
        gui_exe, gui.binaries, gui.datas,
        name='backup-s3')
