<?php

declare(strict_types=1);

namespace Nexora\Controllers;

use Nexora\Core\Controller;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\View;
use Nexora\Models\ServicePage;

/**
 * IT Services & Consulting Landing Pages controller.
 */
final class ServiceController extends Controller
{
    public function index(Request $request): Response
    {
        $itServices = ServicePage::published('it_solutions');
        $consultingServices = ServicePage::published('consulting');

        return $this->view($request, 'pages/services/index', [
            'itServices' => $itServices,
            'consultingServices' => $consultingServices,
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'IT Services', 'url' => '/it-services'],
            ],
        ]);
    }

    public function show(Request $request): Response
    {
        $slug = $request->param('slug');
        $service = ServicePage::findPublishedBySlug($slug);
        if ($service === null) {
            return $this->notFound($request, 'Service Not Found');
        }

        $related = array_values(array_filter(
            ServicePage::published(),
            static fn(array $s): bool => $s['slug'] !== $slug
        ));

        return $this->view($request, 'pages/services/landing', [
            'service' => $service,
            'relatedServices' => array_slice($related, 0, 4),
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'IT Services', 'url' => '/it-services'],
                ['label' => (string) $service['title'], 'url' => '/services/' . $service['slug']],
            ],
            'seoOverride' => [
                'seo_title' => $service['title'] . ' | Nexora Technologies',
                'meta_description' => $service['hero_summary'],
                'focus_topic' => $service['title'],
                'schema_type' => 'Service',
            ],
        ]);
    }
}
