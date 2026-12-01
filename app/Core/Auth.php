<?php

declare(strict_types=1);

namespace Nexora\Core;

use Nexora\Models\AuditLog;

/**
 * RBAC authentication, session security, login throttling, and password reset tokens.
 */
final class Auth
{
    private const SESSION_USER_KEY = '_auth_user_id';
    /** @var array<string, mixed>|null */
    private static ?array $cachedUser = null;
    /** @var array<int, string>|null */
    private static ?array $cachedPermissions = null;
    /** @var array<int, string>|null */
    private static ?array $cachedRoles = null;

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user !== null ? (int) $user['id'] : null;
    }

    /** @return array<string, mixed>|null */
    public static function user(): ?array
    {
        if (self::$cachedUser !== null) {
            return self::$cachedUser;
        }

        Session::start();
        $userId = Session::get(self::SESSION_USER_KEY);
        if (!$userId) {
            return null;
        }

        $row = Database::fetchOne(
            "SELECT id, uuid, full_name, email, phone, status, last_login_at FROM users WHERE id = :id AND status = 'active' AND deleted_at IS NULL LIMIT 1",
            [':id' => (int) $userId]
        );

        if ($row === null) {
            self::logout();
            return null;
        }

        self::$cachedUser = $row;
        return self::$cachedUser;
    }

    /** @return array<int, string> */
    public static function roles(): array
    {
        if (self::$cachedRoles !== null) {
            return self::$cachedRoles;
        }
        $uid = self::id();
        if ($uid === null) {
            return [];
        }

        $rows = Database::fetchAll(
            'SELECT r.slug FROM roles r INNER JOIN user_roles ur ON ur.role_id = r.id WHERE ur.user_id = :uid',
            [':uid' => $uid]
        );
        self::$cachedRoles = array_map(static fn(array $r): string => (string) $r['slug'], $rows);
        return self::$cachedRoles;
    }

    /** @return array<int, string> */
    public static function permissions(): array
    {
        if (self::$cachedPermissions !== null) {
            return self::$cachedPermissions;
        }
        $uid = self::id();
        if ($uid === null) {
            return [];
        }

        $rows = Database::fetchAll(
            'SELECT DISTINCT p.slug FROM permissions p
             INNER JOIN role_permissions rp ON rp.permission_id = p.id
             INNER JOIN user_roles ur ON ur.role_id = rp.role_id
             WHERE ur.user_id = :uid',
            [':uid' => $uid]
        );
        self::$cachedPermissions = array_map(static fn(array $r): string => (string) $r['slug'], $rows);
        return self::$cachedPermissions;
    }

    public static function hasRole(string $roleSlug): bool
    {
        return in_array($roleSlug, self::roles(), true);
    }

    public static function can(string $permissionSlug): bool
    {
        if (self::hasRole('super_admin')) {
            return true;
        }
        return in_array($permissionSlug, self::permissions(), true);
    }

    /**
     * Attempt admin login with rate limiting, account lockout, and session regeneration.
     * @return array{ok:bool, message:string}
     */
    public static function attempt(string $email, string $password, string $ip, string $userAgent): array
    {
        $email = strtolower(trim($email));
        $maxAttempts = max(3, Env::int('RATE_LIMIT_MAX_LOGIN_ATTEMPTS', 5));
        $window = max(60, Env::int('RATE_LIMIT_LOGIN_WINDOW_SEC', 900));

        if (!RateLimiter::attempt('login:ip:' . $ip, $maxAttempts * 2, $window, $window)) {
            Logger::security('Login rate limit exceeded by IP', ['ip' => $ip, 'email' => $email]);
            return ['ok' => false, 'message' => 'Too many login attempts from your network. Please wait before trying again.'];
        }

        $user = Database::fetchOne(
            'SELECT * FROM users WHERE email = :email AND deleted_at IS NULL LIMIT 1',
            [':email' => $email]
        );

        if ($user === null) {
            // Mitigate timing side-channel
            Crypto::verifyPassword($password, '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG');
            Logger::security('Failed login for unknown email', ['email' => $email, 'ip' => $ip]);
            return ['ok' => false, 'message' => 'Invalid email address or password.'];
        }

        if ($user['status'] !== 'active') {
            return ['ok' => false, 'message' => 'Your account is currently inactive. Contact a Super Administrator.'];
        }

        if (!empty($user['locked_until']) && strtotime((string) $user['locked_until']) > time()) {
            return ['ok' => false, 'message' => 'Account temporarily locked due to repeated failed attempts. Please try again later.'];
        }

        if (!Crypto::verifyPassword($password, (string) $user['password_hash'])) {
            $attempts = (int) $user['failed_login_attempts'] + 1;
            $lockUntil = null;
            if ($attempts >= $maxAttempts) {
                // Progressive lockout: 15 mins * multiplier
                $minutes = min(60, 15 * (int) floor($attempts / $maxAttempts));
                $lockUntil = date('Y-m-d H:i:s', time() + ($minutes * 60));
            }
            Database::execute(
                'UPDATE users SET failed_login_attempts = :a, locked_until = :lu WHERE id = :id',
                [':a' => $attempts, ':lu' => $lockUntil, ':id' => $user['id']]
            );
            AuditLog::record((int) $user['id'], 'auth.login_failed', 'user', (string) $user['id'], ['attempts' => $attempts], $ip, $userAgent);
            return ['ok' => false, 'message' => 'Invalid email address or password.'];
        }

        // Rehash password transparently if algorithm/cost upgraded
        if (Crypto::needsRehash((string) $user['password_hash'])) {
            Database::execute(
                'UPDATE users SET password_hash = :h WHERE id = :id',
                [':h' => Crypto::hashPassword($password), ':id' => $user['id']]
            );
        }

        Database::execute(
            'UPDATE users SET failed_login_attempts = 0, locked_until = NULL, last_login_at = :lla, last_login_ip = :ip WHERE id = :id',
            [':lla' => date('Y-m-d H:i:s'), ':ip' => $ip, ':id' => $user['id']]
        );

        Session::regenerate();
        Csrf::rotate();
        Session::set(self::SESSION_USER_KEY, (int) $user['id']);
        self::resetCache();

        RateLimiter::clear('login:ip:' . $ip);
        AuditLog::record((int) $user['id'], 'auth.login_success', 'user', (string) $user['id'], [], $ip, $userAgent);

        return ['ok' => true, 'message' => 'Authenticated successfully.'];
    }

    public static function logout(?string $ip = null, ?string $userAgent = null): void
    {
        $uid = self::id();
        if ($uid !== null) {
            AuditLog::record($uid, 'auth.logout', 'user', (string) $uid, [], $ip, $userAgent);
        }
        self::resetCache();
        Session::destroy();
    }

    public static function createPasswordResetToken(string $email): ?string
    {
        $user = Database::fetchOne(
            "SELECT id, email FROM users WHERE email = :e AND status = 'active' AND deleted_at IS NULL LIMIT 1",
            [':e' => strtolower(trim($email))]
        );
        if ($user === null) {
            return null;
        }

        $rawToken = Crypto::randomToken(32);
        $tokenHash = hash('sha256', $rawToken);
        $expiresAt = date('Y-m-d H:i:s', time() + 3600); // 1 hour

        Database::execute('DELETE FROM password_resets WHERE user_id = :uid', [':uid' => $user['id']]);
        Database::insert('password_resets', [
            'user_id' => $user['id'],
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt,
        ]);

        return $rawToken;
    }

    public static function consumePasswordResetToken(string $rawToken, string $newPassword): bool
    {
        if (strlen($rawToken) < 32) {
            return false;
        }
        $hash = hash('sha256', $rawToken);
        $row = Database::fetchOne(
            'SELECT * FROM password_resets WHERE token_hash = :h AND used_at IS NULL LIMIT 1',
            [':h' => $hash]
        );
        if ($row === null || strtotime((string) $row['expires_at']) < time()) {
            return false;
        }

        $newHash = Crypto::hashPassword($newPassword);
        Database::transaction(static function () use ($row, $newHash): void {
            Database::execute(
                'UPDATE users SET password_hash = :h, failed_login_attempts = 0, locked_until = NULL, password_changed_at = :now WHERE id = :uid',
                [':h' => $newHash, ':now' => date('Y-m-d H:i:s'), ':uid' => $row['user_id']]
            );
            Database::execute(
                'UPDATE password_resets SET used_at = :now WHERE id = :id',
                [':now' => date('Y-m-d H:i:s'), ':id' => $row['id']]
            );
        });

        AuditLog::record((int) $row['user_id'], 'auth.password_reset', 'user', (string) $row['user_id']);
        return true;
    }

    public static function resetCache(): void
    {
        self::$cachedUser = null;
        self::$cachedPermissions = null;
        self::$cachedRoles = null;
    }
}
