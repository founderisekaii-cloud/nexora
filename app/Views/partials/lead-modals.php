<?php
use Nexora\Core\Csrf;
?>
<!-- Quick Project Discussion Modal -->
<div id="project-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="project-modal-title" hidden>
  <div class="modal-dialog">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
      <h2 id="project-modal-title" style="margin:0;font-size:1.35rem;">Discuss Your Project</h2>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close modal">&times;</button>
    </div>
    <p style="font-size:0.9rem;color:var(--text-muted);margin-top:0;">Share your goals and our engineering lead will respond with a structured architecture &amp; delivery plan.</p>
    <form action="/api/forms/project_enquiry" method="POST" data-nexora-form>
      <?= Csrf::inputField() ?>
      <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="pm-name">Full Name *</label>
          <input id="pm-name" class="form-control" type="text" name="full_name" required minlength="2">
          <span class="form-error-text" data-error-for="full_name"></span>
        </div>
        <div class="form-group">
          <label class="form-label" for="pm-email">Work Email *</label>
          <input id="pm-email" class="form-control" type="email" name="email" required>
          <span class="form-error-text" data-error-for="email"></span>
        </div>
        <div class="form-group">
          <label class="form-label" for="pm-phone">Phone / WhatsApp</label>
          <input id="pm-phone" class="form-control" type="tel" name="phone" placeholder="+91 ...">
          <span class="form-error-text" data-error-for="phone"></span>
        </div>
        <div class="form-group">
          <label class="form-label" for="pm-service">Primary Interest</label>
          <select id="pm-service" class="form-control" name="service_interest">
            <option value="Website & Web App Development">Website &amp; Web App Development</option>
            <option value="Mobile App Development">Mobile App Development</option>
            <option value="Custom Software Development">Custom Software Development</option>
            <option value="AI, ML & Generative AI">AI, ML &amp; Generative AI</option>
            <option value="Cloud & DevOps">Cloud &amp; DevOps</option>
            <option value="Cybersecurity / QA">Cybersecurity / Testing &amp; QA</option>
            <option value="IT Support & AMC">IT Support &amp; AMC</option>
            <option value="IT Consulting & Digital Transformation">IT Consulting &amp; Digital Transformation</option>
          </select>
        </div>
        <div class="form-group full">
          <label class="form-label" for="pm-msg">Project Brief *</label>
          <textarea id="pm-msg" class="form-control" name="message" rows="3" required minlength="10" placeholder="Briefly describe what you want to build, target timeline, and region..."></textarea>
          <span class="form-error-text" data-error-for="message"></span>
        </div>
      </div>
      <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:1rem;cursor:pointer;">
        <input type="checkbox" name="consent_given" value="1" required>
        <span>I consent to Nexora Technologies processing this enquiry per the <a href="/privacy-policy">Privacy Policy</a>.</span>
      </label>
      <div data-form-status></div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Submit Project Enquiry</button>
    </form>
  </div>
</div>

<!-- Request a Quotation Modal -->
<div id="quote-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="quote-modal-title" hidden>
  <div class="modal-dialog">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
      <h2 id="quote-modal-title" style="margin:0;font-size:1.35rem;">Request a Quotation</h2>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close modal">&times;</button>
    </div>
    <form action="/api/forms/quote_request" method="POST" data-nexora-form>
      <?= Csrf::inputField() ?>
      <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="qm-name">Full Name *</label>
          <input id="qm-name" class="form-control" type="text" name="full_name" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="qm-email">Email *</label>
          <input id="qm-email" class="form-control" type="email" name="email" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="qm-phone">Phone *</label>
          <input id="qm-phone" class="form-control" type="tel" name="phone" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="qm-cat">Project Category *</label>
          <input id="qm-cat" class="form-control" type="text" name="project_category" required placeholder="e.g., Custom ERP / SaaS Portal">
        </div>
        <div class="form-group">
          <label class="form-label" for="qm-budget">Estimated Budget</label>
          <select id="qm-budget" class="form-control" name="estimated_budget">
            <option value="To be discussed">To be discussed</option>
            <option value="Under INR 2L / $2.5k">Under INR 2L / $2.5k</option>
            <option value="INR 2L - 8L / $2.5k - $10k">INR 2L - 8L / $2.5k - $10k</option>
            <option value="INR 8L - 25L / $10k - $30k">INR 8L - 25L / $10k - $30k</option>
            <option value="Enterprise ($30k+)">Enterprise ($30k+)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label" for="qm-launch">Target Timeline</label>
          <input id="qm-launch" class="form-control" type="text" name="target_launch" placeholder="e.g., 6-8 weeks">
        </div>
        <div class="form-group full">
          <label class="form-label" for="qm-scope">Scope &amp; Requirements *</label>
          <textarea id="qm-scope" class="form-control" name="message" rows="3" required minlength="15"></textarea>
        </div>
      </div>
      <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:1rem;cursor:pointer;">
        <input type="checkbox" name="consent_given" value="1" required>
        <span>I agree to the <a href="/privacy-policy">Privacy Policy</a>.</span>
      </label>
      <div data-form-status></div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Request Quotation</button>
    </form>
  </div>
</div>

<!-- Book a Consultation Modal -->
<div id="consult-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="consult-modal-title" hidden>
  <div class="modal-dialog">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
      <h2 id="consult-modal-title" style="margin:0;font-size:1.35rem;">Book a Technical Consultation</h2>
      <button type="button" class="icon-btn" data-close-modal aria-label="Close modal">&times;</button>
    </div>
    <form action="/api/forms/consultation_booking" method="POST" data-nexora-form>
      <?= Csrf::inputField() ?>
      <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="cm-name">Full Name *</label>
          <input id="cm-name" class="form-control" type="text" name="full_name" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="cm-email">Email *</label>
          <input id="cm-email" class="form-control" type="email" name="email" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="cm-phone">Phone *</label>
          <input id="cm-phone" class="form-control" type="tel" name="phone" required>
        </div>
        <div class="form-group">
          <label class="form-label" for="cm-topic">Consultation Topic *</label>
          <input id="cm-topic" class="form-control" type="text" name="consultation_topic" required placeholder="e.g., Cloud Migration / Software Architecture">
        </div>
        <div class="form-group">
          <label class="form-label" for="cm-date">Preferred Date</label>
          <input id="cm-date" class="form-control" type="date" name="preferred_date">
        </div>
        <div class="form-group">
          <label class="form-label" for="cm-mode">Meeting Mode</label>
          <select id="cm-mode" class="form-control" name="meeting_mode">
            <option value="video">Video Call</option>
            <option value="phone">Phone Call</option>
            <option value="in_person">In-Person (Navi Mumbai / Mumbai)</option>
          </select>
        </div>
        <div class="form-group full">
          <label class="form-label" for="cm-msg">Agenda / Context *</label>
          <textarea id="cm-msg" class="form-control" name="message" rows="3" required minlength="10"></textarea>
        </div>
      </div>
      <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:1rem;cursor:pointer;">
        <input type="checkbox" name="consent_given" value="1" required>
        <span>I agree to the <a href="/privacy-policy">Privacy Policy</a>.</span>
      </label>
      <div data-form-status></div>
      <button type="submit" class="btn btn-primary" style="width:100%;">Confirm Consultation Request</button>
    </form>
  </div>
</div>
