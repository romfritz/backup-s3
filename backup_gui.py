# Copyright (C) 2025-2026 Romain FRITZ
# SPDX-License-Identifier: GPL-3.0-or-later
#
# Created by Romain FRITZ. This file is part of backup-s3, free software
# distributed under the GNU General Public License, version 3 or later,
# without any warranty. See the LICENSE file for details.

"""backup-s3 graphical interface (Tkinter).

"Backup" tab: choice of files, destination, start and progress tracking.
"Configuration" tab: editing of ~/.config_s3.yaml.
"""
import os
import queue
import shutil
import subprocess
import threading
import tkinter as tk
from datetime import datetime
from tkinter import ttk, filedialog, messagebox

import backup
from utilsrfritz.platform_utils import IS_WINDOWS, source_name

POLL_MS = 100
# Window class (WM_CLASS): this is what the dock displays and matches against
# backup-s3.desktop (StartupWMClass). Without it, the window is called "Tk".
WM_CLASS = "backup-s3"
ICON_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), "icons")
CONFIG_FIELDS = [
    # (section, key, label, secret)
    ("local", "backup_folder", "Local working folder", False),
    ("local", "password", "GPG password (empty = ask)", True),
    ("s3", "access_key", "Access key", False),
    ("s3", "secret_key", "Secret key", True),
    ("s3", "bucket_location", "Region (bucket_location)", False),
    ("s3", "host_base", "Endpoint (host_base)", False),
    ("s3", "host_bucket", "host_bucket (s3cmd)", False),
]
STEP_LABELS = {"tar": "Compressing", "gpg": "Encrypting", "upload": "Uploading to S3"}


def human_size(n):
    for unit in ("B", "KB", "MB", "GB", "TB"):
        if n < 1024 or unit == "TB":
            return f"{n:.0f} {unit}" if unit == "B" else f"{n:.1f} {unit}"
        n /= 1024


