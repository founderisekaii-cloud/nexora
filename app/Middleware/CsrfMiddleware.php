<?php

declare(strict_types=1);

namespace Nexora\Middleware;

use Nexora\Core\Csrf;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;

/**
 * Verifies CSRF tokens on state-changing POST requests.
 */
final class CsrfMiddleware
{
    public static function handle(): callable
    {
        return static function (Request $request): ?Response {
            if ($request->method() !== 'POST') {
                return null;
            }

            $token = $request->post('_csrf_token') ?: $request->header('x-csrf-token');
            if (Csrf::verify(is_string($token) ? $token : null)) {
                return null;
            }

            if ($request->isAjax()) {
                return Response::json([
                    'ok' => false,
                    'message' => 'Security token expired or invalid. Please refresh the page and try again.',
                ], 419);
            }

            Session::flash('form_error', 'Security verification expired. Please try submitting again.');
            $referer = $request->header('referer', '/');
            return Response::redirect(str_starts_with($referer, '/') ? $referer : '/');
        };
    }
}
