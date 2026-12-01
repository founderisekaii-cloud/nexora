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
use Nexora\Models\Course;
use Nexora\Models\Lead;

/**
 * Admin management for Nexora Academy courses and student enquiries.
 */
final class AcademyAdminController extends Controller
{
    public function courses(Request $request): Response
    {
        $courses = Course::allForAdmin();
        $enquiries = Lead::paginate(1, 15, 'course_enquiry')['items'];

        return $this->adminView($request, 'admin/academy/courses', [
            'courses' => $courses,
            'enquiries' => $enquiries,
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Academy Courses | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function form(Request $request): Response
    {
        $id = (int) $request->param('id');
        $course = $id > 0 ? Course::find($id) : null;

        return $this->adminView($request, 'admin/academy/course-form', [
            'course' => $course,
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => ($course ? 'Edit Course' : 'New Course') . ' | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function save(Request $request): Response
    {
        $id = (int) $request->post('id', 0);
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'title' => 'required|min:3|max:190',
            'slug' => 'required|slug|max:155',
            'category' => 'required|min:2|max:95',
            'level' => 'required|in:Beginner,Intermediate,Advanced,All Levels',
            'delivery_mode' => 'required|max:115',
            'duration' => 'required|max:75',
            'schedule_info' => 'max:140',
            'fee_display' => 'max:95',
            'summary' => 'required|min:10|max:2000',
            'prerequisites' => 'max:250',
            'status' => 'required|in:draft,published,archived',
            'sort_order' => 'integer',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect($id > 0 ? "/admin/academy/courses/{$id}/edit" : '/admin/academy/courses/new');
        }

        $d = $v->validated();
        $syllabusLines = array_values(array_filter(array_map('trim', explode("\n", (string) $request->post('syllabus_text', '')))));
        $outcomesLines = array_values(array_filter(array_map('trim', explode("\n", (string) $request->post('outcomes_text', '')))));

        $payload = [
            'slug' => $d['slug'],
            'title' => $d['title'],
            'category' => $d['category'],
            'level' => $d['level'],
            'delivery_mode' => $d['delivery_mode'],
            'duration' => $d['duration'],
            'schedule_info' => $d['schedule_info'],
            'fee_display' => $d['fee_display'],
            'summary' => $d['summary'],
            'syllabus_json' => json_encode($syllabusLines, JSON_UNESCAPED_UNICODE),
            'outcomes_json' => json_encode($outcomesLines, JSON_UNESCAPED_UNICODE),
            'prerequisites' => $d['prerequisites'],
            'is_featured' => $request->post('is_featured') ? 1 : 0,
            'status' => $d['status'],
            'sort_order' => (int) ($d['sort_order'] ?? 0),
        ];

        if ($id > 0) {
            Course::updateById($id, $payload);
            AuditLog::record(Auth::id(), 'course.updated', 'course', (string) $id);
            Session::flash('admin_success', 'Course updated.');
        } else {
            $newId = Database::insert('courses', $payload);
            AuditLog::record(Auth::id(), 'course.created', 'course', (string) $newId);
            Session::flash('admin_success', 'Course created.');
        }

        return Response::redirect('/admin/academy/courses');
    }
}
