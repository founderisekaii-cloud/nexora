<?php
use Nexora\Core\View;
$heading = $heading ?? 'Ready to Innovate, Develop, Transform, and Deliver?';
$subtext = $subtext ?? 'Speak with Nexora Technologies for custom software, AI automation, IT consulting, corporate upskilling, or technical staffing.';
?>
<section class="section section-dark">
  <div class="container" style="text-align:center;max-width:860px;">
    <span class="eyebrow">Start a Conversation</span>
    <h2 style="margin-top:1rem;"><?= View::e($heading) ?></h2>
    <p class="lead-text" style="margin:0 auto 2rem;"><?= View::e($subtext) ?></p>
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:1rem;">
      <a href="/contact-us" class="btn btn-primary" data-open-modal="project-modal">Discuss Your Project</a>
      <a href="/contact-us#quote" class="btn btn-secondary" data-open-modal="quote-modal">Request a Quotation</a>
      <a href="/contact-us#consultation" class="btn btn-secondary" data-open-modal="consult-modal">Book a Consultation</a>
    </div>
  </div>
</section>
