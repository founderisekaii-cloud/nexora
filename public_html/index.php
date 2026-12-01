<?php
/**
 * Nexora Technologies Private Limited - Public Front Controller
 * Supports standard cPanel (app outside public_html) and subfolder fallback.
 */

declare(strict_types=1);

use Nexora\Core\App;
use Nexora\Core\Request;

$bootstrapCandidates = [
    dirname(__DIR__) . '/config/bootstrap.php',
    __DIR__ . '/protected/config/bootstrap.php',
];

$loaded = false;
foreach ($bootstrapCandidates as $candidate) {
    if (is_file($candidate)) {
        require_once $candidate;
        $loaded = true;
        break;
    }
}

if (!$loaded) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Application bootstrap file not found. Verify deployment layout.';
    exit(1);
}

$app = new App();
$response = $app->handle(Request::capture());
$response->send();
