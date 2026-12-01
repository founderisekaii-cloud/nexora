<?php
use Nexora\Core\Csrf;
?>
<section class="page-hero">
  <div class="container">
    <?= \Nexora\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Industrial Training &amp; Internship Programs</h1>
    <p class="lead-text">Gain hands-on project experience under engineering mentorship across Web Development, Python/Java, AI/ML, Cloud/DevOps, and Software QA.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div>
      <h2>Structured Real-World Exposure</h2>
      <p>Our internship and industrial training tracks are designed for engineering, BCA, MCA, B.Sc. IT, and diploma students as well as recent graduates.</p>
      <ul>
        <li>Structured onboarding into Git version control, agile sprints, and code review etiquette.</li>
        <li>Guided mini-projects and capstone deliverables evaluated by senior engineers.</li>
        <li>Transparent evaluation and genuine project completion documentation—no misleading job guarantees.</li>
      </ul>
    </div>

    <div class="card">
      <h2>Internship Application Form</h2>
      <form action="/api/forms/internship_application" method="POST" enctype="multipart/form-data" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="form-grid">
          <div class="form-group"><label class="form-label" for="in-name">Full Name *</label><input id="in-name" class="form-control" name="full_name" required></div>
          <div class="form-group"><label class="form-label" for="in-email">Email *</label><input id="in-email" class="form-control" type="email" name="email" required></div>
          <div class="form-group"><label class="form-label" for="in-phone">Phone *</label><input id="in-phone" class="form-control" type="tel" name="phone" required></div>
          <div class="form-group"><label class="form-label" for="in-col">College / University *</label><input id="in-col" class="form-control" name="college_university" required></div>
          <div class="form-group"><label class="form-label" for="in-deg">Degree &amp; Branch *</label><input id="in-deg" class="form-control" name="degree_branch" required placeholder="e.g., B.E. Computer Engineering"></div>
          <div class="form-group"><label class="form-label" for="in-yr">Graduation Year</label><input id="in-yr" class="form-control" type="number" name="graduation_year" min="2020" max="2032" placeholder="2027"></div>
          <div class="form-group">
            <label class="form-label" for="in-track">Preferred Track *</label>
            <select id="in-track" class="form-control" name="track" required>
              <option value="Full-Stack Web Development">Full-Stack Web Development</option>
              <option value="Python / Java Backend">Python / Java Backend</option>
              <option value="AI & Machine Learning">AI &amp; Machine Learning</option>
              <option value="Data Science & Analytics">Data Science &amp; Analytics</option>
              <option value="Cloud & DevOps">Cloud &amp; DevOps</option>
              <option value="Software Testing & QA">Software Testing &amp; QA</option>
              <option value="UI/UX Design">UI/UX Design</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label" for="in-dur">Preferred Duration</label><input id="in-dur" class="form-control" name="duration_preferred" placeholder="e.g., 8 Weeks / 3 Months"></div>
          <div class="form-group full"><label class="form-label" for="in-port">GitHub / Portfolio URL</label><input id="in-port" class="form-control" type="url" name="portfolio_url" placeholder="https://github.com/..."></div>
          <div class="form-group full"><label class="form-label" for="in-res">Resume / CV (PDF, DOC, DOCX — max 5 MB)</label><input id="in-res" class="form-control" type="file" name="resume" accept=".pdf,.doc,.docx"></div>
          <div class="form-group full"><label class="form-label" for="in-note">Why are you interested in this track?</label><textarea id="in-note" class="form-control" name="cover_note" rows="3"></textarea></div>
        </div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I accept the <a href="/privacy-policy">Privacy Policy</a> and confirm uploaded information is accurate.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Submit Internship Application</button>
      </form>
    </div>
  </div>
</section>
