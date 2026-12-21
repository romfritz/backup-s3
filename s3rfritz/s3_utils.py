# Copyright (C) 2025-2026 Romain FRITZ
# SPDX-License-Identifier: GPL-3.0-or-later
#
# Created by Romain FRITZ. This file is part of backup-s3, free software
# distributed under the GNU General Public License, version 3 or later,
# without any warranty. See the LICENSE file for details.

from pathlib import Path
from importlib import resources
import boto3
from boto3.s3.transfer import TransferConfig

from utilsrfritz.platform_utils import restrict_permissions

# 500 MB multipart chunks: allows files up to ~4.8 TB (limit of 10,000 parts)
TRANSFER_CONFIG = TransferConfig(multipart_chunksize=500 * 1024 * 1024)


def create_s3_conf_file(access_key, bucket_location, host_base, host_bucket, secret_key):
    """Generate ~/.s3cfg (s3cmd format) from the s3cfg_skel template."""
    with resources.open_text("s3rfritz", "s3cfg_skel") as skel_file:
        conf = skel_file.read()
    conf = conf.replace("ACCESS_KEY", access_key)
    conf = conf.replace("BUCKET_LOCATION", bucket_location)
    conf = conf.replace("HOST_BASE", host_base)
    conf = conf.replace("HOST_BUCKET", host_bucket)
    conf = conf.replace("SECRET_KEY", secret_key)
    s3cfg = Path.home() / ".s3cfg"
    with open(s3cfg, "w", encoding="utf-8") as s3cfg_file:
        s3cfg_file.write(conf)
    restrict_permissions(s3cfg)


def send2s3(storage_s3, bucket_location, storage_type, storage_folder, pfilename, filename, host_base, access_key, secret_key, callback=None):
    """Upload pfilename to the storage_s3 bucket. Raise a boto3 exception on failure.

    callback(bytes_sent) is called by boto3 as the upload progresses (from several threads).
    """
    session = boto3.Session(
        aws_access_key_id=access_key,
        aws_secret_access_key=secret_key,
        region_name=bucket_location  # e.g. 'fr-par' for Paris
    )
    s3_client = session.client(
        service_name='s3',
        endpoint_url='https://' + host_base  # Scaleway S3 endpoint URL
    )
    key = (storage_folder.strip("/") + "/" if storage_folder else "") + filename
    extra_args = {'StorageClass': 'GLACIER'} if storage_type == "cold" else None
    s3_client.upload_file(pfilename, storage_s3, key, ExtraArgs=extra_args, Config=TRANSFER_CONFIG,
                         Callback=callback)
