<?php

declare(strict_types=1);

namespace Nexora\Core;

use RuntimeException;

/**
 * Hardened file upload processor with server-side MIME verification,
 * strict extension allowlists, size limits, and randomized filenames.
 */
final class Uploader
{
    /** @var array<string, array<int, string>> */
    private const RESUME_MIMES = [
        'pdf' => ['application/pdf'],
        'doc' => ['application/msword', 'application/CDFV2', 'application/octet-stream'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
    ];

    /** @var array<string, array<int, string>> */
    private const IMAGE_MIMES = [
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
        'avif' => ['image/avif'],
    ];

    /**
     * @param array<string, mixed> $file $_FILES entry
     * @return array<string, mixed> Metadata to store in media_files
     */
    public static function storeResume(array $file, ?int $uploadedBy = null): array
    {
        return self::process($file, self::RESUME_MIMES, 'resume', false, $uploadedBy);
    }

    /**
     * @param array<string, mixed> $file $_FILES entry
     * @return array<string, mixed> Metadata to store in media_files
     */
    public static function storePublicImage(array $file, ?int $uploadedBy = null): array
    {
        return self::process($file, self::IMAGE_MIMES, 'media', true, $uploadedBy);
    }

    /**
     * @param array<string, mixed> $file
     * @param array<string, array<int, string>> $allowedMap
     * @return array<string, mixed>
     */
    private static function process(
        array $file,
        array $allowedMap,
        string $category,
        bool $isPublic,
        ?int $uploadedBy
    ): array {
        $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($err !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::uploadErrorMessage($err));
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_file($tmpPath)) {
            throw new RuntimeException('Uploaded temporary file missing.');
        }

        // In PHPUnit/CLI tests we may pass test files, so only enforce is_uploaded_file in web SAPI
        if (PHP_SAPI !== 'cli' && !is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Invalid upload source.');
        }

        $maxMb = max(1, Env::int('UPLOAD_MAX_SIZE_MB', 5));
        $maxBytes = $maxMb * 1024 * 1024;
        $size = (int) ($file['size'] ?? filesize($tmpPath));
        if ($size <= 0 || $size > $maxBytes) {
            throw new RuntimeException("File size must be between 1 byte and {$maxMb} MB.");
        }

        $originalName = basename((string) ($file['name'] ?? 'upload'));
        $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($ext === '' || !array_key_exists($ext, $allowedMap)) {
            throw new RuntimeException('File type is not permitted. Allowed: ' . implode(', ', array_keys($allowedMap)));
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $detectedMime = (string) $finfo->file($tmpPath);
        if (!in_array($detectedMime, $allowedMap[$ext], true)) {
            throw new RuntimeException('Uploaded file content does not match its declared extension.');
        }

        // Prevent double-extension tricks in original name metadata
        $safeOriginal = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName) ?: ('file.' . $ext);
        $uuid = Crypto::uuidV4();
        $storedName = bin2hex(random_bytes(16)) . '.' . $ext;

        $subDir = $category === 'resume' ? 'resumes' : 'media';
        $baseDir = $isPublic
            ? (defined('PUBLIC_ROOT') ? PUBLIC_ROOT : APP_ROOT . '/public_html') . '/uploads/' . $subDir
            : (defined('STORAGE_ROOT') ? STORAGE_ROOT : APP_ROOT . '/storage') . '/uploads/' . $subDir;

        $ym = date('Y/m');
        $targetDir = $baseDir . '/' . $ym;
        if (!is_dir($targetDir) && !@mkdir($targetDir, 0750, true) && !is_dir($targetDir)) {
            throw new RuntimeException('Unable to prepare upload destination directory.');
        }

        $realBase = realpath($baseDir);
        $realTargetDir = realpath($targetDir);
        if ($realBase === false || $realTargetDir === false || !str_starts_with($realTargetDir, $realBase)) {
            throw new RuntimeException('Upload path traversal blocked.');
        }

        $destPath = $realTargetDir . DIRECTORY_SEPARATOR . $storedName;
        $moved = PHP_SAPI === 'cli'
            ? (@rename($tmpPath, $destPath) || @copy($tmpPath, $destPath))
            : @move_uploaded_file($tmpPath, $destPath);

        if (!$moved) {
            throw new RuntimeException('Failed to store uploaded file.');
        }

        @chmod($destPath, 0640);

        $diskPath = $isPublic
            ? '/uploads/' . $subDir . '/' . $ym . '/' . $storedName
            : 'storage/uploads/' . $subDir . '/' . $ym . '/' . $storedName;

        $mediaId = Database::insert('media_files', [
            'uuid' => $uuid,
            'original_name' => substr($safeOriginal, 0, 250),
            'stored_name' => $storedName,
            'disk_path' => $diskPath,
            'mime_type' => $detectedMime,
            'extension' => $ext,
            'file_size_bytes' => $size,
            'category' => $category,
            'is_public' => $isPublic ? 1 : 0,
            'alt_text' => null,
            'uploaded_by' => $uploadedBy,
        ]);

        return [
            'id' => $mediaId,
            'uuid' => $uuid,
            'original_name' => $safeOriginal,
            'stored_name' => $storedName,
            'disk_path' => $diskPath,
            'mime_type' => $detectedMime,
            'file_size_bytes' => $size,
        ];
    }

    private static function uploadErrorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Uploaded file exceeds the maximum allowed size.',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server temporary upload folder is missing.',
            UPLOAD_ERR_CANT_WRITE => 'Server could not write uploaded file to disk.',
            default => 'File upload failed due to a server error.',
        };
    }
}
