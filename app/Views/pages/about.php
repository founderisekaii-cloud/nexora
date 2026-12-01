<?php
use Nexora\Core\View;
$company = $site['company'] ?? [];
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>About <?= View::e($company['short_name'] ?? 'Nexora Technologies') ?></h1>
    <p class="lead-text"><strong><?= View::e($company['tagline'] ?? 'Innovate. Develop. Transform. Deliver.') ?></strong> — A multidisciplinary technology company uniting software engineering, consulting, technical training, and IT recruitment.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div>
      <h2>Who We Are</h2>
      <p><strong>NEXORA TECHNOLOGIES PRIVATE LIMITED</strong> is built to bridge four interconnected needs modern organizations face: building dependable software systems, making sound architectural decisions, developing skilled engineering talent, and hiring the right specialists.</p>
      <p>From our base serving Navi Mumbai, Mumbai, Thane, and Pune across India to remote and enterprise clients in the UAE, Middle East, and Europe, we emphasize transparent engineering, security by design, and measurable long-term maintainability.</p>
      <h3 style="margin-top:1.75rem;">Our Core Operating Principles</h3>
      <ul>
        <li><strong>Honest Engineering:</strong> Practical architectures tailored to your stage and budget—never unnecessary complexity.</li>
        <li><strong>Built-In Security &amp; Privacy:</strong> Prepared statements, OWASP-aligned controls, and consent-first data practices.</li>
        <li><strong>Integrity in Communication:</strong> Zero fabricated statistics, realistic timelines, and clear documentation.</li>
      </ul>
    </div>
    <div class="card">
      <h3>Corporate Snapshot</h3>
      <p style="font-size:0.92rem;color:var(--text-secondary);"><strong>Legal Entity:</strong> <?= View::e($company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED') ?></p>
      <p style="font-size:0.92rem;color:var(--text-secondary);"><strong>Registration / CIN:</strong> <?= View::e($company['cin_placeholder'] ?? '[Pending Verified CIN]') ?></p>
      <p style="font-size:0.92rem;color:var(--text-secondary);"><strong>Registered Office:</strong> <?= View::e($company['registered_address'] ?? '[Placeholder Address]') ?></p>
      <p style="font-size:0.92rem;color:var(--text-secondary);"><strong>Markets Served:</strong> <?= View::e($company['delivery_regions'] ?? 'Navi Mumbai, Mumbai, Thane, Pune, India, UAE, Europe') ?></p>
      <div style="margin-top:1rem;display:flex;gap:0.75rem;flex-wrap:wrap;">
        <a href="/our-team" class="btn btn-outline btn-sm">Meet Our Team</a>
        <a href="/contact-us" class="btn btn-primary btn-sm">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?= View::partial('partials/cta-banner') ?>
