<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Crypto;
use Nexora\Core\Database;
use Throwable;

/**
 * Lead CRM & Enquiry Repository covering project, contact, quote, consultation,
 * course, and employer enquiries with encrypted internal notes.
 */
final class Lead extends BaseModel
{
    protected static string $table = 'leads';

    public static function generateRef(string $prefix = 'NXR'): string
    {
        return $prefix . '-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    /** @return array<string, mixed> */
    public static function paginate(
        int $page = 1,
        int $perPage = 20,
        string $leadType = '',
        string $status = '',
        string $search = ''
    ): array {
        $where = 'WHERE l.deleted_at IS NULL';
        $params = [];

        if ($leadType !== '') {
            $where .= ' AND l.lead_type = :lt';
            $params[':lt'] = $leadType;
        }
        if ($status !== '') {
            $where .= ' AND l.status = :st';
            $params[':st'] = $status;
        }
        if ($search !== '') {
            $where .= ' AND ' . self::buildSearchLikeClause(['l.reference_code', 'l.full_name', 'l.email', 'l.company', 'l.subject'], $search, $params);
        }

        return self::paginateQuery(
            'SELECT l.*, u.full_name AS assigned_name FROM leads l LEFT JOIN users u ON u.id = l.assigned_to',
            'SELECT COUNT(*) FROM leads l',
            $where,
            'ORDER BY l.created_at DESC, l.id DESC',
            $params,
            $page,
            $perPage
        );
    }

    /** @return array<string, mixed>|null */
    public static function findDetailed(int $id): ?array
    {
        $lead = Database::fetchOne(
            'SELECT l.*, u.full_name AS assigned_name FROM leads l LEFT JOIN users u ON u.id = l.assigned_to WHERE l.id = :id AND l.deleted_at IS NULL LIMIT 1',
            [':id' => $id]
        );
        if ($lead === null) {
            return null;
        }

        $lead['decrypted_notes'] = '';
        if (!empty($lead['internal_notes_encrypted'])) {
            try {
                $lead['decrypted_notes'] = Crypto::decrypt((string) $lead['internal_notes_encrypted']);
            } catch (Throwable) {
                $lead['decrypted_notes'] = '[Unable to decrypt notes — verify APP_ENCRYPTION_KEY]';
            }
        }

        $lead['extension'] = match ($lead['lead_type']) {
            'contact_enquiry' => Database::fetchOne('SELECT * FROM contact_enquiries WHERE lead_id = :id', [':id' => $id]),
            'quote_request' => Database::fetchOne('SELECT * FROM quote_requests WHERE lead_id = :id', [':id' => $id]),
            'consultation_booking' => Database::fetchOne('SELECT * FROM consultation_bookings WHERE lead_id = :id', [':id' => $id]),
            'course_enquiry' => Database::fetchOne('SELECT ce.*, c.title AS course_title FROM course_enquiries ce LEFT JOIN courses c ON c.id = ce.course_id WHERE ce.lead_id = :id', [':id' => $id]),
            'employer_enquiry' => Database::fetchOne('SELECT * FROM employer_enquiries WHERE lead_id = :id', [':id' => $id]),
            default => null,
        };

        return $lead;
    }

    public static function updateStatusAndNotes(int $id, string $status, ?int $assignedTo, ?string $notes): void
    {
        $encryptedNotes = ($notes !== null && trim($notes) !== '') ? Crypto::encrypt(trim($notes)) : null;
        Database::execute(
            'UPDATE leads SET status = :st, assigned_to = :at, internal_notes_encrypted = :notes WHERE id = :id',
            [
                ':st' => $status,
                ':at' => $assignedTo,
                ':notes' => $encryptedNotes,
                ':id' => $id,
            ]
        );
    }

    /** @return array<int, array<string, mixed>> */
    public static function exportAll(string $leadType = '', string $status = ''): array
    {
        $where = 'WHERE deleted_at IS NULL';
        $params = [];
        if ($leadType !== '') {
            $where .= ' AND lead_type = :lt';
            $params[':lt'] = $leadType;
        }
        if ($status !== '') {
            $where .= ' AND status = :st';
            $params[':st'] = $status;
        }
        return Database::fetchAll(
            "SELECT reference_code, lead_type, division, full_name, email, phone, company, country_region, service_interest, budget_range, timeline, subject, status, created_at FROM leads {$where} ORDER BY created_at DESC",
            $params
        );
    }

    /** @return array<string, int> */
    public static function dashboardCounts(): array
    {
        return [
            'total_leads' => (int) Database::fetchColumn('SELECT COUNT(*) FROM leads WHERE deleted_at IS NULL'),
            'new_leads' => (int) Database::fetchColumn("SELECT COUNT(*) FROM leads WHERE status = 'new' AND deleted_at IS NULL"),
            'quote_requests' => (int) Database::fetchColumn("SELECT COUNT(*) FROM leads WHERE lead_type = 'quote_request' AND deleted_at IS NULL"),
            'course_enquiries' => (int) Database::fetchColumn("SELECT COUNT(*) FROM leads WHERE lead_type = 'course_enquiry' AND deleted_at IS NULL"),
            'employer_enquiries' => (int) Database::fetchColumn("SELECT COUNT(*) FROM leads WHERE lead_type = 'employer_enquiry' AND deleted_at IS NULL"),
            'job_applications' => (int) Database::fetchColumn('SELECT COUNT(*) FROM job_applications WHERE deleted_at IS NULL'),
            'internship_applications' => (int) Database::fetchColumn('SELECT COUNT(*) FROM internship_applications WHERE deleted_at IS NULL'),
            'newsletter_subscribers' => (int) Database::fetchColumn("SELECT COUNT(*) FROM newsletter_subscribers WHERE status = 'subscribed'"),
        ];
    }
}
