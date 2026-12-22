%global debug_package %{nil}

Name: backup-s3
Version: 1.6
Release: 5
Summary: backup to scaleway s3
Vendor: Romain FRITZ
Packager: Romain FRITZ <pro@romainfritz.fr>
License: GPL-3.0-or-later
Group: Application/Base
URL: https://www.romainfritz.fr
ExclusiveOS: Linux
BuildArch: x86_64
BuildRoot: %{_topdir}/%{name}-%{version}-root
Source0: %{name}-%{version}.tar.gz
# Outils de construction (rpmbuild + Makefile)
BuildRequires: make
BuildRequires: tar
BuildRequires: gzip
# Execution : les lanceurs appellent /usr/bin/python3
Requires: /usr/bin/python3
Requires: python3-boto3
Requires: python3-botocore
Requires: python3-gnupg
Requires: python3-pyyaml
Requires: python3-tkinter
# Chiffrement : python-gnupg appelle le binaire gpg
Requires: gnupg2
# Icones dans /usr/share/icons/hicolor
Requires: hicolor-icon-theme
# Selecteur natif de fichiers/dossiers dans l'interface graphique
Recommends: zenity
Suggests: kdialog

%description
This package contains configuration files and script to update on s3 scaleway

%prep
%setup -c install

%install
%__cp -a . "${RPM_BUILD_ROOT-/}"

%clean
[ "$RPM_BUILD_ROOT" != "/" ] && rm -rf "$RPM_BUILD_ROOT"


%files
%defattr(-,root,root,-)
%license /usr/share/licenses/backup-s3
%attr(755,root,root) /usr/bin/backup-s3
%attr(755,root,root) /usr/bin/backup-s3-gui
/usr/share/applications/backup-s3.desktop
/usr/share/icons/hicolor/*/apps/backup-s3.*
/usr/lib/backup-s3

%changelog
* Tue Dec 22 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.6-5
 - executables Windows (PyInstaller sous Wine) generes par la CI
 - ligne de commande : message clair au lieu d une trace si gpg est absent

* Tue Dec 22 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.6-4
 - paquet .deb : droits des fichiers normalises (build CI avec umask 000)

* Tue Dec 22 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.6-3
 - interface graphique : bouton Quit (et raccourci Ctrl+Q)
 - CI : generation du paquet .deb

* Mon Dec 21 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.6-1
 - paquet RPM signe (GPG)

* Sat Dec 19 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.6
 - compatibilite Windows : lanceurs .bat, recherche de gpg (Gpg4win),
   droits des fichiers de secrets via icacls, config en UTF-8
 - nom d'archive correct pour la racine d'un disque (C:\, /)

* Sat Dec 19 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.5
 - selection de fichiers via le selecteur natif (zenity/kdialog),
   comme pour les dossiers
 - dependances completees (botocore, hicolor-icon-theme, outils de build,
   kdialog en suggestion)
 - interface graphique, ligne de commande, commentaires et README en anglais

* Sat Dec 19 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.4
 - logo de l'application (icones hicolor + icone de fenetre)
 - classe de fenetre backup-s3 : nom correct dans le dock au lieu de Tk

* Sat Dec 19 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.3
 - selection de dossiers via le selecteur natif (zenity/kdialog) :
   plus besoin d'entrer dans le dossier, selection multiple

* Fri Dec 18 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.2
 - interface graphique (backup-s3-gui)
 - chiffrement GPG binaire au lieu d'ASCII armure

* Fri Dec 18 2026 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.1
 - code installe dans /usr/lib/backup-s3, lanceur /usr/bin/backup-s3
 - dependances declarees
 - suppression des fichiers locaux apres envoi, gestion des erreurs

* Fri May 23 2025 Romain FRITZ <pro@romainfritz.fr>
 - RELEASE 1.0
 - [init] packaging
