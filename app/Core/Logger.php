<?php

declare(strict_types=1);

namespace Nexora\Core;

/**
 * Structured application & security file logger stored outside public_html.
 */
final class Logger
{
    private const REDACT_KEYS = [
        'password',
        'password_hash',
        'smtp_password',
        'secret',
        'token',
        'csrf_token',
        'app_encryption_key',
    ];

    /** @param array<string, mixed> $context */
    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function warning(string $message, array $context = []): void
    {
        self::write('WARNING', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    /** @param array<string, mixed> $context */
    public static function security(string $message, array $context = []): void
    {
        self::write('SECURITY', $message, $context);
    }

    /** @param array<string, mixed> $context */
    private static function write(string $level, string $message, array $context): void
    {
        $logDir = (defined('STORAGE_ROOT') ? STORAGE_ROOT : dirname(__DIR__, 2) . '/storage') . '/logs';
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0750, true);
        }

        $file = $logDir . '/app-' . date('Y-m-d') . '.log';
        $safeContext = self::redact($context);
        $entry = json_encode([
            'ts' => date('c'),
            'level' => $level,
            'message' => $message,
            'context' => $safeContext,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($entry !== false) {
            @file_put_contents($file, $entry . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
    }

    /** @param array<string, mixed> $data
     *  @return array<string, mixed>
     */
    private static function redact(array $data): array
    {
        $out = [];
        foreach ($data as $k => $v) {
            $lower = strtolower((string) $k);
            $isSensitive = false;
            foreach (self::REDACT_KEYS as $needle) {
                if (str_contains($lower, $needle)) {
                    $isSensitive = true;
                    break;
                }
            }
            if ($isSensitive) {
                $out[$k] = '[REDACTED]';
            } elseif (is_array($v)) {
                $out[$k] = self::redact($v);
            } else {
                $out[$k] = $v;
            }
        }
        return $out;
    }
}
