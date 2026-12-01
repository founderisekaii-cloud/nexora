<?php
use Nexora\Core\View;
?>
<!-- 1. Hero Section with Animated Tech Background -->
<section class="hero-section">
  <canvas id="hero-canvas" aria-hidden="true"></canvas>
  <div class="container hero-grid">
    <div>
      <span class="eyebrow">NEXORA TECHNOLOGIES PRIVATE LIMITED</span>
      <h1 style="margin-top:1.1rem;">
        Engineering <span class="text-gradient">Software, AI &amp; Talent</span> That Power Modern Businesses.
      </h1>
      <p class="lead-text" style="margin-top:1rem;">
        <strong>Innovate. Develop. Transform. Deliver.</strong> From custom web platforms, mobile apps, and grounded AI automation to cloud architecture, technical training, and IT recruitment—Nexora partners with startups, SMEs, enterprises, and institutions across India, UAE, and Europe.
      </p>
      <div class="hero-cta-row">
        <a href="/contact-us" class="btn btn-primary" data-open-modal="project-modal">Discuss Your Project</a>
        <a href="/it-services" class="btn btn-secondary">Explore Our Services</a>
      </div>

      <!-- Trust & Capability Highlights (Factual, zero fabricated vanity metrics) -->
      <div class="trust-strip">
        <div class="trust-item">
          <strong>4 Divisions</strong>
          <span>IT, Consulting, Academy &amp; Talent</span>
        </div>
        <div class="trust-item">
          <strong>Global Reach</strong>
          <span>Navi Mumbai, Pune, UAE &amp; Europe</span>
        </div>
        <div class="trust-item">
          <strong>Security-First</strong>
          <span>OWASP &amp; WCAG 2.2 AA Aligned</span>
        </div>
        <div class="trust-item">
          <strong>Full Lifecycle</strong>
          <span>Strategy, Build, QA &amp; AMC</span>
        </div>
      </div>
    </div>

    <div class="glass-panel">
      <img src="/assets/img/illustrations/architecture-mesh.svg"
           alt="Nexora Technologies four-division engineering and consulting architecture diagram"
           width="540" height="420" style="width:100%;height:auto;border-radius:12px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1rem;font-size:0.86rem;color:#CBD5E1;gap:1rem;flex-wrap:wrap;">
        <span>Serving Startups, SMEs &amp; Enterprises</span>
        <a href="/contact-us#consultation" style="color:#06B6D4;font-weight:700;" data-open-modal="consult-modal">Book a Consultation &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- 2. Four Business Divisions -->
<section class="section reveal">
  <div class="container">
    <div style="max-width:740px;margin-bottom:2.5rem;">
      <span class="eyebrow">Integrated Capabilities</span>
      <h2 style="margin-top:0.85rem;">Four Specialized Business Divisions Under One Roof</h2>
      <p class="lead-text">Whether you need production software engineered, architecture strategy, team upskilling, or technical hiring, Nexora delivers unified accountability.</p>
    </div>

    <div class="grid-4">
      <article class="card">
        <div class="card-icon" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
        </div>
        <span class="badge">Division 01</span>
        <h3 style="margin-top:0.75rem;">Nexora IT Solutions</h3>
        <p style="font-size:0.92rem;color:var(--text-secondary);flex:1;">Web &amp; mobile apps, custom software, AI/ML, Generative AI &amp; chatbots, Cloud &amp; DevOps, cybersecurity, QA testing, UI/UX, and IT AMC.</p>
        <a href="/it-services" style="font-weight:700;font-size:0.9rem;">Explore IT Services &rarr;</a>
      </article>

      <article class="card">
        <div class="card-icon" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 4 6-6"/></svg>
        </div>
        <span class="badge">Division 02</span>
        <h3 style="margin-top:0.75rem;">Nexora Consulting</h3>
        <p style="font-size:0.92rem;color:var(--text-secondary);flex:1;">Technology strategy, software architecture reviews, digital transformation, business process automation, and cloud migration advisory.</p>
        <a href="/services/it-consulting" style="font-weight:700;font-size:0.9rem;">Explore Consulting &rarr;</a>
      </article>

      <article class="card">
        <div class="card-icon" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5"/></svg>
        </div>
        <span class="badge">Division 03</span>
        <h3 style="margin-top:0.75rem;">Nexora Academy</h3>
        <p style="font-size:0.92rem;color:var(--text-secondary);flex:1;">Project-based training in Full-Stack, Python, Java, AI/ML, Data Science, Cloud &amp; DevOps, Software Testing, internships, and corporate training.</p>
        <a href="/academy" style="font-weight:700;font-size:0.9rem;">Explore Academy &rarr;</a>
      </article>

      <article class="card">
        <div class="card-icon" aria-hidden="true">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <span class="badge">Division 04</span>
        <h3 style="margin-top:0.75rem;">Nexora Talent Solutions</h3>
        <p style="font-size:0.92rem;color:var(--text-secondary);flex:1;">Permanent IT hiring, contract staffing, fresher recruitment, technical screening, employer partnerships, and candidate registration.</p>
        <a href="/talent-solutions" style="font-weight:700;font-size:0.9rem;">Explore Talent Solutions &rarr;</a>
      </article>
    </div>
  </div>
