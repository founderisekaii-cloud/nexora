# NEXORA TECHNOLOGIES PRIVATE LIMITED — Production Website Platform (cPanel Edition)

**Tagline:** *Innovate. Develop. Transform. Deliver.*

A modular, security-hardened PHP 8.2+ & MySQL 8.0+ / MariaDB corporate platform powering all four Nexora divisions:

1. **Nexora IT Solutions** — Web, Mobile, Custom Software, AI & ML, Generative AI & Chatbots, Cloud & DevOps, Cybersecurity, Testing & QA, IT Infrastructure & AMC
2. **Nexora Consulting** — IT Strategy, Software Architecture Advisory, Digital Transformation & Process Automation
3. **Nexora Academy** — Technical Courses, Corporate Training & Industrial Internships
4. **Nexora Talent Solutions** — IT Recruitment, Permanent & Contract Staffing, Employer & Candidate Portals

## Project Layout

- `app/` — Modular MVC Core, Controllers, Middleware, Models, Services & Views (designed to sit outside `public_html`)
- `config/` — Bootstrap autoloader and `.env.example` environment template
- `database/` — Normalized MySQL `schema.sql`, `seed.sql`, and CLI `install.php`
- `public_html/` — Web root (`index.php`, `.htaccess`, compiled/minified CSS & JS, brand SVG assets)
- `storage/` — Writable outside-webroot directory for logs, backups, rate limits, and private resume uploads
- `tests/` — Automated unit, integration, security, RBAC, SEO & broken-link test suite (`tests/run_suite.php`)
- `scripts/` — Asset build script (`build-assets.mjs`) and cPanel ZIP packager (`package-cpanel.php`)
- `docs/` — Deployment Guide, Security Checklist, SEO Checklist, Test Report, and Production Readiness Report
- `dist/` — Generated `nexora-cpanel-deploy.zip` ready for cPanel upload

## Quick Start (Local Verification)

```bash
node scripts/build-assets.mjs
php database/install.php --db-host=127.0.0.1 --db-port=3306 --db-name=nexora_prod --db-user=nexora_user --db-pass=SECRET --app-url=https://www.yourdomain.com --admin-name="Super Admin" --admin-email=admin@yourdomain.com --admin-pass="StrongPassword!123"
php tests/run_suite.php
php scripts/package-cpanel.php
```

See [docs/DEPLOYMENT_GUIDE.md](docs/DEPLOYMENT_GUIDE.md) for complete cPanel deployment instructions.
