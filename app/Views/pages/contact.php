<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;

$contact = $site['contact'] ?? [];
$email = $site['email'] ?? [];
$company = $site['company'] ?? [];
$phone = $contact['primary_phone'] ?? '+91-00000-00000';
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <h1>Contact Nexora Technologies</h1>
    <p class="lead-text">Reach our engineering, consulting, training, or recruitment teams across Navi Mumbai, Mumbai, Thane, Pune, UAE, and Europe.</p>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div>
      <div class="card" style="margin-bottom:1.5rem;">
        <h2>Direct Channels</h2>
        <p style="font-size:0.92rem;color:var(--text-secondary);"><strong>Address:</strong> <?= View::e($company['registered_address'] ?? '[Placeholder Address]') ?></p>
        <p style="font-size:0.92rem;"><strong>Phone:</strong> <a href="tel:<?= View::e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= View::e($phone) ?></a></p>
        <p style="font-size:0.92rem;">
          <strong>General Info:</strong> <a href="mailto:<?= View::e($email['info_email'] ?? 'info@nexoratechnologies.example') ?>"><?= View::e($email['info_email'] ?? 'info@nexoratechnologies.example') ?></a><br>
          <strong>Sales &amp; Projects:</strong> <a href="mailto:<?= View::e($email['sales_email'] ?? 'sales@nexoratechnologies.example') ?>"><?= View::e($email['sales_email'] ?? 'sales@nexoratechnologies.example') ?></a><br>
          <strong>Training &amp; Academy:</strong> <a href="mailto:<?= View::e($email['training_email'] ?? 'training@nexoratechnologies.example') ?>"><?= View::e($email['training_email'] ?? 'training@nexoratechnologies.example') ?></a><br>
          <strong>HR &amp; Careers:</strong> <a href="mailto:<?= View::e($email['hr_email'] ?? 'hr@nexoratechnologies.example') ?>"><?= View::e($email['hr_email'] ?? 'hr@nexoratechnologies.example') ?></a><br>
          <strong>Technical Support / AMC:</strong> <a href="mailto:<?= View::e($email['support_email'] ?? 'support@nexoratechnologies.example') ?>"><?= View::e($email['support_email'] ?? 'support@nexoratechnologies.example') ?></a>
        </p>
        <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:0.75rem;">
          <button type="button" class="btn btn-outline btn-sm" data-open-modal="quote-modal">Request a Quotation</button>
          <button type="button" class="btn btn-outline btn-sm" data-open-modal="consult-modal">Book a Consultation</button>
        </div>
      </div>

      <div class="card" id="quote">
        <h3>Quick Quotation Request</h3>
        <form action="/api/forms/quote_request" method="POST" data-nexora-form>
          <?= Csrf::inputField() ?>
          <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div class="form-group"><label class="form-label" for="cq-name">Full Name *</label><input id="cq-name" class="form-control" name="full_name" required></div>
          <div class="form-group"><label class="form-label" for="cq-email">Email *</label><input id="cq-email" class="form-control" type="email" name="email" required></div>
          <div class="form-group"><label class="form-label" for="cq-phone">Phone *</label><input id="cq-phone" class="form-control" type="tel" name="phone" required></div>
          <div class="form-group"><label class="form-label" for="cq-cat">Project Category *</label><input id="cq-cat" class="form-control" name="project_category" required placeholder="e.g., Web App / AI Chatbot / Cloud Migration"></div>
          <div class="form-group"><label class="form-label" for="cq-scope">Project Scope *</label><textarea id="cq-scope" class="form-control" name="message" rows="3" required minlength="15"></textarea></div>
          <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
            <input type="checkbox" name="consent_given" value="1" required>
            <span>I accept the <a href="/privacy-policy">Privacy Policy</a>.</span>
          </label>
          <div data-form-status></div>
          <button type="submit" class="btn btn-outline" style="width:100%;">Send Quote Request</button>
        </form>
      </div>
    </div>

    <div class="card">
      <h2>Send Us a Message or Project Enquiry</h2>
      <p style="font-size:0.9rem;color:var(--text-secondary);">All submissions are stored securely and routed directly to the relevant Nexora department.</p>
      <form action="/api/forms/contact_enquiry" method="POST" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="source_page" value="/contact-us">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label" for="ct-name">Full Name *</label>
            <input id="ct-name" class="form-control" type="text" name="full_name" required minlength="2">
            <span class="form-error-text" data-error-for="full_name"></span>
          </div>
          <div class="form-group">
            <label class="form-label" for="ct-email">Email Address *</label>
            <input id="ct-email" class="form-control" type="email" name="email" required>
            <span class="form-error-text" data-error-for="email"></span>
          </div>
          <div class="form-group">
            <label class="form-label" for="ct-phone">Phone Number</label>
            <input id="ct-phone" class="form-control" type="tel" name="phone" placeholder="+91 ...">
            <span class="form-error-text" data-error-for="phone"></span>
          </div>
          <div class="form-group">
            <label class="form-label" for="ct-company">Company / Organization</label>
            <input id="ct-company" class="form-control" type="text" name="company">
          </div>
          <div class="form-group">
            <label class="form-label" for="ct-region">City / Country</label>
            <input id="ct-region" class="form-control" type="text" name="country_region" placeholder="e.g., Navi Mumbai / Dubai / London">
          </div>
          <div class="form-group">
            <label class="form-label" for="ct-service">Area of Interest</label>
            <select id="ct-service" class="form-control" name="service_interest">
              <option value="General Enquiry">General Enquiry</option>
              <?php foreach ($services as $svc): ?>
                <option value="<?= View::e($svc['title']) ?>"><?= View::e($svc['title']) ?></option>
              <?php endforeach; ?>
              <option value="Nexora Academy Training">Nexora Academy Training</option>
              <option value="Nexora Talent Solutions">Nexora Talent Solutions</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="ct-channel">Preferred Contact Channel</label>
            <select id="ct-channel" class="form-control" name="preferred_channel">
              <option value="email">Email</option>
              <option value="phone">Phone</option>
              <option value="whatsapp">WhatsApp</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="ct-subject">Subject</label>
            <input id="ct-subject" class="form-control" type="text" name="subject" placeholder="Brief topic">
          </div>
          <div class="form-group full">
            <label class="form-label" for="ct-msg">How Can We Help? *</label>
            <textarea id="ct-msg" class="form-control" name="message" rows="5" required minlength="10"></textarea>
            <span class="form-error-text" data-error-for="message"></span>
          </div>
        </div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.85rem;margin-bottom:1rem;cursor:pointer;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I agree to Nexora Technologies processing this data in accordance with the <a href="/privacy-policy">Privacy Policy</a>.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Submit Enquiry</button>
      </form>
    </div>
  </div>
</section>
