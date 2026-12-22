<?php
// Renders a page: header, content/<lang>/<page>.php, footer.
// The calling script sets $page (e.g. 'index') before requiring this file.

require_once __DIR__ . '/i18n.php';

require __DIR__ . '/header.php';
require __DIR__ . '/../content/' . $lang . '/' . $page . '.php';
require __DIR__ . '/footer.php';
