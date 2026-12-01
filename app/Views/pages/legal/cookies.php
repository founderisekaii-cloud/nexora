<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Cookie Policy</h1>
    <p>How Nexora Technologies uses essential and consent-gated cookies.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:860px;">
    <h2>1. Essential Cookies</h2>
    <p>Essential cookies (such as session identifiers and CSRF protection tokens) are required for form security and admin authentication. They cannot be disabled without breaking core security controls.</p>
    <h2>2. Analytics &amp; Marketing Cookies</h2>
    <p>Analytics scripts (such as Google Analytics 4, Google Tag Manager, or Microsoft Clarity, when configured) remain disabled until you explicitly select <strong>Accept All</strong> in our cookie consent banner.</p>
    <h2>3. Managing Preferences</h2>
    <p>You can update your cookie preferences at any time using the <a href="#" data-open-cookie-prefs>Cookie Settings</a> link in the website footer or through your browser settings.</p>
  </div>
</section>
