<?php
use Nexora\Core\Csrf;
?>
<section class="page-hero">
  <div class="container">
    <?= \Nexora\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Candidate Registration</h1>
    <p class="lead-text">Join the Nexora Talent Solutions network for permanent, contract, and fresher IT opportunities across India, UAE, and remote international teams.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:860px;">
    <div class="card">
      <h2>Submit Your Professional Profile</h2>
      <form action="/api/forms/candidate_registration" method="POST" enctype="multipart/form-data" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="form-grid">
          <div class="form-group"><label class="form-label" for="cn-name">Full Name *</label><input id="cn-name" class="form-control" name="full_name" required></div>
          <div class="form-group"><label class="form-label" for="cn-email">Email *</label><input id="cn-email" class="form-control" type="email" name="email" required></div>
          <div class="form-group"><label class="form-label" for="cn-phone">Phone *</label><input id="cn-phone" class="form-control" type="tel" name="phone" required></div>
          <div class="form-group"><label class="form-label" for="cn-loc">Current City / Country</label><input id="cn-loc" class="form-control" name="current_location" placeholder="e.g., Thane / Pune / Dubai"></div>
          <div class="form-group"><label class="form-label" for="cn-role">Current / Target Role</label><input id="cn-role" class="form-control" name="current_role" placeholder="e.g., Full-Stack Developer"></div>
          <div class="form-group"><label class="form-label" for="cn-exp">Years of Experience</label><input id="cn-exp" class="form-control" name="experience_years" placeholder="e.g., Fresher / 4 Years"></div>
          <div class="form-group"><label class="form-label" for="cn-not">Notice Period</label><input id="cn-not" class="form-control" name="notice_period" placeholder="e.g., Immediate / 30 Days"></div>
          <div class="form-group"><label class="form-label" for="cn-ctc">Expected Compensation</label><input id="cn-ctc" class="form-control" name="expected_ctc" placeholder="Optional"></div>
          <div class="form-group full"><label class="form-label" for="cn-skills">Primary Technical Skills</label><input id="cn-skills" class="form-control" name="skills_tags" placeholder="Java, Spring Boot, Python, React, AWS, MySQL..."></div>
          <div class="form-group"><label class="form-label" for="cn-li">LinkedIn URL</label><input id="cn-li" class="form-control" type="url" name="linkedin_url"></div>
          <div class="form-group"><label class="form-label" for="cn-res">Upload Resume (PDF, DOC, DOCX — max 5 MB)</label><input id="cn-res" class="form-control" type="file" name="resume" accept=".pdf,.doc,.docx"></div>
          <div class="form-group full"><label class="form-label" for="cn-note">Career Summary / Preferences</label><textarea id="cn-note" class="form-control" name="cover_letter" rows="3"></textarea></div>
        </div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I consent to Nexora Talent Solutions storing and reviewing my profile per the <a href="/privacy-policy">Privacy Policy</a>.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Register Profile</button>
      </form>
    </div>
  </div>
</section>
