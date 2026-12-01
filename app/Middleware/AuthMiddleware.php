<?php

declare(strict_types=1);

namespace Nexora\Middleware;

use Nexora\Core\Auth;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;

/**
 * Ensures the visitor has an authenticated admin session.
 */
final class AuthMiddleware
{
    public static function handle(): callable
    {
        return static function (Request $request): ?Response {
            if (Auth::check()) {
                return null;
            }

            if ($request->isAjax()) {
                return Response::json(['ok' => false, 'message' => 'Authentication required.'], 401);
            }

            Session::flash('auth_error', 'Please sign in to access the Nexora Admin Dashboard.');
            return Response::redirect('/admin/login');
        };
    }
}