</section>

<!-- 3. Featured IT Services -->
<section class="section section-alt reveal">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:2.25rem;">
      <div>
        <span class="eyebrow">Core Engineering Practices</span>
        <h2 style="margin-top:0.8rem;">Featured IT &amp; Consulting Services</h2>
      </div>
      <a href="/it-services" class="btn btn-outline btn-sm">View All 11 Service Practices</a>
    </div>

    <div class="grid-3">
      <?php foreach ($services as $svc): ?>
        <article class="card">
          <span class="badge"><?= View::e($svc['division'] === 'consulting' ? 'Consulting' : 'IT Solutions') ?></span>
          <h3 style="margin-top:0.75rem;"><?= View::e($svc['title']) ?></h3>
          <p style="font-size:0.92rem;color:var(--text-secondary);flex:1;"><?= View::e($svc['subtitle']) ?></p>
          <a href="/services/<?= View::e($svc['slug']) ?>" style="font-weight:700;font-size:0.9rem;">View Service Details &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. Why Choose Nexora & Tech Stack -->
<section class="section section-dark reveal">
  <div class="container">
    <div class="grid-2" style="align-items:start;">
      <div>
        <span class="eyebrow">Why Choose Nexora</span>
        <h2 style="margin-top:0.85rem;">Engineering Discipline Built for Real Business Outcomes</h2>
        <p class="lead-text">We combine senior architecture standards, transparent sprint delivery, and built-in security so your platforms remain maintainable long after launch.</p>
        <div class="grid-2" style="margin-top:1.75rem;gap:1rem;">
          <div class="card">
            <h3>Clean Modular Code</h3>
            <p style="font-size:0.88rem;margin:0;">Maintainable MVC architectures, normalized databases, and clear handover documentation.</p>
          </div>
          <div class="card">
            <h3>Security &amp; Compliance</h3>
            <p style="font-size:0.88rem;margin:0;">OWASP-aligned validation, prepared statements, RBAC, and privacy-respecting analytics.</p>
          </div>
          <div class="card">
            <h3>Transparent Scoping</h3>
            <p style="font-size:0.88rem;margin:0;">Honest trade-offs, milestone-based delivery, and zero fabricated metrics or lock-in.</p>
          </div>
          <div class="card">
            <h3>Multi-Region Support</h3>
            <p style="font-size:0.88rem;margin:0;">Local presence in Navi Mumbai, Mumbai, Thane &amp; Pune with remote delivery across UAE &amp; Europe.</p>
          </div>
        </div>
      </div>

      <div>
        <span class="eyebrow">Technology Stack &amp; Capabilities</span>
        <h2 style="margin-top:0.85rem;">Modern, Production-Proven Technologies</h2>
        <p class="lead-text">We select practical, widely supported technologies suited to your team, hosting model, and scalability horizon.</p>
        <div style="display:flex;flex-wrap:wrap;gap:0.6rem;margin-top:1.5rem;">
          <?php foreach (['PHP 8.2+', 'Laravel / MVC', 'MySQL 8 / MariaDB', 'PostgreSQL', 'Python & FastAPI', 'Java & Spring Boot', 'React & Next.js', 'TypeScript', 'Flutter & React Native', 'Tailwind CSS', 'GSAP & Playwright', 'Docker & Linux', 'AWS / Azure / GCP', 'GitHub Actions CI/CD', 'RAG & Applied ML', 'OWASP Security'] as $tech): ?>
            <span class="tech-pill"><?= View::e($tech) ?></span>
          <?php endforeach; ?>
        </div>

        <div class="card" style="margin-top:1.75rem;">
          <h3 style="margin-bottom:0.5rem;">Industries Served</h3>
          <p style="font-size:0.9rem;margin:0;">
            Startups &amp; SaaS • Education &amp; EdTech • Manufacturing &amp; Distribution • Healthcare &amp; Clinics • FinTech &amp; Accounting • Retail &amp; E-Commerce • Logistics • Professional Services
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. Our Development Process -->
<section class="section reveal">
  <div class="container">
    <div style="text-align:center;max-width:700px;margin:0 auto 2.5rem;">
      <span class="eyebrow">Delivery Methodology</span>
      <h2 style="margin-top:0.85rem;">Our 4-Stage Engineering Process</h2>
      <p class="lead-text" style="margin:0 auto;">Structured execution from initial technical discovery through automated QA and ongoing SLA maintenance.</p>
    </div>
    <div class="timeline-grid">
      <div class="timeline-step">
        <div class="step-num">STEP 01</div>
        <h3>Discover &amp; Architect</h3>
        <p style="font-size:0.9rem;color:var(--text-secondary);margin:0;">Define scope, user journeys, normalized data models, and security boundaries before writing code.</p>
      </div>
      <div class="timeline-step">
        <div class="step-num">STEP 02</div>
        <h3>Design &amp; Prototype</h3>
        <p style="font-size:0.9rem;color:var(--text-secondary);margin:0;">Craft responsive, accessible UI/UX systems tested across desktop and mobile viewports.</p>
      </div>
      <div class="timeline-step">
        <div class="step-num">STEP 03</div>
        <h3>Engineer &amp; Automate</h3>
        <p style="font-size:0.9rem;color:var(--text-secondary);margin:0;">Build modular backend and frontend layers in iterative sprints with automated test coverage.</p>
      </div>
      <div class="timeline-step">
        <div class="step-num">STEP 04</div>
        <h3>Verify, Launch &amp; Support</h3>
        <p style="font-size:0.9rem;color:var(--text-secondary);margin:0;">Execute security, SEO, and performance checks before launch, backed by ongoing AMC support.</p>
      </div>
    </div>
  </div>
