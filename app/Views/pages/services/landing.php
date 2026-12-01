<?php
use Nexora\Core\Csrf;
use Nexora\Core\View;
?>
<section class="page-hero">
  <div class="container">
    <?= View::partial('partials/breadcrumbs', ['breadcrumbs' => $breadcrumbs ?? []]) ?>
    <span class="eyebrow"><?= View::e($service['division'] === 'consulting' ? 'Nexora Consulting' : 'Nexora IT Solutions') ?></span>
    <h1 style="margin-top:0.85rem;"><?= View::e($service['title']) ?></h1>
    <p class="lead-text"><?= View::e($service['hero_summary']) ?></p>
    <div style="display:flex;flex-wrap:wrap;gap:0.9rem;margin-top:1.75rem;">
      <a href="#service-enquiry" class="btn btn-primary">Discuss This Service</a>
      <button type="button" class="btn btn-secondary" data-open-modal="quote-modal">Request a Quotation</button>
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid-2" style="align-items:start;">
    <div>
      <h2>Overview &amp; Engineering Approach</h2>
      <div style="color:var(--text-secondary);line-height:1.75;">
        <?= $service['overview_html'] ?>
      </div>

      <?php if (!empty($service['capabilities'])): ?>
        <h3 style="margin-top:2rem;">Key Capabilities</h3>
        <div class="grid-2" style="gap:0.75rem;">
          <?php foreach ($service['capabilities'] as $cap): ?>
            <div class="card" style="padding:1rem;">
              <strong style="font-size:0.92rem;">&#10003; <?= View::e($cap) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($service['tech_stack'])): ?>
        <h3 style="margin-top:2rem;">Technologies &amp; Standards</h3>
        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
          <?php foreach ($service['tech_stack'] as $tech): ?>
            <span class="tech-pill"><?= View::e($tech) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <div class="card" id="service-enquiry">
      <h3><?= View::e($service['cta_heading'] ?: 'Request a Project Consultation') ?></h3>
      <p style="font-size:0.9rem;color:var(--text-secondary);"><?= View::e($service['cta_text'] ?: 'Share your requirements and our specialists will reply with next steps.') ?></p>
      <form action="/api/forms/project_enquiry" method="POST" data-nexora-form>
        <?= Csrf::inputField() ?>
        <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
        <input type="hidden" name="service_interest" value="<?= View::e($service['title']) ?>">
        <input type="hidden" name="source_page" value="/services/<?= View::e($service['slug']) ?>">
        <div class="form-group"><label class="form-label" for="sv-name">Full Name *</label><input id="sv-name" class="form-control" name="full_name" required></div>
        <div class="form-group"><label class="form-label" for="sv-email">Work Email *</label><input id="sv-email" class="form-control" type="email" name="email" required></div>
        <div class="form-group"><label class="form-label" for="sv-phone">Phone / WhatsApp</label><input id="sv-phone" class="form-control" type="tel" name="phone"></div>
        <div class="form-group"><label class="form-label" for="sv-msg">Requirements Summary *</label><textarea id="sv-msg" class="form-control" name="message" rows="4" required minlength="10"></textarea></div>
        <label style="display:flex;gap:0.5rem;align-items:flex-start;font-size:0.84rem;margin-bottom:0.9rem;">
          <input type="checkbox" name="consent_given" value="1" required>
          <span>I accept the <a href="/privacy-policy">Privacy Policy</a>.</span>
        </label>
        <div data-form-status></div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Submit Enquiry</button>
      </form>
    </div>
  </div>
</section>

<?php if (!empty($service['process'])): ?>
<section class="section section-alt">
  <div class="container">
    <h2 style="margin-bottom:1.75rem;">How We Deliver <?= View::e($service['title']) ?></h2>
    <div class="timeline-grid">
      <?php foreach ($service['process'] as $step): ?>
        <div class="timeline-step">
          <div class="step-num">STEP <?= View::e($step['step'] ?? '') ?></div>
          <h3><?= View::e($step['title'] ?? '') ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);margin:0;"><?= View::e($step['desc'] ?? '') ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($service['faqs'])): ?>
<section class="section">
  <div class="container" style="max-width:880px;">
    <h2 style="margin-bottom:1.5rem;">Frequently Asked Questions</h2>
    <?php foreach ($service['faqs'] as $i => $faq): ?>
      <div class="faq-item">
        <button type="button" class="faq-trigger" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="svc-faq-<?= $i ?>">
          <span><?= View::e($faq['q'] ?? '') ?></span>
          <span aria-hidden="true">+</span>
        </button>
        <div id="svc-faq-<?= $i ?>" class="faq-panel" <?= $i === 0 ? '' : 'hidden' ?>>
          <p style="margin:0;"><?= View::e($faq['a'] ?? '') ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($relatedServices)): ?>
<section class="section section-alt">
  <div class="container">
    <h2 style="margin-bottom:1.5rem;">Related Nexora Capabilities</h2>
    <div class="grid-4">
      <?php foreach ($relatedServices as $rel): ?>
        <article class="card">
          <h3 style="font-size:1.05rem;"><?= View::e($rel['title']) ?></h3>
          <p style="font-size:0.86rem;color:var(--text-secondary);flex:1;"><?= View::e($rel['subtitle']) ?></p>
          <a href="/services/<?= View::e($rel['slug']) ?>" style="font-weight:700;font-size:0.86rem;">Explore &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
