<?php

declare(strict_types=1);

namespace Nexora\Services;

use Nexora\Core\Env;

/**
 * Schema.org structured data generator following technical SEO, AEO & GEO best practices.
 * Never outputs fabricated ratings, awards, or inactive JobPosting schemas.
 */
final class SchemaService
{
    /**
     * @param array<string, mixed> $seo
     * @param array<string, array<string, string>> $site
     * @param array<string, mixed> $data
     * @return array<int, array<string, mixed>>
     */
    public static function buildForPage(string $path, array $seo, array $site, array $data = []): array
    {
        $baseUrl = rtrim(Env::get('APP_URL', 'https://www.nexoratechnologies.example'), '/');
        $company = $site['company'] ?? [];
        $email = $site['email']['info_email'] ?? 'info@nexoratechnologies.example';
        $phone = $site['contact']['primary_phone'] ?? '';

        $org = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED',
            'alternateName' => $company['short_name'] ?? 'Nexora Technologies',
            'url' => $baseUrl,
            'slogan' => $company['tagline'] ?? 'Innovate. Develop. Transform. Deliver.',
            'email' => $email,
            'areaServed' => ['Navi Mumbai', 'Mumbai', 'Thane', 'Pune', 'India', 'United Arab Emirates', 'Europe'],
        ];
        if ($phone !== '' && !str_contains($phone, '00000')) {
            $org['telephone'] = $phone;
        }
        $sameAs = array_values(array_filter([
            $site['social']['linkedin_url'] ?? '',
            $site['social']['github_url'] ?? '',
            $site['social']['x_url'] ?? '',
        ]));
        if (!empty($sameAs)) {
            $org['sameAs'] = $sameAs;
        }

        $schemas = [$org];

        if ($path === '/') {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $company['short_name'] ?? 'Nexora Technologies',
                'url' => $baseUrl,
            ];
        }

        if (!empty($data['breadcrumbs']) && is_array($data['breadcrumbs'])) {
            $items = [];
            foreach ($data['breadcrumbs'] as $idx => $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => $crumb['label'],
                    'item' => $baseUrl . $crumb['url'],
                ];
            }
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $items,
            ];
        }

        if (!empty($data['service']) && is_array($data['service'])) {
            $svc = $data['service'];
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $svc['title'],
                'description' => $svc['hero_summary'],
                'provider' => ['@type' => 'Organization', 'name' => $org['name']],
                'areaServed' => $org['areaServed'],
                'url' => $baseUrl . '/services/' . $svc['slug'],
            ];
            if (!empty($svc['faqs']) && is_array($svc['faqs'])) {
                $schemas[] = self::faqSchema($svc['faqs']);
            }
        }

        if (!empty($data['faqs']) && is_array($data['faqs'])) {
            $schemas[] = self::faqSchema($data['faqs']);
        }

        if (!empty($data['course']) && is_array($data['course'])) {
            $c = $data['course'];
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Course',
                'name' => $c['title'],
                'description' => $c['summary'],
                'provider' => ['@type' => 'EducationalOrganization', 'name' => 'Nexora Academy - ' . $org['name']],
            ];
        }

        if (!empty($data['post']) && is_array($data['post'])) {
            $p = $data['post'];
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Article',
                'headline' => $p['title'],
                'description' => $p['excerpt'],
                'datePublished' => $p['published_at'] ?? $p['created_at'],
                'dateModified' => $p['updated_at'],
                'author' => ['@type' => 'Organization', 'name' => $org['name']],
                'publisher' => ['@type' => 'Organization', 'name' => $org['name']],
            ];
        }

        if (!empty($data['jobs']) && is_array($data['jobs'])) {
            foreach ($data['jobs'] as $job) {
                if ((int) ($job['is_active'] ?? 0) === 1) {
                    $schemas[] = [
                        '@context' => 'https://schema.org',
                        '@type' => 'JobPosting',
                        'title' => $job['title'],
                        'description' => $job['summary'],
                        'employmentType' => strtoupper(str_replace('-', '_', (string) $job['employment_type'])),
                        'hiringOrganization' => ['@type' => 'Organization', 'name' => $org['name'], 'sameAs' => $baseUrl],
                        'jobLocation' => ['@type' => 'Place', 'address' => (string) $job['location']],
                        'datePosted' => substr((string) $job['created_at'], 0, 10),
                    ];
                }
            }
        }

        return $schemas;
    }

    /** @param array<int, array<string, string>> $faqs
     *  @return array<string, mixed>
     */
    private static function faqSchema(array $faqs): array
    {
        $entities = [];
        foreach ($faqs as $f) {
            if (!empty($f['q']) && !empty($f['a'])) {
                $entities[] = [
                    '@type' => 'Question',
                    'name' => $f['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $f['a'],
                    ],
                ];
            }
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }
}
