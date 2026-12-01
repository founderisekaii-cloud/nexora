<?php

declare(strict_types=1);

namespace Nexora\Core;

use Throwable;

/**
 * Sliding-window rate limiter with MySQL storage and file-based fallback.
 */
final class RateLimiter
{
    public static function attempt(string $bucketKey, int $maxAttempts, int $windowSeconds, int $lockoutSeconds = 0): bool
    {
        $now = time();
        $key = hash('sha256', $bucketKey);

        try {
            $row = Database::fetchOne(
                'SELECT id, attempts, window_start, blocked_until FROM rate_limits WHERE bucket_key = :k LIMIT 1',
                [':k' => $key]
            );

            if ($row !== null) {
                $blockedUntil = $row['blocked_until'] ? strtotime((string) $row['blocked_until']) : 0;
                if ($blockedUntil > $now) {
                    return false;
                }

                $windowStart = strtotime((string) $row['window_start']);
                if (($now - $windowStart) > $windowSeconds) {
                    Database::execute(
                        'UPDATE rate_limits SET attempts = 1, window_start = :ws, blocked_until = NULL WHERE id = :id',
                        [':ws' => date('Y-m-d H:i:s', $now), ':id' => $row['id']]
                    );
                    return true;
                }

                $attempts = (int) $row['attempts'] + 1;
                if ($attempts > $maxAttempts) {
                    $blockTime = $lockoutSeconds > 0 ? date('Y-m-d H:i:s', $now + $lockoutSeconds) : date('Y-m-d H:i:s', $windowStart + $windowSeconds);
                    Database::execute(
                        'UPDATE rate_limits SET attempts = :a, blocked_until = :bu WHERE id = :id',
                        [':a' => $attempts, ':bu' => $blockTime, ':id' => $row['id']]
                    );
                    return false;
                }

                Database::execute(
                    'UPDATE rate_limits SET attempts = :a WHERE id = :id',
                    [':a' => $attempts, ':id' => $row['id']]
                );
                return true;
            }

            Database::insert('rate_limits', [
                'bucket_key' => $key,
                'attempts' => 1,
                'window_start' => date('Y-m-d H:i:s', $now),
                'blocked_until' => null,
            ]);
            return true;
        } catch (Throwable) {
            return self::fileAttempt($key, $maxAttempts, $windowSeconds);
        }
    }

    public static function clear(string $bucketKey): void
    {
        $key = hash('sha256', $bucketKey);
        try {
            Database::execute('DELETE FROM rate_limits WHERE bucket_key = :k', [':k' => $key]);
        } catch (Throwable) {
            $file = self::filePath($key);
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }

    private static function filePath(string $key): string
    {
        $dir = (defined('STORAGE_ROOT') ? STORAGE_ROOT : dirname(__DIR__, 2) . '/storage') . '/ratelimit';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        return $dir . '/' . $key . '.json';
    }

    private static function fileAttempt(string $key, int $maxAttempts, int $windowSeconds): bool
    {
        $file = self::filePath($key);
        $now = time();
        $data = ['attempts' => 0, 'window_start' => $now];

        if (is_file($file)) {
            $raw = @file_get_contents($file);
            $parsed = is_string($raw) ? json_decode($raw, true) : null;
            if (is_array($parsed) && isset($parsed['window_start']) && ($now - (int) $parsed['window_start']) <= $windowSeconds) {
                $data = $parsed;
            }
        }

        $data['attempts'] = (int) $data['attempts'] + 1;
        @file_put_contents($file, json_encode($data), LOCK_EX);

        return $data['attempts'] <= $maxAttempts;
    }
}
