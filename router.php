<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . urldecode($path);

// Vrai fichier (css, images, js...) : servi tel quel
if ($path !== '/' && is_file($file)) {
    return false;
}

$path = trim($path, '/');

// /action/slug  ->  index.php?action=...&slug=...
if (preg_match('#^([a-z0-9-]+)/([a-z0-9-]+)$#', $path, $m)) {
    $_GET['action'] = $m[1];
    $_GET['slug'] = $m[2];
}
// /action  ->  index.php?action=...
elseif (preg_match('#^([a-z0-9-]+)$#', $path, $m)) {
    $_GET['action'] = $m[1];
}

require __DIR__ . '/index.php';