# Technical SEO, AEO & GEO Checklist — Nexora Technologies

## Implemented Technical SEO Foundations
- **Clean, SEO-Friendly URLs**: Dedicated landing pages for all 11 core IT & Consulting practices (`/services/{slug}`), Academy courses (`/academy/courses/{slug}`), Case Studies (`/case-studies/{slug}`), and Blog articles (`/blog/{slug}`).
- **Dynamic XML Sitemap & Robots**: `/sitemap.xml` dynamically aggregates static pages, published services, courses, case studies, and blog posts; `/robots.txt` disallows `/admin/`, `/api/`, and `/storage/`.
- **Canonical URLs & Open Graph**: Every route emits `<link rel="canonical">`, `og:title`, `og:description`, `og:image`, `twitter:card`, and configurable `robots` directives (`noindex, nofollow` on admin pages, `noindex, follow` on 404s).
- **Redirect & 404 Management**: `Router.php` checks active `redirects` records (301/302/307/308) and returns proper HTTP `404` status codes for unknown routes.
- **Schema.org Structured Data (`SchemaService.php`)**:
  - `Organization` & `WebSite` on homepage
  - `BreadcrumbList` on all interior pages
  - `Service` + `FAQPage` on service landing pages (only where genuine FAQs exist)
  - `Course` on course detail pages
  - `Article` on blog articles
  - `JobPosting` emitted **only** for active vacancies (`is_active = 1`)
  - No fabricated aggregate ratings, awards, or fake `LocalBusiness` claims until verified physical office details are entered.

## AEO & GEO Optimization Plan
- **Answer-First Content**: Service pages and FAQs lead with concise, direct answers suitable for search snippets and AI answer engines.
- **Consistent Entity Identity**: Legal name (`NEXORA TECHNOLOGIES PRIVATE LIMITED`), tagline, four divisions, and target regions remain consistent across Schema.org JSON-LD, meta tags, and page copy.
- **Zero Black-Hat Practices**: No keyword stuffing, hidden text, doorway pages, or fake testimonials.

## Post-Launch Measurable SEO Improvement Plan
1. **Week 1**: Verify domain ownership in **Google Search Console** (via Admin -> Website Settings -> GSC Verification Code) and submit `/sitemap.xml`.
2. **Week 2**: Update placeholder office address, phone, and CIN in Website Settings; if operating an eligible physical Navi Mumbai office, configure Google Business Profile and link it in Settings.
3. **Monthly**: Publish 2–4 original engineering articles in `/blog` and replace `[Reference Blueprint]` portfolio entries with verified client case studies as engagements complete.
4. **Quarterly**: Audit Core Web Vitals, Lighthouse SEO/Accessibility reports, and 404/redirect logs in Admin.
