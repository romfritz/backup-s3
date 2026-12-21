#VARIABLES
NAME     := backup-s3
CONTROLE := $(NAME)/DEBIAN/control
VERSION  := $(shell grep "^Version:" $(CONTROLE) | cut -d" " -f2)

all: deb

prepare_env:
	@mkdir -p $(NAME)/usr/lib/$(NAME) $(NAME)/usr/bin $(NAME)/usr/share/applications
	@cp -rv ../confparserrfritz ../cryptutilrfritz ../s3rfritz ../utilsrfritz $(NAME)/usr/lib/$(NAME)
	@cp -v ../backup.py ../backup_gui.py ../config.yaml $(NAME)/usr/lib/$(NAME)
	@find $(NAME)/usr -name __pycache__ -prune -exec rm -rf {} +
	@install -m 755 ../backup-s3 $(NAME)/usr/bin/$(NAME)
	@install -m 755 ../backup-s3-gui $(NAME)/usr/bin/$(NAME)-gui
	@install -m 644 ../backup-s3.desktop $(NAME)/usr/share/applications/$(NAME).desktop
	@install -D -m 644 ../LICENSE $(NAME)/usr/share/doc/$(NAME)/copyright
	@mkdir -p $(NAME)/usr/lib/$(NAME)/icons
	@install -m 644 ../icons/*.png $(NAME)/usr/lib/$(NAME)/icons/
	@install -D -m 644 ../icons/backup-s3.svg $(NAME)/usr/share/icons/hicolor/scalable/apps/$(NAME).svg
	@for s in 32 64 128 256; do install -D -m 644 ../icons/backup-s3-$$s.png $(NAME)/usr/share/icons/hicolor/$${s}x$${s}/apps/$(NAME).png; done

deb: prepare_env
	@dpkg-deb -b --root-owner-group $(NAME) $(NAME)_$(VERSION)_all.deb

clean:
	@rm -rf $(NAME)/usr *.deb