</section>

<!-- 6. Featured Portfolio / Reference Blueprints Carousel -->
<section class="section section-alt reveal">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:1rem;margin-bottom:2rem;">
      <div>
        <span class="eyebrow">Architecture Showcase</span>
        <h2 style="margin-top:0.8rem;">Solution Blueprints &amp; Portfolio</h2>
      </div>
      <a href="/case-studies" class="btn btn-outline btn-sm">Explore Case Studies</a>
    </div>
    <div class="grid-3">
      <?php foreach ($featuredProjects as $proj): ?>
        <article class="card">
          <span class="badge"><?= View::e($proj['industry']) ?></span>
          <h3 style="margin-top:0.75rem;"><?= View::e($proj['title']) ?></h3>
          <p style="font-size:0.9rem;color:var(--text-secondary);flex:1;"><?= View::e($proj['summary']) ?></p>
          <a href="/case-studies/<?= View::e($proj['slug']) ?>" style="font-weight:700;font-size:0.88rem;">Read Blueprint &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. Academy & Talent Dual Promotion -->
<section class="section reveal">
  <div class="container grid-2">
    <div class="card" style="border-top:4px solid var(--nx-blue);">
      <span class="badge">Nexora Academy</span>
      <h2 style="margin-top:0.85rem;font-size:1.65rem;">Industry-Focused Technical Training &amp; Internships</h2>
      <p style="color:var(--text-secondary);">Practical, mentor-led programs in Full-Stack Development, Python &amp; Java, AI/ML, Data Science, Cloud &amp; DevOps, and Software Testing—plus corporate team upskilling.</p>
      <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:auto;padding-top:1rem;">
        <a href="/academy/courses" class="btn btn-primary btn-sm">Browse Courses</a>
        <a href="/academy/internships" class="btn btn-outline btn-sm">Apply for Internships</a>
      </div>
    </div>

    <div class="card" style="border-top:4px solid var(--nx-cyan);">
      <span class="badge">Nexora Talent Solutions</span>
      <h2 style="margin-top:0.85rem;font-size:1.65rem;">Technical Recruitment &amp; IT Staffing</h2>
      <p style="color:var(--text-secondary);">Partner with our technical screening specialists for permanent hiring, contract staffing, fresher drives, and pre-vetted engineering candidates.</p>
      <div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:auto;padding-top:1rem;">
        <a href="/talent-solutions/employer-registration" class="btn btn-primary btn-sm">Hire Tech Talent</a>
        <a href="/talent-solutions/candidate-registration" class="btn btn-outline btn-sm">Register as Candidate</a>
      </div>
    </div>
  </div>
