<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Careers at Nexora Technologies</h1>
    <p class="lead-text">Build impactful software, AI systems, cloud platforms, and training cohorts alongside thoughtful engineers.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 style="margin-bottom:1.5rem;">Current Open Positions</h2>
    <?php if (!empty($jobs)): ?>
      <div class="grid-2" style="margin-bottom:3.5rem;">
        <?php foreach ($jobs as $job): ?>
          <article class="card">
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:0.65rem;">
              <span class="badge"><?= View::e($job['employment_type']) ?></span>
              <span class="badge"><?= View::e($job['work_mode']) ?></span>
            </div>
            <h3><?= View::e($job['title']) ?></h3>
            <p style="font-size:0.86rem;color:var(--text-muted);margin:0 0 0.75rem;">
              <?= View::e($job['location']) ?> &bull; Exp: <?= View::e($job['experience_range']) ?>
            </p>
            <p style="font-size:0.92rem;color:var(--text-secondary);"><?= View::e($job['summary']) ?></p>
            <?php if (!empty($job['requirements'])): ?>
              <ul style="font-size:0.86rem;color:var(--text-secondary);padding-left:1.2rem;">
                <?php foreach (array_slice($job['requirements'], 0, 3) as $req): ?>
                  <li><?= View::e($req) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
            <div style="margin-top:auto;padding-top:0.75rem;">
              <a href="#apply-job" class="btn btn-outline btn-sm">Apply for This Role</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card" style="margin-bottom:3rem;">
        <p style="margin:0;">No active openings are listed right now, but you may submit a general application below.</p>
      </div>
    <?php endif; ?>

    <div class="card" id="apply-job" style="max-width:820px;margin:0 auto;">
      <h2>Submit Your Job Application</h2>
      <form action="/api/forms/job_application" method="POST" enctype="multipart/form-data" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="form-grid">
          <div class="form-group full">
            <label class="form-label" for="ja-job">Position Applying For</label>
            <select id="ja-job" class="form-control" name="job_id">
              <option value="">General Application / Talent Pool</option>
              <?php foreach ($jobs as $job): ?>
                <option value="<?= (int) $job['id'] ?>"><?= View::e($job['title']) ?> (<?= View::e($job['location']) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label class="form-label" for="ja-name">Full Name *</label><input id="ja-name" class="form-control" name="full_name" required></div>
          <div class="form-group"><label class="form-label" for="ja-email">Email *</label><input id="ja-email" class="form-control" type="email" name="email" required></div>
          <div class="form-group"><label class="form-label" for="ja-phone">Phone *</label><input id="ja-phone" class="form-control" type="tel" name="phone" required></div>
          <div class="form-group"><label class="form-label" for="ja-loc">Current Location</label><input id="ja-loc" class="form-control" name="current_location" placeholder="e.g., Navi Mumbai"></div>
          <div class="form-group"><label class="form-label" for="ja-exp">Total Experience</label><input id="ja-exp" class="form-control" name="experience_years" placeholder="e.g., 3 Years / Fresher"></div>
          <div class="form-group"><label class="form-label" for="ja-skills">Key Skills</label><input id="ja-skills" class="form-control" name="skills_tags" placeholder="PHP, MySQL, React, Python..."></div>
          <div class="form-group"><label class="form-label" for="ja-li">LinkedIn URL</label><input id="ja-li" class="form-control" type="url" name="linkedin_url" placeholder="https://linkedin.com/in/..."></div>
          <div class="form-group"><label class="form-label" for="ja-res">Resume / CV (PDF, DOC, DOCX, max 5 MB)</label><input id="ja-res" class="form-control" type="file" name="resume" accept=".pdf,.doc,.docx"></div>
          <div class="form-group full"><label class="form-label" for="ja-cov">Cover Note</label><textarea id="ja-cov" class="form-control" name="cover_letter" rows="3"></textarea></div>
        </div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I agree to Nexora Technologies processing my application data per the <a href="/privacy-policy">Privacy Policy</a>.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Submit Application</button>
      </form>
    </div>
  </div>
</section>
