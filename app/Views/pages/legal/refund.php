<?php
use Nexora\Core\View;
$infoEmail = $site['email']['info_email'] ?? 'info@nexoratechnologies.example';
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Refund &amp; Cancellation Policy</h1>
    <p>Applies to Nexora Academy training programs and project/consulting retainers where applicable.</p>
  </div>
</section>
<section class="section">
  <div class="container" style="max-width:860px;">
    <h2>1. IT Solutions, Consulting &amp; Recruitment Services</h2>
    <p>Fees, milestones, and cancellation terms for custom software development, consulting retainers, AMC plans, and recruitment services are governed strictly by the signed Statement of Work (SOW) or service agreement.</p>
    <h2>2. Nexora Academy Training Programs</h2>
    <p>Batch transfers or cancellation requests submitted prior to cohort commencement are evaluated in accordance with the written enrollment terms issued at registration. Once substantial course delivery or digital material access has commenced, refunds are subject to pro-rata or non-refundable rules specified on the enrollment invoice.</p>
    <h2>3. Contact for Billing Queries</h2>
    <p>For billing or refund clarifications, write to <a href="mailto:<?= View::e($infoEmail) ?>"><?= View::e($infoEmail) ?></a> with your invoice or reference number.</p>
  </div>
</section>
