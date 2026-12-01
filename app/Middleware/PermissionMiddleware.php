<?php

declare(strict_types=1);

namespace Nexora\Middleware;

use Nexora\Core\Auth;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\View;

/**
 * Server-side RBAC permission enforcement middleware.
 */
final class PermissionMiddleware
{
    public static function require(string $permission): callable
    {
        return static function (Request $request) use ($permission): ?Response {
            if (!Auth::check()) {
                return $request->isAjax()
                    ? Response::json(['ok' => false, 'message' => 'Authentication required.'], 401)
                    : Response::redirect('/admin/login');
            }

            if (Auth::can($permission)) {
                return null;
            }

            if ($request->isAjax()) {
                return Response::json(['ok' => false, 'message' => 'Forbidden: insufficient permissions.'], 403);
            }

            return Response::html(View::render('errors/403', [
                'pageTitle' => 'Access Denied | Nexora Admin',
                'requiredPermission' => $permission,
            ], 'layouts/admin'), 403);
        };
    }
}
