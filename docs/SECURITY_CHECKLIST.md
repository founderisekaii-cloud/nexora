# Security Configuration & Verification Checklist

## Implemented Application Controls
- **HTTPS & HSTS**: `.htaccess` forces 301 HTTPS redirect in production; `SecurityHeaders::send()` sends `Strict-Transport-Security` over TLS.
- **Password Security**: `Crypto::hashPassword()` uses `PASSWORD_ARGON2ID` (64 MiB memory, 4 iterations) with automatic `PASSWORD_BCRYPT` fallback and transparent rehashing via `Crypto::needsRehash()`.
- **Authenticated Encryption at Rest**: `Crypto::encrypt()` / `Crypto::decrypt()` uses `sodium_crypto_aead_xchacha20poly1305_ietf_*` (with `aes-256-gcm` fallback) keyed by `APP_ENCRYPTION_KEY` stored outside `public_html` for SMTP passwords and confidential lead notes.
- **SQL Injection Defense**: `Database.php` enforces `PDO::ATTR_EMULATE_PREPARES => false` and parameterized prepared statements across all models and controllers.
- **CSRF Protection**: `CsrfMiddleware` verifies per-session `hash_equals` tokens (`_csrf_token` or `X-CSRF-Token`) on all state-changing `POST` routes and rotates tokens upon login.
- **XSS & Output Escaping**: `View::e()` encodes HTML entities with `ENT_QUOTES | ENT_SUBSTITUTE`, `View::safeUrl()` blocks `javascript:`/`data:` schemes, and CSP restricts script sources.
- **Session Hardening**: `Session.php` enforces `use_strict_mode=1`, `use_only_cookies=1`, `HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS, idle timeout expiration, and `session_regenerate_id(true)` on login.
- **Brute-Force & Spam Defense**: `RateLimiter` enforces sliding-window limits on both login attempts (with progressive account lockout) and public form submissions; `TurnstileService` validates honeypot, submission timing, and optional Cloudflare Turnstile / Google reCAPTCHA.
- **Server-Side RBAC**: `PermissionMiddleware` verifies `Auth::can($permission)` on every admin route (`403 Forbidden` on violation), independent of UI sidebar visibility.
- **Hardened File Uploads**: `Uploader.php` checks upload status, size caps, real MIME via `finfo`, strict extension allowlists, randomized 128-bit hex filenames, and path traversal checks; resumes are stored outside `public_html` in `storage/uploads/resumes/` and served only via authenticated RBAC-checked download route.
- **HTTP Security Headers**: `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`.
- **CSV Formula Neutralization**: `LeadController::exportCsv()` prefixes cells starting with `=`, `+`, `-`, `@` with `'`.
- **Error Handling & Redaction**: `APP_DEBUG=false` prevents stack trace leakage; `Logger.php` redacts passwords, tokens, and secrets before writing logs outside `public_html`.

## Pre-Production Operator Checklist
- [ ] Confirm `.env` is outside `public_html` with file permissions `0640` (or `0600`).
- [ ] Confirm `APP_DEBUG=false` and `APP_ENV=production`.
- [ ] Confirm `public_html/uploads/.htaccess` blocks PHP script execution.
- [ ] Enable Cloudflare Turnstile or Google reCAPTCHA keys in `.env` / Admin Settings for public anti-bot defense.
- [ ] Configure off-server backup transfer for `storage/backups/*.sql`.
- [ ] Create individual named accounts for staff (`Sales Manager`, `HR Manager`, `Training Manager`, `Content Manager`) rather than sharing `Super Admin`.
