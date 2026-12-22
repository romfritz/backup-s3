<?php
// Paramètres du site : à adapter avant la mise en ligne.

$site = [
    'name'        => 'Backup S3',
    'version'     => '1.6',
    'release'     => '4',
    'author'      => 'Romain FRITZ',
    'author_url'  => 'https://www.romainfritz.fr',
    // Lien vers le dépôt du code source (laisser vide pour masquer le lien)
    'source_url'  => 'https://github.com/romfritz/backup-s3',
    // Dossier (relatif à web/) où déposer les paquets .rpm / .deb / .zip
    'downloads'   => 'downloads',
    // Clé publique GPG servant à signer les paquets RPM
    'gpg_key_url' => 'https://nexus.romainfritz.fr/repository/perso/rpm/RPM-GPG-KEY-rfritz',
];

// Pages affichées dans le menu : fichier => libellé
$pages = [
    'index.php'          => 'Accueil',
    'fonctionnalites.php' => 'Fonctionnalités',
    'installation.php'   => 'Installation',
    'utilisation.php'    => 'Utilisation',
    'telechargement.php' => 'Téléchargement',
];

// Échappe une valeur pour l'affichage HTML
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
