<?php

declare(strict_types=1);

namespace Nexora\Core;

use Nexora\Models\SeoMeta;
use Nexora\Models\Setting;
use Nexora\Services\SchemaService;

/**
 * Base Controller providing shared view rendering, SEO hydration, and JSON helpers.
 */
abstract class Controller
{
    /** @param array<string, mixed> $data */
    protected function view(
        Request $request,
        string $template,
        array $data = [],
        string $layout = 'layouts/main',
        int $status = 200
    ): Response {
        $site = Setting::allPublic();
        $path = $request->path();
        $seo = SeoMeta::resolveForRoute($path, $data['seoOverride'] ?? []);

        $baseUrl = rtrim(Env::get('APP_URL', 'https://www.nexoratechnologies.example'), '/');
        if (empty($seo['canonical_url'])) {
            $seo['canonical_url'] = $baseUrl . ($path === '/' ? '/' : $path);
        }

        $shared = [
            'request' => $request,
            'site' => $site,
            'seo' => $seo,
            'breadcrumbs' => $data['breadcrumbs'] ?? [],
            'schemaJsonLd' => $data['schemaJsonLd'] ?? SchemaService::buildForPage($path, $seo, $site, $data),
            'currentPath' => $path,
            'csrfToken' => Csrf::token(),
            'authUser' => str_starts_with($path, '/admin') ? Auth::user() : null,
        ];

        $html = View::render($template, array_merge($shared, $data), $layout);
        return Response::html($html, $status);
    }

    /** @param array<string, mixed> $data */
    protected function adminView(Request $request, string $template, array $data = []): Response
    {
        return $this->view($request, $template, $data, 'layouts/admin');
    }

    protected function notFound(Request $request, string $title = 'Page Not Found'): Response
    {
        return $this->view($request, 'errors/404', [
            'seoOverride' => [
                'seo_title' => $title . ' | Nexora Technologies',
                'meta_description' => 'The requested page could not be found.',
                'robots_directive' => 'noindex, follow',
            ],
        ], 'layouts/main', 404);
    }

    /** @param array<string, mixed> $data */
    protected function jsonSuccess(string $message, array $data = [], int $status = 200): Response
    {
        return Response::json(array_merge(['ok' => true, 'message' => $message], $data), $status);
    }

    /** @param array<string, string> $errors */
    protected function jsonError(string $message, array $errors = [], int $status = 422): Response
    {
        return Response::json(['ok' => false, 'message' => $message, 'errors' => $errors], $status);
    }
}
