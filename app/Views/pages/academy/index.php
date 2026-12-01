<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <span class="eyebrow">Division 03 &bull; Nexora Academy</span>
    <h1 style="margin-top:0.85rem;">Practical Engineering Training, Internships &amp; Corporate Upskilling</h1>
    <p class="lead-text">Project-based programs in Full-Stack Development, Python, Java, AI &amp; ML, Data Science, Cloud &amp; DevOps, and Software Testing—mentored by practicing engineers.</p>
    <div style="display:flex;flex-wrap:wrap;gap:0.9rem;margin-top:1.75rem;">
      <a href="/academy/courses" class="btn btn-primary">Explore All Courses</a>
      <a href="/academy/internships" class="btn btn-secondary">Apply for Internships</a>
      <a href="/academy/corporate-training" class="btn btn-secondary">Corporate Training</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-3" style="margin-bottom:3.5rem;">
      <div class="card">
        <h3>Project-Based Learning</h3>
        <p style="color:var(--text-secondary);margin:0;">Every cohort focuses on real codebases, Git workflows, code reviews, and deployable capstone projects rather than slide-only theory.</p>
      </div>
      <div class="card">
        <h3>Industrial Training &amp; Internships</h3>
        <p style="color:var(--text-secondary);margin:0;">Structured internship tracks for college students and fresh graduates seeking hands-on SDLC exposure.</p>
      </div>
      <div class="card">
        <h3>Custom Corporate Programs</h3>
        <p style="color:var(--text-secondary);margin:0;">Tailored workshops and multi-week engineering bootcamps for IT teams adopting AI, Cloud, or QA automation.</p>
      </div>
    </div>

    <h2 style="margin-bottom:1.5rem;">Featured Training Programs</h2>
    <div class="grid-3">
      <?php foreach ($courses as $c): ?>
        <article class="card">
          <div style="display:flex;justify-content:space-between;gap:0.5rem;flex-wrap:wrap;">
            <span class="badge"><?= View::e($c['category']) ?></span>
            <span style="font-size:0.8rem;color:var(--text-muted);font-weight:600;"><?= View::e($c['duration']) ?></span>
          </div>
          <h3 style="margin-top:0.85rem;"><?= View::e($c['title']) ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($c['summary']) ?></p>
          <a href="/academy/courses/<?= View::e($c['slug']) ?>" class="btn btn-outline btn-sm">View Syllabus &amp; Enquire</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
