<?php

declare(strict_types=1);

namespace Nexora\Controllers\Admin;

use Nexora\Core\Auth;
use Nexora\Core\Controller;
use Nexora\Core\Database;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;
use Nexora\Core\Validator;
use Nexora\Models\AuditLog;
use Nexora\Models\JobListing;
use Nexora\Models\Lead;

/**
 * Admin Talent Solutions: Job Vacancies, Job Applications, Internships, Employer Enquiries, and Resume downloads.
 */
final class TalentAdminController extends Controller
{
    public function jobs(Request $request): Response
    {
        $jobs = JobListing::allForAdmin();
        return $this->adminView($request, 'admin/talent/jobs', [
            'jobs' => $jobs,
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Job Listings | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function saveJob(Request $request): Response
    {
        $id = (int) $request->post('id', 0);
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'title' => 'required|min:3|max:190',
            'slug' => 'required|slug|max:155',
            'department' => 'required|max:110',
            'division' => 'required|in:it_solutions,consulting,academy,talent_solutions,corporate',
            'employment_type' => 'required|in:Full-time,Part-time,Contract,Internship',
            'work_mode' => 'required|in:On-site,Hybrid,Remote',
            'location' => 'required|max:140',
            'experience_range' => 'required|max:75',
            'summary' => 'required|min:10|max:2500',
            'salary_display' => 'max:110',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect('/admin/talent/jobs');
        }

        $d = $v->validated();
        $resp = array_values(array_filter(array_map('trim', explode("\n", (string) $request->post('responsibilities_text', '')))));
        $req = array_values(array_filter(array_map('trim', explode("\n", (string) $request->post('requirements_text', '')))));

        $payload = [
            'slug' => $d['slug'],
            'title' => $d['title'],
            'department' => $d['department'],
            'division' => $d['division'],
            'employment_type' => $d['employment_type'],
            'work_mode' => $d['work_mode'],
            'location' => $d['location'],
            'experience_range' => $d['experience_range'],
            'summary' => $d['summary'],
            'responsibilities_json' => json_encode($resp, JSON_UNESCAPED_UNICODE),
            'requirements_json' => json_encode($req, JSON_UNESCAPED_UNICODE),
            'salary_display' => $d['salary_display'],
            'is_active' => $request->post('is_active') ? 1 : 0,
            'is_featured' => $request->post('is_featured') ? 1 : 0,
        ];

        if ($id > 0) {
            JobListing::updateById($id, $payload);
            AuditLog::record(Auth::id(), 'job.updated', 'job_listing', (string) $id);
            Session::flash('admin_success', 'Job listing updated.');
        } else {
            $newId = Database::insert('job_listings', $payload);
            AuditLog::record(Auth::id(), 'job.created', 'job_listing', (string) $newId);
            Session::flash('admin_success', 'Job listing created.');
        }

        return Response::redirect('/admin/talent/jobs');
    }

    public function applications(Request $request): Response
    {
        $tab = (string) $request->query('tab', 'jobs');
        $page = max(1, (int) $request->query('page', 1));
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $jobApps = JobListing::paginateApplications($tab === 'jobs' ? $page : 1, 15, $tab === 'jobs' ? $status : '', $tab === 'jobs' ? $search : '');
        $internApps = JobListing::paginateInternships($tab === 'internships' ? $page : 1, 15, $tab === 'internships' ? $status : '', $tab === 'internships' ? $search : '');
        $employerEnq = Lead::paginate($tab === 'employers' ? $page : 1, 15, 'employer_enquiry', $tab === 'employers' ? $status : '', $tab === 'employers' ? $search : '');

        return $this->adminView($request, 'admin/talent/applications', [
            'tab' => $tab,
            'jobApps' => $jobApps,
            'internApps' => $internApps,
            'employerEnq' => $employerEnq,
            'statusFilter' => $status,
            'searchQuery' => $search,
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Applications & Recruitment | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function updateApplicationStatus(Request $request): Response
    {
        $kind = (string) $request->post('kind', 'job');
        $id = (int) $request->post('id', 0);
        $status = (string) $request->post('status', '');

        if ($kind === 'internship') {
            $allowed = ['received', 'shortlisted', 'interviewing', 'offered', 'rejected', 'archived'];
            if (in_array($status, $allowed, true)) {
                Database::execute('UPDATE internship_applications SET status = :s WHERE id = :id', [':s' => $status, ':id' => $id]);
                AuditLog::record(Auth::id(), 'internship.status_updated', 'internship_application', (string) $id, ['status' => $status]);
            }
            return Response::redirect('/admin/talent/applications?tab=internships');
        }

        $allowed = ['received', 'screening', 'shortlisted', 'interviewing', 'offered', 'hired', 'rejected', 'archived'];
        if (in_array($status, $allowed, true)) {
            Database::execute('UPDATE job_applications SET status = :s WHERE id = :id', [':s' => $status, ':id' => $id]);
            AuditLog::record(Auth::id(), 'job_application.status_updated', 'job_application', (string) $id, ['status' => $status]);
        }
        return Response::redirect('/admin/talent/applications?tab=jobs');
    }

    public function downloadResume(Request $request): Response
    {
        $uuid = $request->param('uuid');
        $media = Database::fetchOne(
            "SELECT * FROM media_files WHERE uuid = :u AND category = 'resume' LIMIT 1",
            [':u' => $uuid]
        );
        if ($media === null) {
            return Response::text('Resume file not found.', 404);
        }

        $relative = ltrim((string) $media['disk_path'], '/');
        $fullPath = realpath(APP_ROOT . DIRECTORY_SEPARATOR . $relative);
        $allowedRoot = realpath((defined('STORAGE_ROOT') ? STORAGE_ROOT : APP_ROOT . '/storage') . '/uploads/resumes');

        if ($fullPath === false || $allowedRoot === false || !str_starts_with($fullPath, $allowedRoot) || !is_file($fullPath)) {
            return Response::text('File unavailable on disk.', 404);
        }

        AuditLog::record(Auth::id(), 'resume.downloaded', 'media_file', (string) $media['id']);
        $bytes = (string) file_get_contents($fullPath);
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) $media['original_name']) ?: 'resume.pdf';

        return (new Response($bytes, 200, [
            'Content-Type' => (string) $media['mime_type'],
            'Content-Disposition' => 'attachment; filename="' . $safeName . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]));
    }
}
