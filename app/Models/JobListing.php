<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;

/**
 * Job listings, job applications, and internship applications repository.
 */
final class JobListing extends BaseModel
{
    protected static string $table = 'job_listings';

    /** @return array<int, array<string, mixed>> */
    public static function active(): array
    {
        $rows = Database::fetchAll(
            'SELECT * FROM job_listings WHERE is_active = 1 AND (expires_at IS NULL OR expires_at >= CURDATE()) ORDER BY is_featured DESC, id DESC'
        );
        foreach ($rows as &$row) {
            $row['responsibilities'] = json_decode((string) ($row['responsibilities_json'] ?? '[]'), true) ?: [];
            $row['requirements'] = json_decode((string) ($row['requirements_json'] ?? '[]'), true) ?: [];
        }
        return $rows;
    }

    /** @return array<int, array<string, mixed>> */
    public static function allForAdmin(): array
    {
        return Database::fetchAll('SELECT * FROM job_listings ORDER BY id DESC');
    }

    /** @return array<string, mixed> */
    public static function paginateApplications(int $page = 1, int $perPage = 20, string $status = '', string $search = ''): array
    {
        $where = 'WHERE ja.deleted_at IS NULL';
        $params = [];
        if ($status !== '') {
            $where .= ' AND ja.status = :st';
            $params[':st'] = $status;
        }
        if ($search !== '') {
            $where .= ' AND ' . self::buildSearchLikeClause(['ja.reference_code', 'ja.full_name', 'ja.email', 'ja.skills_tags'], $search, $params);
        }

        return self::paginateQuery(
            'SELECT ja.*, j.title AS job_title, m.original_name AS resume_name, m.uuid AS resume_uuid
             FROM job_applications ja
             LEFT JOIN job_listings j ON j.id = ja.job_id
             LEFT JOIN media_files m ON m.id = ja.resume_media_id',
            'SELECT COUNT(*) FROM job_applications ja',
            $where,
            'ORDER BY ja.created_at DESC',
            $params,
            $page,
            $perPage
        );
    }

    /** @return array<string, mixed> */
    public static function paginateInternships(int $page = 1, int $perPage = 20, string $status = '', string $search = ''): array
    {
        $where = 'WHERE ia.deleted_at IS NULL';
        $params = [];
        if ($status !== '') {
            $where .= ' AND ia.status = :st';
            $params[':st'] = $status;
        }
        if ($search !== '') {
            $where .= ' AND ' . self::buildSearchLikeClause(['ia.reference_code', 'ia.full_name', 'ia.email', 'ia.college_university', 'ia.track'], $search, $params);
        }

        return self::paginateQuery(
            'SELECT ia.*, m.original_name AS resume_name, m.uuid AS resume_uuid
             FROM internship_applications ia
             LEFT JOIN media_files m ON m.id = ia.resume_media_id',
            'SELECT COUNT(*) FROM internship_applications ia',
            $where,
            'ORDER BY ia.created_at DESC',
            $params,
            $page,
            $perPage
        );
    }
}
