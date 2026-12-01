<?php

declare(strict_types=1);

namespace Nexora\Models;

use Nexora\Core\Crypto;
use Nexora\Core\Database;

/**
 * Admin Users & RBAC Roles/Permissions repository.
 */
final class User extends BaseModel
{
    protected static string $table = 'users';

    /** @return array<int, array<string, mixed>> */
    public static function allWithRoles(): array
    {
        $users = Database::fetchAll(
            'SELECT id, uuid, full_name, email, phone, status, last_login_at, created_at FROM users WHERE deleted_at IS NULL ORDER BY id ASC'
        );
        foreach ($users as &$u) {
            $roles = Database::fetchAll(
                'SELECT r.id, r.slug, r.name FROM roles r INNER JOIN user_roles ur ON ur.role_id = r.id WHERE ur.user_id = :uid',
                [':uid' => $u['id']]
            );
            $u['roles'] = $roles;
        }
        return $users;
    }

    /** @return array<int, array<string, mixed>> */
    public static function allRoles(): array
    {
        $roles = Database::fetchAll('SELECT * FROM roles ORDER BY id ASC');
        foreach ($roles as &$r) {
            $perms = Database::fetchAll(
                'SELECT p.id, p.slug FROM permissions p INNER JOIN role_permissions rp ON rp.permission_id = p.id WHERE rp.role_id = :rid',
                [':rid' => $r['id']]
            );
            $r['permission_ids'] = array_map(static fn(array $p): int => (int) $p['id'], $perms);
            $r['permission_slugs'] = array_map(static fn(array $p): string => (string) $p['slug'], $perms);
        }
        return $roles;
    }

    /** @return array<int, array<string, mixed>> */
    public static function allPermissions(): array
    {
        return Database::fetchAll('SELECT * FROM permissions ORDER BY module ASC, id ASC');
    }

    public static function createWithRole(string $fullName, string $email, string $plainPassword, int $roleId, ?string $phone = null): int
    {
        return Database::transaction(static function () use ($fullName, $email, $plainPassword, $roleId, $phone): int {
            $uid = Database::insert('users', [
                'uuid' => Crypto::uuidV4(),
                'full_name' => $fullName,
                'email' => strtolower(trim($email)),
                'password_hash' => Crypto::hashPassword($plainPassword),
                'phone' => $phone,
                'status' => 'active',
                'password_changed_at' => date('Y-m-d H:i:s'),
            ]);
            Database::insert('user_roles', [
                'user_id' => $uid,
                'role_id' => $roleId,
            ]);
            return $uid;
        });
    }

    public static function syncRole(int $userId, int $roleId): void
    {
        Database::transaction(static function () use ($userId, $roleId): void {
            Database::execute('DELETE FROM user_roles WHERE user_id = :uid', [':uid' => $userId]);
            Database::insert('user_roles', ['user_id' => $userId, 'role_id' => $roleId]);
        });
    }

    /** @param array<int, int> $permissionIds */
    public static function syncRolePermissions(int $roleId, array $permissionIds): void
    {
        Database::transaction(static function () use ($roleId, $permissionIds): void {
            Database::execute('DELETE FROM role_permissions WHERE role_id = :rid', [':rid' => $roleId]);
            foreach ($permissionIds as $pid) {
                Database::insert('role_permissions', [
                    'role_id' => $roleId,
                    'permission_id' => (int) $pid,
                ]);
            }
        });
    }
}
