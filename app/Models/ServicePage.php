<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;

/**
 * Service Landing Pages repository.
 */
final class ServicePage extends BaseModel
{
    protected static string $table = 'service_pages';

    /** @return array<int, array<string, mixed>> */
    public static function published(?string $division = null): array
    {
        $where = "WHERE status = 'published'";
        $params = [];
        if ($division !== null && $division !== '') {
            $where .= ' AND division = :div';
            $params[':div'] = $division;
        }
        $rows = Database::fetchAll("SELECT * FROM service_pages {$where} ORDER BY sort_order ASC, id ASC", $params);
        foreach ($rows as &$row) {
            self::hydrateJson($row);
        }
        return $rows;
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        $row = Database::fetchOne(
            "SELECT * FROM service_pages WHERE slug = :slug AND status = 'published' LIMIT 1",
            [':slug' => $slug]
        );
        if ($row !== null) {
            self::hydrateJson($row);
        }
        return $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function allForAdmin(): array
    {
        return Database::fetchAll('SELECT * FROM service_pages ORDER BY sort_order ASC, id ASC');
    }

    /** @param array<string, mixed> $row */
    private static function hydrateJson(array &$row): void
    {
        foreach (['capabilities', 'deliverables', 'tech_stack', 'process', 'faqs'] as $field) {
            $raw = $row[$field . '_json'] ?? '[]';
            $decoded = json_decode((string) $raw, true);
            $row[$field] = is_array($decoded) ? $decoded : [];
        }
    }
}
