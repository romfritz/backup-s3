<?php
require_once __DIR__ . '/inc/i18n.php';

// Lists the packages dropped in the download folder, newest first
$dir   = __DIR__ . '/' . $site['downloads'];
$types = ['rpm' => 'Fedora / RHEL (RPM)', 'deb' => 'Debian / Ubuntu (DEB)', 'zip' => 'Windows / sources (ZIP)', 'gz' => 'Sources (tar.gz)'];
$files = [];

if (is_dir($dir)) {
    foreach (scandir($dir) as $name) {
        $path = $dir . '/' . $name;
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($name[0] === '.' || !is_file($path) || !isset($types[$ext])) {
            continue;
        }
        $files[] = [
            'name'  => $name,
            'type'  => $types[$ext],
            'size'  => filesize($path),
            'mtime' => filemtime($path),
            'sha'   => hash_file('sha256', $path),
        ];
    }
    usort($files, function ($a, $b) {
        return $b['mtime'] - $a['mtime'];
    });
}

function human_size($bytes)
{
    $units = t('size.units');
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return number_format($bytes, $i ? 1 : 0, t('size.dec'), t('size.thousands')) . ' ' . $units[$i];
}

$page = 'telechargement';
require __DIR__ . '/inc/page.php';
