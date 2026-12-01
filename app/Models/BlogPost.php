<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;

/**
 * Blog posts and categories CMS repository.
 */
final class BlogPost extends BaseModel
{
    protected static string $table = 'blog_posts';

    /** @return array<string, mixed> */
    public static function paginatePublished(int $page = 1, int $perPage = 9, string $categorySlug = '', string $search = ''): array
    {
        $where = "WHERE bp.status = 'published'";
        $params = [];
        if ($categorySlug !== '') {
            $where .= ' AND bc.slug = :cat';
            $params[':cat'] = $categorySlug;
        }
        if ($search !== '') {
            $where .= ' AND ' . self::buildSearchLikeClause(['bp.title', 'bp.excerpt'], $search, $params);
        }

        return self::paginateQuery(
            'SELECT bp.*, bc.name AS category_name, bc.slug AS category_slug, u.full_name AS author_name
             FROM blog_posts bp
             LEFT JOIN blog_categories bc ON bc.id = bp.category_id
             LEFT JOIN users u ON u.id = bp.author_id',
            'SELECT COUNT(*) FROM blog_posts bp LEFT JOIN blog_categories bc ON bc.id = bp.category_id',
            $where,
            'ORDER BY bp.published_at DESC, bp.id DESC',
            $params,
            $page,
            $perPage
        );
    }

    /** @return array<string, mixed>|null */
    public static function findPublishedBySlug(string $slug): ?array
    {
        $row = Database::fetchOne(
            "SELECT bp.*, bc.name AS category_name, bc.slug AS category_slug, u.full_name AS author_name
             FROM blog_posts bp
             LEFT JOIN blog_categories bc ON bc.id = bp.category_id
             LEFT JOIN users u ON u.id = bp.author_id
             WHERE bp.slug = :slug AND bp.status = 'published' LIMIT 1",
            [':slug' => $slug]
        );
        if ($row !== null) {
            $row['tags'] = json_decode((string) ($row['tags_json'] ?? '[]'), true) ?: [];
        }
        return $row;
    }

    /** @return array<int, array<string, mixed>> */
    public static function categories(): array
    {
        return Database::fetchAll('SELECT * FROM blog_categories ORDER BY sort_order ASC, name ASC');
    }

    /** @return array<int, array<string, mixed>> */
    public static function allForAdmin(): array
    {
        return Database::fetchAll(
            'SELECT bp.*, bc.name AS category_name FROM blog_posts bp LEFT JOIN blog_categories bc ON bc.id = bp.category_id ORDER BY bp.id DESC'
        );
    }
}
