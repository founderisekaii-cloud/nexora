<?php
use Nexora\Core\Csrf;
?>
<section class="page-hero">
  <div class="container">
    <?= \Nexora\Core\View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Employer Registration &amp; Staffing Enquiry</h1>
    <p class="lead-text">Share your open technical roles, headcount, and timeline. Our technical recruitment specialists will coordinate a tailored sourcing plan.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:860px;">
    <div class="card">
      <h2>Register Hiring Requirements</h2>
      <form action="/api/forms/employer_enquiry" method="POST" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="form-grid">
          <div class="form-group"><label class="form-label" for="em-comp">Company Name *</label><input id="em-comp" class="form-control" name="company_name" required></div>
          <div class="form-group"><label class="form-label" for="em-person">Contact Person *</label><input id="em-person" class="form-control" name="contact_person" required></div>
          <div class="form-group"><label class="form-label" for="em-desig">Designation</label><input id="em-desig" class="form-control" name="designation" placeholder="e.g., CTO / HR Lead"></div>
          <div class="form-group"><label class="form-label" for="em-email">Work Email *</label><input id="em-email" class="form-control" type="email" name="email" required></div>
          <div class="form-group"><label class="form-label" for="em-phone">Phone *</label><input id="em-phone" class="form-control" type="tel" name="phone" required></div>
          <div class="form-group"><label class="form-label" for="em-loc">Hiring Location(s)</label><input id="em-loc" class="form-control" name="location" placeholder="Navi Mumbai / Remote / UAE"></div>
          <div class="form-group">
            <label class="form-label" for="em-type">Engagement Type *</label>
            <select id="em-type" class="form-control" name="hiring_type" required>
              <option value="Permanent Hiring">Permanent Hiring</option>
              <option value="Contract Staffing">Contract Staffing</option>
              <option value="Fresher Recruitment">Fresher Recruitment</option>
              <option value="Executive Search">Executive Search</option>
              <option value="RPO / Recruitment Consulting">RPO / Recruitment Consulting</option>
            </select>
          </div>
          <div class="form-group"><label class="form-label" for="em-cnt">Estimated Positions</label><input id="em-cnt" class="form-control" name="headcount" placeholder="e.g., 2-5"></div>
          <div class="form-group full"><label class="form-label" for="em-roles">Roles &amp; Tech Stack Needed *</label><input id="em-roles" class="form-control" name="roles_needed" required placeholder="e.g., Senior PHP/Laravel Developer, QA Automation Engineer"></div>
          <div class="form-group full"><label class="form-label" for="em-msg">Additional Job Criteria &amp; Budget/Timeline *</label><textarea id="em-msg" class="form-control" name="message" rows="4" required minlength="10"></textarea></div>
        </div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I agree to the <a href="/privacy-policy">Privacy Policy</a>.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Submit Employer Enquiry</button>
      </form>
    </div>
  </div>
</section>
