<?php
// Paramètres du site : à adapter avant la mise en ligne.

$site = [
    'name'        => 'Backup S3',
    'version'     => '1.6',
    'release'     => '5',
    'author'      => 'Romain FRITZ',
    'author_url'  => 'https://www.romainfritz.fr',
    // Lien vers le dépôt du code source (laisser vide pour masquer le lien)
    'source_url'  => 'https://github.com/romfritz/backup-s3',
    // Dossier (relatif à web/) où déposer les paquets .rpm / .deb / .zip
    'downloads'   => 'downloads',
    // Clé publique GPG servant à signer les paquets RPM
    'gpg_key_url' => 'https://nexus.romainfritz.fr/repository/perso/rpm/RPM-GPG-KEY-rfritz',
];

// Pages affichées dans le menu, dans l'ordre (libellés : nav.<page> dans inc/i18n.php,
// contenu : content/<langue>/<page>.php)
$pages = ['index.php', 'fonctionnalites.php', 'installation.php', 'utilisation.php', 'telechargement.php'];

// Échappe une valeur pour l'affichage HTML
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
