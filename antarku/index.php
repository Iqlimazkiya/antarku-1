<?php
// Pintu masuk alternatif bila web server diarahkan ke folder proyek (bukan ke public/)
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file) && $file !== __FILE__) { return false; }
}
require __DIR__ . '/public/index.php';
