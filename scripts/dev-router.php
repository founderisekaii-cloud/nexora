<?php
/**
 * Local PHP built-in server router for live preview (php -S 127.0.0.1:8088 -t public_html scripts/dev-router.php).
 * On cPanel/Apache, public_html/.htaccess handles this automatically.
 */

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = dirname(__DIR__) . '/public_html' . $uriPath;

if ($uriPath !== '/' && is_file($file)) {
    return false;
}

require dirname(__DIR__) . '/public_html/index.php';
