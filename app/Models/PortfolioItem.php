<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;

/**
 * Portfolio & Case Studies repository.
 */
final class PortfolioItem extends BaseModel
{
    protected static string $table = 'portfolio_projects';

    /** @return array<int, array<string, mixed>> */
    public static function published(bool $caseStudiesOnly = false, bool $featuredOnly = false): array
    {
        $where = "WHERE status = 'published'";
        if ($caseStudiesOnly) {
            $where .= ' AND is_case_study = 1';
        }
        if ($featuredOnly) {
            $where .= ' AND is_featured = 1';
        }
        $rows = Database::fetchAll("SELECT * FROM portfolio_projects {$where} ORDER BY sort_order ASC, id DESC");
        foreach ($rows as &$row) {
            $row['tech_stack'] = json_decode((string) ($row['tech_stack_json'] ?? '[]'), true) ?: [];
            $row['deliverables'] = json_decode((string) ($row['deliverables_json'] ?? '[]'), true) ?: [];
        }
        return $rows;
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        $row = Database::fetchOne(
            "SELECT * FROM portfolio_projects WHERE slug = :slug AND status = 'published' LIMIT 1",
            [':slug' => $slug]
        );
        if ($row !== null) {
            $row['tech_stack'] = json_decode((string) ($row['tech_stack_json'] ?? '[]'), true) ?: [];
            $row['deliverables'] = json_decode((string) ($row['deliverables_json'] ?? '[]'), true) ?: [];
        }
        return $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function allForAdmin(): array
    {
        return Database::fetchAll('SELECT * FROM portfolio_projects ORDER BY sort_order ASC, id DESC');
    }
}
