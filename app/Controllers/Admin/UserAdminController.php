<?php

declare(strict_types=1);

namespace Nexora\Controllers\Admin;

use Nexora\Core\Auth;
use Nexora\Core\Controller;
use Nexora\Core\Database;
use Nexora\Core\Request;
use Nexora\Core\Response;
use Nexora\Core\Session;
use Nexora\Core\Validator;
use Nexora\Models\AuditLog;
use Nexora\Models\User;

/**
 * Admin Users, Roles, and RBAC Permissions management.
 */
final class UserAdminController extends Controller
{
    public function index(Request $request): Response
    {
        return $this->adminView($request, 'admin/users/index', [
            'users' => User::allWithRoles(),
            'roles' => User::allRoles(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'User Management | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function create(Request $request): Response
    {
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'full_name' => 'required|min:2|max:140',
            'email' => 'required|email',
            'password' => 'required|min:10|max:128',
            'role_id' => 'required|integer',
            'phone' => 'phone',
        ]);

        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect('/admin/users');
        }

        $d = $v->validated();
        $exists = Database::fetchColumn('SELECT id FROM users WHERE email = :e', [':e' => $d['email']]);
        if ($exists) {
            Session::flash('admin_error', 'An account with this email already exists.');
            return Response::redirect('/admin/users');
        }

        $uid = User::createWithRole((string) $d['full_name'], (string) $d['email'], (string) $d['password'], (int) $d['role_id'], $d['phone']);
        AuditLog::record(Auth::id(), 'user.created', 'user', (string) $uid, ['role_id' => $d['role_id']]);
        Session::flash('admin_success', 'Admin user created.');
        return Response::redirect('/admin/users');
    }

    public function updateUser(Request $request): Response
    {
        $id = (int) $request->param('id');
        $v = new Validator();
        $ok = $v->validate($request->all(), [
            'status' => 'required|in:active,inactive,suspended',
            'role_id' => 'required|integer',
        ]);
        if (!$ok) {
            Session::flash('admin_error', $v->firstError());
            return Response::redirect('/admin/users');
        }

        if ($id === Auth::id() && $v->validated()['status'] !== 'active') {
            Session::flash('admin_error', 'You cannot deactivate your own active session.');
            return Response::redirect('/admin/users');
        }

        $d = $v->validated();
        User::updateById($id, ['status' => $d['status']]);
        User::syncRole($id, (int) $d['role_id']);
        AuditLog::record(Auth::id(), 'user.updated', 'user', (string) $id, ['status' => $d['status'], 'role_id' => $d['role_id']]);

        Session::flash('admin_success', 'User role and status updated.');
        return Response::redirect('/admin/users');
    }

    public function roles(Request $request): Response
    {
        return $this->adminView($request, 'admin/users/roles', [
            'roles' => User::allRoles(),
            'permissions' => User::allPermissions(),
            'flashSuccess' => Session::flash('admin_success'),
            'flashError' => Session::flash('admin_error'),
            'seoOverride' => ['seo_title' => 'Roles & Permissions | Nexora Admin', 'robots_directive' => 'noindex, nofollow'],
        ]);
    }

    public function saveRolePermissions(Request $request): Response
    {
        $roleId = (int) $request->post('role_id', 0);
        $role = Database::fetchOne('SELECT * FROM roles WHERE id = :id LIMIT 1', [':id' => $roleId]);
        if ($role === null || $role['slug'] === 'super_admin') {
            Session::flash('admin_error', 'Super Admin role retains full unrestricted permissions.');
            return Response::redirect('/admin/roles');
        }

        $permIds = $request->post('permission_ids', []);
        $cleanIds = is_array($permIds) ? array_map('intval', $permIds) : [];
        User::syncRolePermissions($roleId, $cleanIds);
        AuditLog::record(Auth::id(), 'role.permissions_updated', 'role', (string) $roleId, ['count' => count($cleanIds)]);

        Session::flash('admin_success', 'Permissions updated for ' . $role['name']);
        return Response::redirect('/admin/roles');
    }
}
