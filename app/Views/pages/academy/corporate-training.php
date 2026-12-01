<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Corporate Training &amp; Institutional Workshops</h1>
    <p class="lead-text">Customized technical upskilling programs designed around your organization's stack, engineering workflows, and project goals.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div>
      <h2>Why Organizations Train With Nexora Academy</h2>
      <ul>
        <li><strong>Tailored Curriculum:</strong> Mapped directly to your teams' real repositories, cloud stack, or AI automation initiatives.</li>
        <li><strong>Practitioner Instructors:</strong> Delivered by active software, AI, DevOps, and QA engineers.</li>
        <li><strong>Flexible Delivery:</strong> On-site workshops in Mumbai, Navi Mumbai, Thane, Pune, or live virtual cohorts for UAE, Europe, and global teams.</li>
        <li><strong>Measurable Outcomes:</strong> Pre/post skill assessments and hands-on capstone evaluations.</li>
      </ul>
      <h3 style="margin-top:1.75rem;">Popular Corporate Tracks</h3>
      <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
        <?php foreach (['Modern PHP / Laravel / Node.js', 'Python & Applied Machine Learning', 'Generative AI & RAG Engineering', 'Cloud Migration & Docker/CI-CD', 'Playwright Test Automation', 'OWASP Secure Coding'] as $t): ?>
          <span class="tech-pill"><?= View::e($t) ?></span>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="card">
      <h2>Request a Corporate Training Proposal</h2>
      <form action="/api/forms/course_enquiry" method="POST" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="enquiry_kind" value="corporate">
        <input type="hidden" name="course_title" value="Corporate Training Program">
        <input type="hidden" name="source_page" value="/academy/corporate-training">
        <div class="form-group"><label class="form-label" for="ct-org">Organization / College Name *</label><input id="ct-org" class="form-control" name="organization_name" required></div>
        <div class="form-group"><label class="form-label" for="ct-person">Contact Name *</label><input id="ct-person" class="form-control" name="full_name" required></div>
        <div class="form-group"><label class="form-label" for="ct-cemail">Work Email *</label><input id="ct-cemail" class="form-control" type="email" name="email" required></div>
        <div class="form-group"><label class="form-label" for="ct-cphone">Phone *</label><input id="ct-cphone" class="form-control" type="tel" name="phone" required></div>
        <div class="form-group"><label class="form-label" for="ct-count">Estimated Participants</label><input id="ct-count" class="form-control" type="number" name="participant_count" min="1" placeholder="e.g., 15"></div>
        <div class="form-group"><label class="form-label" for="ct-cmsg">Topics &amp; Preferred Dates *</label><textarea id="ct-cmsg" class="form-control" name="message" rows="4" required minlength="10"></textarea></div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I agree to the <a href="/privacy-policy">Privacy Policy</a>.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Request Proposal</button>
      </form>
    </div>
  </div>
</section>