</section>

<!-- 8. Verified Testimonials (Only real verified entries shown) -->
<section class="section section-alt reveal">
  <div class="container">
    <div style="max-width:700px;margin-bottom:2rem;">
      <span class="eyebrow">Client Feedback</span>
      <h2 style="margin-top:0.8rem;">Verified Client &amp; Learner Perspectives</h2>
    </div>
    <?php if (!empty($testimonials)): ?>
      <div class="grid-3">
        <?php foreach ($testimonials as $t): ?>
          <blockquote class="card" style="margin:0;">
            <p style="font-size:0.95rem;flex:1;">&ldquo;<?= View::e($t['quote']) ?>&rdquo;</p>
            <footer style="margin-top:1rem;font-size:0.86rem;">
              <strong><?= View::e($t['author_name']) ?></strong><br>
              <span style="color:var(--text-muted);"><?= View::e($t['author_role']) ?>, <?= View::e($t['company_name']) ?></span>
            </footer>
          </blockquote>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="card">
        <h3>Genuine Feedback Policy</h3>
        <p style="color:var(--text-secondary);margin-bottom:1rem;">
          Nexora Technologies publishes only verified testimonials from authorized client engagements, training cohorts, and recruitment partners—never fabricated reviews or placeholder ratings.
        </p>
        <div>
          <a href="/contact-us" class="btn btn-outline btn-sm">Work With Us &amp; Share Your Experience</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- 9. FAQs (AEO Answer-First Accordion) -->
<section class="section reveal">
  <div class="container" style="max-width:900px;">
    <div style="text-align:center;margin-bottom:2rem;">
      <span class="eyebrow">Frequently Asked Questions</span>
      <h2 style="margin-top:0.8rem;">Clear Answers About Working With Nexora</h2>
    </div>
    <?php foreach ($faqs as $i => $faq): ?>
      <div class="faq-item">
        <button type="button" class="faq-trigger" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="home-faq-<?= $i ?>">
          <span><?= View::e($faq['q']) ?></span>
          <span aria-hidden="true">+</span>
        </button>
        <div id="home-faq-<?= $i ?>" class="faq-panel" <?= $i === 0 ? '' : 'hidden' ?>>
          <p style="margin:0;"><?= View::e($faq['a']) ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?= View::partial('partials/cta-banner') ?>
