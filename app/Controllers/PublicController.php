<?php

declare(strict_types=1);

namespace Nexora\Controllers;

use Nexora\Core\Controller;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Models\BlogPost;
use Nexora\Models\Course;
use Nexora\Models\PortfolioItem;
use Nexora\Models\ServicePage;
use Nexora\Models\Testimonial;

/**
 * Core corporate, about, team, contact, and legal pages controller.
 */
final class PublicController extends Controller
{
    public function home(Request $request): Response
    {
        $services = ServicePage::published();
        $featuredProjects = PortfolioItem::published(false, true);
        $courses = Course::published('', true);
        $posts = BlogPost::paginatePublished(1, 3)['items'];
        $testimonials = Testimonial::publishedVerified();

        $homeFaqs = [
            [
                'q' => 'What services does Nexora Technologies Private Limited provide?',
                'a' => 'Nexora operates four specialized divisions: Nexora IT Solutions (web, mobile, custom software, AI/ML, Generative AI, Cloud & DevOps, cybersecurity, QA, and IT AMC), Nexora Consulting (IT strategy, architecture, and digital transformation), Nexora Academy (technical training and internships), and Nexora Talent Solutions (IT recruitment and staffing).',
            ],
            [
                'q' => 'Which locations and markets does Nexora serve?',
                'a' => 'We support clients across Navi Mumbai, Mumbai, Thane, Pune, and other Indian cities, as well as international engagements across the UAE, Middle East, Europe, and global remote delivery.',
            ],
            [
                'q' => 'How do we start a software project or request a quotation?',
                'a' => 'Use our "Discuss Your Project" or "Request a Quotation" forms, book a technical consultation, or message us via WhatsApp. We review requirements and provide a structured scope, timeline, and estimate.',
            ],
            [
                'q' => 'Does Nexora provide post-launch support and Annual Maintenance Contracts (AMC)?',
                'a' => 'Yes. We provide SLA-backed website/application maintenance, security patching, cloud monitoring, and IT infrastructure/endpoint AMC packages.',
            ],
        ];

        return $this->view($request, 'pages/home', [
            'services' => array_slice($services, 0, 8),
            'allServices' => $services,
            'featuredProjects' => array_slice($featuredProjects, 0, 3),
            'featuredCourses' => array_slice($courses, 0, 4),
            'latestPosts' => $posts,
            'testimonials' => $testimonials,
            'faqs' => $homeFaqs,
        ]);
    }

    public function about(Request $request): Response
    {
        return $this->view($request, 'pages/about', [
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'About Us', 'url' => '/about-us'],
            ],
        ]);
    }

    public function team(Request $request): Response
    {
        return $this->view($request, 'pages/team', [
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'About Us', 'url' => '/about-us'],
                ['label' => 'Our Team', 'url' => '/our-team'],
            ],
            'seoOverride' => [
                'seo_title' => 'Our Leadership & Team | Nexora Technologies Private Limited',
                'meta_description' => 'Meet the engineering, consulting, training, and talent leadership roles at Nexora Technologies Private Limited.',
            ],
        ]);
    }

    public function contact(Request $request): Response
    {
        $services = ServicePage::published();
        return $this->view($request, 'pages/contact', [
            'services' => $services,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Contact Us', 'url' => '/contact-us'],
            ],
        ]);
    }

    public function privacy(Request $request): Response
    {
        return $this->legalView($request, 'legal/privacy', 'Privacy Policy', '/privacy-policy');
    }

    public function terms(Request $request): Response
    {
        return $this->legalView($request, 'legal/terms', 'Terms and Conditions', '/terms-and-conditions');
    }

    public function cookies(Request $request): Response
    {
        return $this->legalView($request, 'legal/cookies', 'Cookie Policy', '/cookie-policy');
    }

    public function refund(Request $request): Response
    {
        return $this->legalView($request, 'legal/refund', 'Refund & Cancellation Policy', '/refund-policy');
    }

    public function disclaimer(Request $request): Response
    {
        return $this->legalView($request, 'legal/disclaimer', 'Disclaimer', '/disclaimer');
    }

    private function legalView(Request $request, string $template, string $title, string $path): Response
    {
        return $this->view($request, 'pages/' . $template, [
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => $title, 'url' => $path],
            ],
            'seoOverride' => [
                'seo_title' => "{$title} | Nexora Technologies Private Limited",
                'meta_description' => "{$title} governing the use of Nexora Technologies Private Limited websites, services, training, and talent portals.",
            ],
        ]);
    }
}
