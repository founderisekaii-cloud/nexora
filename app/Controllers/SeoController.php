<?php

declare(strict_types=1);

namespace Nexora\Controllers;

use Nexora\Core\Env;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Services\SitemapService;

/**
 * Dynamic XML Sitemap and robots.txt endpoints.
 */
final class SeoController
{
    public function sitemap(Request $request): Response
    {
        return Response::xml(SitemapService::generateXml());
    }

    public function robots(Request $request): Response
    {
        $baseUrl = rtrim(Env::get('APP_URL', 'https://www.nexoratechnologies.example'), '/');
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin/',
            'Disallow: /api/',
            'Disallow: /storage/',
            '',
            'Sitemap: ' . $baseUrl . '/sitemap.xml',
        ];
        return Response::text(implode("\n", $lines));
    }
}
