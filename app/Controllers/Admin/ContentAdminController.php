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
use Nexora\Models\BlogPost;
use Nexora\Models\PortfolioItem;
use Nexora\Models\ServicePage;

/**
 * Admin CMS management for Blog Posts, Portfolio Projects, and Service Pages.
 */
final class ContentAdminController extends Controller
{
    public function blog(Request $request): Response
    {
        return $this->adminView($request, 'admin/content/blog', [
            'posts' => BlogPost::allForAdmin(),
            'categories' => BlogPost::categories(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Blog Management | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function blogForm(Request $request): Response
    {
        $id = (int) $request->param('id');
        return $this->adminView($request, 'admin/content/blog-form', [
            'post' => $id > 0 ? BlogPost::find($id) : null,
            'categories' => BlogPost::categories(),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Edit Blog Article | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function saveBlog(Request $request): Response
    {
        $id = (int) $request->post('id', 0);
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'title' => 'required|min:4|max:210',
            'slug' => 'required|slug|max:175',
            'category_id' => 'integer',
            'excerpt' => 'required|min:10|max:600',
            'content_html' => 'required|min:20',
            'reading_time_minutes' => 'integer',
            'status' => 'required|in:draft,published,archived',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect($id > 0 ? "/admin/content/blog/{$id}/edit" : '/admin/content/blog/new');
        }

        $d = $v->validated();
        $tags = array_values(array_filter(array_map('trim', explode(',', (string) $request->post('tags_csv', '')))));

        $payload = [
            'category_id' => !empty($d['category_id']) ? (int) $d['category_id'] : null,
            'author_id' => Auth::id(),
            'slug' => $d['slug'],
            'title' => $d['title'],
            'excerpt' => $d['excerpt'],
            'content_html' => $d['content_html'],
            'reading_time_minutes' => max(1, (int) ($d['reading_time_minutes'] ?? 4)),
            'tags_json' => json_encode($tags, JSON_UNESCAPED_UNICODE),
            'status' => $d['status'],
            'is_featured' => $request->post('is_featured') ? 1 : 0,
            'published_at' => $d['status'] === 'published' ? date('Y-m-d H:i:s') : null,
        ];

        if ($id > 0) {
            BlogPost::updateById($id, $payload);
            AuditLog::record(Auth::id(), 'blog.updated', 'blog_post', (string) $id);
            Session::flash('admin_success', 'Blog post updated.');
        } else {
            $newId = Database::insert('blog_posts', $payload);
            AuditLog::record(Auth::id(), 'blog.created', 'blog_post', (string) $newId);
            Session::flash('admin_success', 'Blog post created.');
        }

        return Response::redirect('/admin/content/blog');
    }

    public function portfolio(Request $request): Response
    {
        return $this->adminView($request, 'admin/content/portfolio', [
            'items' => PortfolioItem::allForAdmin(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Portfolio Management | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function portfolioForm(Request $request): Response
    {
        $id = (int) $request->param('id');
        return $this->adminView($request, 'admin/content/portfolio-form', [
            'item' => $id > 0 ? PortfolioItem::find($id) : null,
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Edit Portfolio Project | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function savePortfolio(Request $request): Response
    {
        $id = (int) $request->post('id', 0);
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'title' => 'required|min:3|max:210',
            'slug' => 'required|slug|max:175',
            'division' => 'required|in:it_solutions,consulting,academy,talent_solutions',
            'industry' => 'required|max:115',
            'client_label' => 'required|max:175',
            'summary' => 'required|min:10|max:1500',
            'status' => 'required|in:draft,published,archived',
            'sort_order' => 'integer',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect($id > 0 ? "/admin/content/portfolio/{$id}/edit" : '/admin/content/portfolio/new');
        }

        $d = $v->validated();
        $tech = array_values(array_filter(array_map('trim', explode(',', (string) $request->post('tech_csv', '')))));
        $deliv = array_values(array_filter(array_map('trim', explode("\n", (string) $request->post('deliverables_text', '')))));

        $payload = [
            'slug' => $d['slug'],
            'title' => $d['title'],
            'division' => $d['division'],
            'industry' => $d['industry'],
            'client_label' => $d['client_label'],
            'summary' => $d['summary'],
            'challenge_html' => (string) $request->post('challenge_html', ''),
            'solution_html' => (string) $request->post('solution_html', ''),
            'impact_html' => (string) $request->post('impact_html', ''),
            'tech_stack_json' => json_encode($tech, JSON_UNESCAPED_UNICODE),
            'deliverables_json' => json_encode($deliv, JSON_UNESCAPED_UNICODE),
            'is_case_study' => $request->post('is_case_study') ? 1 : 0,
            'is_featured' => $request->post('is_featured') ? 1 : 0,
            'status' => $d['status'],
            'sort_order' => (int) ($d['sort_order'] ?? 0),
        ];

        if ($id > 0) {
            PortfolioItem::updateById($id, $payload);
            AuditLog::record(Auth::id(), 'portfolio.updated', 'portfolio_project', (string) $id);
            Session::flash('admin_success', 'Portfolio item updated.');
        } else {
            $newId = Database::insert('portfolio_projects', $payload);
            AuditLog::record(Auth::id(), 'portfolio.created', 'portfolio_project', (string) $newId);
            Session::flash('admin_success', 'Portfolio item created.');
        }

        return Response::redirect('/admin/content/portfolio');
    }

    public function services(Request $request): Response
    {
        return $this->adminView($request, 'admin/content/services', [
            'services' => ServicePage::allForAdmin(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Service Pages | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function serviceForm(Request $request): Response
    {
        $id = (int) $request->param('id');
        $service = $id > 0 ? ServicePage::find($id) : null;
        if ($service === null) {
            Session::flash('admin_error', 'Service page not found.');
            return Response::redirect('/admin/content/services');
        }

        return $this->adminView($request, 'admin/content/service-form', [
            'service' => $service,
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Edit Service Page | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function saveService(Request $request): Response
    {
        $id = (int) $request->post('id', 0);
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'title' => 'required|min:3|max:190',
            'subtitle' => 'required|min:5|max:250',
            'hero_summary' => 'required|min:10|max:2000',
            'overview_html' => 'required|min:10',
            'cta_heading' => 'max:190',
            'cta_text' => 'max:250',
            'status' => 'required|in:draft,published',
        ]);

        if (!$ok || $id <= 0) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect('/admin/content/services');
        }

        $d = $v->validated();
        ServicePage::updateById($id, [
            'title' => $d['title'],
            'subtitle' => $d['subtitle'],
            'hero_summary' => $d['hero_summary'],
            'overview_html' => $d['overview_html'],
            'cta_heading' => $d['cta_heading'],
            'cta_text' => $d['cta_text'],
            'status' => $d['status'],
            'is_featured' => $request->post('is_featured') ? 1 : 0,
        ]);

        AuditLog::record(Auth::id(), 'service_page.updated', 'service_page', (string) $id);
        Session::flash('admin_success', 'Service landing page updated.');
        return Response::redirect('/admin/content/services');
    }
}
