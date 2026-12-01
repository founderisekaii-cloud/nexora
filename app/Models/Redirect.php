<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;
use Throwable;

/**
 * HTTP Redirect Manager (301/302/307/308).
 */
final class Redirect extends BaseModel
{
    protected static string $table = 'redirects';

    /** @return array<string, mixed>|null */
    public static function findActiveBySource(string $sourcePath): ?array
    {
        try {
            return Database::fetchOne(
                'SELECT * FROM redirects WHERE source_path = :sp AND is_active = 1 LIMIT 1',
                [':sp' => $sourcePath]
            );
        } catch (Throwable) {
            return null;
        }
    }

    public static function incrementHit(int $id): void
    {
        try {
            Database::execute('UPDATE redirects SET hit_count = hit_count + 1 WHERE id = :id', [':id' => $id]);
        } catch (Throwable) {
        }
    }

    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        return Database::fetchAll('SELECT * FROM redirects ORDER BY created_at DESC');
    }
}
