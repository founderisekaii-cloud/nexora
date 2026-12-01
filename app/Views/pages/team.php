<?php
use Nexora\Core\View;
$roles = [
    ['role' => 'Principal Software Architecture & Engineering Lead', 'division' => 'Nexora IT Solutions', 'bio' => '[Placeholder: Executive profile pending verified leadership bio] Leads full-stack web, enterprise software, and API architecture standards across client projects.'],
    ['role' => 'AI, Automation & Data Science Practice Lead', 'division' => 'Nexora IT Solutions', 'bio' => '[Placeholder: Executive profile pending verified leadership bio] Oversees applied machine learning, RAG knowledge assistants, and workflow automation systems.'],
    ['role' => 'Cloud, DevOps & Cybersecurity Advisory Lead', 'division' => 'Nexora Consulting', 'bio' => '[Placeholder: Executive profile pending verified leadership bio] Directs cloud migration blueprints, CI/CD pipelines, OWASP reviews, and infrastructure hardening.'],
    ['role' => 'Head of Curriculum & Technical Mentorship', 'division' => 'Nexora Academy', 'bio' => '[Placeholder: Executive profile pending verified leadership bio] Designs project-based training cohorts, corporate bootcamps, and industrial internship tracks.'],
    ['role' => 'Talent Acquisition & Technical Screening Lead', 'division' => 'Nexora Talent Solutions', 'bio' => '[Placeholder: Executive profile pending verified leadership bio] Manages employer staffing partnerships, technical screening rubrics, and candidate placement pipelines.'],
    ['role' => 'Quality Assurance & Delivery Governance Lead', 'division' => 'Delivery Operations', 'bio' => '[Placeholder: Executive profile pending verified leadership bio] Champions Playwright automation, accessibility compliance, and SLA-backed AMC support.'],
];
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Our Leadership &amp; Practice Team</h1>
    <p class="lead-text">Multidisciplinary engineers, consultants, technical mentors, and talent specialists working collaboratively across our four divisions.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="alert alert-success" style="margin-bottom:2rem;">
      <strong>Transparency Notice:</strong> Leadership profiles below display practice roles using clearly marked placeholders until official team biographies and photographs are published via Company Management.
    </div>
    <div class="grid-3">
      <?php foreach ($roles as $member): ?>
        <article class="card">
          <span class="badge"><?= View::e($member['division']) ?></span>
          <h3 style="margin-top:0.8rem;"><?= View::e($member['role']) ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);margin:0;"><?= View::e($member['bio']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div style="margin-top:2.5rem;text-align:center;">
      <a href="/careers" class="btn btn-primary">Explore Open Positions at Nexora</a>
    </div>
  </div>
</section>
