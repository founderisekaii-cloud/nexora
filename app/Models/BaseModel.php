<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;

/**
 * Shared model helpers for pagination, slug lookups, and safe updates.
 */
abstract class BaseModel
{
    protected static string $table = '';

    /** @return array<string, mixed>|null */
    public static function find(int $id): ?array
    {
        return Database::fetchOne(
            sprintf('SELECT * FROM `%s` WHERE id = :id LIMIT 1', static::$table),
            [':id' => $id]
        );
    }

    /** @return array<string, mixed>|null */
    public static function findBySlug(string $slug): ?array
    {
        return Database::fetchOne(
            sprintf('SELECT * FROM `%s` WHERE slug = :slug LIMIT 1', static::$table),
            [':slug' => $slug]
        );
    }

    /**
     * @param array<string, mixed> $params
     * @return array{items: array<int, array<string, mixed>>, total: int, page: int, per_page: int, total_pages: int}
     */
    protected static function paginateQuery(
        string $baseSelect,
        string $countSelect,
        string $whereClause,
        string $orderBy,
        array $params,
        int $page = 1,
        int $perPage = 15
    ): array {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;

        $total = (int) Database::fetchColumn($countSelect . ' ' . $whereClause, $params);
        $sql = sprintf('%s %s %s LIMIT %d OFFSET %d', $baseSelect, $whereClause, $orderBy, $perPage, $offset);
        $items = Database::fetchAll($sql, $params);

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /**
     * Build an OR-joined LIKE search clause with unique named placeholders for native PDO prepares.
     * @param array<int, string> $columns
     * @param array<string, mixed> $params
     */
    protected static function buildSearchLikeClause(array $columns, string $search, array &$params, string $prefix = 'sq'): string
    {
        $parts = [];
        $like = '%' . $search . '%';
        foreach (array_values($columns) as $idx => $col) {
            $param = ':' . $prefix . $idx;
            $parts[] = "{$col} LIKE {$param}";
            $params[$param] = $like;
        }
        return '(' . implode(' OR ', $parts) . ')';
    }

    /** @param array<string, mixed> $data */
    public static function updateById(int $id, array $data): int
    {
        if (empty($data)) {
            return 0;
        }
        $sets = [];
        $params = [':id' => $id];
        foreach ($data as $col => $val) {
            $sets[] = "`{$col}` = :{$col}";
            $params[':' . $col] = $val;
        }
        $sql = sprintf('UPDATE `%s` SET %s WHERE id = :id', static::$table, implode(', ', $sets));
        return Database::execute($sql, $params);
    }

    public static function deleteById(int $id): int
    {
        return Database::execute(sprintf('DELETE FROM `%s` WHERE id = :id', static::$table), [':id' => $id]);
    }
}
