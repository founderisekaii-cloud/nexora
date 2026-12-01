<?php

declare(strict_types=1);

namespace Nexora\Core;

use Nexora\Models\Redirect;

/**
 * Clean URL Router with route parameters, middleware support, and 301 redirect lookup.
 */
final class Router
{
    /** @var array<int, array<string, mixed>> */
    private array $routes = [];

    /** @param array<int, callable> $middleware */
    public function get(string $pattern, callable|array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    /** @param array<int, callable> $middleware */
    public function post(string $pattern, callable|array $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    /** @param array<int, callable> $middleware */
    public function add(string $method, string $pattern, callable|array $handler, array $middleware = []): void
    {
        $normalized = Request::normalizePath($pattern);
        $regex = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $normalized);
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $normalized,
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    public function dispatch(Request $request): Response
    {
        $path = $request->path();
        $method = $request->method();

        if ($method === 'HEAD') {
            $method = 'GET';
        }

        // Check database 301/302 redirects on GET requests
        if ($method === 'GET' && !str_starts_with($path, '/admin') && !str_starts_with($path, '/api')) {
            $redirect = Redirect::findActiveBySource($path);
            if ($redirect !== null) {
                Redirect::incrementHit((int) $redirect['id']);
                $code = in_array((int) $redirect['status_code'], [301, 302, 307, 308], true)
                    ? (int) $redirect['status_code']
                    : 301;
                return Response::redirect((string) $redirect['target_url'], $code);
            }
        }

        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            $pathMatched = true;

            if ($route['method'] !== $method) {
                continue;
            }

            $params = [];
            foreach ($matches as $k => $v) {
                if (is_string($k)) {
                    $params[$k] = urldecode($v);
                }
            }
            $request->setRouteParams($params);

            foreach ($route['middleware'] as $mw) {
                $mwResponse = $mw($request);
                if ($mwResponse instanceof Response) {
                    return $mwResponse;
                }
            }

            $handler = $route['handler'];
            if (is_array($handler)) {
                [$class, $action] = $handler;
                $instance = new $class();
                $result = $instance->$action($request);
            } else {
                $result = $handler($request);
            }

            if ($result instanceof Response) {
                return $result;
            }
            return Response::html((string) $result);
        }

        if ($pathMatched) {
            return $request->isAjax()
                ? Response::json(['ok' => false, 'message' => 'Method Not Allowed'], 405)
                : $this->renderError($request, 405, 'Method Not Allowed | Nexora Technologies');
        }

        if ($request->isAjax() || str_starts_with($path, '/api/')) {
            return Response::json(['ok' => false, 'message' => 'Endpoint not found'], 404);
        }

        return $this->renderError($request, 404, 'Page Not Found | Nexora Technologies');
    }

    private function renderError(Request $request, int $status, string $title): Response
    {
        $site = \Nexora\Models\Setting::allPublic();
        return Response::html(View::render('errors/404', [
            'site' => $site,
            'seo' => [
                'seo_title' => $title,
                'meta_description' => 'The requested page could not be found.',
                'robots_directive' => 'noindex, follow',
            ],
            'csrfToken' => Csrf::token(),
            'currentPath' => $request->path(),
        ], 'layouts/main'), $status);
    }
}
