#VARIABLES
NAME	:= backup-s3
ARCH	:= noarch

# CONSTANT
SPECFILE	:= "SPECS/$(NAME).spec"
VERSION         := `grep "Version:" $(SPECFILE) | tr -s '\t' ' ' | cut -d' ' -f2`
RELEASE         := `grep "Release:" $(SPECFILE) | tr -s '\t' ' ' | cut -d' ' -f2`
SRC_PATH        := SOURCES/$(NAME)
TARBALL         := SOURCES/$(NAME)-$(VERSION).tar.gz
TAR_FILES	:= usr

.PHONY: all prepare_env tarball rpm sign clean

all: rpm

prepare_env:
	@mkdir -p SOURCES/$(NAME)/usr/lib/$(NAME) SOURCES/$(NAME)/usr/bin SOURCES/$(NAME)/usr/share/applications
	@cp -rv ../confparserrfritz ../cryptutilrfritz ../s3rfritz ../utilsrfritz SOURCES/$(NAME)/usr/lib/$(NAME)
	@cp -v ../backup.py ../backup_gui.py ../config.yaml SOURCES/$(NAME)/usr/lib/$(NAME)
	@find SOURCES/$(NAME) -name __pycache__ -prune -exec rm -rf {} +
	@install -m 755 ../backup-s3 SOURCES/$(NAME)/usr/bin/$(NAME)
	@install -m 755 ../backup-s3-gui SOURCES/$(NAME)/usr/bin/$(NAME)-gui
	@install -m 644 ../backup-s3.desktop SOURCES/$(NAME)/usr/share/applications/$(NAME).desktop
	@install -D -m 644 ../LICENSE SOURCES/$(NAME)/usr/share/licenses/$(NAME)/LICENSE
	@mkdir -p SOURCES/$(NAME)/usr/lib/$(NAME)/icons
	@install -m 644 ../icons/*.png SOURCES/$(NAME)/usr/lib/$(NAME)/icons/
	@install -D -m 644 ../icons/backup-s3.svg SOURCES/$(NAME)/usr/share/icons/hicolor/scalable/apps/$(NAME).svg
	@for s in 32 64 128 256; do install -D -m 644 ../icons/backup-s3-$$s.png SOURCES/$(NAME)/usr/share/icons/hicolor/$${s}x$${s}/apps/$(NAME).png; done


tarball:
	@echo ""
	@echo "create tarball from sources files"
	@echo "---------------------------------"
	@echo "    $(TAR_FILES)"
	@tar -C $(SRC_PATH) -cvzf $(TARBALL) $(TAR_FILES) >> $(NAME).log

rpm: prepare_env tarball
	@echo ""
	@echo "build RPM from spec file"
	@echo "------------------------"
	@echo "    $(SPECFILE)"
	#@rpmbuild --quiet --define "_topdir ${PWD}" --clean -bb $(SPECFILE) >> $(NAME).log
	rpmbuild --define "_topdir ${PWD}" --define "rpmlib > 4.6.0-1"  --clean -bb $(SPECFILE) >> $(NAME).log
	@ls -l RPMS/*/*

# Sign the built RPMs. Key: RPM_SIGNING_ID (fingerprint), else the one in ~/.rpmmacros.
# RPM_SIGNING_PASS: optional passphrase file, for unattended signing (CI).
# _openpgp_sign_id is read by RPM 6, _gpg_name by RPM 4.x.
sign:
	@ls RPMS/*/*.rpm >/dev/null 2>&1 || { echo "no RPM to sign: run make first" >&2; exit 1; }
	@rpmsign \
		$(if $(RPM_SIGNING_ID),--define "_openpgp_sign_id $(RPM_SIGNING_ID)" --define "_gpg_name $(RPM_SIGNING_ID)") \
		$(if $(RPM_SIGNING_PASS),--define "_gpg_sign_cmd_extra_args --batch --pinentry-mode loopback --passphrase-file $(RPM_SIGNING_PASS)") \
		--addsign RPMS/*/*.rpm

clean:
	@rm -rf BUILD* RPMS SRPMS SOURCES *.log

