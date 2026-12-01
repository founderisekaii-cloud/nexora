<?php
/**
 * Nexora Technologies - Application Bootstrap
 * Configures paths, autoloading, environment variables, error handling, and timezone.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

if (!defined('PUBLIC_ROOT')) {
    $candidate = APP_ROOT . DIRECTORY_SEPARATOR . 'public_html';
    define('PUBLIC_ROOT', is_dir($candidate) ? $candidate : APP_ROOT);
}

if (!defined('STORAGE_ROOT')) {
    define('STORAGE_ROOT', APP_ROOT . DIRECTORY_SEPARATOR . 'storage');
}

// Optional Composer autoloader
$composerAutoload = APP_ROOT . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

// Built-in PSR-4 autoloader for Nexora\ namespace (works even without Composer)
spl_autoload_register(static function (string $class): void {
    $prefix = 'Nexora\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = APP_ROOT . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR
        . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';

    if (is_file($file)) {
        require_once $file;
    }
});

use Nexora\Core\Env;
use Nexora\Core\Logger;

// Load environment file from outside public_html (supports NEXORA_ENV_FILE override for CI/tests)
$envCandidates = array_filter([
    getenv('NEXORA_ENV_FILE') ?: null,
    APP_ROOT . DIRECTORY_SEPARATOR . '.env',
    APP_ROOT . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env',
]);
foreach ($envCandidates as $candidateEnv) {
    if (is_file($candidateEnv)) {
        Env::load($candidateEnv);
        if (Env::isLoaded()) {
            break;
        }
    }
}

date_default_timezone_set(Env::get('APP_TIMEZONE', 'Asia/Kolkata'));

$isDebug = Env::bool('APP_DEBUG', false);
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('display_startup_errors', $isDebug ? '1' : '0');
ini_set('log_errors', '1');
error_reporting($isDebug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_STRICT);

if (PHP_SAPI !== 'cli') {
    set_exception_handler(static function (Throwable $e) use ($isDebug): void {
        Logger::error('Uncaught exception: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=UTF-8');
        }

        if ($isDebug) {
            echo '<h1>Application Error</h1><pre>' . htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8') . '</pre>';
            return;
        }

        $errorView = APP_ROOT . '/app/Views/errors/500.php';
        if (is_file($errorView)) {
            include $errorView;
        } else {
            echo '<h1>500 Internal Server Error</h1><p>An unexpected error occurred. Please try again later.</p>';
        }
    });
}
