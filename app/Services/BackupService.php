<?php

declare(strict_types=1);

namespace Nexora\Services;

use Nexora\Core\Database;
use PDO;

/**
 * Pure-PHP database SQL backup utility compatible with shared cPanel hosting
 * even where shell_exec / mysqldump is restricted.
 */
final class BackupService
{
    public static function createSqlBackup(): string
    {
        $pdo = Database::connect();
        $dir = (defined('STORAGE_ROOT') ? STORAGE_ROOT : APP_ROOT . '/storage') . '/backups';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }

        $filename = 'nexora_backup_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.sql';
        $fullPath = $dir . '/' . $filename;

        $driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
        $out = [
            '-- Nexora Technologies Database Backup',
            '-- Generated: ' . date('c'),
            '-- Driver: ' . $driver,
            '',
        ];

        if ($driver === 'mysql') {
            $out[] = 'SET NAMES utf8mb4;';
            $out[] = 'SET FOREIGN_KEY_CHECKS = 0;';
            $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            foreach ($tables as $table) {
                $createRow = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
                if ($createRow && isset($createRow[1])) {
                    $out[] = "\nDROP TABLE IF EXISTS `{$table}`;";
                    $out[] = $createRow[1] . ';';
                }
                self::dumpTableRows($pdo, (string) $table, $out);
            }
            $out[] = "\nSET FOREIGN_KEY_CHECKS = 1;";
        } else {
            $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($tables as $t) {
                $out[] = "\nDROP TABLE IF EXISTS `{$t['name']}`;";
                $out[] = $t['sql'] . ';';
                self::dumpTableRows($pdo, (string) $t['name'], $out);
            }
        }

        file_put_contents($fullPath, implode("\n", $out) . "\n");
        @chmod($fullPath, 0640);
        return $filename;
    }

    /** @param array<int, string> $out */
    private static function dumpTableRows(PDO $pdo, string $table, array &$out): void
    {
        $stmt = $pdo->query("SELECT * FROM `{$table}`");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $cols = array_map(static fn(string $c): string => "`{$c}`", array_keys($row));
            $vals = array_map(static function (mixed $v) use ($pdo): string {
                if ($v === null) {
                    return 'NULL';
                }
                return $pdo->quote((string) $v);
            }, array_values($row));
            $out[] = sprintf('INSERT INTO `%s` (%s) VALUES (%s);', $table, implode(', ', $cols), implode(', ', $vals));
        }
    }

    /** @return array<int, array<string, mixed>> */
    public static function listBackups(): array
    {
        $dir = (defined('STORAGE_ROOT') ? STORAGE_ROOT : APP_ROOT . '/storage') . '/backups';
        if (!is_dir($dir)) {
            return [];
        }
        $files = glob($dir . '/*.sql') ?: [];
        rsort($files);
        $list = [];
        foreach ($files as $f) {
            $list[] = [
                'name' => basename($f),
                'size' => filesize($f) ?: 0,
                'created_at' => date('Y-m-d H:i:s', filemtime($f) ?: time()),
            ];
        }
        return $list;
    }
}
