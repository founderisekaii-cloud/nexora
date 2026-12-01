# Automated Test & Verification Report

**Execution Environment:** Windows 11, PHP 8.3.28 CLI + built-in HTTP server (`php -S`), MySQL Community Server 8.0.43 (`127.0.0.1:3307`), Node.js v22.18.0.
**Test Suite Runner:** `tests/run_suite.php` + live HTTP `System.Net.Http.HttpClient` probes + PHP `php -l` syntax linter + `scripts/build-assets.mjs`.

## 1. Build & Syntax Checks
| Check | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- |
| Asset Minification (`node scripts/build-assets.mjs`) | CSS minified cleanly and JS files verified | `app.min.css` (17,821B -> 14,341B), `admin.min.css` (4,168B -> 3,439B), `app.js` & `admin.js` verified | **PASS** |
| PHP Syntax Lint (`php -l`) | 0 syntax errors across all PHP files | 124 PHP files checked, 0 syntax errors | **PASS** |
| CLI Database Installer (`database/install.php`) | Imports `schema.sql`, `seed.sql`, creates Super Admin & `.env` | Executed cleanly against MySQL 8.0.43 (`nexora_test`) | **PASS** |
| Backup & Restoration (`BackupService::createSqlBackup()` + `mysql.exe`) | Exports valid SQL snapshot and restores tables & seed rows | Restored into `nexora_restore_test`; verified `service_pages` count = `11` | **PASS** |

## 2. Unit, Integration, Security, RBAC & Link Tests (`tests/run_suite.php` — 18/18 Passed)
| Test Name | Expected Result | Actual Result | Status |
| :--- | :--- | :--- | :--- |
| Crypto: Password hashing (Argon2id/Bcrypt) & verification | Hash verifies valid password and rejects wrong password | Algorithm prefix: `$argon2id$` | **PASS** |
| Crypto: AEAD encryption/decryption & tamper detection | Plaintext round-trips and modified ciphertext throws exception | Encrypted format `v1:sodium:`; tamper rejected | **PASS** |
| Validator: Input rules & control character sanitization | Validates valid payload and rejects malformed email/URL | Valid normalized, invalid/JS URI rejected | **PASS** |
| View: Context-aware XSS escaping & safeUrl | Escapes script tags and blocks `javascript:` URLs | HTML entities encoded and `javascript:` blocked | **PASS** |
| CSRF: Token verification & rotation | Accepts active token and rejects stale/invalid token | Active token accepted, rotated old token rejected | **PASS** |
| Uploader: Rejects fake PDF containing PHP code & accepts genuine PDF | Blocks spoofed MIME and stores genuine PDF outside `public_html` | Spoofed PHP blocked; real PDF stored in `storage/uploads/resumes/` | **PASS** |
| Public Routes: All 38 required pages & SEO endpoints return HTTP 200 | All 38 routes return status 200 without errors | 38 routes returned 200 OK | **PASS** |
| Broken Link Audit: Every extracted internal `href` resolves cleanly | All internal `href` links return HTTP 200 | 46 internal links verified | **PASS** |
| SEO & Schema: Sitemap XML, `robots.txt` & JSON-LD structured data present | Valid XML sitemap, robots directives, and Schema.org JSON-LD | Sitemap URLs present, robots disallow `/admin/`, JSON-LD embedded | **PASS** |
| Accessibility & HTML Semantics | `<html lang="en">`, skip-link, `<main>`, single `<h1>`, meta description, `img alt` | 6 key pages passed semantic/A11y/SEO checks | **PASS** |
| Security: 404 handling & 301 Redirect table | Unknown route returns 404; configured 301 redirect redirects properly | 404 returned and 301 redirected to `/it-services` | **PASS** |
| Security: CSRF Middleware rejects POST without valid token | Returns HTTP 419 JSON error on AJAX POST missing CSRF | HTTP 419 returned | **PASS** |
| Forms & MySQL: Submit all lead, training, employer, job, internship & newsletter forms | All form types persist to MySQL and return 201 | All 9 endpoints succeeded; DB leads count = 6 | **PASS** |
| Rate Limiter: Blocks excessive form submissions from same IP | Triggers HTTP 429 after max attempts exceeded | Rate limiter blocked burst with HTTP 429 | **PASS** |
| SQL Injection Defense: Malicious SQL payload in search & login | Returns 200/401 cleanly without SQL syntax error or auth bypass | Prepared statements prevented injection on blog search and login | **PASS** |
| Auth & Lockout: Repeated bad logins lock account; password reset unlocks & updates | Account locks after 5 bad passwords, reset token restores access | Locked after 5 failures; password reset unlocked and authenticated | **PASS** |
| RBAC Enforcement: Sales Manager allowed Leads (200) & denied Users/Settings/Backups (403) | Server returns 403 Forbidden for unauthorized modules | `Leads=200, Users=403, Settings=403, Backups=403, XSS escaped=yes` | **PASS** |
| Backup & Super Admin Access | Super Admin logs in, accesses settings/users, and creates SQL backup file | SuperAdmin authenticated; SQL backup verified | **PASS** |

## 3. Live HTTP Server Smoke Checks (`php -S 127.0.0.1:8088 -t public_html`)
- `/`, `/it-services`, `/services/web-development`, `/academy`, `/talent-solutions`, `/contact-us`, `/admin/login` -> **HTTP 200**, `X-Frame-Options` present, `Content-Security-Policy` present.
- `/robots.txt`, `/assets/css/app.min.css`, `/assets/js/app.js` -> **HTTP 200**.
- Note on `/sitemap.xml` under PHP built-in CLI server: `php -S` returned `404` for `/sitemap.xml` because the built-in PHP dev server treats `.xml` extensions as missing static files unless Apache `.htaccess` rewrite rules are active. On Apache/cPanel, `public_html/.htaccess` routes `/sitemap.xml` to `index.php` (`SitemapService`), which returned **HTTP 200** with valid `<urlset>` XML in the `App::handle()` test above.

## 4. Known Limitations & Tests Pending Live cPanel / Browser Execution
The following tests require external hosting infrastructure, live credentials, or headless browser tooling not available in this offline sandbox:
1. **Real SMTP Email Delivery**: Outbound SMTP socket delivery was tested in log/fallback mode (`CLI` SAPI); live TLS/STARTTLS relay requires real cPanel SMTP credentials.
2. **Cloudflare Turnstile / reCAPTCHA Verification**: External API verification is implemented in `TurnstileService::verifyRemote()` and awaits real site/secret keys.
3. **Headless Browser Visual, Cross-Browser & Lighthouse Audits**: Playwright and Lighthouse CLI were not installed in this offline sandbox; run Lighthouse (`Performance`, `Accessibility`, `Best Practices`, `SEO`) and multi-viewport Playwright checks once deployed to staging/cPanel HTTPS.
4. **Apache `.htaccess` HTTPS Redirect & `mod_deflate` / `mod_expires`**: Must be verified on the target cPanel Apache server after AutoSSL provisioning.
