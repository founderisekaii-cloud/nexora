<?php

declare(strict_types=1);

namespace Nexora\Core;

use RuntimeException;

/**
 * Template engine with context-aware escaping and layout composition.
 */
final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/main'): string
    {
        $viewsDir = APP_ROOT . '/app/Views/';
        $viewFile = $viewsDir . ltrim($template, '/') . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View template not found: {$template}");
        }

        $content = self::captureFile($viewFile, $data);

        if ($layout !== null) {
            $layoutFile = $viewsDir . ltrim($layout, '/') . '.php';
            if (!is_file($layoutFile)) {
                throw new RuntimeException("Layout template not found: {$layout}");
            }
            $data['content'] = $content;
            return self::captureFile($layoutFile, $data);
        }

        return $content;
    }

    /** @param array<string, mixed> $data */
    public static function partial(string $partial, array $data = []): string
    {
        $file = APP_ROOT . '/app/Views/' . ltrim($partial, '/') . '.php';
        if (!is_file($file)) {
            return '';
        }
        return self::captureFile($file, $data);
    }

    /** @param array<string, mixed> $data */
    private static function captureFile(string $file, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            include $file;
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }

    /** Context-aware HTML text/attribute escaping */
    public static function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Safe URL helper disallowing javascript:/data: injection */
    public static function safeUrl(?string $url, string $fallback = '#'): string
    {
        if ($url === null || trim($url) === '') {
            return $fallback;
        }
        $trimmed = trim($url);
        if (str_starts_with($trimmed, '/') || str_starts_with($trimmed, '#')) {
            return self::e($trimmed);
        }
        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
        if (in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
            return self::e($trimmed);
        }
        return $fallback;
    }

    /** Asset URL with cache-busting timestamp and minified asset preference */
    public static function asset(string $relativePath): string
    {
        $clean = ltrim($relativePath, '/');
        $pubRoot = defined('PUBLIC_ROOT') ? PUBLIC_ROOT : APP_ROOT . '/public_html';
        if (str_ends_with($clean, '.css') && !str_ends_with($clean, '.min.css')) {
            $minRel = substr($clean, 0, -4) . '.min.css';
            if (is_file($pubRoot . '/assets/' . $minRel)) {
                $clean = $minRel;
            }
        }
        $disk = $pubRoot . '/assets/' . $clean;
        $ver = is_file($disk) ? ('?v=' . filemtime($disk)) : '';
        return '/assets/' . $clean . $ver;
    }
}
