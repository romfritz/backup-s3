# Builds the Windows executables with PyInstaller, in the Windows Python of a
# Wine container (e.g. tobix/pywine), and packs them into a zip.

#VARIABLES
NAME     := backup-s3
SPECFILE := ../rpmbuild/SPECS/$(NAME).spec
VERSION  := $(shell grep "^Version:" $(SPECFILE) | tr -s '\t' ' ' | cut -d' ' -f2)
RELEASE  := $(shell grep "^Release:" $(SPECFILE) | tr -s '\t' ' ' | cut -d' ' -f2)
ZIP      := $(NAME)-$(VERSION)-$(RELEASE)-windows.zip
PYTHON   := wine python

.PHONY: all deps exe zip clean

all: zip

deps:
	@$(PYTHON) -m pip install --disable-pip-version-check --no-warn-script-location -q -r requirements.txt

exe: deps
	@$(PYTHON) -m PyInstaller --noconfirm --clean --log-level WARN \
		--distpath dist --workpath build $(NAME).spec

zip: exe
	@cp ../LICENSE dist/$(NAME)/LICENSE.txt
	@sed 's/$$/\r/' README-windows.txt > dist/$(NAME)/README.txt
	@rm -f $(ZIP)
	@cd dist && $(PYTHON) -m zipfile -c ../$(ZIP) $(NAME)
	@ls -l $(ZIP)

clean:
	@rm -rf build dist *.zip