class BackupGUI(tk.Tk):
    def __init__(self):
        super().__init__(className=WM_CLASS)
        self.title("backup-s3")
        self._set_icon()
        self.geometry("880x760")
        self.minsize(760, 680)

        self.events = queue.Queue()
        self.worker = None
        self.stop_requested = threading.Event()

        # Packed before the notebook so it stays visible when the window shrinks
        bottom = ttk.Frame(self)
        bottom.pack(side="bottom", fill="x", padx=8, pady=(0, 8))
        ttk.Button(bottom, text="Quit", command=self.on_close).pack(side="right")
        self.bind_all("<Control-q>", lambda e: self.on_close())

        notebook = ttk.Notebook(self)
        notebook.pack(fill="both", expand=True, padx=8, pady=(8, 4))
        self.backup_tab = ttk.Frame(notebook, padding=8)
        self.config_tab = ttk.Frame(notebook, padding=8)
        notebook.add(self.backup_tab, text="Backup")
        notebook.add(self.config_tab, text="Configuration")

        self._build_config_tab()
        self._build_backup_tab()
        self.load_config_form()

        self.protocol("WM_DELETE_WINDOW", self.on_close)
        self.after(POLL_MS, self.poll_events)

    # ------------------------------------------------------------------ Backup tab

    def _build_backup_tab(self):
        tab = self.backup_tab
        tab.columnconfigure(0, weight=1)
        tab.rowconfigure(0, weight=1, minsize=170)
        tab.rowconfigure(4, weight=1, minsize=120)

        # Files
        files = ttk.LabelFrame(tab, text="Files and folders to back up", padding=6)
        files.grid(row=0, column=0, sticky="nsew")
        files.columnconfigure(0, weight=1)
        files.rowconfigure(0, weight=1)
        self.sources = tk.Listbox(files, selectmode="extended", height=8)
        self.sources.grid(row=0, column=0, sticky="nsew")
        sb = ttk.Scrollbar(files, orient="vertical", command=self.sources.yview)
        sb.grid(row=0, column=1, sticky="ns")
        self.sources.configure(yscrollcommand=sb.set)
        btns = ttk.Frame(files)
        btns.grid(row=0, column=2, sticky="n", padx=(6, 0))
        self.file_buttons = [
            ttk.Button(btns, text="Add files…", command=self.add_files),
            ttk.Button(btns, text="Add folders…", command=self.add_folder),
            ttk.Button(btns, text="Remove selected", command=self.remove_selected),
            ttk.Button(btns, text="Remove all", command=lambda: self.sources.delete(0, "end")),
        ]
        for b in self.file_buttons:
            b.pack(fill="x", pady=2)

        # Destination
        dest = ttk.LabelFrame(tab, text="Destination", padding=6)
        dest.grid(row=1, column=0, sticky="ew", pady=(8, 0))
        dest.columnconfigure(1, weight=1)
        dest.columnconfigure(3, weight=1)
        self.bucket_var = tk.StringVar()
        self.folder_var = tk.StringVar()
        self.type_var = tk.StringVar(value="cold")
        self.keep_var = tk.BooleanVar(value=False)
        ttk.Label(dest, text="Bucket").grid(row=0, column=0, sticky="w")
        self.bucket_entry = ttk.Entry(dest, textvariable=self.bucket_var)
        self.bucket_entry.grid(row=0, column=1, sticky="ew", padx=(4, 12))
        ttk.Label(dest, text="S3 folder (optional)").grid(row=0, column=2, sticky="w")
        self.folder_entry = ttk.Entry(dest, textvariable=self.folder_var)
        self.folder_entry.grid(row=0, column=3, sticky="ew", padx=(4, 0))
        opts = ttk.Frame(dest)
        opts.grid(row=1, column=0, columnspan=4, sticky="w", pady=(6, 0))
        ttk.Label(opts, text="Storage:").pack(side="left")
        self.type_buttons = [
            ttk.Radiobutton(opts, text="Cold (GLACIER)", value="cold", variable=self.type_var),
            ttk.Radiobutton(opts, text="Hot (Standard)", value="hot", variable=self.type_var),
        ]
        for b in self.type_buttons:
            b.pack(side="left", padx=4)
        self.keep_check = ttk.Checkbutton(opts, text="Keep a local encrypted copy", variable=self.keep_var)
        self.keep_check.pack(side="left", padx=(16, 0))

        # Password
        pw = ttk.LabelFrame(tab, text="Encryption password", padding=6)
        pw.grid(row=2, column=0, sticky="ew", pady=(8, 0))
        self.pw1_var = tk.StringVar()
        self.pw2_var = tk.StringVar()
        ttk.Label(pw, text="Password").pack(side="left")
        self.pw1_entry = ttk.Entry(pw, textvariable=self.pw1_var, show="•", width=22)
        self.pw1_entry.pack(side="left", padx=4)
        ttk.Label(pw, text="Confirm").pack(side="left", padx=(8, 0))
        self.pw2_entry = ttk.Entry(pw, textvariable=self.pw2_var, show="•", width=22)
        self.pw2_entry.pack(side="left", padx=4)
        self.pw_note = ttk.Label(pw, foreground="gray")
        self.pw_note.pack(side="left", padx=8)

        # Progress
        prog = ttk.LabelFrame(tab, text="Progress", padding=6)
        prog.grid(row=3, column=0, sticky="ew", pady=(8, 0))
        prog.columnconfigure(0, weight=1)
        self.step_label = ttk.Label(prog, text="Waiting")
        self.step_label.grid(row=0, column=0, sticky="w")
        self.file_bar = ttk.Progressbar(prog, mode="determinate", maximum=100)
        self.file_bar.grid(row=1, column=0, sticky="ew", pady=2)
        self.total_label = ttk.Label(prog, text="")
        self.total_label.grid(row=2, column=0, sticky="w", pady=(4, 0))
        self.total_bar = ttk.Progressbar(prog, mode="determinate", maximum=100)
        self.total_bar.grid(row=3, column=0, sticky="ew", pady=2)

        # Log
        logf = ttk.LabelFrame(tab, text="Log", padding=6)
        logf.grid(row=4, column=0, sticky="nsew", pady=(8, 0))
        logf.columnconfigure(0, weight=1)
        logf.rowconfigure(0, weight=1)
        self.log_text = tk.Text(logf, height=8, state="disabled", wrap="word")
        self.log_text.grid(row=0, column=0, sticky="nsew")
        self.log_text.tag_configure("error", foreground="#b00020")
        self.log_text.tag_configure("ok", foreground="#1b7f3b")
        lsb = ttk.Scrollbar(logf, orient="vertical", command=self.log_text.yview)
        lsb.grid(row=0, column=1, sticky="ns")
        self.log_text.configure(yscrollcommand=lsb.set)

        # Actions
        actions = ttk.Frame(tab)
        actions.grid(row=5, column=0, sticky="e", pady=(8, 0))
        self.stop_button = ttk.Button(actions, text="Stop after current file",
                                      command=self.request_stop, state="disabled")
        self.stop_button.pack(side="left", padx=4)
        self.start_button = ttk.Button(actions, text="Start backup", command=self.start_backup)
        self.start_button.pack(side="left")

    def _set_icon(self):
        """Window icon (title bar, dock, Alt+Tab)."""
        images = []
        for size in (256, 128, 64, 32):
            path = os.path.join(ICON_DIR, f"backup-s3-{size}.png")
            if os.path.exists(path):
                try:
                    images.append(tk.PhotoImage(file=path))
                except tk.TclError:
                    pass
        if images:
            self._icon_images = images  # keep a reference, otherwise Tk frees them
            self.iconphoto(True, *images)

    def add_files(self):
        for path in self._ask_paths("Files to back up", directory=False):
            self._add_source(path)

    def add_folder(self):
        for path in self._ask_paths("Folders to back up", directory=True):
            self._add_source(path)

    def _ask_paths(self, title, directory):
        """Pick file(s) or folder(s) with the desktop's native chooser
        (zenity/kdialog), multiple selection allowed.

        On Linux the Tk dialog forces you to enter a folder to choose it;
        native choosers let you simply select it.
        Falls back to Tk if neither is available.
        """
        start = os.path.expanduser("~") + os.sep
        commands = []
        if shutil.which("zenity"):
            cmd = ["zenity", "--file-selection", "--multiple", "--separator=\n",
                   f"--title={title}", f"--filename={start}"]
            if directory:
                cmd.insert(2, "--directory")
            commands.append(cmd)
        if shutil.which("kdialog"):
            if directory:
                commands.append(["kdialog", "--getexistingdirectory", start,
                                 "--title", title])
            else:
                commands.append(["kdialog", "--getopenfilename", start, "--multiple",
                                 "--separate-output", "--title", title])
        for cmd in commands:
            try:
                result = subprocess.run(cmd, capture_output=True, text=True)
            except OSError:
                continue
            if result.returncode == 0:
                return [p for p in result.stdout.splitlines() if p]
            if result.returncode == 1:  # cancelled by the user
                return []
            # any other code: chooser error (no display...), try the next one
        if directory:
            path = filedialog.askdirectory(title=title, mustexist=True)
            return [path] if path else []
        return list(filedialog.askopenfilenames(title=title))

    def _add_source(self, path):
        if path not in self.sources.get(0, "end"):
            self.sources.insert("end", path)

    def remove_selected(self):
        for index in reversed(self.sources.curselection()):
            self.sources.delete(index)

    def log(self, message, tag=None):
        self.log_text.configure(state="normal")
        self.log_text.insert("end", f"{datetime.now():%H:%M:%S}  {message}\n", tag)
        self.log_text.see("end")
        self.log_text.configure(state="disabled")

    def update_password_fields(self):
        """The password is only asked for here if it is not in the configuration."""
        in_conf = bool(self.config_vars[("local", "password")].get())
        state = "disabled" if in_conf else "normal"
        self.pw1_entry.configure(state=state)
        self.pw2_entry.configure(state=state)
        self.pw_note.configure(text="set in configuration" if in_conf else "")

    # ------------------------------------------------------------------ run and tracking

    def start_backup(self):
        sources = list(self.sources.get(0, "end"))
        bucket = self.bucket_var.get().strip()
        conf = self.config_from_form()
        missing = backup.missing_keys(conf)

        if not sources:
            return messagebox.showwarning("backup-s3", "Add at least one file or folder.")
        if not bucket:
            return messagebox.showwarning("backup-s3", "Enter the destination bucket.")
        if missing:
            return messagebox.showwarning(
                "backup-s3", "Incomplete configuration:\n" + "\n".join(missing)
                + "\n\nFill in the Configuration tab.")
        password = conf["local"].get("password")
        if not password:
            password = self.pw1_var.get()
            if not password:
                return messagebox.showwarning("backup-s3", "Enter the encryption password.")
            if password != self.pw2_var.get():
                return messagebox.showwarning("backup-s3", "The two passwords do not match.")

        params = dict(bucket=bucket, storage_type=self.type_var.get(),
                      storage_folder=self.folder_var.get().strip() or None,
                      keep_local=self.keep_var.get())
        self.remember_destination(params)

        self.stop_requested.clear()
        self.set_running(True)
        self.total_bar.configure(value=0, maximum=len(sources))
        self.total_label.configure(text=f"0 / {len(sources)} done")
        self.log(f"Starting backup of {len(sources)} item(s) to {bucket} ({params['storage_type']})")
        self.worker = threading.Thread(target=self.run_backup, args=(sources, conf, password, params),
                                       daemon=True)
        self.worker.start()

    def run_backup(self, sources, conf, password, params):
        """Worker thread: never touches widgets, communicates through self.events."""
        put = self.events.put
        ok = failed = 0
        try:
            backup_folder = backup.prepare_environment(conf)
        except Exception as e:
            put(("log", f"Setup failed: {e}", "error"))
            put(("done", 0, len(sources), False))
            return

        stopped = False
        for index, source in enumerate(sources):
            if self.stop_requested.is_set():
                stopped = True
                break
            put(("file_start", index, source))
            last = {}

            def progress(step, done, total):
                # limit the number of messages: one per percent and per step
                pct = None if total in (None, 0) else int(done * 100 / total)
                if last.get(step, -1) != pct:
                    last[step] = pct
                    put(("progress", step, done, total))

            try:
                backup.backup_one(source, backup_folder, password, conf["s3"], params["bucket"],
                                  params["storage_type"], params["storage_folder"], params["keep_local"],
                                  log=lambda m: put(("log", m, None)), progress=progress)
                ok += 1
                put(("file_end", index, source, None))
            except Exception as e:
                failed += 1
                put(("file_end", index, source, str(e)))
        put(("done", ok, failed, stopped))

    def poll_events(self):
        try:
            while True:
                self.handle_event(self.events.get_nowait())
        except queue.Empty:
            pass
        self.after(POLL_MS, self.poll_events)

    def handle_event(self, event):
        kind = event[0]
        if kind == "log":
            self.log(event[1], event[2])
        elif kind == "file_start":
            _, index, source = event
            self.step_label.configure(text=f"[{index + 1}] {source_name(source)}")
            self.set_file_bar(determinate=True, value=0)
        elif kind == "progress":
            _, step, done, total = event
            name = self.step_label.cget("text").split(" — ")[0]
            if total is None:
                self.step_label.configure(text=f"{name} — {STEP_LABELS[step]}…")
                self.set_file_bar(determinate=False)
            else:
                pct = done * 100 / total if total else 100
                self.step_label.configure(
                    text=f"{name} — {STEP_LABELS[step]}: {human_size(done)} / {human_size(total)} ({pct:.0f} %)")
                self.set_file_bar(determinate=True, value=pct)
        elif kind == "file_end":
            _, index, source, error = event
            if error:
                self.log(f"ERROR: {source}: {error}", "error")
            else:
                self.log(f"OK: {source}", "ok")
            self.total_bar.configure(value=index + 1)
            self.total_label.configure(text=f"{index + 1} / {int(self.total_bar['maximum'])} done")
        elif kind == "done":
            _, ok, failed, stopped = event
            self.set_running(False)
            self.set_file_bar(determinate=True, value=0)
            summary = f"Finished: {ok} succeeded, {failed} failed" + (" — stopped on request" if stopped else "")
            self.step_label.configure(text=summary)
            self.log(summary, "error" if failed else "ok")
            if failed:
                messagebox.showerror("backup-s3", summary + "\n\nSee the log for details.")

    def set_file_bar(self, determinate, value=0):
        if determinate:
            self.file_bar.stop()
            self.file_bar.configure(mode="determinate", value=value)
        elif str(self.file_bar.cget("mode")) != "indeterminate":
            self.file_bar.configure(mode="indeterminate")
            self.file_bar.start(15)

    def set_running(self, running):
        state = "disabled" if running else "normal"
        for w in self.file_buttons + self.type_buttons + [self.bucket_entry, self.folder_entry,
                                                          self.keep_check, self.save_button]:
            w.configure(state=state)
        self.start_button.configure(state=state)
        self.stop_button.configure(state="normal" if running else "disabled")
        if running:
            self.pw1_entry.configure(state="disabled")
            self.pw2_entry.configure(state="disabled")
        else:
            self.update_password_fields()

    def request_stop(self):
        self.stop_requested.set()
        self.stop_button.configure(state="disabled")
        self.log("Stop requested: the backup will stop after the current file.")

    def on_close(self):
        if self.worker and self.worker.is_alive():
            if not messagebox.askyesno("backup-s3", "A backup is running. Quit anyway?\n"
                                       "The current upload will be interrupted."):
                return
        self.destroy()

    # ------------------------------------------------------------------ Configuration tab

    def _build_config_tab(self):
        tab = self.config_tab
        tab.columnconfigure(1, weight=1)
        ttk.Label(tab, text=f"File: {backup.CONF_FILE}", foreground="gray").grid(
            row=0, column=0, columnspan=3, sticky="w", pady=(0, 8))

        self.config_vars = {}
        for row, (section, key, label, secret) in enumerate(CONFIG_FIELDS, start=1):
            var = tk.StringVar()
            self.config_vars[(section, key)] = var
            ttk.Label(tab, text=label).grid(row=row, column=0, sticky="w", pady=3, padx=(0, 8))
            entry = ttk.Entry(tab, textvariable=var, show="•" if secret else "")
            entry.grid(row=row, column=1, sticky="ew", pady=3)
            if key == "backup_folder":
                ttk.Button(tab, text="Browse…", command=self.browse_backup_folder).grid(
                    row=row, column=2, padx=(6, 0))
            elif secret:
                show = tk.BooleanVar(value=False)
                ttk.Checkbutton(tab, text="Show", variable=show,
                                command=lambda e=entry, s=show: e.configure(show="" if s.get() else "•")
                                ).grid(row=row, column=2, padx=(6, 0), sticky="w")
        self.config_vars[("local", "password")].trace_add("write", lambda *a: self.update_password_fields())

        ttk.Label(tab, foreground="gray", wraplength=700, justify="left", text=(
            "All fields are required except the password: if empty, it is asked for "
            "in the Backup tab. The file is saved with mode 600. "
            "A backup uses the values shown here, even if not saved.")).grid(
            row=len(CONFIG_FIELDS) + 1, column=0, columnspan=3, sticky="w", pady=(12, 0))

        btns = ttk.Frame(tab)
        btns.grid(row=len(CONFIG_FIELDS) + 2, column=0, columnspan=3, sticky="e", pady=(12, 0))
        ttk.Button(btns, text="Reload", command=self.load_config_form).pack(side="left", padx=4)
        self.save_button = ttk.Button(btns, text="Save", command=self.save_config_form)
        self.save_button.pack(side="left")

    def browse_backup_folder(self):
        var = self.config_vars[("local", "backup_folder")]
        path = filedialog.askdirectory(title="Local working folder",
                                       initialdir=os.path.expanduser(var.get() or "~"))
        if path:
            var.set(path)

    def load_config_form(self):
        try:
            conf = backup.read_config()
        except Exception as e:
            messagebox.showerror("backup-s3", f"Cannot read {backup.CONF_FILE}:\n{e}")
            return
        self.full_config = conf
        for (section, key), var in self.config_vars.items():
            value = (conf.get(section) or {}).get(key)
            var.set("" if value is None else str(value))
        gui = conf.get("gui") or {}
        self.bucket_var.set(gui.get("bucket") or "")
        self.folder_var.set(gui.get("storage_folder") or "")
        self.type_var.set(gui.get("storage_type") if gui.get("storage_type") in ("hot", "cold") else "cold")
        self.update_password_fields()

    def config_from_form(self):
        """Full configuration: the file's, updated with the form values."""
        conf = {k: (dict(v) if isinstance(v, dict) else v) for k, v in self.full_config.items()}
        for (section, key), var in self.config_vars.items():
            conf.setdefault(section, {})[key] = var.get().strip()
        return conf

    def save_config_form(self):
        conf = self.config_from_form()
        try:
            backup.save_config(conf)
        except Exception as e:
            messagebox.showerror("backup-s3", f"Cannot save configuration:\n{e}")
            return
        self.full_config = conf
        missing = backup.missing_keys(conf)
        if missing:
            messagebox.showwarning("backup-s3", "Configuration saved, but incomplete:\n" + "\n".join(missing))
        else:
            messagebox.showinfo("backup-s3", f"Configuration saved to {backup.CONF_FILE}")

    def remember_destination(self, params):
        """Remember bucket, folder and type in the file's 'gui' section (leaving the rest untouched)."""
        gui = {"bucket": params["bucket"], "storage_folder": params["storage_folder"] or "",
               "storage_type": params["storage_type"]}
        self.full_config["gui"] = gui
        if not backup.CONF_FILE.is_file():
            return
        try:
            on_disk = backup.parse_conf_file(backup.CONF_FILE) or {}
            if on_disk.get("gui") != gui:
                on_disk["gui"] = gui
                backup.save_config(on_disk)
        except Exception as e:
            self.log(f"Cannot remember destination: {e}", "error")


def main():
    if IS_WINDOWS:
        # Sharp rendering on high-DPI screens instead of a blurry upscaled window
        try:
            import ctypes
            ctypes.windll.shcore.SetProcessDpiAwareness(1)
        except (AttributeError, OSError):
            pass
    app = BackupGUI()
    app.mainloop()


if __name__ == "__main__":
    main()
