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

clean:
	@rm -rf BUILD* RPMS SRPMS SOURCES *.log

