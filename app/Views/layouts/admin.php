<?php
use Nexora\Core\Auth;
use Nexora\Core\Csrf;
use Nexora\Core\View;

$isLoggedIn = Auth::check();
$user = Auth::user();
$seoTitle = $seo['seo_title'] ?? 'Nexora Admin';
$path = $currentPath ?? '/admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= View::e($seoTitle) ?></title>
  <link rel="icon" type="image/svg+xml" href="/assets/img/brand/favicon.svg">
  <link rel="stylesheet" href="<?= View::e(View::asset('css/admin.css')) ?>">
</head>
<body>
<?php if (!$isLoggedIn): ?>
  <?= $content ?? '' ?>
<?php else: ?>
  <div class="adm-shell">
    <aside class="adm-sidebar">
      <div class="adm-brand">NEXORA ADMIN</div>
      <a href="/admin" class="adm-nav-link <?= $path === '/admin' ? 'active' : '' ?>">Dashboard Overview</a>

      <?php if (Auth::can('leads.view')): ?>
        <div class="adm-nav-group">CRM &amp; Leads</div>
        <a href="/admin/leads" class="adm-nav-link <?= str_starts_with($path, '/admin/leads') ? 'active' : '' ?>">All Leads &amp; Enquiries</a>
      <?php endif; ?>

      <?php if (Auth::can('courses.view')): ?>
        <div class="adm-nav-group">Nexora Academy</div>
        <a href="/admin/academy/courses" class="adm-nav-link <?= str_starts_with($path, '/admin/academy') ? 'active' : '' ?>">Courses &amp; Enquiries</a>
      <?php endif; ?>

      <?php if (Auth::can('talent.view')): ?>
        <div class="adm-nav-group">Talent Solutions</div>
        <a href="/admin/talent/jobs" class="adm-nav-link <?= $path === '/admin/talent/jobs' ? 'active' : '' ?>">Job Vacancies</a>
        <a href="/admin/talent/applications" class="adm-nav-link <?= str_starts_with($path, '/admin/talent/applications') ? 'active' : '' ?>">Applications &amp; Employers</a>
      <?php endif; ?>

      <?php if (Auth::can('content.view') || Auth::can('media.manage') || Auth::can('seo.manage')): ?>
        <div class="adm-nav-group">CMS &amp; SEO</div>
        <?php if (Auth::can('content.view')): ?>
          <a href="/admin/content/services" class="adm-nav-link <?= str_starts_with($path, '/admin/content/services') ? 'active' : '' ?>">Service Pages</a>
          <a href="/admin/content/portfolio" class="adm-nav-link <?= str_starts_with($path, '/admin/content/portfolio') ? 'active' : '' ?>">Portfolio &amp; Cases</a>
          <a href="/admin/content/blog" class="adm-nav-link <?= str_starts_with($path, '/admin/content/blog') ? 'active' : '' ?>">Blog Articles</a>
        <?php endif; ?>
        <?php if (Auth::can('media.manage')): ?>
          <a href="/admin/media" class="adm-nav-link <?= str_starts_with($path, '/admin/media') ? 'active' : '' ?>">Media Library</a>
        <?php endif; ?>
        <?php if (Auth::can('seo.manage')): ?>
          <a href="/admin/seo" class="adm-nav-link <?= $path === '/admin/seo' ? 'active' : '' ?>">SEO Metadata</a>
          <a href="/admin/seo/redirects" class="adm-nav-link <?= $path === '/admin/seo/redirects' ? 'active' : '' ?>">301 Redirects</a>
        <?php endif; ?>
      <?php endif; ?>

      <?php if (Auth::can('users.view') || Auth::can('settings.manage') || Auth::can('email.manage') || Auth::can('logs.view') || Auth::can('backups.manage')): ?>
        <div class="adm-nav-group">Administration</div>
        <?php if (Auth::can('users.view')): ?>
          <a href="/admin/users" class="adm-nav-link <?= $path === '/admin/users' ? 'active' : '' ?>">Users</a>
        <?php endif; ?>
        <?php if (Auth::can('roles.manage')): ?>
          <a href="/admin/roles" class="adm-nav-link <?= $path === '/admin/roles' ? 'active' : '' ?>">Roles &amp; Permissions</a>
        <?php endif; ?>
        <?php if (Auth::can('email.manage')): ?>
          <a href="/admin/email-settings" class="adm-nav-link <?= $path === '/admin/email-settings' ? 'active' : '' ?>">Email &amp; SMTP</a>
        <?php endif; ?>
        <?php if (Auth::can('settings.manage')): ?>
          <a href="/admin/settings" class="adm-nav-link <?= $path === '/admin/settings' ? 'active' : '' ?>">Website Settings</a>
        <?php endif; ?>
        <?php if (Auth::can('logs.view')): ?>
          <a href="/admin/logs/audit" class="adm-nav-link <?= $path === '/admin/logs/audit' ? 'active' : '' ?>">Audit Logs</a>
          <a href="/admin/logs/emails" class="adm-nav-link <?= $path === '/admin/logs/emails' ? 'active' : '' ?>">Email Logs</a>
        <?php endif; ?>
        <?php if (Auth::can('backups.manage')): ?>
          <a href="/admin/backups" class="adm-nav-link <?= $path === '/admin/backups' ? 'active' : '' ?>">Database Backups</a>
        <?php endif; ?>
      <?php endif; ?>
    </aside>

    <div class="adm-main">
      <header class="adm-topbar">
        <div>
          <strong><?= View::e($user['full_name'] ?? 'Admin') ?></strong>
          <span style="font-size:0.8rem;color:var(--adm-muted);margin-left:0.5rem;">(<?= View::e(implode(', ', Auth::roles())) ?>)</span>
        </div>
        <div style="display:flex;align-items:center;gap:0.75rem;">
          <a href="/" target="_blank" rel="noopener" class="adm-btn adm-btn-secondary adm-btn-sm">View Public Site</a>
          <form action="/admin/logout" method="POST" style="margin:0;">
            <?= Csrf::inputField() ?>
            <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Sign Out</button>
          </form>
        </div>
      </header>
      <div class="adm-content">
        <?php if (!empty($flashSuccess)): ?><div class="adm-flash-ok"><?= View::e($flashSuccess) ?></div><?php endif; ?>
        <?php if (!empty($flashError)): ?><div class="adm-flash-err"><?= View::e($flashError) ?></div><?php endif; ?>
        <?= $content ?? '' ?>
      </div>
    </div>
  </div>
<?php endif; ?>
  <script defer src="<?= View::e(View::asset('js/admin.js')) ?>"></script>
</body>
</html>
