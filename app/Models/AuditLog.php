<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Database;
use Throwable;

/**
 * Immutable security & admin audit trail recorder.
 */
final class AuditLog extends BaseModel
{
    protected static string $table = 'audit_logs';

    /** @param array<string, mixed> $details */
    public static function record(
        ?int $userId,
        string $action,
        string $entityType,
        ?string $entityId = null,
        array $details = [],
        ?string $ip = null,
        ?string $userAgent = null
    ): void {
        try {
            Database::insert('audit_logs', [
                'user_id' => $userId,
                'action' => substr($action, 0, 120),
                'entity_type' => substr($entityType, 0, 80),
                'entity_id' => $entityId !== null ? substr($entityId, 0, 80) : null,
                'details_json' => !empty($details) ? json_encode($details, JSON_UNESCAPED_UNICODE) : null,
                'ip_address' => $ip ?? ($_SERVER['REMOTE_ADDR'] ?? null),
                'user_agent' => $userAgent ?? substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250),
            ]);
        } catch (Throwable) {
            // Never crash application flow if logging fails
        }
    }

    /** @return array<string, mixed> */
    public static function paginate(int $page = 1, int $perPage = 25, string $search = ''): array
    {
        $where = 'WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $where .= ' AND ' . self::buildSearchLikeClause(['a.action', 'a.entity_type', 'u.email'], $search, $params);
        }

        return self::paginateQuery(
            'SELECT a.*, u.full_name AS user_name, u.email AS user_email FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id',
            'SELECT COUNT(*) FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id',
            $where,
            'ORDER BY a.id DESC',
            $params,
            $page,
            $perPage
        );
    }
}
