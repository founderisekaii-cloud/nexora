<?php
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <span class="eyebrow">Division 04 &bull; Nexora Talent Solutions</span>
    <h1 style="margin-top:0.85rem;">IT Recruitment, Technical Staffing &amp; Talent Consulting</h1>
    <p class="lead-text">Connecting technology employers across India, UAE, and Europe with technically screened software, AI, cloud, and QA professionals.</p>
    <div style="display:flex;flex-wrap:wrap;gap:0.9rem;margin-top:1.75rem;">
      <a href="/talent-solutions/employer-registration" class="btn btn-primary">Employer Registration (Hire Talent)</a>
      <a href="/talent-solutions/candidate-registration" class="btn btn-secondary">Candidate Registration (Submit Profile)</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 style="margin-bottom:1.75rem;">Our Recruitment &amp; Staffing Services</h2>
    <div class="grid-3">
      <?php
      $offerings = [
          ['Permanent IT Hiring', 'End-to-end sourcing, technical screening, and interview coordination for full-time engineering and leadership roles.'],
          ['Contract & Project Staffing', 'Rapidly deploy skilled developers, QA engineers, and DevOps specialists for time-bound delivery sprints.'],
          ['Fresher & Campus Recruitment', 'Structured aptitude, coding, and project evaluation drives to identify trainable engineering graduates.'],
          ['Experienced Specialist Hiring', 'Targeted search for senior architects, AI/ML engineers, cloud leads, and cybersecurity specialists.'],
          ['Internship-to-Hire Pipelines', 'Structured industrial internship tracks enabling organizations to evaluate talent on real work before full-time offers.'],
          ['Recruitment Consulting', 'Hiring process design, technical interview rubrics, and job description calibration for growing tech teams.'],
      ];
      foreach ($offerings as [$title, $desc]):
      ?>
        <article class="card">
          <h3><?= View::e($title) ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);margin:0;"><?= View::e($desc) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?= View::partial('partials/cta-banner', [
    'heading' => 'Need to Scale Your Engineering Team or Explore New Roles?',
    'subtext' => 'Register your hiring requirements as an employer or submit your profile as a technology professional.',
]) ?>
