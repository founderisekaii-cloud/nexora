/* ==========================================================================
   NEXORA TECHNOLOGIES - Frontend Interactions, Animations, Validation & Consent
   ========================================================================== */
(function () {
  'use strict';

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1. Theme Toggle
  const root = document.documentElement;
  const savedTheme = localStorage.getItem('nexora_theme');
  if (savedTheme === 'dark' || savedTheme === 'light') {
    root.setAttribute('data-theme', savedTheme);
  }

  document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      localStorage.setItem('nexora_theme', next);
    });
  });

  // 2. Mobile Navigation & Dropdowns
  const navMenu = document.getElementById('primary-nav');
  const mobileToggle = document.querySelector('[data-mobile-toggle]');
  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
      const isOpen = navMenu.classList.toggle('is-open');
      mobileToggle.setAttribute('aria-expanded', String(isOpen));
    });
  }

  document.querySelectorAll('[data-dropdown-toggle]').forEach((trigger) => {
    trigger.addEventListener('click', (e) => {
      const item = trigger.closest('.nav-item');
      if (!item) return;
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.nav-item.open').forEach((other) => {
        if (other !== item) {
          other.classList.remove('open');
          const b = other.querySelector('[data-dropdown-toggle]');
          if (b) b.setAttribute('aria-expanded', 'false');
        }
      });
      item.classList.toggle('open', !wasOpen);
      trigger.setAttribute('aria-expanded', String(!wasOpen));
      if (window.innerWidth <= 1024) e.preventDefault();
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.querySelectorAll('.nav-item.open').forEach((i) => i.classList.remove('open'));
      if (navMenu && navMenu.classList.contains('is-open')) {
        navMenu.classList.remove('is-open');
        if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
      }
      document.querySelectorAll('.modal-backdrop:not([hidden])').forEach((m) => {
        m.setAttribute('hidden', '');
      });
    }
  });

  // 3. Animated Hero Network Canvas (Respects prefers-reduced-motion)
  const canvas = document.getElementById('hero-canvas');
  if (canvas && !prefersReducedMotion) {
    const ctx = canvas.getContext('2d');
    if (ctx) {
      let width = 0, height = 0, rafId = 0;
      const nodes = [];
      const count = 32;

      const resize = () => {
        width = canvas.width = canvas.offsetWidth;
        height = canvas.height = canvas.offsetHeight;
      };
      resize();
      window.addEventListener('resize', resize, { passive: true });

      for (let i = 0; i < count; i++) {
        nodes.push({
          x: Math.random() * (width || 1200),
          y: Math.random() * (height || 600),
          vx: (Math.random() - 0.5) * 0.45,
          vy: (Math.random() - 0.5) * 0.45,
          r: 1.5 + Math.random() * 1.8,
        });
      }

      const tick = () => {
        ctx.clearRect(0, 0, width, height);
        for (let i = 0; i < nodes.length; i++) {
          const n = nodes[i];
          n.x += n.vx;
          n.y += n.vy;
          if (n.x < 0 || n.x > width) n.vx *= -1;
          if (n.y < 0 || n.y > height) n.vy *= -1;

          ctx.beginPath();
          ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
          ctx.fillStyle = 'rgba(6, 182, 212, 0.55)';
          ctx.fill();

          for (let j = i + 1; j < nodes.length; j++) {
            const m = nodes[j];
            const dx = n.x - m.x;
            const dy = n.y - m.y;
            const dist = Math.hypot(dx, dy);
            if (dist < 145) {
              ctx.beginPath();
              ctx.moveTo(n.x, n.y);
              ctx.lineTo(m.x, m.y);
              ctx.strokeStyle = `rgba(37, 99, 235, ${(1 - dist / 145) * 0.35})`;
              ctx.lineWidth = 1;
              ctx.stroke();
            }
          }
        }
        rafId = requestAnimationFrame(tick);
      };
      tick();
      document.addEventListener('visibilitychange', () => {
        if (document.hidden) cancelAnimationFrame(rafId);
        else tick();
      });
    }
  }

  // 4. Scroll Reveal Observer
  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length > 0) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      revealEls.forEach((el) => el.classList.add('is-visible'));
    } else {
      const obs = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
      revealEls.forEach((el) => obs.observe(el));
    }
  }

  // 5. FAQ Accordions
  document.querySelectorAll('.faq-trigger').forEach((btn) => {
    btn.addEventListener('click', () => {
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      const panelId = btn.getAttribute('aria-controls');
      const panel = panelId ? document.getElementById(panelId) : null;
      btn.setAttribute('aria-expanded', String(!expanded));
      if (panel) {
        if (expanded) panel.setAttribute('hidden', '');
        else panel.removeAttribute('hidden');
      }
    });
  });

  // 6. Lightweight Responsive Carousel
  document.querySelectorAll('[data-carousel]').forEach((wrap) => {
    const track = wrap.querySelector('.carousel-track');
    const slides = wrap.querySelectorAll('.carousel-slide');
    const prev = wrap.querySelector('[data-carousel-prev]');
    const next = wrap.querySelector('[data-carousel-next]');
    if (!track || slides.length === 0) return;

    let idx = 0;
    const update = () => {
      const visible = window.innerWidth <= 640 ? 1 : (window.innerWidth <= 1024 ? 2 : 3);
      const maxIdx = Math.max(0, slides.length - visible);
      idx = Math.max(0, Math.min(idx, maxIdx));
      const slideWidth = slides[0].getBoundingClientRect().width + 24;
      track.style.transform = `translateX(-${idx * slideWidth}px)`;
    };
    if (prev) prev.addEventListener('click', () => { idx--; update(); });
    if (next) next.addEventListener('click', () => { idx++; update(); });
    window.addEventListener('resize', update, { passive: true });
  });

  // 7. Modals
  document.querySelectorAll('[data-open-modal]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const id = btn.getAttribute('data-open-modal');
      const modal = id ? document.getElementById(id) : null;
      if (modal) {
        modal.removeAttribute('hidden');
        const firstInput = modal.querySelector('input:not([type="hidden"]), textarea, select');
        if (firstInput) firstInput.focus();
      }
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const modal = btn.closest('.modal-backdrop');
      if (modal) modal.setAttribute('hidden', '');
    });
  });

  document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) backdrop.setAttribute('hidden', '');
    });
  });

  // 8. Unified Client Validation + AJAX Form Submission
  document.querySelectorAll('form[data-nexora-form]').forEach((form) => {
    // Inject render timestamp for anti-bot speed check
    if (!form.querySelector('input[name="_form_rendered_at"]')) {
      const ts = document.createElement('input');
      ts.type = 'hidden';
      ts.name = '_form_rendered_at';
      ts.value = String(Math.floor(Date.now() / 1000));
      form.appendChild(ts);
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const statusBox = form.querySelector('[data-form-status]');
      const submitBtn = form.querySelector('button[type="submit"]');
      form.querySelectorAll('.form-error-text').forEach((el) => { el.textContent = ''; });
      if (statusBox) { statusBox.innerHTML = ''; }

      // Basic frontend validation check
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      const originalText = submitBtn ? submitBtn.textContent : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
      }

      try {
        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
        if (csrfMeta) headers['X-CSRF-Token'] = csrfMeta.getAttribute('content') || '';

        const res = await fetch(form.action, {
          method: 'POST',
          headers,
          body: new FormData(form),
        });
        const data = await res.json();

        if (data.ok) {
          if (statusBox) {
            statusBox.innerHTML = `<div class="alert alert-success" role="status">${escapeHtml(data.message)}</div>`;
          }
          form.reset();
        } else {
          if (data.errors && typeof data.errors === 'object') {
            Object.entries(data.errors).forEach(([field, msg]) => {
              const errEl = form.querySelector(`[data-error-for="${field}"]`);
              if (errEl) errEl.textContent = String(msg);
            });
          }
          if (statusBox) {
            statusBox.innerHTML = `<div class="alert alert-error" role="alert">${escapeHtml(data.message || 'Please check the highlighted fields.')}</div>`;
          }
        }
      } catch (err) {
        if (statusBox) {
          statusBox.innerHTML = '<div class="alert alert-error" role="alert">Network error while submitting. Please try again.</div>';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }
      }
    });
  });

  // 9. Consent-Gated Analytics Loader (Never loads non-essential tracking prior to consent)
  const CONSENT_KEY = 'nexora_cookie_consent_v1';
  const banner = document.getElementById('cookie-consent-banner');
  const analyticsMeta = document.getElementById('nexora-analytics-config');

  function applyConsent(prefs) {
    if (!prefs || !prefs.analytics || !analyticsMeta) return;
    if (window.__nexoraAnalyticsLoaded) return;
    window.__nexoraAnalyticsLoaded = true;

    const ga4 = analyticsMeta.dataset.ga4 || '';
    const gtm = analyticsMeta.dataset.gtm || '';
    const clarity = analyticsMeta.dataset.clarity || '';

    if (ga4) {
      const s = document.createElement('script');
      s.async = true;
      s.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(ga4)}`;
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { window.dataLayer.push(arguments); };
      window.gtag('js', new Date());
      window.gtag('config', ga4, { anonymize_ip: true });
    }
    if (gtm) {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
      const s = document.createElement('script');
      s.async = true;
      s.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(gtm)}`;
      document.head.appendChild(s);
    }
    if (clarity) {
      (function (c, l, a, r, i, t, y) {
        c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments); };
        t = l.createElement(r); t.async = 1; t.src = 'https://www.clarity.ms/tag/' + i;
        y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y);
      })(window, document, 'clarity', 'script', clarity);
    }
  }

  try {
    const rawConsent = localStorage.getItem(CONSENT_KEY);
    if (rawConsent) {
      applyConsent(JSON.parse(rawConsent));
    } else if (banner) {
      banner.removeAttribute('hidden');
    }
  } catch (e) {
    if (banner) banner.removeAttribute('hidden');
  }

  document.querySelectorAll('[data-consent-accept]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const prefs = { essential: true, analytics: true, marketing: true, ts: Date.now() };
      localStorage.setItem(CONSENT_KEY, JSON.stringify(prefs));
      if (banner) banner.setAttribute('hidden', '');
      applyConsent(prefs);
    });
  });

  document.querySelectorAll('[data-consent-essential]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const prefs = { essential: true, analytics: false, marketing: false, ts: Date.now() };
      localStorage.setItem(CONSENT_KEY, JSON.stringify(prefs));
      if (banner) banner.setAttribute('hidden', '');
    });
  });

  document.querySelectorAll('[data-open-cookie-prefs]').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      if (banner) banner.removeAttribute('hidden');
    });
  });

  function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, (m) => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[m]));
  }
})();
