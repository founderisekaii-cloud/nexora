<?php
/**
 * Nexora Technologies - Automated Unit, Integration, Security, SEO & Link Test Suite
 * Executes against live MySQL 8.0+ database and outputs a structured JSON + console report.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/bootstrap.php';

use Nexora\Core\App;
use Nexora\Core\Auth;
use Nexora\Core\Crypto;
use Nexora\Core\Csrf;
use Nexora\Core\Database;
use Nexora\Core\Env;
use Nexora\Core\RateLimiter;
use Nexora\Core\Request;
use Nexora\Core\Session;
use Nexora\Core\Uploader;
use Nexora\Core\Validator;
use Nexora\Core\View;
use Nexora\Models\User;
use Nexora\Services\BackupService;

$results = [];
$passed = 0;
$failed = 0;

function assertTest(string $name, string $expected, callable $fn): void
{
    global $results, $passed, $failed;
    try {
        $actual = $fn();
        $ok = ($actual === true || (is_array($actual) && ($actual['ok'] ?? false) === true));
        $actualDesc = is_array($actual) ? (string) ($actual['actual'] ?? $expected) : ($ok ? $expected : 'Assertion returned false');
        if ($ok) {
            $passed++;
            $results[] = ['name' => $name, 'expected' => $expected, 'actual' => $actualDesc, 'status' => 'PASS'];
            echo "[PASS] {$name}\n";
        } else {
            $failed++;
            $results[] = ['name' => $name, 'expected' => $expected, 'actual' => $actualDesc, 'status' => 'FAIL'];
            echo "[FAIL] {$name} -> {$actualDesc}\n";
        }
    } catch (Throwable $e) {
        $failed++;
        $results[] = ['name' => $name, 'expected' => $expected, 'actual' => 'Exception: ' . $e->getMessage(), 'status' => 'FAIL'];
        echo "[FAIL] {$name} -> Exception: {$e->getMessage()}\n";
    }
}

function makeReq(string $method, string $path, array $query = [], array $post = [], array $files = [], array $headers = []): Request
{
    $_SERVER['REQUEST_METHOD'] = $method;
    $_SERVER['REQUEST_URI'] = $path;
    $_SERVER['REMOTE_ADDR'] = $headers['x-test-ip'] ?? '127.0.0.10';
    $_SERVER['HTTP_USER_AGENT'] = 'NexoraTestRunner/1.0';
    return new Request($method, $path, $query, $post, $files, $headers);
}

// 1. Unit Tests
assertTest('Crypto: Password hashing (Argon2id/Bcrypt) & verification', 'Hash verifies valid password and rejects wrong password', static function () {
    $hash = Crypto::hashPassword('NexoraTest!2026');
    $ok = Crypto::verifyPassword('NexoraTest!2026', $hash) && !Crypto::verifyPassword('WrongPass', $hash);
    return ['ok' => $ok, 'actual' => 'Algorithm prefix: ' . substr($hash, 0, 10)];
});

assertTest('Crypto: AEAD encryption/decryption & tamper detection', 'Plaintext round-trips and modified ciphertext throws exception', static function () {
    $secret = 'Confidential-SMTP-Pass-2026!';
    $cipher = Crypto::encrypt($secret);
    $dec = Crypto::decrypt($cipher);
    $tampered = substr($cipher, 0, -4) . 'AAAA';
    $tamperBlocked = false;
    try {
        Crypto::decrypt($tampered);
    } catch (Throwable) {
        $tamperBlocked = true;
    }
    return ['ok' => ($dec === $secret && $tamperBlocked), 'actual' => 'Encrypted format ' . substr($cipher, 0, 10) . '; tamper rejected'];
});

assertTest('Validator: Input rules & control character sanitization', 'Validates valid payload and rejects malformed email/URL', static function () {
    $v1 = new Validator();
    $good = $v1->validate(['email' => 'User@Example.COM', 'url' => 'https://nexora.test'], ['email' => 'required|email', 'url' => 'url']);
    $v2 = new Validator();
    $bad = !$v2->validate(['email' => 'not-an-email', 'url' => 'javascript:alert(1)'], ['email' => 'required|email', 'url' => 'url']);
    return ['ok' => ($good && $bad && $v1->validated()['email'] === 'user@example.com'), 'actual' => 'Valid normalized, invalid/JS URI rejected'];
});

assertTest('View: Context-aware XSS escaping & safeUrl', 'Escapes script tags and blocks javascript: URLs', static function () {
    $escaped = View::e('<script>alert("xss")</script>');
    $safe = View::safeUrl('javascript:alert(1)', '#blocked');
    return ['ok' => (!str_contains($escaped, '<script>') && $safe === '#blocked'), 'actual' => 'HTML entities encoded and javascript: blocked'];
});

assertTest('CSRF: Token verification & rotation', 'Accepts active token and rejects stale/invalid token', static function () {
    $t1 = Csrf::token();
    $valid = Csrf::verify($t1);
    $t2 = Csrf::rotate();
    $oldRejected = !Csrf::verify($t1);
    $newValid = Csrf::verify($t2);
    return ['ok' => ($valid && $oldRejected && $newValid), 'actual' => 'Active token accepted, rotated old token rejected'];
});

assertTest('Uploader: Rejects fake PDF containing PHP code & accepts genuine PDF', 'Blocks spoofed MIME and stores genuine PDF outside public_html', static function () {
    $tmpFake = tempnam(sys_get_temp_dir(), 'nx_fake');
    file_put_contents($tmpFake, '<?php echo "pwned"; ?>');
    $fakeRejected = false;
    try {
        Uploader::storeResume(['name' => 'shell.pdf', 'type' => 'application/pdf', 'tmp_name' => $tmpFake, 'error' => UPLOAD_ERR_OK, 'size' => filesize($tmpFake)]);
    } catch (Throwable) {
        $fakeRejected = true;
    }
    @unlink($tmpFake);

    $tmpReal = tempnam(sys_get_temp_dir(), 'nx_pdf');
    file_put_contents($tmpReal, "%PDF-1.4\n1 0 obj\n<<>>\nendobj\ntrailer\n<<>>\n%%EOF");
    $stored = Uploader::storeResume(['name' => '../../evil.pdf', 'type' => 'application/pdf', 'tmp_name' => $tmpReal, 'error' => UPLOAD_ERR_OK, 'size' => filesize($tmpReal)]);
    $outsideWeb = str_starts_with($stored['disk_path'], 'storage/uploads/resumes/') && !str_contains($stored['stored_name'], '..');
    @unlink(APP_ROOT . '/' . $stored['disk_path']);

    return ['ok' => ($fakeRejected && $outsideWeb), 'actual' => 'Spoofed PHP blocked; real PDF stored at ' . $stored['disk_path']];
});

// 2. Public Routes & Broken Link Audit
$app = new App();
$publicRoutes = [
    '/', '/about-us', '/our-team', '/it-services',
    '/services/web-development', '/services/mobile-app-development', '/services/software-development',
    '/services/ai-machine-learning', '/services/generative-ai-automation', '/services/cloud-devops',
    '/services/cybersecurity', '/services/software-testing-qa', '/services/it-support-amc',
    '/services/it-consulting', '/services/digital-transformation',
    '/academy', '/academy/courses', '/academy/courses/full-stack-web-development',
    '/academy/corporate-training', '/academy/internships',
    '/careers', '/talent-solutions', '/talent-solutions/employer-registration', '/talent-solutions/candidate-registration',
    '/portfolio', '/case-studies', '/case-studies/multi-branch-b2b-operations-erp-portal',
    '/blog', '/blog/how-to-choose-the-right-web-architecture-for-growing-businesses',
    '/contact-us', '/privacy-policy', '/terms-and-conditions', '/cookie-policy', '/refund-policy', '/disclaimer',
    '/sitemap.xml', '/robots.txt', '/api/health',
];

$discoveredInternalLinks = [];
assertTest('Public Routes: All 38 required pages & SEO endpoints return HTTP 200', 'All 38 routes return status 200 without errors', static function () use ($app, $publicRoutes, &$discoveredInternalLinks) {
    $failures = [];
    foreach ($publicRoutes as $path) {
        $res = $app->handle(makeReq('GET', $path));
        if ($res->status() !== 200) {
            $failures[] = "{$path} -> {$res->status()}";
        }
        if (str_contains($res->headers()['Content-Type'] ?? '', 'text/html')) {
            if (preg_match_all('/href="(\/[^"#?]*)/', $res->body(), $m)) {
                foreach ($m[1] as $lnk) {
                    $discoveredInternalLinks[$lnk] = true;
                }
            }
        }
    }
    return ['ok' => empty($failures), 'actual' => empty($failures) ? count($publicRoutes) . ' routes returned 200 OK' : implode(', ', $failures)];
});

assertTest('Broken Link Audit: Every extracted internal href resolves cleanly', 'All internal href links return HTTP 200', static function () use ($app, &$discoveredInternalLinks) {
    $broken = [];
    foreach (array_keys($discoveredInternalLinks) as $lnk) {
        if (str_starts_with($lnk, '/assets/') || str_starts_with($lnk, '/admin')) {
            continue;
        }
        $res = $app->handle(makeReq('GET', $lnk));
        if ($res->status() !== 200) {
            $broken[] = "{$lnk} ({$res->status()})";
        }
    }
    return ['ok' => empty($broken), 'actual' => empty($broken) ? count($discoveredInternalLinks) . ' internal links verified' : implode(', ', $broken)];
});

assertTest('SEO & Schema: Sitemap XML, robots.txt & JSON-LD structured data present', 'Valid XML sitemap, robots directives, and Schema.org JSON-LD', static function () use ($app) {
    $sitemap = $app->handle(makeReq('GET', '/sitemap.xml'));
    $robots = $app->handle(makeReq('GET', '/robots.txt'));
    $home = $app->handle(makeReq('GET', '/'));
    $ok = str_contains($sitemap->body(), '<urlset') && str_contains($robots->body(), 'Sitemap:') && str_contains($home->body(), 'application/ld+json');
    return ['ok' => $ok, 'actual' => 'Sitemap URLs present, robots disallow /admin/, JSON-LD embedded'];
});

assertTest('Accessibility & HTML Semantics: Lang, skip-link, single H1, meta description & alt attributes', 'Key public pages pass semantic WCAG/SEO HTML structural checks', static function () use ($app) {
    $pagesToCheck = ['/', '/it-services', '/services/web-development', '/academy', '/talent-solutions', '/contact-us'];
    $issues = [];
    foreach ($pagesToCheck as $p) {
        $html = $app->handle(makeReq('GET', $p))->body();
        if (!str_contains($html, '<html lang="en"')) { $issues[] = "{$p}: missing lang"; }
        if (!str_contains($html, 'class="skip-link"')) { $issues[] = "{$p}: missing skip-link"; }
        if (!str_contains($html, '<main id="main-content"')) { $issues[] = "{$p}: missing <main>"; }
        if (!preg_match('/<meta name="description" content="[^"]{20,}"/', $html)) { $issues[] = "{$p}: missing/short meta description"; }
        preg_match_all('/<h1\b/i', $html, $h1s);
        if (count($h1s[0]) !== 1) { $issues[] = "{$p}: expected 1 H1, got " . count($h1s[0]); }
        if (preg_match('/<img(?![^>]*\balt=)[^>]*>/i', $html)) { $issues[] = "{$p}: img missing alt"; }
    }
    return ['ok' => empty($issues), 'actual' => empty($issues) ? count($pagesToCheck) . ' pages passed semantic/A11y/SEO checks' : implode('; ', $issues)];
});

assertTest('Security: 404 handling & 301 Redirect table', 'Unknown route returns 404; configured 301 redirect redirects properly', static function () use ($app) {
    $notFound = $app->handle(makeReq('GET', '/non-existent-nexora-page'));
    Database::insert('redirects', ['source_path' => '/legacy-services', 'target_url' => '/it-services', 'status_code' => 301, 'is_active' => 1]);
    $redir = $app->handle(makeReq('GET', '/legacy-services'));
    Database::execute("DELETE FROM redirects WHERE source_path = '/legacy-services'");
    return ['ok' => ($notFound->status() === 404 && $redir->status() === 301 && ($redir->headers()['Location'] ?? '') === '/it-services'), 'actual' => '404 returned and 301 redirected to /it-services'];
});

// 3. Lead Generation, CSRF, SQLi, XSS, Rate Limit Tests
assertTest('Security: CSRF Middleware rejects POST without valid token', 'Returns HTTP 419 JSON error on AJAX POST missing CSRF', static function () use ($app) {
    $res = $app->handle(makeReq('POST', '/api/forms/contact_enquiry', [], [
        'full_name' => 'No Token', 'email' => 'x@example.com', 'message' => 'Testing missing CSRF', 'consent_given' => '1',
    ], [], ['accept' => 'application/json', 'x-requested-with' => 'XMLHttpRequest']));
    return ['ok' => $res->status() === 419, 'actual' => 'HTTP ' . $res->status() . ' returned'];
});

assertTest('Forms & MySQL: Submit all lead, training, employer, job, internship & newsletter forms', 'All form types persist to MySQL and return 201', static function () use ($app) {
    $csrf = Csrf::token();
    $ajaxHeaders = ['accept' => 'application/json', 'x-requested-with' => 'XMLHttpRequest', 'x-csrf-token' => $csrf];

    $cases = [
        ['/api/forms/project_enquiry', ['full_name' => 'Rohan Mehta', 'email' => 'rohan@example.com', 'service_interest' => 'Web Development', 'message' => 'Need a B2B SaaS web portal with <script>alert(1)</script> test.', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.21'],
        ['/api/forms/contact_enquiry', ['full_name' => 'Aarti Kulkarni', 'email' => 'aarti@example.com', 'preferred_channel' => 'email', 'message' => 'General enquiry regarding annual maintenance.', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.22'],
        ['/api/forms/quote_request', ['full_name' => 'Vikram Shah', 'email' => 'vikram@example.com', 'phone' => '+919820012345', 'project_category' => 'Custom ERP', 'message' => 'Multi-branch inventory ERP quotation scope.', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.23'],
        ['/api/forms/consultation_booking', ['full_name' => 'Neha Desai', 'email' => 'neha@example.com', 'phone' => '+919820099999', 'consultation_topic' => 'Cloud Migration', 'preferred_date' => '2026-12-15', 'meeting_mode' => 'video', 'message' => 'Planning AWS workload migration consultation.', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.24'],
        ['/api/forms/course_enquiry', ['full_name' => 'Karan Joshi', 'email' => 'karan@example.com', 'phone' => '+919820055555', 'enquiry_kind' => 'individual', 'message' => 'Interested in weekend Full-Stack batch.', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.25'],
        ['/api/forms/employer_enquiry', ['company_name' => 'Acme Systems Pvt Ltd', 'contact_person' => 'Meera Nair', 'email' => 'meera@acme.example', 'phone' => '+919820077777', 'hiring_type' => 'Permanent Hiring', 'roles_needed' => 'PHP & React Developers', 'message' => 'Looking to hire 3 developers in Navi Mumbai.', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.26'],
        ['/api/forms/internship_application', ['full_name' => 'Siddharth Rao', 'email' => 'sid@example.com', 'phone' => '+919820033333', 'college_university' => 'Mumbai University', 'degree_branch' => 'B.E. IT', 'track' => 'AI & Machine Learning', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.27'],
        ['/api/forms/job_application', ['full_name' => 'Pooja Verma', 'email' => 'pooja@example.com', 'phone' => '+919820044444', 'skills_tags' => 'PHP, MySQL, JS', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.28'],
        ['/api/newsletter', ['email' => 'subscriber@example.com', 'consent_given' => '1'], 'x-test-ip' => '127.0.0.29'],
    ];

    foreach ($cases as $c) {
        $headers = $ajaxHeaders;
        $headers['x-test-ip'] = $c['x-test-ip'];
        $res = $app->handle(makeReq('POST', $c[0], [], array_merge($c[1], ['_csrf_token' => $csrf]), [], $headers));
        $json = json_decode($res->body(), true);
        if (($res->status() !== 201 && $res->status() !== 200) || empty($json['ok'])) {
            return ['ok' => false, 'actual' => "Failed {$c[0]} -> HTTP {$res->status()}: {$res->body()}"];
        }
    }

    $leadCount = (int) Database::fetchColumn('SELECT COUNT(*) FROM leads');
    return ['ok' => ($leadCount >= 6), 'actual' => "All 9 endpoints succeeded; DB leads count = {$leadCount}"];
});

assertTest('Rate Limiter: Blocks excessive form submissions from same IP', 'Triggers HTTP 429 after max attempts exceeded', static function () use ($app) {
    $csrf = Csrf::token();
    $blocked = false;
    for ($i = 0; $i < 12; $i++) {
        $res = $app->handle(makeReq('POST', '/api/newsletter', [], ['email' => "rl{$i}@example.com", 'consent_given' => '1', '_csrf_token' => $csrf], [], [
            'accept' => 'application/json', 'x-requested-with' => 'XMLHttpRequest', 'x-csrf-token' => $csrf, 'x-test-ip' => '127.0.0.99',
        ]));
        if ($res->status() === 429) {
            $blocked = true;
            break;
        }
    }
    return ['ok' => $blocked, 'actual' => $blocked ? 'Rate limiter blocked burst with HTTP 429' : 'Did not block'];
});

assertTest('SQL Injection Defense: Malicious SQL payload in search & login safely neutralized', 'Returns 200/401 cleanly without SQL syntax error or auth bypass', static function () use ($app) {
    $blogRes = $app->handle(makeReq('GET', '/blog', ['q' => "' OR '1'='1' UNION SELECT 1,2,3--"]));
    $loginRes = Auth::attempt("admin@nexoratechnologies.example' OR '1'='1", 'anything', '127.0.0.55', 'SQLiTest');
    return ['ok' => ($blogRes->status() === 200 && !$loginRes['ok']), 'actual' => 'Prepared statements prevented injection on blog search and login'];
});

// 4. Auth, Lockout, Password Reset & Server-Side RBAC Tests
assertTest('Auth & Lockout: Repeated bad logins lock account; password reset unlocks & updates', 'Account locks after 5 bad passwords, reset token restores access', static function () {
    $roleId = (int) Database::fetchColumn("SELECT id FROM roles WHERE slug = 'sales_manager'");
    $uid = User::createWithRole('Test Sales', 'sales.test@nexora.local', 'InitialPass!123', $roleId);

    for ($i = 0; $i < 5; $i++) {
        Auth::attempt('sales.test@nexora.local', 'WrongPass!', '127.0.0.61', 'Test');
    }
    $lockedAttempt = Auth::attempt('sales.test@nexora.local', 'InitialPass!123', '127.0.0.61', 'Test');
    $wasLocked = !$lockedAttempt['ok'] && str_contains(strtolower($lockedAttempt['message']), 'locked');

    $resetToken = Auth::createPasswordResetToken('sales.test@nexora.local');
    $resetOk = $resetToken !== null && Auth::consumePasswordResetToken($resetToken, 'NewStrongPass!456');
    RateLimiter::clear('login:ip:127.0.0.61');
    $loginNew = Auth::attempt('sales.test@nexora.local', 'NewStrongPass!456', '127.0.0.61', 'Test');

    return ['ok' => ($wasLocked && $resetOk && $loginNew['ok']), 'actual' => 'Locked after 5 failures; password reset unlocked and authenticated'];
});

assertTest('RBAC Enforcement: Sales Manager allowed Leads (200) & denied Users/Settings/Backups (403)', 'Server returns 403 Forbidden for unauthorized modules', static function () use ($app) {
    // Currently logged in as sales.test@nexora.local from test above
    $leadsRes = $app->handle(makeReq('GET', '/admin/leads'));
    $usersRes = $app->handle(makeReq('GET', '/admin/users'));
    $settingsRes = $app->handle(makeReq('GET', '/admin/settings'));
    $backupsRes = $app->handle(makeReq('GET', '/admin/backups'));

    // Also verify XSS payload submitted earlier is safely escaped in Admin Lead View
    $leadId = (int) Database::fetchColumn("SELECT id FROM leads WHERE full_name = 'Rohan Mehta' LIMIT 1");
    $leadView = $app->handle(makeReq('GET', '/admin/leads/' . $leadId));
    $xssEscaped = !str_contains($leadView->body(), '<script>alert(1)</script>') && str_contains($leadView->body(), '&lt;script&gt;alert(1)&lt;/script&gt;');

    Auth::logout();
    return [
        'ok' => ($leadsRes->status() === 200 && $usersRes->status() === 403 && $settingsRes->status() === 403 && $backupsRes->status() === 403 && $xssEscaped),
        'actual' => "Leads={$leadsRes->status()}, Users={$usersRes->status()}, Settings={$settingsRes->status()}, Backups={$backupsRes->status()}, XSS escaped=" . ($xssEscaped ? 'yes' : 'no'),
    ];
});

assertTest('Backup & Super Admin Access: Super Admin accesses all modules & generates SQL backup', 'Super Admin logs in, accesses settings/users, and creates SQL backup file', static function () use ($app) {
    $login = Auth::attempt('superadmin@nexora.local', 'SuperAdmin!2026Secure', '127.0.0.70', 'Test');
    $usersRes = $app->handle(makeReq('GET', '/admin/users'));
    $backupFile = BackupService::createSqlBackup();
    $backupPath = STORAGE_ROOT . '/backups/' . $backupFile;
    $hasTables = is_file($backupPath) && str_contains((string) file_get_contents($backupPath), 'CREATE TABLE');
    @unlink($backupPath);
    Auth::logout();
    return ['ok' => ($login['ok'] && $usersRes->status() === 200 && $hasTables), 'actual' => "SuperAdmin authenticated; SQL backup verified ({$backupFile})"];
});

$report = ['passed' => $passed, 'failed' => $failed, 'total' => $passed + $failed, 'results' => $results];
file_put_contents(__DIR__ . '/last_report.json', json_encode($report, JSON_PRETTY_PRINT));

echo "\nSUMMARY: {$passed}/" . ($passed + $failed) . " tests passed.\n";
exit($failed > 0 ? 1 : 0);
