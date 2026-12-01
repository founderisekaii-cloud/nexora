-- ============================================================================
-- NEXORA TECHNOLOGIES PRIVATE LIMITED
-- Initial Seed Data (Roles, Permissions, Settings, Services, Courses, SEO)
-- Note: Admin user is created securely via database/install.php (never hardcoded)
-- ============================================================================

SET NAMES utf8mb4;

-- 1. Roles
INSERT INTO `roles` (`slug`, `name`, `description`, `is_system`) VALUES
('super_admin', 'Super Admin', 'Full unrestricted system access including users, roles, security, backups, and settings', 1),
('administrator', 'Administrator', 'Operational administration across leads, content, academy, talent, SEO, and settings', 1),
('sales_manager', 'Sales Manager', 'Manage project enquiries, contact enquiries, quote requests, consultations, and exports', 1),
('hr_manager', 'HR Manager', 'Manage job listings, job applications, internship applications, and employer enquiries', 1),
('training_manager', 'Training Manager', 'Manage Nexora Academy courses, corporate training enquiries, and student enquiries', 1),
('content_manager', 'Content Manager', 'Manage blog posts, portfolio projects, service pages, media library, and SEO metadata', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `description` = VALUES(`description`);

-- 2. Permissions
INSERT INTO `permissions` (`slug`, `name`, `module`, `description`) VALUES
('dashboard.view', 'View Dashboard', 'dashboard', 'Access admin dashboard analytics and summaries'),
('leads.view', 'View Leads & Enquiries', 'leads', 'View contact, project, quote, and consultation enquiries'),
('leads.manage', 'Manage Leads & Enquiries', 'leads', 'Update lead statuses, assignments, and encrypted notes'),
('leads.export', 'Export Leads & Data', 'leads', 'Export enquiry records to CSV'),
('courses.view', 'View Courses & Student Enquiries', 'academy', 'View Nexora Academy catalog and student enquiries'),
('courses.manage', 'Manage Courses & Student Enquiries', 'academy', 'Create/edit courses and update student enquiry statuses'),
('talent.view', 'View Talent & Recruitment', 'talent', 'View job listings, applications, internships, and employer enquiries'),
('talent.manage', 'Manage Talent & Recruitment', 'talent', 'Manage vacancies, review applications, and update statuses'),
('content.view', 'View CMS Content', 'content', 'View blog posts, portfolio projects, and service pages'),
('content.manage', 'Manage CMS Content', 'content', 'Create, edit, publish, and archive blog, portfolio, and service content'),
('media.manage', 'Manage Media Library', 'media', 'Upload, organize, and delete media assets'),
('seo.manage', 'Manage SEO & Redirects', 'seo', 'Edit page SEO metadata, schemas, and 301 redirects'),
('users.view', 'View Admin Users', 'users', 'View admin user accounts and assigned roles'),
('users.manage', 'Manage Admin Users', 'users', 'Create, update, suspend, or reset admin accounts'),
('roles.manage', 'Manage Roles & Permissions', 'users', 'Modify role permission matrices'),
('email.manage', 'Manage Email Configuration', 'settings', 'Configure SMTP and departmental notification addresses'),
('settings.manage', 'Manage Website Settings', 'settings', 'Update global site configuration, integrations, and toggles'),
('logs.view', 'View Audit & Email Logs', 'logs', 'Inspect security audit trails and outbound email delivery logs'),
('backups.manage', 'Manage Database Backups', 'settings', 'Trigger and download database backups')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `module` = VALUES(`module`);

-- 3. Role-Permission Matrix
-- Super Admin gets everything
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p WHERE r.slug = 'super_admin';

-- Administrator gets all except roles.manage and backups.manage
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p
WHERE r.slug = 'administrator' AND p.slug NOT IN ('roles.manage', 'backups.manage');

-- Sales Manager
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p
WHERE r.slug = 'sales_manager' AND p.slug IN ('dashboard.view', 'leads.view', 'leads.manage', 'leads.export');

-- HR Manager
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p
WHERE r.slug = 'hr_manager' AND p.slug IN ('dashboard.view', 'talent.view', 'talent.manage', 'leads.export');

-- Training Manager
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p
WHERE r.slug = 'training_manager' AND p.slug IN ('dashboard.view', 'courses.view', 'courses.manage', 'leads.export');

-- Content Manager
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id FROM `roles` r CROSS JOIN `permissions` p
WHERE r.slug = 'content_manager' AND p.slug IN ('dashboard.view', 'content.view', 'content.manage', 'media.manage', 'seo.manage');

-- 4. Website Settings (Configurable via Admin Panel)
INSERT INTO `website_settings` (`setting_group`, `setting_key`, `setting_value`, `is_encrypted`) VALUES
('company', 'legal_name', 'NEXORA TECHNOLOGIES PRIVATE LIMITED', 0),
('company', 'short_name', 'Nexora Technologies', 0),
('company', 'tagline', 'Innovate. Develop. Transform. Deliver.', 0),
('company', 'cin_placeholder', '[Pending Verified CIN / Registration Number]', 0),
('company', 'registered_address', '[Placeholder: Navi Mumbai Corporate Office Address, Maharashtra, India]', 0),
('company', 'delivery_regions', 'Navi Mumbai, Mumbai, Thane, Pune, Pan-India, UAE & Middle East, Europe', 0),
('contact', 'primary_phone', '+91-00000-00000', 0),
('contact', 'whatsapp_number', '', 0),
('contact', 'whatsapp_default_message', 'Hello Nexora Technologies, I would like to discuss a project or service enquiry.', 0),
('contact', 'google_business_profile_url', '', 0),
('email', 'info_email', 'info@nexoratechnologies.example', 0),
('email', 'sales_email', 'sales@nexoratechnologies.example', 0),
('email', 'hr_email', 'hr@nexoratechnologies.example', 0),
('email', 'careers_email', 'careers@nexoratechnologies.example', 0),
('email', 'training_email', 'training@nexoratechnologies.example', 0),
('email', 'support_email', 'support@nexoratechnologies.example', 0),
('email', 'smtp_host', '', 0),
('email', 'smtp_port', '587', 0),
('email', 'smtp_encryption', 'tls', 0),
('email', 'smtp_username', '', 0),
('email', 'smtp_password', '', 1),
('email', 'from_name', 'Nexora Technologies', 0),
('analytics', 'ga4_id', '', 0),
('analytics', 'gtm_id', '', 0),
('analytics', 'gsc_verification', '', 0),
('analytics', 'clarity_id', '', 0),
('analytics', 'meta_pixel_id', '', 0),
('security', 'captcha_provider', 'none', 0),
('security', 'captcha_site_key', '', 0),
('social', 'linkedin_url', '', 0),
('social', 'github_url', '', 0),
('social', 'x_url', '', 0)
ON DUPLICATE KEY UPDATE `setting_key` = VALUES(`setting_key`);

-- 5. Service Pages (All 11 dedicated SEO landing pages)
INSERT INTO `service_pages` (`slug`, `division`, `title`, `subtitle`, `hero_summary`, `overview_html`, `capabilities_json`, `deliverables_json`, `tech_stack_json`, `process_json`, `faqs_json`, `cta_heading`, `cta_text`, `is_featured`, `sort_order`) VALUES
(
  'web-development',
  'it_solutions',
  'Website & Web Application Development',
  'High-performance, accessible, SEO-engineered websites and enterprise web platforms.',
  'Nexora Technologies designs and engineers custom websites, portals, SaaS platforms, and progressive web applications built for Core Web Vitals, security, and conversion.',
  '<p>Your web presence is often the first engineering benchmark prospects evaluate. Nexora builds maintainable, semantic, responsive web platforms ranging from corporate websites and B2B portals to multi-tenant SaaS applications.</p><p>Every build prioritizes clean architecture, WCAG 2.2 AA accessibility alignment, strict OWASP input/output controls, and search engine clarity for customers across Navi Mumbai, Mumbai, Thane, Pune, UAE, and Europe.</p>',
  '["Custom Corporate & Enterprise Websites","B2B / B2C Web Applications & SaaS Portals","E-Commerce & Booking Systems","API-First & Headless Architectures","Performance & Core Web Vitals Optimization","Accessibility (WCAG 2.2 AA) & Technical SEO"]',
  '["Responsive UI & Component Library","Secure Backend & Database Architecture","Admin CMS & Role-Based Controls","Technical SEO, Schema & Sitemap Setup","Automated Smoke Tests & Deployment Runbook"]',
  '["PHP 8.2+","Laravel / Modular MVC","React / Next.js","TypeScript","Tailwind CSS","MySQL / PostgreSQL","REST & GraphQL APIs"]',
  '[{"step":"01","title":"Discovery & Information Architecture","desc":"Map business goals, user journeys, conversion funnels, and technical constraints."},{"step":"02","title":"UI/UX Wireframing & Design System","desc":"Craft responsive prototypes with accessibility contrast and mobile-first ergonomics."},{"step":"03","title":"Full-Stack Engineering","desc":"Build modular frontend and secure API/database layers with prepared statements and CSRF controls."},{"step":"04","title":"QA, Security & Launch","desc":"Execute cross-browser, performance, and security checks before zero-downtime deployment."}]',
  '[{"q":"How long does a custom business website or web application take to build?","a":"Standard corporate websites typically take 3 to 6 weeks depending on content readiness and integrations, while custom web applications are delivered in iterative 2-week sprints after scoping."},{"q":"Will we be able to update pages, blogs, and SEO tags ourselves?","a":"Yes. Every Nexora web build includes a role-based admin dashboard for managing content, enquiries, media, and SEO metadata without writing code."}]',
  'Ready to architect a faster, higher-converting web platform?',
  'Speak with our web engineering team for a clear scope, timeline, and technical roadmap.',
  1, 1
),
(
  'mobile-app-development',
  'it_solutions',
  'Mobile Application Development',
  'Reliable Android, iOS, and cross-platform mobile apps engineered for real-world scale.',
  'From consumer companion apps to enterprise field-operations platforms, Nexora delivers responsive, secure mobile applications with seamless API synchronization.',
  '<p>Modern mobile experiences demand snappy responsiveness, offline resilience, and secure authentication. We engineer native and cross-platform mobile applications paired with scalable cloud backends.</p>',
  '["Cross-Platform Apps (Flutter & React Native)","Native Android (Kotlin) & iOS (Swift)","Enterprise Field Force & Logistics Apps","Secure OAuth2 / Token Authentication","Push Notifications & Real-Time Sync","App Store & Play Store Release Readiness"]',
  '["Mobile UI/UX Interactive Prototype","Production Android/iOS Builds","Backend API & Admin Console","Crash & Performance Telemetry Setup","Store Submission Documentation"]',
  '["Flutter","React Native","Kotlin","Swift","REST / WebSockets","Firebase / Push Services"]',
  '[{"step":"01","title":"Product Scoping & Flows","desc":"Define core user stories, offline requirements, and device compatibility targets."},{"step":"02","title":"Mobile UI/UX Prototyping","desc":"Design intuitive thumb-friendly navigation and dark/light adaptive states."},{"step":"03","title":"App & API Development","desc":"Develop modular app screens backed by encrypted API communication."},{"step":"04","title":"Device Testing & Release","desc":"Verify across screen sizes, OS versions, and store compliance checklists."}]',
  '[{"q":"Should we choose cross-platform or native mobile development?","a":"Cross-platform frameworks like Flutter or React Native reduce time-to-market for most business apps, while native Kotlin/Swift suits hardware-intensive or OS-specific workflows. We help you choose objectively during discovery."}]',
  'Have a mobile app concept or enterprise workflow to mobilize?',
  'Book a technical consultation to map platform choices and MVP milestones.',
  1, 2
),
(
  'software-development',
  'it_solutions',
  'Custom Software Development',
  'Tailored ERP modules, internal operations systems, billing engines, and integrations.',
  'Off-the-shelf software rarely fits complex operational workflows. Nexora engineers bespoke software built around your exact business rules, compliance needs, and legacy systems.',
  '<p>We partner with startups, SMEs, and enterprises to replace fragmented spreadsheets and brittle legacy tools with unified, auditable custom software platforms.</p>',
  '["Custom ERP, CRM & Operations Platforms","Legacy System Modernization & Migration","Third-Party API & Payment Integrations","Multi-Branch Inventory & Workflow Systems","Role-Based Access & Audit Trail Engineering","Automated Reporting & Document Generation"]',
  '["System Architecture Blueprint","Normalized Database Schema","Modular Application Source Code","Role-Based Admin & Audit Logs","Technical Documentation & Handover"]',
  '["PHP 8.2+","Python","Node.js","Java","MySQL 8 / PostgreSQL","Docker / Linux"]',
  '[{"step":"01","title":"Workflow Audit","desc":"Shadow existing processes and identify bottlenecks, manual handoffs, and data silos."},{"step":"02","title":"Architecture & Data Modeling","desc":"Design normalized schemas, integration contracts, and RBAC permission boundaries."},{"step":"03","title":"Iterative Sprint Delivery","desc":"Deliver testable milestones every two weeks with stakeholder sign-off."},{"step":"04","title":"Training & Lifecycle Support","desc":"Onboard teams cleanly and provide ongoing SLA-backed maintenance."}]',
  '[{"q":"Can you integrate custom software with our existing accounting or CRM tools?","a":"Yes. We design clean adapter layers for REST, SOAP, webhook, and CSV/SFTP integrations so data stays synchronized without manual re-entry."}]',
  'Need software tailored to how your business actually operates?',
  'Share your workflow requirements for an architecture and effort estimate.',
  1, 3
),
(
  'ai-machine-learning',
  'it_solutions',
  'AI & Machine Learning Solutions',
  'Practical machine learning, predictive analytics, and intelligent decision systems.',
  'Nexora helps organizations turn operational data into measurable forecasting, classification, anomaly detection, and recommendation capabilities.',
  '<p>We focus on practical, explainable AI and machine learning systems that integrate cleanly into existing software pipelines—prioritizing data quality, evaluation rigor, and governance over hype.</p>',
  '["Predictive Forecasting & Demand Modeling","Document Classification & OCR Pipelines","Anomaly & Fraud Detection Systems","Recommendation & Personalization Engines","NLP Text Analytics & Entity Extraction","MLOps Pipelines & Model Evaluation"]',
  '["Data Readiness & Feasibility Assessment","Baseline & Tuned ML Models","Inference API Service","Evaluation & Drift Monitoring Report","Integration into Business Dashboards"]',
  '["Python","scikit-learn","PyTorch","FastAPI","PostgreSQL / Vector Stores","Docker"]',
  '[{"step":"01","title":"Use-Case & Data Audit","desc":"Evaluate available historical data, signal quality, and business KPI alignment."},{"step":"02","title":"Experimentation & Validation","desc":"Train benchmark models using strict holdout validation to avoid overfitting."},{"step":"03","title":"API Packaging","desc":"Expose reliable inference endpoints with latency and fallback safeguards."},{"step":"04","title":"Monitoring & Retraining","desc":"Track prediction drift and establish scheduled evaluation reviews."}]',
  '[{"q":"How much data do we need before starting an AI/ML project?","a":"It depends on the problem. Structured forecasting or classification often starts effectively with clean historical records, while document extraction or NLP can leverage pre-trained foundation models fine-tuned on smaller domain sets."}]',
  'Exploring practical machine learning for your operations?',
  'Schedule an AI readiness review with our engineering and data specialists.',
  1, 4
),
(
  'generative-ai-automation',
  'it_solutions',
  'Generative AI, Chatbots & Workflow Automation',
  'Grounded RAG assistants, enterprise chatbots, and AI-assisted business process automation.',
  'Deploy private knowledge assistants, customer support chatbots, and automated document workflows with strict guardrails, citation grounding, and human-in-the-loop controls.',
  '<p>Generative AI delivers real ROI when anchored to your verified knowledge base and connected cleanly to business workflows. Nexora builds retrieval-augmented generation (RAG) assistants, customer chatbots, and automated triage pipelines.</p>',
  '["Retrieval-Augmented Generation (RAG) Knowledge Assistants","Website & WhatsApp Customer Support Chatbots","Automated Ticket Triage & Lead Qualification","Document Summarization & Structured Extraction","Prompt Evaluation & Hallucination Guardrails","Workflow Orchestration & Human Approval Flows"]',
  '["Curated Knowledge Ingestion Pipeline","Grounded Conversational Assistant","Guardrails, Rate Limits & Logging","Admin Feedback & Prompt Versioning","Deployment & Cost Controls"]',
  '["Python / Node.js","RAG Pipelines","Vector Search","Webhook Automation","REST APIs","Enterprise LLM APIs"]',
  '[{"step":"01","title":"Workflow & Guardrail Design","desc":"Identify repetitive knowledge tasks and define strict boundaries on what the assistant can answer or trigger."},{"step":"02","title":"Knowledge Indexing","desc":"Clean, chunk, and index approved documents with source attribution."},{"step":"03","title":"Assistant & Automation Build","desc":"Integrate conversational UI, CRM/ticketing webhooks, and fallback escalation to human agents."},{"step":"04","title":"Red-Teaming & Launch","desc":"Test edge cases, prompt injection resilience, and accuracy before rollout."}]',
  '[{"q":"How do you prevent chatbots from giving inaccurate answers?","a":"We use Retrieval-Augmented Generation (RAG) restricted to approved company documents, citation checks, confidence thresholds, and seamless handoff to human staff when confidence is low."}]',
  'Ready to automate repetitive support and document workflows safely?',
  'Discuss a scoped Generative AI pilot with clear cost and accuracy benchmarks.',
  1, 5
),
(
  'cloud-devops',
  'it_solutions',
  'Cloud Computing & DevOps Engineering',
  'Resilient cloud infrastructure, CI/CD automation, containerization, and zero-downtime deployments.',
  'Modernize hosting, automate deployments, strengthen observability, and optimize cloud spend across AWS, Azure, Google Cloud, and managed VPS/cPanel environments.',
  '<p>Whether migrating from legacy servers or scaling containerized microservices, Nexora designs infrastructure-as-code, automated CI/CD pipelines, backup strategies, and monitoring tailored to your workload.</p>',
  '["Cloud Architecture & Migration (AWS, Azure, GCP)","CI/CD Pipeline Automation (GitHub Actions, GitLab CI)","Docker & Container Orchestration","cPanel / VPS Hardening & Performance Tuning","Automated Off-Site Backups & Disaster Recovery","Uptime, Log & Resource Observability"]',
  '["Infrastructure Architecture Diagram","Automated CI/CD Deployment Workflows","Hardened Server & TLS Configuration","Backup & Restore Verification Plan","Operations Runbook"]',
  '["AWS / Azure / GCP","Docker","Nginx / Apache","GitHub Actions","Linux","Terraform / Ansible"]',
  '[{"step":"01","title":"Infrastructure Assessment","desc":"Review current workloads, single points of failure, latency, and hosting spend."},{"step":"02","title":"Target Blueprint","desc":"Design secure networking, IAM least privilege, backup RPO/RTO, and deployment topology."},{"step":"03","title":"Automation & Migration","desc":"Provision environments via repeatable scripts and migrate with rollback checkpoints."},{"step":"04","title":"Observability & Handover","desc":"Configure alerts, run restore drills, and train your technical team."}]',
  '[{"q":"Can you optimize our existing VPS or cPanel hosting without a full cloud rewrite?","a":"Yes. We regularly optimize PHP-FPM, OPcache, MySQL indexing, caching headers, TLS, and automated off-site backups on existing hosting before recommending any costly infrastructure shift."}]',
  'Want faster, safer deployments and predictable cloud costs?',
  'Request an infrastructure and DevOps audit from our engineering team.',
  1, 6
),
(
  'cybersecurity',
  'it_solutions',
  'Cybersecurity Solutions & Application Hardening',
  'Proactive vulnerability assessments, web/API hardening, and OWASP-aligned security engineering.',
  'Protect your applications, customer data, and infrastructure with structured security reviews, remediation engineering, access control hardening, and incident readiness.',
  '<p>Security is built in, not bolted on. Nexora conducts application security reviews, OWASP Top 10 remediation, server hardening, and secure authentication implementations for startups and enterprises.</p>',
  '["Web Application & API Vulnerability Assessment","OWASP Top 10 Code & Architecture Review","Authentication, RBAC & Session Hardening","Server, Firewall & SSL/TLS Configuration","Security Headers & CSP Implementation","Backup Integrity & Incident Readiness"]',
  '["Prioritized Vulnerability & Risk Report","Code-Level Remediation Patches","Hardened Server & Header Config","Security Verification Checklist","Team Secure-Coding Briefing"]',
  '["OWASP ASVS","TLS 1.3","CSP / HSTS","Argon2id / AES-GCM","Linux Hardening","SAST / DAST Tooling"]',
  '[{"step":"01","title":"Attack Surface Mapping","desc":"Inventory web apps, APIs, admin panels, third-party integrations, and server entry points."},{"step":"02","title":"Structured Assessment","desc":"Test authentication, authorization, injection vectors, file uploads, and misconfigurations."},{"step":"03","title":"Remediation Engineering","desc":"Fix root causes directly in code and server configuration—not superficial WAF masks."},{"step":"04","title":"Re-Testing & Sign-Off","desc":"Verify every resolved finding and deliver an actionable maintenance checklist."}]',
  '[{"q":"Do you only deliver a PDF report, or do you help fix vulnerabilities too?","a":"Both. Unlike audit-only vendors, our developers can directly implement patches, rewrite insecure queries, configure CSP/TLS headers, and verify fixes."}]',
  'Concerned about application vulnerabilities or compliance readiness?',
  'Book a confidential security review with our cybersecurity engineers.',
  1, 7
),
(
  'software-testing-qa',
  'it_solutions',
  'Software Testing & Quality Assurance',
  'Automated end-to-end testing, API regression suites, performance checks, and release QA.',
  'Ship with confidence. Nexora provides dedicated manual QA, Playwright/Cypress browser automation, API testing, and cross-device validation.',
  '<p>Defects caught in production cost multiples more to resolve and erode user trust. Our QA engineers embed structured test plans, automated regression suites, and accessibility checks into your release cycle.</p>',
  '["Manual Functional & Exploratory Testing","End-to-End Browser Automation (Playwright / Selenium)","REST API & Integration Test Suites","Cross-Browser & Mobile Device Matrix Testing","Accessibility (WCAG 2.2) & Usability Audits","Performance & Load Readiness Testing"]',
  '["Structured Test Plan & Case Matrix","Automated Regression Test Repository","Defect Reports with Reproduction Steps","Release Readiness Sign-Off Summary"]',
  '["Playwright","PHPUnit","Postman / Newman","k6 / Load Testing","Axe Accessibility"]',
  '[{"step":"01","title":"Test Strategy","desc":"Prioritize critical business flows, payment/lead paths, and risk areas."},{"step":"02","title":"Test Authoring","desc":"Build clear manual test cases alongside maintainable automated browser/API scripts."},{"step":"03","title":"Execution & Triage","desc":"Run suites across browsers and viewports with reproducible evidence."},{"step":"04","title":"CI Integration","desc":"Wire smoke and regression tests into your deployment pipeline."}]',
  '[{"q":"Can your QA team work alongside our existing internal developers?","a":"Yes. We integrate directly into your Jira, GitHub, or GitLab workflow to provide independent QA sign-off before every release."}]',
  'Eliminate release anxiety with structured QA and test automation.',
  'Talk to our QA leads about dedicated or sprint-based testing coverage.',
  1, 8
),
(
  'it-support-amc',
  'it_solutions',
  'IT Infrastructure, Networking & Annual Maintenance (AMC)',
  'Dependable office networking, computer & laptop support, and proactive website/IT AMC.',
  'Keep your business systems running smoothly with structured Annual Maintenance Contracts (AMC), endpoint troubleshooting, office networking, and managed website care.',
  '<p>From office workstation reliability and LAN/Wi-Fi setup in Navi Mumbai, Mumbai, Thane, and Pune to continuous remote server and website maintenance, Nexora delivers predictable support without surprise downtime.</p>',
  '["Annual Maintenance Contracts (AMC) for IT & Websites","Computer, Laptop & Workstation Support","Office LAN, Router, Firewall & Wi-Fi Setup","Software Patching, Backup & Uptime Monitoring","Website Security Updates & Bug Fixes","Remote Helpdesk & Scheduled On-Site Visits"]',
  '["Defined SLA & Response Schedule","Asset & Network Inventory Baseline","Preventive Maintenance Checklist","Monthly Health & Support Summary"]',
  '["Windows / Linux Endpoints","Business Networking","Backup Systems","Uptime Monitors","cPanel / Web Maintenance"]',
  '[{"step":"01","title":"Infrastructure Audit","desc":"Document endpoints, network gear, websites, and backup posture."},{"step":"02","title":"Stabilization","desc":"Resolve immediate bottlenecks, update firmware/software, and verify backups."},{"step":"03","title":"SLA Coverage","desc":"Activate responsive remote and scheduled on-site maintenance."},{"step":"04","title":"Periodic Reviews","desc":"Share health logs and proactive upgrade recommendations."}]',
  '[{"q":"Do you offer Annual Maintenance Contracts for both office hardware and business websites?","a":"Yes. Organizations can choose combined or separate AMC plans covering workstations/networking (in supported regions) and ongoing website/application maintenance globally."}]',
  'Need reliable IT support and proactive Annual Maintenance?',
  'Request a tailored AMC plan based on your team size and systems.',
  1, 9
),
(
  'it-consulting',
  'consulting',
  'IT Consulting & Software Architecture Advisory',
  'Vendor-neutral technology strategy, architecture reviews, and technical project governance.',
  'Make high-stakes technology decisions with clarity. Nexora advises founders, CIOs, and operations leaders on software architecture, cloud strategy, and build-vs-buy choices.',
  '<p>As part of Nexora Consulting, our principal architects help businesses avoid costly rewrites, vendor lock-in, and stalled software projects through objective due diligence and actionable roadmaps.</p>',
  '["Technology Strategy & Roadmap Planning","Software Architecture & Scalability Reviews","Build vs. Buy & Vendor Evaluation","Cloud Migration Feasibility & Cost Modeling","IT Infrastructure & Security Advisory","Technical Project Rescue & Governance"]',
  '["Current-State Assessment Report","Target Architecture & Stack Recommendation","Phased Implementation Roadmap & Budget Model","Risk Register & Governance Framework"]',
  '["System Design","Cloud Economics","Security Governance","API & Data Architecture","Agile Delivery"]',
  '[{"step":"01","title":"Executive Alignment","desc":"Clarify business objectives, growth horizon, budget boundaries, and operational pain points."},{"step":"02","title":"Technical Deep Dive","desc":"Audit existing codebases, databases, infrastructure, and team capabilities."},{"step":"03","title":"Options & Trade-offs","desc":"Present clear architectural options with TCO, timeline, and risk comparisons."},{"step":"04","title":"Execution Oversight","desc":"Support vendor selection or stay engaged as fractional technical advisors."}]',
  '[{"q":"Is Nexora Consulting independent from software implementation?","a":"Yes, you can engage us purely for independent architecture advisory and audits, or transition seamlessly to Nexora IT Solutions for execution if desired."}]',
  'Facing a critical architecture, scaling, or vendor decision?',
  'Book a consulting session with a Nexora principal technology advisor.',
  1, 10
),
(
  'digital-transformation',
  'consulting',
  'Digital Transformation & Business Process Automation',
  'Connect teams, automate manual workflows, and modernize customer & internal experiences.',
  'Move beyond disconnected spreadsheets and legacy bottlenecks. Nexora designs and executes pragmatic digital transformation programs anchored to measurable operational efficiency.',
  '<p>Successful digital transformation combines process redesign, interoperable software, clean data pipelines, and team adoption—delivered in pragmatic phases rather than disruptive big-bang overhauls.</p>',
  '["End-to-End Process Mapping & Automation","Legacy Workflow Digitization","Customer Portal & Self-Service Modernization","Cross-System Data Integration & Dashboards","AI-Assisted Operational Triage","Change Management & Staff Training"]',
  '["Process Bottleneck & ROI Map","Phased Transformation Blueprint","Integrated Automation & Portal Rollout","Team Training & Adoption Playbook"]',
  '["Process Automation","ERP/CRM Integrations","BI Dashboards","Cloud Platforms","AI Workflows"]',
  '[{"step":"01","title":"Process Discovery","desc":"Identify high-friction manual steps across sales, operations, finance, and support."},{"step":"02","title":"Quick-Win Prioritization","desc":"Target high-impact workflows that deliver measurable time savings in weeks."},{"step":"03","title":"System Integration","desc":"Connect tools, centralize reporting, and eliminate duplicate data entry."},{"step":"04","title":"Enablement & Scaling","desc":"Train staff and iterate based on real adoption metrics."}]',
  '[{"q":"How do SMEs start digital transformation without disrupting daily operations?","a":"We start with one or two high-friction workflows—such as lead-to-quote tracking or inventory reconciliation—delivering working improvements incrementally while existing operations keep running."}]',
  'Ready to modernize operations and eliminate manual bottlenecks?',
  'Book a digital transformation discovery call with our consulting team.',
  1, 11
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `subtitle` = VALUES(`subtitle`);

-- 6. Nexora Academy Courses
INSERT INTO `courses` (`slug`, `title`, `category`, `level`, `delivery_mode`, `duration`, `schedule_info`, `fee_display`, `summary`, `syllabus_json`, `outcomes_json`, `prerequisites`, `is_featured`, `sort_order`) VALUES
(
  'full-stack-web-development',
  'Full-Stack Web Development Program',
  'Full-Stack Development',
  'Beginner',
  'Classroom (Navi Mumbai) / Live Online / Hybrid',
  '16 Weeks',
  'Weekday & Weekend Batches',
  'Request Fee & Scholarship Details',
  'Comprehensive project-based training covering HTML5, CSS3, JavaScript ES6+, PHP/Node.js, REST APIs, MySQL database design, Git, and production deployment.',
  '["HTML5 Semantics, Responsive CSS3 & Tailwind","JavaScript ES6+, DOM, Async APIs & TypeScript Basics","Backend Engineering with PHP 8 / Node.js & MVC","Relational Database Design with MySQL & PDO","Authentication, Security Basics & REST APIs","Git Workflows, Testing & Capstone Deployment"]',
  '["Build and deploy 2+ end-to-end full-stack web projects","Understand relational modeling and secure CRUD APIs","Prepare a clean GitHub portfolio and technical interview readiness"]',
  'Basic computer literacy; no prior coding experience required.',
  1, 1
),
(
  'python-java-software-engineering',
  'Python & Java Software Engineering',
  'Programming Courses',
  'Beginner',
  'Classroom / Live Online / Hybrid',
  '12 Weeks',
  'Flexible Batches',
  'Request Fee Details',
  'Master core programming logic, object-oriented design, data structures, problem solving, and backend application development in Python and Java.',
  '["Programming Fundamentals & Control Flow","Object-Oriented Programming (OOP) Principles","Core Data Structures & Algorithms","Python Scripting, APIs & File Automation","Java Core, Collections & Spring Boot Foundations","Database Connectivity & Unit Testing"]',
  '["Write clean modular code in Python and Java","Solve structured coding problems with confidence","Build backend REST microservices connected to SQL databases"]',
  'Basic logical aptitude; suitable for students and fresh graduates.',
  1, 2
),
(
  'ai-machine-learning-engineering',
  'AI & Machine Learning Engineering',
  'AI & Machine Learning',
  'Intermediate',
  'Live Online / Hybrid',
  '16 Weeks',
  'Weekend & Fast-Track Batches',
  'Request Fee Details',
  'Hands-on applied AI & ML covering Python for data, supervised/unsupervised learning, neural networks, NLP, Generative AI RAG concepts, and model deployment.',
  '["Python Scientific Stack (NumPy, Pandas, Matplotlib)","Statistics, Feature Engineering & Data Cleaning","Supervised & Unsupervised ML with scikit-learn","Deep Learning Foundations with PyTorch","NLP & Retrieval-Augmented Generation (RAG) Essentials","Model Evaluation & FastAPI Deployment"]',
  '["Train, evaluate, and interpret ML models on real datasets","Build an end-to-end ML inference API","Implement a grounded document Q&A prototype"]',
  'Working familiarity with Python programming fundamentals.',
  1, 3
),
(
  'data-science-analytics',
  'Data Science & Business Analytics',
  'Data Science & Analytics',
  'All Levels',
  'Classroom / Live Online / Hybrid',
  '14 Weeks',
  'Weekday & Weekend Batches',
  'Request Fee Details',
  'Learn SQL analytics, Python data wrangling, exploratory analysis, statistical thinking, and executive dashboards for business decision-making.',
  '["SQL Querying, Joins, Window Functions & Data Modeling","Excel / Spreadsheet Modeling & KPI Design","Python Data Analysis with Pandas","Data Visualization & Storytelling Dashboards","Applied Statistics & A/B Hypothesis Thinking","Capstone Business Analytics Case Project"]',
  '["Query complex relational datasets fluently in SQL","Clean messy datasets and build clear executive dashboards","Communicate analytical insights to business stakeholders"]',
  'Comfort with basic mathematics and spreadsheets.',
  1, 4
),
(
  'cloud-devops-engineering',
  'Cloud Computing & DevOps Practice',
  'Cloud & DevOps',
  'Intermediate',
  'Live Online / Hybrid',
  '12 Weeks',
  'Weekend Intensive',
  'Request Fee Details',
  'Practical Linux administration, networking fundamentals, Docker containers, CI/CD pipelines, cloud core services, and monitoring.',
  '["Linux CLI, Shell Scripting & Networking Basics","Web Servers (Nginx / Apache) & TLS Configuration","Git Branching & Automated CI/CD with GitHub Actions","Docker Containers & Multi-Service Compose","Cloud Architecture Essentials (Compute, Storage, IAM)","Logging, Backups & Incident Troubleshooting"]',
  '["Containerize web applications and automate CI/CD pipelines","Configure secure Linux servers with HTTPS and backups","Troubleshoot deployment and network issues methodically"]',
  'Basic familiarity with web development or IT fundamentals.',
  1, 5
),
(
  'software-testing-qa-automation',
  'Software Testing & QA Automation',
  'Software Testing',
  'Beginner',
  'Classroom / Live Online / Hybrid',
  '10 Weeks',
  'Weekday & Weekend Batches',
  'Request Fee Details',
  'Master manual testing methodologies, defect lifecycles, SQL verification, API testing, and modern browser test automation with Playwright.',
  '["SDLC, STLC, Test Planning & Bug Reporting","Functional, Regression, Cross-Browser & Mobile QA","API Testing & Assertions with Postman","SQL Database Verification for QA","Automated UI Testing with Playwright","CI Integration & Accessibility Checking Basics"]',
  '["Author thorough test plans and reproducible bug reports","Validate REST APIs and database state","Write maintainable Playwright end-to-end test suites"]',
  'Basic computer and web familiarity.',
  1, 6
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `summary` = VALUES(`summary`);

-- 7. Blog Categories & Starter Technical Articles
INSERT INTO `blog_categories` (`slug`, `name`, `description`, `sort_order`) VALUES
('engineering-architecture', 'Engineering & Architecture', 'Software design, backend scalability, databases, and clean engineering practices.', 1),
('ai-automation', 'AI & Automation', 'Applied machine learning, RAG systems, and workflow automation insights.', 2),
('cloud-cybersecurity', 'Cloud & Cybersecurity', 'Infrastructure hardening, DevOps automation, and OWASP application security.', 3),
('careers-learning', 'Careers & Learning', 'Practical guides for aspiring developers, interns, and hiring managers.', 4)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `blog_posts` (`category_id`, `slug`, `title`, `excerpt`, `content_html`, `reading_time_minutes`, `tags_json`, `status`, `is_featured`, `published_at`) VALUES
(
  (SELECT id FROM blog_categories WHERE slug = 'engineering-architecture' LIMIT 1),
  'how-to-choose-the-right-web-architecture-for-growing-businesses',
  'How to Choose the Right Web Architecture for a Growing Business',
  'A practical framework for startups and SMEs deciding between modular monoliths, headless stacks, and microservices without over-engineering.',
  '<h2>Start With Operational Reality, Not Hype</h2><p>Many growing businesses are pitched complex distributed architectures before they have validated traffic patterns or a multi-team engineering organization. In practice, a well-structured modular monolith with clean database boundaries outperforms a premature microservices split in reliability, speed of delivery, and hosting cost.</p><h3>Key Decision Criteria</h3><ul><li><strong>Team Size &amp; Maintainability:</strong> Match architectural complexity to the team that will maintain it after launch.</li><li><strong>Core Web Vitals &amp; SEO:</strong> Server-rendered HTML with progressive JavaScript enhancement consistently achieves fast First Contentful Paint and reliable indexing.</li><li><strong>Security &amp; Compliance:</strong> Centralizing authentication, CSRF protection, and database access layers reduces configuration drift.</li></ul><p>When traffic or domain boundaries genuinely demand separation—such as dedicated AI inference services or asynchronous job workers—clean internal service interfaces make extraction straightforward.</p>',
  5,
  '["Web Architecture","Performance","PHP","Scalability"]',
  'published',
  1,
  '2026-11-15 10:00:00'
),
(
  (SELECT id FROM blog_categories WHERE slug = 'ai-automation' LIMIT 1),
  'building-reliable-rag-assistants-for-enterprise-knowledge',
  'Building Reliable RAG Assistants: Guardrails Beyond the Prompt',
  'Why grounding, access control, citation verification, and fallback escalation determine whether an enterprise AI assistant succeeds in production.',
  '<h2>Moving From AI Demos to Production Reliability</h2><p>Creating a chatbot demo takes hours; making one dependable enough for customer support or internal operations takes disciplined engineering. Retrieval-Augmented Generation (RAG) bridges language models and verified company knowledge—but only when paired with clear guardrails.</p><h3>Four Pillars of Production RAG</h3><ol><li><strong>Clean Document Chunking &amp; Metadata:</strong> Preserve document headings, versions, and access permissions during indexing.</li><li><strong>Source Attribution:</strong> Require answers to map directly to retrieved passages so staff and users can verify facts.</li><li><strong>Confidence Thresholds &amp; Escalation:</strong> When relevant context is missing, the assistant must state what it does not know and route cleanly to a human specialist.</li><li><strong>Evaluation Suites:</strong> Continuously test real customer queries against expected answers before updating prompts or models.</li></ol>',
  6,
  '["Generative AI","RAG","Automation","Chatbots"]',
  'published',
  1,
  '2026-11-22 10:00:00'
),
(
  (SELECT id FROM blog_categories WHERE slug = 'cloud-cybersecurity' LIMIT 1),
  'essential-owasp-security-checklist-for-business-web-applications',
  'Essential OWASP Security Checklist for Business Web Applications',
  'Practical security controls every company website, customer portal, and admin panel should verify before going live.',
  '<h2>Security Hygiene Is Non-Negotiable</h2><p>Automated scanners probe public websites continuously for exposed configuration files, SQL injection vectors, weak admin passwords, and unsafe file uploads. Addressing the fundamentals eliminates the vast majority of common attack paths.</p><h3>Pre-Launch Verification Checklist</h3><ul><li><strong>Parameterized Queries Everywhere:</strong> Use PDO prepared statements exclusively—never concatenate user input into SQL.</li><li><strong>Strict Upload Handling:</strong> Validate MIME type via server-side file inspection, enforce size caps, randomize filenames, and store sensitive uploads like resumes outside the public web root.</li><li><strong>Session &amp; Cookie Flags:</strong> Regenerate session IDs upon login and set <code>HttpOnly</code>, <code>Secure</code>, and <code>SameSite</code> attributes.</li><li><strong>Secrets Outside Web Root:</strong> Keep <code>.env</code> credentials and encryption keys outside <code>public_html</code>.</li></ul>',
  5,
  '["Cybersecurity","OWASP","PHP Security","cPanel"]',
  'published',
  1,
  '2026-11-28 10:00:00'
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`), `status` = VALUES(`status`);

-- 8. Portfolio / Representative Architecture Case Studies (Clearly labeled placeholders — NO fabricated clients)
INSERT INTO `portfolio_projects` (`slug`, `title`, `division`, `industry`, `client_label`, `summary`, `challenge_html`, `solution_html`, `impact_html`, `tech_stack_json`, `deliverables_json`, `is_case_study`, `is_featured`, `status`, `sort_order`) VALUES
(
  'multi-branch-b2b-operations-erp-portal',
  'Multi-Branch B2B Operations & Order Management Portal [Reference Blueprint]',
  'it_solutions',
  'Distribution & Supply Chain',
  'Reference Architecture Blueprint (Placeholder until verified client case study is published)',
  'A modular web platform blueprint unifying branch inventory tracking, role-based approvals, GST-ready invoicing workflows, and automated client notifications.',
  '<p>Growing distribution SMEs often rely on disconnected spreadsheets across warehouses, creating stock discrepancies and delayed order confirmations.</p>',
  '<p>Designed a centralized role-based PHP &amp; MySQL web application with transactional stock ledger updates, PDF document generation, audit trails, and automated email alerts.</p>',
  '<p><em>Note: This entry demonstrates Nexora''s engineering blueprint. Specific client metrics will be added only from verified live deployments.</em></p>',
  '["PHP 8.2+","MySQL 8","Tailwind CSS","REST API","RBAC"]',
  '["Normalized Inventory Ledger","Role-Based Approval Portal","Audit Trail & Export Module"]',
  1, 1, 'published', 1
),
(
  'rag-knowledge-assistant-and-ticket-triage',
  'Grounded AI Support Assistant & Ticket Triage Workflow [Reference Blueprint]',
  'it_solutions',
  'SaaS & Customer Operations',
  'Reference Architecture Blueprint (Placeholder until verified client case study is published)',
  'An enterprise knowledge assistant combining document retrieval, citation linking, rate-limited API endpoints, and seamless escalation to support engineers.',
  '<p>Support teams frequently answer repetitive configuration questions while critical escalation tickets wait in generic email inboxes.</p>',
  '<p>Built a Retrieval-Augmented Generation pipeline indexing curated documentation with strict citation rules and structured CRM/helpdesk ticket creation on escalation.</p>',
  '<p><em>Note: Representative solution architecture; client outcomes are published only upon verified authorization.</em></p>',
  '["Python","RAG Pipeline","FastAPI","Vector Search","Webhook Integration"]',
  '["Document Ingestion Pipeline","Citation-Grounded Chat UI","Human Escalation Connector"]',
  1, 1, 'published', 2
),
(
  'cloud-modernization-and-cicd-blueprint',
  'Legacy Hosting Migration & Automated CI/CD Pipeline [Reference Blueprint]',
  'consulting',
  'Financial & Professional Services',
  'Reference Architecture Blueprint (Placeholder until verified client case study is published)',
  'Structured migration from manual FTP server updates to automated Git-based deployments, encrypted off-site backups, and strict OWASP security headers.',
  '<p>Manual file uploads and unmonitored servers increase deployment errors, downtime risk, and exposure of sensitive configuration files.</p>',
  '<p>Implemented staging/production environment parity, automated test gates before deploy, off-site encrypted database snapshots, and strict TLS/CSP policies.</p>',
  '<p><em>Note: Representative consulting blueprint.</em></p>',
  '["Linux","Nginx / Apache","GitHub Actions","TLS 1.3","Automated Backups"]',
  '["CI/CD Deployment Pipeline","Security Header & TLS Hardening","Backup & Restore Runbook"]',
  1, 1, 'published', 3
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- 9. Initial Open Roles (Draft/Active configurable via Admin; active sample roles marked clearly)
INSERT INTO `job_listings` (`slug`, `title`, `department`, `division`, `employment_type`, `work_mode`, `location`, `experience_range`, `summary`, `responsibilities_json`, `requirements_json`, `salary_display`, `is_active`, `is_featured`) VALUES
(
  'full-stack-php-mysql-developer',
  'Full-Stack PHP & MySQL Developer',
  'Engineering',
  'it_solutions',
  'Full-time',
  'Hybrid',
  'Navi Mumbai / Mumbai, India',
  '2 - 4 Years',
  'Join our core web engineering team to build secure, maintainable PHP 8+ and modern JavaScript web applications for Indian and international clients.',
  '["Architect modular MVC PHP applications with PDO prepared statements","Build responsive, accessible frontend interfaces","Collaborate on database schema design, indexing, and API integrations","Write unit/integration tests and participate in peer code reviews"]',
  '["Strong proficiency in PHP 8.x, MySQL/MariaDB, HTML5, CSS3, and ES6+","Solid grasp of OWASP web security fundamentals (CSRF, XSS, SQLi)","Experience with Git workflows and Linux/cPanel or cloud deployments"]',
  'Competitive / Commensurate with experience',
  1, 1
),
(
  'ai-python-engineer',
  'Python & Applied AI Engineer',
  'AI & Automation',
  'it_solutions',
  'Full-time',
  'Hybrid',
  'Navi Mumbai / Pune / Remote',
  '1 - 3 Years',
  'Design and deploy practical machine learning pipelines, RAG assistants, and API-driven workflow automations.',
  '["Build FastAPI/Python backend services for AI workflows","Develop clean data preprocessing and model evaluation pipelines","Implement guardrails, logging, and prompt/model versioning"]',
  '["Strong Python skills and familiarity with scikit-learn, PyTorch, or LLM RAG frameworks","Experience integrating REST APIs and SQL/vector databases","Commitment to measurable evaluation and clean documentation"]',
  'Competitive / Commensurate with experience',
  1, 1
),
(
  'technical-trainer-fullstack-python',
  'Technical Trainer — Full-Stack & Python (Nexora Academy)',
  'Nexora Academy',
  'academy',
  'Full-time',
  'Hybrid',
  'Navi Mumbai / Thane, India',
  '2 - 5 Years',
  'Mentor students, interns, and corporate engineering teams through hands-on project-based training.',
  '["Deliver engaging classroom and live-online technical sessions","Guide learners through real-world capstone projects and code reviews","Collaborate on keeping curriculum aligned with industry standards"]',
  '["Real-world development experience in Full-Stack Web or Python/Java","Clear communication, patience, and passion for engineering mentorship"]',
  'Competitive / Commensurate with experience',
  1, 0
)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- 10. Default SEO Metadata for Core Routes
INSERT INTO `seo_metadata` (`route_pattern`, `entity_type`, `seo_title`, `meta_description`, `focus_topic`, `robots_directive`, `schema_type`) VALUES
('/', 'page', 'Nexora Technologies Private Limited | IT Solutions, Consulting, Academy & Talent', 'Nexora Technologies delivers custom software, web & mobile development, AI automation, Cloud & DevOps, cybersecurity, IT consulting, technical training, and IT recruitment across India, UAE, and Europe.', 'IT Solutions & Digital Transformation', 'index, follow', 'Organization'),
('/about-us', 'page', 'About Us | Nexora Technologies Private Limited', 'Learn about Nexora Technologies Private Limited—our four specialized divisions, engineering values, and global delivery across Navi Mumbai, Mumbai, Thane, Pune, UAE, and Europe.', 'About Nexora Technologies', 'index, follow', 'AboutPage'),
('/our-team', 'page', 'Our Leadership & Engineering Team | Nexora Technologies', 'Meet the multidisciplinary engineering, consulting, training, and talent leadership driving Nexora Technologies Private Limited.', 'Nexora Leadership Team', 'index, follow', 'WebPage'),
('/it-services', 'page', 'IT Services & Software Engineering | Nexora IT Solutions', 'Explore custom web, mobile, software, AI/ML, Generative AI, Cloud & DevOps, cybersecurity, QA testing, and IT AMC services from Nexora Technologies.', 'Enterprise IT Services', 'index, follow', 'Service'),
('/academy', 'page', 'Nexora Academy | Technical Training, Internships & Corporate Upskilling', 'Job-oriented technical training in Full-Stack Development, Python, Java, AI/ML, Data Science, Cloud, DevOps, and Software Testing at Nexora Academy.', 'IT Training & Internships', 'index, follow', 'EducationalOrganization'),
('/talent-solutions', 'page', 'Nexora Talent Solutions | IT Recruitment & Technical Staffing', 'End-to-end IT recruitment, permanent hiring, contract staffing, fresher hiring, and talent consulting for employers and technology professionals.', 'IT Recruitment & Staffing', 'index, follow', 'Service'),
('/contact-us', 'page', 'Contact Us | Discuss Your Project | Nexora Technologies', 'Connect with Nexora Technologies for software projects, IT consulting, corporate training, or recruitment partnerships across India, UAE, and Europe.', 'Contact Nexora Technologies', 'index, follow', 'ContactPage')
ON DUPLICATE KEY UPDATE `seo_title` = VALUES(`seo_title`), `meta_description` = VALUES(`meta_description`);
