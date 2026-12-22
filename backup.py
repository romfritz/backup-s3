# Copyright (C) 2025-2026 Romain FRITZ
# SPDX-License-Identifier: GPL-3.0-or-later
#
# Created by Romain FRITZ. This file is part of backup-s3, free software
# distributed under the GNU General Public License, version 3 or later,
# without any warranty. See the LICENSE file for details.

import os
import sys
import getpass
import argparse
import shutil
import threading

from datetime import datetime
from pathlib import Path

import yaml

from utilsrfritz.compression_utils import tar_gz_file
from s3rfritz.s3_utils import create_s3_conf_file, send2s3
from confparserrfritz.parser_conf import parse_conf_file
from cryptutilrfritz.gpg_utils import encrypt_gpg_symetric, find_gpg
from utilsrfritz.platform_utils import restrict_permissions, source_name

SCRIPT_DIR = Path(__file__).resolve().parent
CONF_TEMPLATE = SCRIPT_DIR / "config.yaml"
CONF_FILE = Path.home() / ".config_s3.yaml"
REQUIRED_KEYS = {
    "local": ["backup_folder"],
    "s3": ["access_key", "bucket_location", "host_base", "host_bucket", "secret_key"],
}


# --------------------------------------------------------------------------- configuration

def read_config(path=CONF_FILE):
    """Read the configuration file; return the empty template if it does not exist."""
    path = Path(path)
    conf = parse_conf_file(path if path.is_file() else CONF_TEMPLATE) or {}
    for section in REQUIRED_KEYS:
        conf.setdefault(section, {})
        if conf[section] is None:
            conf[section] = {}
    return conf


def missing_keys(conf):
    """List the required keys that are missing or empty, as 'section.key'."""
    return [f"{section}.{key}"
            for section, keys in REQUIRED_KEYS.items()
            for key in keys
            if not (conf.get(section) or {}).get(key)]


def save_config(conf, path=CONF_FILE):
    """Write the configuration (readable by the current user only)."""
    fd = os.open(path, os.O_WRONLY | os.O_CREAT | os.O_TRUNC, 0o600)
    with os.fdopen(fd, "w", encoding="utf-8") as f:
        yaml.safe_dump(conf, f, sort_keys=False, allow_unicode=True, default_flow_style=False)
    restrict_permissions(path)


def load_config():
    """Command-line version: create the file if missing and exit if the config is incomplete."""
    if not CONF_FILE.is_file():
        shutil.copyfile(CONF_TEMPLATE, CONF_FILE)
        restrict_permissions(CONF_FILE)
        sys.exit(f"Configuration file created: {CONF_FILE}\n"
                 "Fill it in, then run the script again.")
    conf = read_config()
    missing = missing_keys(conf)
    if missing:
        sys.exit(f"Incomplete configuration in {CONF_FILE}: {', '.join(missing)}")
    return conf


def prepare_environment(conf):
    """Check that gpg is installed, create the working folder and ~/.s3cfg;
    return the working folder path."""
    find_gpg()
    backup_folder = os.path.expanduser(conf["local"]["backup_folder"])
    os.makedirs(backup_folder, exist_ok=True)
    s3 = conf["s3"]
    create_s3_conf_file(s3["access_key"], s3["bucket_location"], s3["host_base"],
                        s3["host_bucket"], s3["secret_key"])
    return backup_folder


# --------------------------------------------------------------------------- backup

def remove_quietly(path):
    try:
        os.remove(path)
    except FileNotFoundError:
        pass


def backup_one(source, backup_folder, password, conf_s3, bucket, storage_type,
               storage_folder=None, keep_local=False, log=print, progress=None):
    """Compress, encrypt and upload one source. Raise an exception on failure.

    log(message) receives progress messages.
    progress(step, done, total) is called during the "tar" and "upload" steps (in bytes),
    and once at the start of the "gpg" step with done=total=None (unknown duration).
    """
    if progress is None:
        def progress(step, done, total):
            pass

    if not os.path.exists(source):
        raise FileNotFoundError(f"source not found: {source}")

    date_str = datetime.now().strftime("%Y%m%d")
    base_name = date_str + "_" + source_name(source)
    tar_path = os.path.join(backup_folder, base_name + ".tar.gz")
    gpg_path = tar_path + ".gpg"

    try:
        log("tar gz file: " + tar_path)
        tar_gz_file(source, tar_path, progress=lambda d, t: progress("tar", d, t))
        log("encrypt: " + tar_path + " into: " + gpg_path)
        progress("gpg", None, None)
        encrypt_gpg_symetric(tar_path, password, gpg_path)
    finally:
        # the unencrypted archive is never kept
        remove_quietly(tar_path)

    log("sending: " + gpg_path + " to: " + bucket + " with strategy: " + storage_type)
    total = os.path.getsize(gpg_path)
    sent = 0
    lock = threading.Lock()

    def on_bytes(amount):
        nonlocal sent
        with lock:
            sent += amount
            progress("upload", sent, total)

    progress("upload", 0, total)
    send2s3(bucket, conf_s3["bucket_location"], storage_type, storage_folder,
            gpg_path, os.path.basename(gpg_path), conf_s3["host_base"],
            conf_s3["access_key"], conf_s3["secret_key"], callback=on_bytes)

    if not keep_local:
        remove_quietly(gpg_path)


# --------------------------------------------------------------------------- command line

def parse_arguments():
    parser = argparse.ArgumentParser(description="Compress, encrypt and upload files or folders to S3")
    parser.add_argument('-s3', '--storage-s3', type=str, required=True, help="S3 bucket")
    parser.add_argument('-sf', '--storage-folder', type=str, help="storage folder")
    parser.add_argument('-st', '--storage-type', type=str, required=True, choices=["cold", "hot"],
                        help="cold or hot storage")
    parser.add_argument('-k', '--keep-local', action='store_true',
                        help="keep the local encrypted file after upload")
    parser.add_argument('remaining_args', nargs=argparse.REMAINDER, help="files or folders to back up")
    args = parser.parse_args()
    if not args.remaining_args:
        parser.error("no file or folder to back up")
    return args


def ask_for_password():
    while True:
        password1 = getpass.getpass("Password: ")
        password2 = getpass.getpass("Confirm: ")
        if password1 != password2:
            print("passwords don't match")
        elif password1 == "":
            print("password can't be empty")
        else:
            return password1


def main():
    args = parse_arguments()
    conf = load_config()

    password = conf["local"].get("password") or ask_for_password()
    try:
        backup_folder = prepare_environment(conf)
    except (RuntimeError, OSError) as e:
        # gpg missing, working folder or ~/.s3cfg not writable: a message, not a traceback
        sys.exit(f"ERROR: {e}")

    failures = []
    for source in args.remaining_args:
        try:
            backup_one(source, backup_folder, password, conf["s3"], args.storage_s3, args.storage_type,
                       args.storage_folder, args.keep_local)
            print("OK: " + source)
        except Exception as e:
            print(f"ERROR: {source}: {e}", file=sys.stderr)
            failures.append(source)

    if failures:
        print(f"{len(failures)} backup(s) failed: {', '.join(failures)}", file=sys.stderr)
        sys.exit(1)


if __name__ == "__main__":
    main()
