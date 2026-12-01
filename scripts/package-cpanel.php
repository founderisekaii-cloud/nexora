<?php
/**
 * Builds a clean, production-ready cPanel deployment ZIP package.
 * Excludes local test artifacts, temporary MySQL data, node_modules, and .env secrets.
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$distDir = $root . '/dist';
if (!is_dir($distDir)) {
    mkdir($distDir, 0755, true);
}

$zipPath = $distDir . '/nexora-cpanel-deploy.zip';
if (is_file($zipPath)) {
    unlink($zipPath);
}

if (!class_exists(ZipArchive::class)) {
    fwrite(STDERR, "PHP zip extension is required to build deployment ZIP.\n");
    exit(1);
}

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Unable to create ZIP archive at {$zipPath}\n");
    exit(1);
}

$includeDirs = ['app', 'config', 'database', 'public_html', 'docs'];
$includeFiles = ['composer.json', 'README.md'];

foreach ($includeFiles as $file) {
    $full = $root . '/' . $file;
    if (is_file($full)) {
        $zip->addFile($full, 'nexora-cpanel/' . $file);
    }
}

foreach ($includeDirs as $dir) {
    $base = $root . '/' . $dir;
    if (!is_dir($base)) {
        continue;
    }
    $it = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($it as $fileInfo) {
        /** @var SplFileInfo $fileInfo */
        $path = str_replace('\\', '/', $fileInfo->getPathname());
        $rel = substr($path, strlen(str_replace('\\', '/', $root)) + 1);
        // Never ship live .env or user uploads inside deployment template
        if (str_ends_with($rel, '/.env') || $rel === '.env' || str_contains($rel, 'storage/tmp')) {
            continue;
        }
        $zip->addFile($fileInfo->getPathname(), 'nexora-cpanel/' . $rel);
    }
}

// Create clean empty storage structure in ZIP
foreach (['storage/.htaccess', 'storage/logs/.gitkeep', 'storage/backups/.gitkeep', 'storage/cache/.gitkeep', 'storage/ratelimit/.gitkeep', 'storage/uploads/resumes/.gitkeep'] as $storageEntry) {
    $local = $root . '/' . $storageEntry;
    if (is_file($local)) {
        $zip->addFile($local, 'nexora-cpanel/' . $storageEntry);
    } else {
        $zip->addFromString('nexora-cpanel/' . $storageEntry, '');
    }
}

$zip->close();
$bytes = filesize($zipPath);
echo "Packaged cPanel ZIP: {$zipPath} ({$bytes} bytes)\n";
