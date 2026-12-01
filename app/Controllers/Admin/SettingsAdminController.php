<?php

declare(strict_types=1);

namespace Nexora\Controllers\Admin;

use Nexora\Core\Auth;
use Nexora\Core\Controller;
use Nexora\Core\Database;
use Nexora\Core\Mailer;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;
use Nexora\Models\AuditLog;
use Nexora\Models\Setting;
use Nexora\Services\BackupService;

/**
 * Admin Website Settings, Email/SMTP Configuration, Logs, and Database Backups.
 */
final class SettingsAdminController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->adminView($request, 'admin/settings/index', [
            'settings' => Setting::allGrouped(false),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Website Settings | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function save(Request $request): Response
    {
        $uid = Auth::id();
        $fields = [
            'company' => ['legal_name', 'short_name', 'tagline', 'cin_placeholder', 'registered_address', 'delivery_regions'],
            'contact' => ['primary_phone', 'whatsapp_number', 'whatsapp_default_message', 'google_business_profile_url'],
            'analytics' => ['ga4_id', 'gtm_id', 'gsc_verification', 'clarity_id', 'meta_pixel_id'],
            'security' => ['captcha_provider', 'captcha_site_key'],
            'social' => ['linkedin_url', 'github_url', 'x_url'],
        ];

        foreach ($fields as $group => $keys) {
            foreach ($keys as $key) {
                $val = $request->post("{$group}__{$key}");
                if ($val !== null) {
                    Setting::set($group, $key, trim((string) $val), false, $uid);
                }
            }
        }

        AuditLog::record($uid, 'settings.updated', 'website_settings');
        Session::flash('admin_success', 'Website settings updated successfully.');
        return Response::redirect('/admin/settings');
    }

    public function email(Request $request): Response
    {
        return $this->adminView($request, 'admin/settings/email', [
            'settings' => Setting::allGrouped(false),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Email Configuration | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function saveEmail(Request $request): Response
    {
        $uid = Auth::id();
        $plainKeys = ['info_email', 'sales_email', 'hr_email', 'careers_email', 'training_email', 'support_email', 'smtp_host', 'smtp_port', 'smtp_encryption', 'smtp_username', 'from_name'];

        foreach ($plainKeys as $key) {
            $val = $request->post($key);
            if ($val !== null) {
                Setting::set('email', $key, trim((string) $val), false, $uid);
            }
        }

        $smtpPass = (string) $request->post('smtp_password', '');
        if ($smtpPass !== '' && $smtpPass !== '********') {
            Setting::set('email', 'smtp_password', $smtpPass, true, $uid);
        }

        AuditLog::record($uid, 'email_settings.updated', 'website_settings');

        if ($request->post('send_test') === '1') {
            $to = Setting::get('email', 'info_email');
            $ok = Mailer::send($to, 'Nexora SMTP Configuration Test', '<p>This is a test notification from Nexora Admin.</p>', '', 'smtp_test');
            Session::flash($ok ? 'admin_success' : 'admin_error', $ok ? "Settings saved & test email sent to {$to}." : 'Settings saved, but SMTP test delivery failed. Check Email Logs.');
        } else {
            Session::flash('admin_success', 'Email configuration saved securely.');
        }

        return Response::redirect('/admin/email-settings');
    }

    public function auditLogs(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $search = trim((string) $request->query('q', ''));
        $pagination = AuditLog::paginate($page, 25, $search);

        return $this->adminView($request, 'admin/logs/audit', [
            'pagination' => $pagination,
            'logs' => $pagination['items'],
            'searchQuery' => $search,
            'seoOverride' => ['seo_title' => 'Audit Logs | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function emailLogs(Request $request): Response
    {
        $logs = Database::fetchAll('SELECT * FROM email_logs ORDER BY id DESC LIMIT 100');
        return $this->adminView($request, 'admin/logs/emails', [
            'logs' => $logs,
            'seoOverride' => ['seo_title' => 'Email Logs | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function backups(Request $request): Response
    {
        return $this->adminView($request, 'admin/settings/backup', [
            'backups' => BackupService::listBackups(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Database Backups | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function createBackup(Request $request): Response
    {
        try {
            $file = BackupService::createSqlBackup();
            AuditLog::record(Auth::id(), 'backup.created', 'backup', $file);
            Session::flash('admin_success', 'Database backup created: ' . $file);
        } catch (\Throwable $e) {
            Session::flash('admin_error', 'Backup failed: ' . $e->getMessage());
        }
        return Response::redirect('/admin/backups');
    }
}
