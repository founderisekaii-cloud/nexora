<?php

use Nexora\Core\Csrf;
use Nexora\Core\View;

$company = $site['company'] ?? [];
$contact = $site['contact'] ?? [];
$email = $site['email'] ?? [];
$social = $site['social'] ?? [];
$phone = $contact['primary_phone'] ?? '+91-00000-00000';
$infoEmail = $email['info_email'] ?? 'info@nexoratechnologies.example';
$salesEmail = $email['sales_email'] ?? 'sales@nexoratechnologies.example';
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <strong style="color:#fff;font-size:1.1rem;display:block;margin-bottom:0.5rem;"><?= View::e($company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED') ?></strong>
        <p style="font-size:0.9rem;color:#06B6D4;font-weight:700;margin:0 0 0.75rem;"><?= View::e($company['tagline'] ?? 'Innovate. Develop. Transform. Deliver.') ?></p>
        <p style="font-size:0.86rem;line-height:1.6;">
          End-to-end IT solutions, technology consulting, technical training, and IT talent solutions serving Navi Mumbai, Mumbai, Thane, Pune, Pan-India, UAE, Middle East, and Europe.
        </p>
        <p style="font-size:0.84rem;margin-top:0.85rem;">
          <strong>Phone:</strong> <a href="tel:<?= View::e(preg_replace('/[^0-9+]/', '', $phone)) ?>"><?= View::e($phone) ?></a><br>
          <strong>General:</strong> <a href="mailto:<?= View::e($infoEmail) ?>"><?= View::e($infoEmail) ?></a><br>
          <strong>Projects:</strong> <a href="mailto:<?= View::e($salesEmail) ?>"><?= View::e($salesEmail) ?></a>
        </p>
      </div>

      <div>
        <div class="footer-title">IT Solutions</div>
        <ul class="footer-links">
          <li><a href="/services/web-development">Web Development</a></li>
          <li><a href="/services/mobile-app-development">Mobile App Development</a></li>
          <li><a href="/services/software-development">Custom Software</a></li>
          <li><a href="/services/ai-machine-learning">AI &amp; Machine Learning</a></li>
          <li><a href="/services/generative-ai-automation">Generative AI &amp; Chatbots</a></li>
          <li><a href="/services/cloud-devops">Cloud &amp; DevOps</a></li>
          <li><a href="/services/cybersecurity">Cybersecurity</a></li>
          <li><a href="/services/software-testing-qa">Software Testing &amp; QA</a></li>
          <li><a href="/services/it-support-amc">IT Support &amp; AMC</a></li>
        </ul>
      </div>

      <div>
        <div class="footer-title">Consulting &amp; Academy</div>
        <ul class="footer-links">
          <li><a href="/services/it-consulting">IT Consulting</a></li>
          <li><a href="/services/digital-transformation">Digital Transformation</a></li>
          <li><a href="/academy">Nexora Academy</a></li>
          <li><a href="/academy/courses">Technical Courses</a></li>
          <li><a href="/academy/corporate-training">Corporate Training</a></li>
          <li><a href="/academy/internships">Internships</a></li>
          <li><a href="/portfolio">Portfolio</a></li>
          <li><a href="/case-studies">Case Studies</a></li>
        </ul>
      </div>

      <div>
        <div class="footer-title">Talent &amp; Legal</div>
        <ul class="footer-links">
          <li><a href="/talent-solutions">IT Recruitment</a></li>
          <li><a href="/talent-solutions/employer-registration">Employer Registration</a></li>
          <li><a href="/talent-solutions/candidate-registration">Candidate Registration</a></li>
          <li><a href="/careers">Careers</a></li>
          <li><a href="/about-us">About Us</a></li>
          <li><a href="/our-team">Our Team</a></li>
          <li><a href="/blog">Blog</a></li>
          <li><a href="/contact-us">Contact Us</a></li>
        </ul>
      </div>

      <div>
        <div class="footer-title">Engineering Insights Newsletter</div>
        <p style="font-size:0.84rem;margin-top:0;">Receive practical technology updates, academy announcements, and engineering articles.</p>
        <form action="/api/newsletter" method="POST" data-nexora-form>
          <?= Csrf::inputField() ?>
          <input type="text" name="website_url_hp" class="hp-field" tabindex="-1" autocomplete="off" aria-hidden="true">
          <div class="form-group">
            <label for="nl-email" class="sr-only" style="position:absolute;left:-9999px;">Email address</label>
            <input id="nl-email" type="email" name="email" required placeholder="you@company.com" class="form-control" style="background:#0B1D36;color:#fff;border-color:rgba(148,163,184,0.3);">
          </div>
          <label style="display:flex;align-items:flex-start;gap:0.45rem;font-size:0.78rem;margin-bottom:0.75rem;cursor:pointer;">
            <input type="checkbox" name="consent_given" value="1" required>
            <span>I agree to receive updates per the <a href="/privacy-policy">Privacy Policy</a>.</span>
          </label>
          <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Subscribe</button>
          <div data-form-status style="margin-top:0.5rem;"></div>
        </form>
      </div>
    </div>

    <div class="footer-bottom">
      <div>
        &copy; <?= date('Y') ?> <?= View::e($company['legal_name'] ?? 'NEXORA TECHNOLOGIES PRIVATE LIMITED') ?>. All rights reserved.
        <?php if (!empty($company['cin_placeholder'])): ?>
          <span style="margin-left:0.5rem;opacity:0.8;"><?= View::e($company['cin_placeholder']) ?></span>
        <?php endif; ?>
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:1rem;">
        <a href="/privacy-policy">Privacy Policy</a>
        <a href="/terms-and-conditions">Terms &amp; Conditions</a>
        <a href="/cookie-policy">Cookie Policy</a>
        <a href="/refund-policy">Refund Policy</a>
        <a href="/disclaimer">Disclaimer</a>
        <a href="#" data-open-cookie-prefs>Cookie Settings</a>
      </div>
    </div>
  </div>
</footer>
