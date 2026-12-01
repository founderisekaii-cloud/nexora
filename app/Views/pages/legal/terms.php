<?php
use Nexora\Core\View;
$company = $site['company'] ?? [];
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Terms and Conditions</h1>
    <p><?= View::e($company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED') ?></p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:860px;">
    <h2>1. Acceptance of Terms</h2>
    <p>By accessing this website, you agree to comply with these Terms and Conditions and applicable laws.</p>
    <h2>2. Services, Proposals &amp; Statements of Work</h2>
    <p>Descriptions of IT solutions, consulting, training courses, and recruitment services on this website are informational. Commercial engagements are governed exclusively by executed Master Service Agreements (MSAs), Statements of Work (SOWs), or enrollment agreements.</p>
    <h2>3. Intellectual Property</h2>
    <p>All branding, software architectures, course materials, and editorial content published on this site remain the intellectual property of <?= View::e($company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED') ?> unless otherwise agreed in writing.</p>
    <h2>4. Acceptable Use</h2>
    <p>Automated scraping, unauthorized vulnerability probing, spam submissions, or attempts to bypass access controls are strictly prohibited.</p>
    <h2>5. Governing Law</h2>
    <p>These terms are governed by the laws of India, with jurisdiction subject to competent courts in Maharashtra, India, unless specified otherwise in a written client contract. <em>[Subject to final legal counsel review.]</em></p>
  </div>
</section>
