<?php

declare(strict_types=1);

namespace Nexora\Core;

/**
 * Lightweight, dependency-free .env parser and accessor.
 */
final class Env
{
    /** @var array<string, string> */
    private static array $values = [];
    private static bool $loaded = false;

    public static function load(string $filePath): void
    {
        if (!is_file($filePath)) {
            return;
        }

        $lines = @file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }

            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $key = trim(substr($trimmed, 0, $eqPos));
            $val = trim(substr($trimmed, $eqPos + 1));

            if ($key === '') {
                continue;
            }

            // Strip matching surrounding quotes
            $len = strlen($val);
            if ($len >= 2 && (
                ($val[0] === '"' && $val[$len - 1] === '"') ||
                ($val[0] === "'" && $val[$len - 1] === "'")
            )) {
                $val = substr($val, 1, -1);
            }

            self::$values[$key] = $val;
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $val;
            }
        }

        self::$loaded = true;
    }

    public static function isLoaded(): bool
    {
        return self::$loaded;
    }

    public static function get(string $key, string $default = ''): string
    {
        if (array_key_exists($key, self::$values)) {
            return self::$values[$key];
        }
        $envVal = getenv($key);
        if ($envVal !== false) {
            return (string) $envVal;
        }
        if (isset($_ENV[$key])) {
            return (string) $_ENV[$key];
        }
        return $default;
    }

    public static function int(string $key, int $default = 0): int
    {
        $val = self::get($key, '');
        return $val === '' ? $default : (int) $val;
    }

    public static function bool(string $key, bool $default = false): bool
    {
        $val = strtolower(self::get($key, ''));
        if ($val === '') {
            return $default;
        }
        return in_array($val, ['1', 'true', 'yes', 'on'], true);
    }

    public static function setRuntime(string $key, string $value): void
    {
        self::$values[$key] = $value;
        $_ENV[$key] = $value;
    }
}
