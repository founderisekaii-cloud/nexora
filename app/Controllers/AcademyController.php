<?php

declare(strict_types=1);

namespace Nexora\Controllers;

use Nexora\Core\Controller;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\View;
use Nexora\Models\Course;

/**
 * Nexora Academy: hub, course catalog, course detail, corporate training, internships.
 */
final class AcademyController extends Controller
{
    public function index(Request $request): Response
    {
        $courses = Course::published();
        return $this->view($request, 'pages/academy/index', [
            'courses' => $courses,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Nexora Academy', 'url' => '/academy'],
            ],
        ]);
    }

    public function courses(Request $request): Response
    {
        $category = trim((string) $request->query('category', ''));
        $courses = Course::published($category);
        $categories = Course::categories();

        return $this->view($request, 'pages/academy/courses', [
            'courses' => $courses,
            'categories' => $categories,
            'activeCategory' => $category,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Nexora Academy', 'url' => '/academy'],
                ['label' => 'Courses', 'url' => '/academy/courses'],
            ],
            'seoOverride' => [
                'seo_title' => 'Technical Training Courses | Nexora Academy',
                'meta_description' => 'Explore industry-aligned courses in Full-Stack Development, Python, Java, AI & ML, Data Science, Cloud & DevOps, and Software Testing at Nexora Academy.',
            ],
        ]);
    }

    public function courseDetail(Request $request): Response
    {
        $slug = $request->param('slug');
        $course = Course::findPublishedBySlug($slug);
        if ($course === null) {
            return $this->notFound($request, 'Course Not Found');
        }

        return $this->view($request, 'pages/academy/course-detail', [
            'course' => $course,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Nexora Academy', 'url' => '/academy'],
                ['label' => 'Courses', 'url' => '/academy/courses'],
                ['label' => (string) $course['title'], 'url' => '/academy/courses/' . $course['slug']],
            ],
            'seoOverride' => [
                'seo_title' => $course['title'] . ' | Nexora Academy',
                'meta_description' => $course['summary'],
                'schema_type' => 'Course',
            ],
        ]);
    }

    public function corporateTraining(Request $request): Response
    {
        return $this->view($request, 'pages/academy/corporate-training', [
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Nexora Academy', 'url' => '/academy'],
                ['label' => 'Corporate Training', 'url' => '/academy/corporate-training'],
            ],
            'seoOverride' => [
                'seo_title' => 'Corporate IT Training & Upskilling | Nexora Academy',
                'meta_description' => 'Customized corporate engineering bootcamps in Full-Stack, AI/ML, Cloud, DevOps, Cybersecurity, and QA automation for teams across India, UAE, and Europe.',
            ],
        ]);
    }

    public function internships(Request $request): Response
    {
        return $this->view($request, 'pages/academy/internships', [
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Nexora Academy', 'url' => '/academy'],
                ['label' => 'Internships', 'url' => '/academy/internships'],
            ],
            'seoOverride' => [
                'seo_title' => 'Industrial Training & Tech Internships | Nexora Academy',
                'meta_description' => 'Apply for project-based technical internships and industrial training programs at Nexora Technologies.',
            ],
        ]);
    }
}
