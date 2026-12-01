<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;

/**
 * Nexora Academy Courses Repository.
 */
final class Course extends BaseModel
{
    protected static string $table = 'courses';

    /** @return array<int, array<string, mixed>> */
    public static function published(string $category = '', bool $featuredOnly = false): array
    {
        $where = "WHERE status = 'published'";
        $params = [];
        if ($category !== '') {
            $where .= ' AND category = :cat';
            $params[':cat'] = $category;
        }
        if ($featuredOnly) {
            $where .= ' AND is_featured = 1';
        }

        $rows = Database::fetchAll(
            "SELECT * FROM courses {$where} ORDER BY sort_order ASC, id DESC",
            $params
        );

        foreach ($rows as &$row) {
            $row['syllabus'] = self::decodeList($row['syllabus_json'] ?? null);
            $row['outcomes'] = self::decodeList($row['outcomes_json'] ?? null);
        }
        return $rows;
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        $row = Database::fetchOne(
            "SELECT * FROM courses WHERE slug = :slug AND status = 'published' LIMIT 1",
            [':slug' => $slug]
        );
        if ($row === null) {
            return null;
        }
        $row['syllabus'] = self::decodeList($row['syllabus_json'] ?? null);
        $row['outcomes'] = self::decodeList($row['outcomes_json'] ?? null);
        return $row;
    }

    /** @return array<int, string> */
    public static function categories(): array
    {
        $rows = Database::fetchAll("SELECT DISTINCT category FROM courses WHERE status = 'published' ORDER BY category ASC");
        return array_map(static fn(array $r): string => (string) $r['category'], $rows);
    }

    /** @return array<int, array<string, mixed>> */
    public static function allForAdmin(): array
    {
        return Database::fetchAll('SELECT * FROM courses ORDER BY sort_order ASC, id DESC');
    }

    /** @return array<int, string> */
    private static function decodeList(?string $json): array
    {
        if (!$json) {
            return [];
        }
        $decoded = json_decode($json, true);
        return is_array($decoded) ? $decoded : [];
    }
}
