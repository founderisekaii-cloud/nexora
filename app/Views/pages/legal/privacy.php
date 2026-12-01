<?php
use Nexora\Core\View;
$company = $site['company'] ?? [];
$infoEmail = $site['email']['info_email'] ?? 'info@nexoratechnologies.example';
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Privacy Policy</h1>
    <p>Effective Date: <?= date('F Y') ?> &bull; <?= View::e($company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED') ?></p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:860px;">
    <h2>1. Information We Collect</h2>
    <p>We collect personal and business information that you voluntarily provide through project enquiry, quotation, consultation, course enquiry, internship, recruitment, and newsletter forms (such as name, email, phone number, organization, and uploaded resumes).</p>
    <h2>2. Purpose &amp; Lawful Basis of Processing</h2>
    <p>Information is processed strictly to respond to your enquiries, evaluate job/internship applications, manage training enrollments, provide contracted IT/consulting services, and maintain platform security (including rate limiting and spam prevention).</p>
    <h2>3. Data Security &amp; Retention</h2>
    <p>Form submissions are transmitted over HTTPS, validated server-side, stored in protected databases with role-based access controls, and resumes are stored outside the public web root. We do not sell personal information to third parties.</p>
    <h2>4. Cookies &amp; Consent</h2>
    <p>Essential security cookies operate automatically to protect sessions and CSRF integrity. Non-essential analytics tools are loaded only after explicit user consent via our cookie preferences banner.</p>
    <h2>5. Your Rights &amp; Contact</h2>
    <p>You may request access, correction, or deletion of your submitted personal data by emailing <a href="mailto:<?= View::e($infoEmail) ?>"><?= View::e($infoEmail) ?></a>. <em>[Note: Have qualified legal counsel review regional compliance clauses such as India DPDP Act / GDPR / UAE PDPL prior to commercial launch.]</em></p>
  </div>
</section>
