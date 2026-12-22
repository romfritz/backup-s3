<?php
// Language selection and interface strings.
// Order: ?lang= (user choice, remembered in a cookie) > cookie > browser (Accept-Language) > default.

require_once __DIR__ . '/../config.php';

const LANGS        = ['en' => 'English', 'fr' => 'Français', 'it' => 'Italiano', 'es' => 'Español'];
const DEFAULT_LANG = 'en';
const LANG_COOKIE  = 'bs3_lang';

function detect_lang()
{
    if (isset($_GET['lang']) && isset(LANGS[$_GET['lang']])) {
        $lang = $_GET['lang'];
        setcookie(LANG_COOKIE, $lang, [
            'expires'  => time() + 365 * 24 * 3600,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
        return $lang;
    }
    if (isset($_COOKIE[LANG_COOKIE]) && isset(LANGS[$_COOKIE[LANG_COOKIE]])) {
        return $_COOKIE[LANG_COOKIE];
    }
    return browser_lang($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
}

// Picks the supported language with the highest q-value, e.g. "fr-FR,fr;q=0.9,en;q=0.8" -> fr
function browser_lang($header)
{
    $best = DEFAULT_LANG;
    $best_q = -1.0;
    foreach (explode(',', $header) as $order => $part) {
        $fields = explode(';', trim($part));
        $code = strtolower(substr(trim($fields[0]), 0, 2));
        $q = 1.0;
        foreach (array_slice($fields, 1) as $param) {
            if (preg_match('/^\s*q=([0-9.]+)\s*$/', $param, $m)) {
                $q = (float) $m[1];
            }
        }
        // Strictly greater: on a tie, the first one listed wins
        if (isset(LANGS[$code]) && $q > 0 && $q > $best_q) {
            $best = $code;
            $best_q = $q;
        }
    }
    return $best;
}

$lang = detect_lang();
// The same URL serves both languages: tell caches the answer depends on these headers
header('Vary: Accept-Language, Cookie');

$strings = [
    'en' => [
        'nav.index'           => 'Home',
        'nav.fonctionnalites' => 'Features',
        'nav.installation'    => 'Installation',
        'nav.utilisation'     => 'Usage',
        'nav.telechargement'  => 'Download',
        'nav.label'           => 'Main navigation',
        'title.index'         => 'Encrypted backups to S3',
        'title.fonctionnalites' => 'Features',
        'title.installation'  => 'Installation',
        'title.utilisation'   => 'Usage',
        'title.telechargement' => 'Download',
        'meta.description'    => 'Backup S3: compressed and encrypted backup of files and folders to S3 object storage (Scaleway), from the command line or a graphical interface.',
        'lang.label'          => 'Language',
        'footer.license'      => 'Free software under the',
        'footer.license_end'  => 'license',
        'footer.source'       => 'Source code',
        'size.units'          => ['B', 'KB', 'MB', 'GB'],
        'size.dec'            => '.',
        'size.thousands'      => ',',
        'date.format'         => 'Y-m-d',
    ],
    'fr' => [
        'nav.index'           => 'Accueil',
        'nav.fonctionnalites' => 'Fonctionnalités',
        'nav.installation'    => 'Installation',
        'nav.utilisation'     => 'Utilisation',
        'nav.telechargement'  => 'Téléchargement',
        'nav.label'           => 'Navigation principale',
        'title.index'         => 'Sauvegardes chiffrées vers S3',
        'title.fonctionnalites' => 'Fonctionnalités',
        'title.installation'  => 'Installation',
        'title.utilisation'   => 'Utilisation',
        'title.telechargement' => 'Téléchargement',
        'meta.description'    => 'Backup S3 : sauvegarde compressée et chiffrée de fichiers et dossiers vers un stockage objet S3 (Scaleway), en ligne de commande ou avec une interface graphique.',
        'lang.label'          => 'Langue',
        'footer.license'      => 'Logiciel libre sous licence',
        'footer.license_end'  => '',
        'footer.source'       => 'Code source',
        'size.units'          => ['o', 'Ko', 'Mo', 'Go'],
        'size.dec'            => ',',
        'size.thousands'      => ' ',
        'date.format'         => 'd/m/Y',
    ],
    'it' => [
        'nav.index'           => 'Home',
        'nav.fonctionnalites' => 'Funzionalità',
        'nav.installation'    => 'Installazione',
        'nav.utilisation'     => 'Utilizzo',
        'nav.telechargement'  => 'Download',
        'nav.label'           => 'Navigazione principale',
        'title.index'         => 'Backup cifrati su S3',
        'title.fonctionnalites' => 'Funzionalità',
        'title.installation'  => 'Installazione',
        'title.utilisation'   => 'Utilizzo',
        'title.telechargement' => 'Download',
        'meta.description'    => 'Backup S3: backup compresso e cifrato di file e cartelle su uno storage a oggetti S3 (Scaleway), da riga di comando o con un\'interfaccia grafica.',
        'lang.label'          => 'Lingua',
        'footer.license'      => 'Software libero con licenza',
        'footer.license_end'  => '',
        'footer.source'       => 'Codice sorgente',
        'size.units'          => ['B', 'KB', 'MB', 'GB'],
        'size.dec'            => ',',
        'size.thousands'      => '.',
        'date.format'         => 'd/m/Y',
    ],
    'es' => [
        'nav.index'           => 'Inicio',
        'nav.fonctionnalites' => 'Funcionalidades',
        'nav.installation'    => 'Instalación',
        'nav.utilisation'     => 'Uso',
        'nav.telechargement'  => 'Descarga',
        'nav.label'           => 'Navegación principal',
        'title.index'         => 'Copias de seguridad cifradas en S3',
        'title.fonctionnalites' => 'Funcionalidades',
        'title.installation'  => 'Instalación',
        'title.utilisation'   => 'Uso',
        'title.telechargement' => 'Descarga',
        'meta.description'    => 'Backup S3: copia de seguridad comprimida y cifrada de archivos y carpetas en un almacenamiento de objetos S3 (Scaleway), desde la línea de comandos o con una interfaz gráfica.',
        'lang.label'          => 'Idioma',
        'footer.license'      => 'Software libre bajo licencia',
        'footer.license_end'  => '',
        'footer.source'       => 'Código fuente',
        'size.units'          => ['B', 'KB', 'MB', 'GB'],
        'size.dec'            => ',',
        'size.thousands'      => '.',
        'date.format'         => 'd/m/Y',
    ],
];

// Interface string in the current language
function t($key)
{
    global $strings, $lang;
    return $strings[$lang][$key] ?? $strings[DEFAULT_LANG][$key] ?? $key;
}
