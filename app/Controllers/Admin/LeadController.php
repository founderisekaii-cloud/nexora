<?php

declare(strict_types=1);

namespace Nexora\Controllers\Admin;

use Nexora\Core\Auth;
use Nexora\Core\Controller;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;
use Nexora\Core\Validator;
use Nexora\Models\AuditLog;
use Nexora\Models\Lead;
use Nexora\Models\User;

/**
 * Admin Lead, Contact, Quote, Consultation, and Employer Enquiry management.
 */
final class LeadController extends Controller
{
    public function index(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $type = trim((string) $request->query('type', ''));
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $pagination = Lead::paginate($page, 20, $type, $status, $search);

        return $this->adminView($request, 'admin/leads/index', [
            'pagination' => $pagination,
            'leads' => $pagination['items'],
            'filterType' => $type,
            'filterStatus' => $status,
            'searchQuery' => $search,
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Leads & Enquiries | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function show(Request $request): Response
    {
        $id = (int) $request->param('id');
        $lead = Lead::findDetailed($id);
        if ($lead === null) {
            Session::flash('admin_error', 'Lead record not found.');
            return Response::redirect('/admin/leads');
        }

        $users = User::allWithRoles();

        return $this->adminView($request, 'admin/leads/view', [
            'lead' => $lead,
            'users' => $users,
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Lead ' . $lead['reference_code'] . ' | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function update(Request $request): Response
    {
        $id = (int) $request->param('id');
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'status' => 'required|in:new,in_review,contacted,qualified,proposal_sent,won,closed,spam',
            'assigned_to' => 'integer',
            'internal_notes' => 'max:5000',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect('/admin/leads/' . $id);
        }

        $d = $v->validated();
        $assignedTo = !empty($d['assigned_to']) ? (int) $d['assigned_to'] : null;
        Lead::updateStatusAndNotes($id, (string) $d['status'], $assignedTo, $d['internal_notes']);
        AuditLog::record(Auth::id(), 'lead.updated', 'lead', (string) $id, ['status' => $d['status']]);

        Session::flash('admin_success', 'Lead updated securely.');
        return Response::redirect('/admin/leads/' . $id);
    }

    public function exportCsv(Request $request): Response
    {
        $type = trim((string) $request->query('type', ''));
        $status = trim((string) $request->query('status', ''));
        $rows = Lead::exportAll($type, $status);

        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['Reference', 'Type', 'Division', 'Name', 'Email', 'Phone', 'Company', 'Region', 'Interest', 'Budget', 'Timeline', 'Subject', 'Status', 'Created At']);
        foreach ($rows as $r) {
            // Neutralize CSV formula injection (Excel/Sheets =, +, -, @)
            $safeRow = array_map(static function (mixed $v): string {
                $s = (string) ($v ?? '');
                if ($s !== '' && in_array($s[0], ['=', '+', '-', '@'], true)) {
                    return "'" . $s;
                }
                return $s;
            }, array_values($r));
            fputcsv($out, $safeRow);
        }
        rewind($out);
        $csv = (string) stream_get_contents($out);
        fclose($out);

        AuditLog::record(Auth::id(), 'lead.exported_csv', 'lead', null, ['count' => count($rows)]);
        return Response::csv('nexora-leads-' . date('Ymd-His') . '.csv', $csv);
    }
}
