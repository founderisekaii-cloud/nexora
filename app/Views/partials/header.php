<?php

use Nexora\Core\View;

$shortName = $site['company']['short_name'] ?? 'Nexora Technologies';
?>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand-link" href="/" aria-label="<?= View::e($shortName) ?> Home">
      <svg viewBox="0 0 220 48" fill="none" aria-hidden="true">
        <defs>
          <linearGradient id="hdrGrad" x1="0" y1="0" x2="48" y2="48" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#2563EB"/>
            <stop offset="100%" stop-color="#06B6D4"/>
          </linearGradient>
        </defs>
        <rect x="2" y="4" width="40" height="40" rx="11" fill="#071426"/>
        <rect x="2" y="4" width="40" height="40" rx="11" stroke="url(#hdrGrad)" stroke-width="2"/>
        <path d="M13 33V15L23.5 28.5V15M27 33L35 15M27 15L35 33" stroke="url(#hdrGrad)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
        <text x="54" y="24" fill="currentColor" font-family="inherit" font-size="18" font-weight="800" letter-spacing="0.06em">NEXORA</text>
        <text x="54" y="38" fill="#06B6D4" font-family="inherit" font-size="9.5" font-weight="700" letter-spacing="0.18em">TECHNOLOGIES</text>
      </svg>
    </a>

    <nav aria-label="Primary Navigation">
      <ul id="primary-nav" class="nav-menu">
        <li class="nav-item">
          <button type="button" class="nav-link" data-dropdown-toggle aria-expanded="false">
            IT Solutions
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="nav-dropdown">
            <a href="/it-services">All IT Services</a>
            <a href="/services/web-development">Website &amp; Web App Development</a>
            <a href="/services/mobile-app-development">Mobile App Development</a>
            <a href="/services/software-development">Custom Software Development</a>
            <a href="/services/ai-machine-learning">AI &amp; Machine Learning</a>
            <a href="/services/generative-ai-automation">Generative AI &amp; Chatbots</a>
            <a href="/services/cloud-devops">Cloud &amp; DevOps</a>
            <a href="/services/cybersecurity">Cybersecurity Solutions</a>
            <a href="/services/software-testing-qa">Software Testing &amp; QA</a>
            <a href="/services/it-support-amc">IT Support &amp; AMC</a>
          </div>
        </li>

        <li class="nav-item">
          <button type="button" class="nav-link" data-dropdown-toggle aria-expanded="false">
            Consulting
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="nav-dropdown">
            <a href="/services/it-consulting">IT Consulting &amp; Architecture</a>
            <a href="/services/digital-transformation">Digital Transformation</a>
            <a href="/portfolio">Portfolio &amp; Blueprints</a>
            <a href="/case-studies">Case Studies</a>
          </div>
        </li>

        <li class="nav-item">
          <button type="button" class="nav-link" data-dropdown-toggle aria-expanded="false">
            Academy
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="nav-dropdown">
            <a href="/academy">Nexora Academy Overview</a>
            <a href="/academy/courses">Technical Courses</a>
            <a href="/academy/corporate-training">Corporate Training</a>
            <a href="/academy/internships">Internships &amp; Industrial Training</a>
          </div>
        </li>

        <li class="nav-item">
          <button type="button" class="nav-link" data-dropdown-toggle aria-expanded="false">
            Talent
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="nav-dropdown">
            <a href="/talent-solutions">IT Recruitment Services</a>
            <a href="/talent-solutions/employer-registration">Employer Registration</a>
            <a href="/talent-solutions/candidate-registration">Candidate Registration</a>
            <a href="/careers">Careers at Nexora</a>
          </div>
        </li>

        <li class="nav-item">
          <button type="button" class="nav-link" data-dropdown-toggle aria-expanded="false">
            Company
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="nav-dropdown">
            <a href="/about-us">About Us</a>
            <a href="/our-team">Our Team</a>
            <a href="/blog">Engineering Blog</a>
            <a href="/contact-us">Contact Us</a>
          </div>
        </li>
      </ul>
    </nav>

    <div class="header-actions">
      <button type="button" class="icon-btn" data-theme-toggle aria-label="Toggle dark and light theme" title="Toggle theme">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
        </svg>
      </button>
      <a href="/contact-us" class="btn btn-primary btn-sm header-cta-desktop" data-open-modal="project-modal">Discuss Your Project</a>
      <button type="button" class="icon-btn mobile-toggle" data-mobile-toggle aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primary-nav">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
      </button>
    </div>
  </div>
</header>
