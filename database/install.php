<?php
/**
 * Nexora Technologies - CLI Production Installer & Database Migration Runner
 *
 * Usage:
 *   php database/install.php \
 *     --db-host=127.0.0.1 --db-port=3306 --db-name=nexora_prod \
 *     --db-user=nexora_user --db-pass=SECRET \
 *     --app-url=https://www.yourdomain.com \
 *     --admin-name="Super Admin" --admin-email=admin@yourdomain.com --admin-pass="StrongPassword!123"
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    echo 'Installer must be executed from CLI or cPanel Terminal for security.';
    exit(1);
}

require_once dirname(__DIR__) . '/config/bootstrap.php';

use Nexora\Core\Crypto;
use Nexora\Core\Database;
use Nexora\Core\Env;

$opts = getopt('', [
    'db-host:',
    'db-port::',
    'db-name:',
    'db-user:',
    'db-pass::',
    'app-url::',
    'admin-name:',
    'admin-email:',
    'admin-pass:',
    'env-file::',
    'force',
]);

$lockFile = STORAGE_ROOT . '/.installed.lock';
if (is_file($lockFile) && !isset($opts['force'])) {
    fwrite(STDERR, "Installation lock already exists at {$lockFile}. Pass --force only if re-initializing.\n");
    exit(1);
}

$required = ['db-host', 'db-name', 'db-user', 'admin-name', 'admin-email', 'admin-pass'];
foreach ($required as $req) {
    if (empty($opts[$req])) {
        fwrite(STDERR, "Missing required option --{$req}\n");
        exit(1);
    }
}

$adminPass = (string) $opts['admin-pass'];
if (strlen($adminPass) < 10) {
    fwrite(STDERR, "Admin password must be at least 10 characters.\n");
    exit(1);
}

$dbHost = (string) $opts['db-host'];
$dbPort = (string) ($opts['db-port'] ?? '3306');
$dbName = (string) $opts['db-name'];
$dbUser = (string) $opts['db-user'];
$dbPass = (string) ($opts['db-pass'] ?? '');
$appUrl = rtrim((string) ($opts['app-url'] ?? 'https://www.nexoratechnologies.example'), '/');
$encKey = 'base64:' . base64_encode(random_bytes(32));

// Ensure storage directories exist outside public_html
foreach (['logs', 'backups', 'cache', 'ratelimit', 'uploads/resumes'] as $sub) {
    $dir = STORAGE_ROOT . '/' . $sub;
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
}
$pubUploads = PUBLIC_ROOT . '/uploads/media';
if (!is_dir($pubUploads)) {
    mkdir($pubUploads, 0755, true);
}

// Write .env outside public_html
$envContent = <<<ENV
APP_NAME="NEXORA TECHNOLOGIES PRIVATE LIMITED"
APP_ENV=production
APP_DEBUG=false
APP_URL={$appUrl}
APP_TIMEZONE=Asia/Kolkata
APP_ENCRYPTION_KEY={$encKey}

DB_DRIVER=mysql
DB_HOST={$dbHost}
DB_PORT={$dbPort}
DB_DATABASE={$dbName}
DB_USERNAME={$dbUser}
DB_PASSWORD="{$dbPass}"
DB_CHARSET=utf8mb4

SESSION_NAME=nexora_sid
SESSION_LIFETIME=7200
SESSION_SECURE=true
SESSION_SAMESITE=Lax

MAIL_DRIVER=smtp
MAIL_HOST=
MAIL_PORT=587
MAIL_ENCRYPTION=tls
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=info@nexoratechnologies.example
MAIL_FROM_NAME="Nexora Technologies"

RATE_LIMIT_MAX_FORM_ATTEMPTS=8
RATE_LIMIT_FORM_WINDOW_SEC=600
RATE_LIMIT_MAX_LOGIN_ATTEMPTS=5
RATE_LIMIT_LOGIN_WINDOW_SEC=900
UPLOAD_MAX_SIZE_MB=5
CAPTCHA_PROVIDER=none
ENV;

$envTarget = !empty($opts['env-file']) ? (string) $opts['env-file'] : (APP_ROOT . '/.env');
file_put_contents($envTarget, $envContent . "\n");
if (DIRECTORY_SEPARATOR === '/') {
    @chmod($envTarget, 0640);
}

Env::load($envTarget);
Env::setRuntime('APP_ENCRYPTION_KEY', $encKey);

echo "1. Connecting to MySQL ({$dbHost}:{$dbPort}/{$dbName})...\n";
$pdo = Database::connect();

echo "2. Executing database/schema.sql...\n";
runSqlFile($pdo, APP_ROOT . '/database/schema.sql');

echo "3. Executing database/seed.sql...\n";
runSqlFile($pdo, APP_ROOT . '/database/seed.sql');

echo "4. Creating Super Admin account...\n";
$adminEmail = strtolower(trim((string) $opts['admin-email']));
$adminName = trim((string) $opts['admin-name']);
$existing = Database::fetchOne('SELECT id FROM users WHERE email = :e LIMIT 1', [':e' => $adminEmail]);

if ($existing === null) {
    $uid = Database::insert('users', [
        'uuid' => Crypto::uuidV4(),
        'full_name' => $adminName,
        'email' => $adminEmail,
        'password_hash' => Crypto::hashPassword($adminPass),
        'status' => 'active',
        'password_changed_at' => date('Y-m-d H:i:s'),
    ]);
} else {
    $uid = (int) $existing['id'];
    Database::execute(
        "UPDATE users SET full_name = :n, password_hash = :h, status = 'active' WHERE id = :id",
        [':n' => $adminName, ':h' => Crypto::hashPassword($adminPass), ':id' => $uid]
    );
}

$superRoleId = (int) Database::fetchColumn("SELECT id FROM roles WHERE slug = 'super_admin' LIMIT 1");
if ($superRoleId > 0) {
    Database::execute('DELETE FROM user_roles WHERE user_id = :u', [':u' => $uid]);
    Database::insert('user_roles', ['user_id' => $uid, 'role_id' => $superRoleId]);
}

file_put_contents($lockFile, 'Installed on ' . date('c') . "\n");
echo "5. Installation complete! Admin login: {$appUrl}/admin/login\n";

function runSqlFile(PDO $pdo, string $filePath): void
{
    $sql = file_get_contents($filePath);
    if ($sql === false) {
        throw new RuntimeException("Cannot read SQL file: {$filePath}");
    }
    // Strip single-line comments cleanly and split statements safely
    $lines = preg_split('/\R/', $sql) ?: [];
    $clean = [];
    foreach ($lines as $line) {
        if (preg_match('/^\s*--/', $line)) {
            continue;
        }
        $clean[] = $line;
    }
    $body = implode("\n", $clean);
    $statements = preg_split('/;\s*(?:\R|$)/', $body) ?: [];
    foreach ($statements as $stmt) {
        $stmt = trim($stmt);
        if ($stmt === '') {
            continue;
        }
        $pdo->exec($stmt);
    }
}
