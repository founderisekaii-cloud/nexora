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
use Nexora\Models\Redirect;
use Nexora\Models\SeoMeta;

/**
 * Admin SEO Metadata and 301/302 Redirects management.
 */
final class SeoAdminController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->adminView($request, 'admin/seo/index', [
            'entries' => SeoMeta::allEntries(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'SEO Metadata | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function save(Request $request): Response
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'route_pattern' => 'required|min:1|max:240',
            'seo_title' => 'required|min:3|max:175',
            'meta_description' => 'required|min:10|max:315',
            'canonical_url' => 'url',
            'og_image' => 'max:450',
            'focus_topic' => 'max:140',
            'robots_directive' => 'required|max:95',
            'schema_type' => 'required|max:75',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect('/admin/seo');
        }

        $d = $v->validated();
        $route = Request::normalizePath((string) $d['route_pattern']);
        SeoMeta::upsertByRoute($route, $d, Auth::id());
        AuditLog::record(Auth::id(), 'seo.upserted', 'seo_metadata', $route);

        Session::flash('admin_success', 'SEO metadata saved for ' . $route);
        return Response::redirect('/admin/seo');
    }

    public function redirects(Request $request): Response
    {
        return $this->adminView($request, 'admin/seo/redirects', [
            'redirects' => Redirect::all(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Redirects | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function saveRedirect(Request $request): Response
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'source_path' => 'required|min:2|max:240',
            'target_url' => 'required|min:1|max:480',
            'status_code' => 'required|in:301,302,307,308',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect('/admin/seo/redirects');
        }

        $d = $v->validated();
        $src = Request::normalizePath((string) $d['source_path']);
        Database::insert('redirects', [
            'source_path' => $src,
            'target_url' => $d['target_url'],
            'status_code' => (int) $d['status_code'],
            'is_active' => 1,
        ]);
        AuditLog::record(Auth::id(), 'redirect.created', 'redirect', $src);
        Session::flash('admin_success', 'Redirect rule added.');
        return Response::redirect('/admin/seo/redirects');
    }

    public function deleteRedirect(Request $request): Response
    {
        $id = (int) $request->param('id');
        Redirect::deleteById($id);
        AuditLog::record(Auth::id(), 'redirect.deleted', 'redirect', (string) $id);
        Session::flash('admin_success', 'Redirect deleted.');
        return Response::redirect('/admin/seo/redirects');
    }
}
