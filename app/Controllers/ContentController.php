<?php

declare(strict_types=1);

namespace Nexora\Controllers;

use Nexora\Core\Controller;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\View;
use Nexora\Models\BlogPost;
use Nexora\Models\PortfolioItem;

/**
 * Portfolio, Case Studies, and Technical Blog controller.
 */
final class ContentController extends Controller
{
    public function portfolio(Request $request): Response
    {
        $items = PortfolioItem::published(false);
        return $this->view($request, 'pages/portfolio/index', [
            'items' => $items,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Portfolio', 'url' => '/portfolio'],
            ],
            'seoOverride' => [
                'seo_title' => 'Portfolio & Solution Blueprints | Nexora Technologies',
                'meta_description' => 'Explore Nexora Technologies software, AI, and cloud architecture blueprints and engineering capabilities.',
            ],
        ]);
    }

    public function caseStudies(Request $request): Response
    {
        $items = PortfolioItem::published(true);
        return $this->view($request, 'pages/portfolio/case-studies', [
            'items' => $items,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Case Studies', 'url' => '/case-studies'],
            ],
            'seoOverride' => [
                'seo_title' => 'Case Studies & Technical Blueprints | Nexora Technologies',
                'meta_description' => 'Structured architecture case studies and engineering breakdowns from Nexora Technologies.',
            ],
        ]);
    }

    public function caseStudyDetail(Request $request): Response
    {
        $slug = $request->param('slug');
        $item = PortfolioItem::findPublishedBySlug($slug);
        if ($item === null) {
            return $this->notFound($request, 'Case Study Not Found');
        }

        return $this->view($request, 'pages/portfolio/detail', [
            'item' => $item,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Case Studies', 'url' => '/case-studies'],
                ['label' => (string) $item['title'], 'url' => '/case-studies/' . $item['slug']],
            ],
            'seoOverride' => [
                'seo_title' => $item['title'] . ' | Nexora Technologies',
                'meta_description' => $item['summary'],
            ],
        ]);
    }

    public function blog(Request $request): Response
    {
        $page = max(1, (int) $request->query('page', 1));
        $category = trim((string) $request->query('category', ''));
        $search = trim((string) $request->query('q', ''));

        $result = BlogPost::paginatePublished($page, 9, $category, $search);
        $categories = BlogPost::categories();

        return $this->view($request, 'pages/blog/index', [
            'pagination' => $result,
            'posts' => $result['items'],
            'categories' => $categories,
            'activeCategory' => $category,
            'searchQuery' => $search,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Blog & Insights', 'url' => '/blog'],
            ],
            'seoOverride' => [
                'seo_title' => 'Technology Blog & Engineering Insights | Nexora Technologies',
                'meta_description' => 'Technical articles on software architecture, AI/ML engineering, Cloud & DevOps, cybersecurity, and tech careers from Nexora Technologies.',
            ],
        ]);
    }

    public function blogPost(Request $request): Response
    {
        $slug = $request->param('slug');
        $post = BlogPost::findPublishedBySlug($slug);
        if ($post === null) {
            return $this->notFound($request, 'Article Not Found');
        }

        return $this->view($request, 'pages/blog/post', [
            'post' => $post,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Blog', 'url' => '/blog'],
                ['label' => (string) $post['title'], 'url' => '/blog/' . $post['slug']],
            ],
            'seoOverride' => [
                'seo_title' => $post['title'] . ' | Nexora Blog',
                'meta_description' => $post['excerpt'],
                'schema_type' => 'Article',
            ],
        ]);
    }
}
