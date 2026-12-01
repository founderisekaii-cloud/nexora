<?php

use Nexora\Core\View;
use Nexora\Models\Setting;

$company = $site['company'] ?? [];
$analytics = $site['analytics'] ?? [];
$security = $site['security'] ?? [];
$gsc = $analytics['gsc_verification'] ?? '';
$seoTitle = $seo['seo_title'] ?? 'Nexora Technologies Private Limited';
$metaDesc = $seo['meta_description'] ?? '';
$canonical = $seo['canonical_url'] ?? '';
$robots = $seo['robots_directive'] ?? 'index, follow';
$ogImage = $seo['og_image'] ?? '/assets/img/brand/og-default.svg';
if ($ogImage !== '' && str_starts_with($ogImage, '/')) {
    $baseUrl = rtrim(\Nexora\Core\Env::get('APP_URL', 'https://www.nexoratechnologies.example'), '/');
    $ogImageAbs = $baseUrl . $ogImage;
} else {
    $ogImageAbs = $ogImage;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= View::e($seoTitle) ?></title>
  <meta name="description" content="<?= View::e($metaDesc) ?>">
  <meta name="robots" content="<?= View::e($robots) ?>">
  <meta name="csrf-token" content="<?= View::e($csrfToken ?? '') ?>">
  <?php if ($canonical !== ''): ?>
  <link rel="canonical" href="<?= View::e($canonical) ?>">
  <?php endif; ?>
  <?php if ($gsc !== ''): ?>
  <meta name="google-site-verification" content="<?= View::e($gsc) ?>">
  <?php endif; ?>

  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= View::e($company['short_name'] ?? 'Nexora Technologies') ?>">
  <meta property="og:title" content="<?= View::e($seo['og_title'] ?? $seoTitle) ?>">
  <meta property="og:description" content="<?= View::e($seo['og_description'] ?? $metaDesc) ?>">
  <?php if ($canonical !== ''): ?>
  <meta property="og:url" content="<?= View::e($canonical) ?>">
  <?php endif; ?>
  <meta property="og:image" content="<?= View::e($ogImageAbs) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= View::e($seo['og_title'] ?? $seoTitle) ?>">
  <meta name="twitter:description" content="<?= View::e($seo['og_description'] ?? $metaDesc) ?>">

  <link rel="icon" type="image/svg+xml" href="/assets/img/brand/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= View::e(View::asset('css/app.css')) ?>">

  <?php if (!empty($schemaJsonLd) && is_array($schemaJsonLd)): ?>
    <?php foreach ($schemaJsonLd as $schemaObj): ?>
      <script type="application/ld+json"><?= json_encode($schemaObj, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endforeach; ?>
  <?php endif; ?>
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <?= View::partial('partials/header', ['site' => $site, 'currentPath' => $currentPath ?? '/']) ?>

  <main id="main-content" tabindex="-1">
    <?php if ($flashOk = \Nexora\Core\Session::flash('form_success')): ?>
      <div class="container" style="padding-top: 1rem;">
        <div class="alert alert-success" role="status"><?= View::e($flashOk) ?></div>
      </div>
    <?php endif; ?>
    <?php if ($flashErr = \Nexora\Core\Session::flash('form_error')): ?>
      <div class="container" style="padding-top: 1rem;">
        <div class="alert alert-error" role="alert"><?= View::e($flashErr) ?></div>
      </div>
    <?php endif; ?>

    <?= $content ?? '' ?>
  </main>

  <?= View::partial('partials/footer', ['site' => $site, 'csrfToken' => $csrfToken ?? '']) ?>
  <?= View::partial('partials/whatsapp-widget', ['site' => $site]) ?>
  <?= View::partial('partials/cookie-consent') ?>
  <?= View::partial('partials/lead-modals', ['csrfToken' => $csrfToken ?? '']) ?>

  <div id="nexora-analytics-config"
       hidden
       data-ga4="<?= View::e($analytics['ga4_id'] ?? '') ?>"
       data-gtm="<?= View::e($analytics['gtm_id'] ?? '') ?>"
       data-clarity="<?= View::e($analytics['clarity_id'] ?? '') ?>"
       data-meta="<?= View::e($analytics['meta_pixel_id'] ?? '') ?>"></div>

  <script defer src="<?= View::e(View::asset('js/app.js')) ?>"></script>
</body>
</html>
