@echo off
rem Copyright (C) 2025-2026 Romain FRITZ
rem SPDX-License-Identifier: GPL-3.0-or-later
rem
rem Created by Romain FRITZ. This file is part of backup-s3, free software
rem distributed under the GNU General Public License, version 3 or later,
rem without any warranty. See the LICENSE file for details.

rem Windows launcher for the command line, same options as backup.py
where py >nul 2>nul
if %errorlevel%==0 (
    py -3 "%~dp0backup.py" %*
) else (
    python "%~dp0backup.py" %*
)
exit /b %errorlevel%
