<?php

declare(strict_types=1);

namespace Nexora\Services;

use Nexora\Core\Env;
use Nexora\Models\BlogPost;
use Nexora\Models\Course;
use Nexora\Models\PortfolioItem;
use Nexora\Models\ServicePage;

/**
 * Generates an accurate XML Sitemap from active static routes and published DB content.
 */
final class SitemapService
{
    public static function generateXml(): string
    {
        $baseUrl = rtrim(Env::get('APP_URL', 'https://www.nexoratechnologies.example'), '/');

        $urls = [
            ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => '/about-us', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/our-team', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => '/it-services', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => '/academy', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => '/academy/courses', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/academy/corporate-training', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/academy/internships', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/careers', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/talent-solutions', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => '/talent-solutions/employer-registration', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/talent-solutions/candidate-registration', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/portfolio', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/case-studies', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/blog', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/contact-us', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => '/privacy-policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => '/terms-and-conditions', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => '/cookie-policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => '/refund-policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => '/disclaimer', 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        try {
            foreach (ServicePage::published() as $svc) {
                $urls[] = [
                    'loc' => '/services/' . $svc['slug'],
                    'priority' => '0.9',
                    'changefreq' => 'monthly',
                    'lastmod' => substr((string) $svc['updated_at'], 0, 10),
                ];
            }
            foreach (Course::published() as $c) {
                $urls[] = [
                    'loc' => '/academy/courses/' . $c['slug'],
                    'priority' => '0.8',
                    'changefreq' => 'monthly',
                    'lastmod' => substr((string) $c['updated_at'], 0, 10),
                ];
            }
            foreach (PortfolioItem::published() as $p) {
                $urls[] = [
                    'loc' => '/case-studies/' . $p['slug'],
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                    'lastmod' => substr((string) $p['updated_at'], 0, 10),
                ];
            }
            $posts = BlogPost::paginatePublished(1, 100)['items'];
            foreach ($posts as $post) {
                $urls[] = [
                    'loc' => '/blog/' . $post['slug'],
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                    'lastmod' => substr((string) ($post['updated_at'] ?? $post['published_at']), 0, 10),
                ];
            }
        } catch (\Throwable) {
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $loc = htmlspecialchars($baseUrl . $u['loc'], ENT_XML1, 'UTF-8');
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . $loc . '</loc>';
            if (!empty($u['lastmod'])) {
                $xml[] = '    <lastmod>' . htmlspecialchars((string) $u['lastmod'], ENT_XML1, 'UTF-8') . '</lastmod>';
            }
            $xml[] = '    <changefreq>' . $u['changefreq'] . '</changefreq>';
            $xml[] = '    <priority>' . $u['priority'] . '</priority>';
            $xml[] = '  </url>';
        }
        $xml[] = '</urlset>';
        return implode("\n", $xml);
    }
}
