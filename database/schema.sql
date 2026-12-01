-- ============================================================================
-- NEXORA TECHNOLOGIES PRIVATE LIMITED
-- Production MySQL 8.0+ / MariaDB 10.6+ Database Schema
-- Charset: utf8mb4 | Engine: InnoDB
-- ============================================================================

SET NAMES utf8mb4;
SET time_zone = '+05:30';
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- 1. RBAC: Roles, Permissions & Assignments
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(64) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL,
    `is_system` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `permissions` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(96) NOT NULL,
    `name` VARCHAR(120) NOT NULL,
    `module` VARCHAR(64) NOT NULL,
    `description` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_permissions_slug` (`slug`),
    KEY `idx_permissions_module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
    `role_id` INT UNSIGNED NOT NULL,
    `permission_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`role_id`, `permission_id`),
    CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NOT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(40) NULL,
    `status` ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
    `failed_login_attempts` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    `locked_until` DATETIME NULL,
    `last_login_at` DATETIME NULL,
    `last_login_ip` VARCHAR(45) NULL,
    `password_changed_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_uuid` (`uuid`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_status` (`status`),
    KEY `idx_users_deleted` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_roles` (
    `user_id` BIGINT UNSIGNED NOT NULL,
    `role_id` INT UNSIGNED NOT NULL,
    `assigned_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`user_id`, `role_id`),
    CONSTRAINT `fk_ur_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ur_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `password_resets` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `token_hash` CHAR(64) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `used_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_password_resets_token` (`token_hash`),
    KEY `idx_password_resets_user` (`user_id`),
    CONSTRAINT `fk_pr_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. Media & File Storage Registry
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `media_files` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` CHAR(36) NOT NULL,
    `original_name` VARCHAR(255) NOT NULL,
    `stored_name` VARCHAR(255) NOT NULL,
    `disk_path` VARCHAR(500) NOT NULL,
    `mime_type` VARCHAR(120) NOT NULL,
    `extension` VARCHAR(20) NOT NULL,
    `file_size_bytes` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `category` ENUM('media', 'resume', 'document', 'og_image') NOT NULL DEFAULT 'media',
    `is_public` TINYINT(1) NOT NULL DEFAULT 0,
    `alt_text` VARCHAR(255) NULL,
    `uploaded_by` BIGINT UNSIGNED NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_media_uuid` (`uuid`),
    KEY `idx_media_category` (`category`),
    KEY `idx_media_uploaded_by` (`uploaded_by`),
    CONSTRAINT `fk_media_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Lead Generation & Specialized Enquiry Tables
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `leads` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference_code` VARCHAR(32) NOT NULL,
    `lead_type` ENUM(
        'project_enquiry',
        'contact_enquiry',
        'quote_request',
        'consultation_booking',
        'course_enquiry',
        'employer_enquiry'
    ) NOT NULL,
    `division` ENUM('it_solutions', 'consulting', 'academy', 'talent_solutions', 'general') NOT NULL DEFAULT 'general',
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `phone` VARCHAR(40) NULL,
    `company` VARCHAR(180) NULL,
    `country_region` VARCHAR(100) NULL,
    `service_interest` VARCHAR(180) NULL,
    `budget_range` VARCHAR(100) NULL,
    `timeline` VARCHAR(100) NULL,
    `preferred_date` VARCHAR(80) NULL,
    `subject` VARCHAR(220) NULL,
    `message` TEXT NOT NULL,
    `source_page` VARCHAR(255) NULL,
    `utm_source` VARCHAR(100) NULL,
    `utm_medium` VARCHAR(100) NULL,
    `utm_campaign` VARCHAR(100) NULL,
    `consent_given` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('new', 'in_review', 'contacted', 'qualified', 'proposal_sent', 'won', 'closed', 'spam') NOT NULL DEFAULT 'new',
    `assigned_to` BIGINT UNSIGNED NULL,
    `internal_notes_encrypted` TEXT NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_leads_reference` (`reference_code`),
    KEY `idx_leads_type_status` (`lead_type`, `status`),
    KEY `idx_leads_division` (`division`),
    KEY `idx_leads_email` (`email`),
    KEY `idx_leads_created` (`created_at`),
    KEY `idx_leads_assigned` (`assigned_to`),
    CONSTRAINT `fk_leads_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `contact_enquiries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` BIGINT UNSIGNED NOT NULL,
    `enquiry_topic` VARCHAR(150) NULL,
    `preferred_channel` ENUM('email', 'phone', 'whatsapp') NOT NULL DEFAULT 'email',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_contact_lead` (`lead_id`),
    CONSTRAINT `fk_ce_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `quote_requests` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` BIGINT UNSIGNED NOT NULL,
    `project_category` VARCHAR(150) NOT NULL,
    `scope_summary` TEXT NOT NULL,
    `estimated_budget` VARCHAR(100) NULL,
    `target_launch` VARCHAR(100) NULL,
    `attachment_media_id` BIGINT UNSIGNED NULL,
    `quote_status` ENUM('pending', 'scoping', 'quoted', 'accepted', 'declined') NOT NULL DEFAULT 'pending',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_quote_lead` (`lead_id`),
    CONSTRAINT `fk_qr_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_qr_media` FOREIGN KEY (`attachment_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `consultation_bookings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` BIGINT UNSIGNED NOT NULL,
    `consultation_topic` VARCHAR(180) NOT NULL,
    `preferred_date` DATE NULL,
    `preferred_time_slot` VARCHAR(80) NULL,
    `timezone` VARCHAR(80) NOT NULL DEFAULT 'Asia/Kolkata',
    `meeting_mode` ENUM('video', 'phone', 'in_person') NOT NULL DEFAULT 'video',
    `booking_status` ENUM('requested', 'confirmed', 'rescheduled', 'completed', 'cancelled') NOT NULL DEFAULT 'requested',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_consult_lead` (`lead_id`),
    CONSTRAINT `fk_cb_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Nexora Academy: Courses & Student Enquiries
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `courses` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(160) NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `category` VARCHAR(100) NOT NULL,
    `level` ENUM('Beginner', 'Intermediate', 'Advanced', 'All Levels') NOT NULL DEFAULT 'All Levels',
    `delivery_mode` VARCHAR(120) NOT NULL DEFAULT 'Classroom / Live Online / Hybrid',
    `duration` VARCHAR(80) NOT NULL,
    `schedule_info` VARCHAR(150) NULL,
    `fee_display` VARCHAR(100) NULL DEFAULT 'Contact for fee structure',
    `summary` TEXT NOT NULL,
    `syllabus_json` JSON NULL,
    `outcomes_json` JSON NULL,
    `prerequisites` VARCHAR(255) NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_courses_slug` (`slug`),
    KEY `idx_courses_status_cat` (`status`, `category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `course_enquiries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` BIGINT UNSIGNED NOT NULL,
    `course_id` BIGINT UNSIGNED NULL,
    `enquiry_kind` ENUM('individual', 'corporate', 'institutional') NOT NULL DEFAULT 'individual',
    `qualification` VARCHAR(150) NULL,
    `learning_mode` VARCHAR(80) NULL,
    `organization_name` VARCHAR(180) NULL,
    `participant_count` INT UNSIGNED NULL,
    `status` ENUM('new', 'counselled', 'enrolled', 'closed') NOT NULL DEFAULT 'new',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_course_enq_lead` (`lead_id`),
    KEY `idx_ce_course` (`course_id`),
    CONSTRAINT `fk_cenq_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cenq_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Nexora Talent Solutions: Jobs, Internships & Employers
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_listings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(160) NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `department` VARCHAR(120) NOT NULL,
    `division` ENUM('it_solutions', 'consulting', 'academy', 'talent_solutions', 'corporate') NOT NULL DEFAULT 'it_solutions',
    `employment_type` ENUM('Full-time', 'Part-time', 'Contract', 'Internship') NOT NULL DEFAULT 'Full-time',
    `work_mode` ENUM('On-site', 'Hybrid', 'Remote') NOT NULL DEFAULT 'Hybrid',
    `location` VARCHAR(150) NOT NULL DEFAULT 'Navi Mumbai / Mumbai, India',
    `experience_range` VARCHAR(80) NOT NULL,
    `summary` TEXT NOT NULL,
    `responsibilities_json` JSON NULL,
    `requirements_json` JSON NULL,
    `salary_display` VARCHAR(120) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `expires_at` DATE NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_jobs_slug` (`slug`),
    KEY `idx_jobs_active` (`is_active`, `employment_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `internship_applications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference_code` VARCHAR(32) NOT NULL,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `phone` VARCHAR(40) NOT NULL,
    `college_university` VARCHAR(200) NOT NULL,
    `degree_branch` VARCHAR(150) NOT NULL,
    `graduation_year` SMALLINT UNSIGNED NULL,
    `track` VARCHAR(150) NOT NULL,
    `duration_preferred` VARCHAR(80) NULL,
    `portfolio_url` VARCHAR(255) NULL,
    `resume_media_id` BIGINT UNSIGNED NULL,
    `cover_note` TEXT NULL,
    `status` ENUM('received', 'shortlisted', 'interviewing', 'offered', 'rejected', 'archived') NOT NULL DEFAULT 'received',
    `assigned_to` BIGINT UNSIGNED NULL,
    `consent_given` TINYINT(1) NOT NULL DEFAULT 0,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_intern_ref` (`reference_code`),
    KEY `idx_intern_status` (`status`),
    KEY `idx_intern_email` (`email`),
    CONSTRAINT `fk_intern_resume` FOREIGN KEY (`resume_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_intern_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `job_applications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference_code` VARCHAR(32) NOT NULL,
    `job_id` BIGINT UNSIGNED NULL,
    `application_type` ENUM('vacancy', 'candidate_pool') NOT NULL DEFAULT 'vacancy',
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(190) NOT NULL,
    `phone` VARCHAR(40) NOT NULL,
    `current_location` VARCHAR(150) NULL,
    `experience_years` VARCHAR(60) NULL,
    `current_role` VARCHAR(150) NULL,
    `skills_tags` VARCHAR(255) NULL,
    `notice_period` VARCHAR(80) NULL,
    `expected_ctc` VARCHAR(80) NULL,
    `linkedin_url` VARCHAR(255) NULL,
    `portfolio_url` VARCHAR(255) NULL,
    `resume_media_id` BIGINT UNSIGNED NULL,
    `cover_letter` TEXT NULL,
    `status` ENUM('received', 'screening', 'shortlisted', 'interviewing', 'offered', 'hired', 'rejected', 'archived') NOT NULL DEFAULT 'received',
    `assigned_to` BIGINT UNSIGNED NULL,
    `consent_given` TINYINT(1) NOT NULL DEFAULT 0,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_job_app_ref` (`reference_code`),
    KEY `idx_job_app_status` (`status`, `application_type`),
    KEY `idx_job_app_job` (`job_id`),
    CONSTRAINT `fk_ja_job` FOREIGN KEY (`job_id`) REFERENCES `job_listings` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_ja_resume` FOREIGN KEY (`resume_media_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_ja_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employer_enquiries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `lead_id` BIGINT UNSIGNED NOT NULL,
    `company_name` VARCHAR(180) NOT NULL,
    `contact_person` VARCHAR(150) NOT NULL,
    `designation` VARCHAR(120) NULL,
    `industry` VARCHAR(120) NULL,
    `location` VARCHAR(150) NULL,
    `hiring_type` ENUM('Permanent Hiring', 'Contract Staffing', 'Fresher Recruitment', 'Executive Search', 'RPO / Recruitment Consulting') NOT NULL DEFAULT 'Permanent Hiring',
    `roles_needed` VARCHAR(255) NOT NULL,
    `headcount` VARCHAR(60) NULL,
    `urgency` VARCHAR(80) NULL,
    `status` ENUM('new', 'scoping', 'active_search', 'fulfilled', 'closed') NOT NULL DEFAULT 'new',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_emp_enq_lead` (`lead_id`),
    CONSTRAINT `fk_ee_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. CMS: Blog, Portfolio, Service Pages & Testimonials
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(120) NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `description` VARCHAR(255) NULL,
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_blog_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `blog_posts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id` INT UNSIGNED NULL,
    `author_id` BIGINT UNSIGNED NULL,
    `slug` VARCHAR(180) NOT NULL,
    `title` VARCHAR(220) NOT NULL,
    `excerpt` TEXT NOT NULL,
    `content_html` LONGTEXT NOT NULL,
    `featured_image_id` BIGINT UNSIGNED NULL,
    `reading_time_minutes` SMALLINT UNSIGNED NOT NULL DEFAULT 4,
    `tags_json` JSON NULL,
    `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `published_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_blog_slug` (`slug`),
    KEY `idx_blog_status_pub` (`status`, `published_at`),
    CONSTRAINT `fk_bp_cat` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_bp_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_bp_image` FOREIGN KEY (`featured_image_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `portfolio_projects` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(180) NOT NULL,
    `title` VARCHAR(220) NOT NULL,
    `division` ENUM('it_solutions', 'consulting', 'academy', 'talent_solutions') NOT NULL DEFAULT 'it_solutions',
    `industry` VARCHAR(120) NOT NULL,
    `client_label` VARCHAR(180) NOT NULL DEFAULT 'Confidential Client / Representative Architecture',
    `summary` TEXT NOT NULL,
    `challenge_html` LONGTEXT NULL,
    `solution_html` LONGTEXT NULL,
    `impact_html` LONGTEXT NULL,
    `tech_stack_json` JSON NULL,
    `deliverables_json` JSON NULL,
    `featured_image_id` BIGINT UNSIGNED NULL,
    `is_case_study` TINYINT(1) NOT NULL DEFAULT 1,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'published',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_portfolio_slug` (`slug`),
    KEY `idx_portfolio_status` (`status`, `is_featured`),
    CONSTRAINT `fk_pp_image` FOREIGN KEY (`featured_image_id`) REFERENCES `media_files` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `service_pages` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `slug` VARCHAR(160) NOT NULL,
    `division` ENUM('it_solutions', 'consulting') NOT NULL DEFAULT 'it_solutions',
    `title` VARCHAR(200) NOT NULL,
    `subtitle` VARCHAR(255) NOT NULL,
    `hero_summary` TEXT NOT NULL,
    `overview_html` LONGTEXT NOT NULL,
    `capabilities_json` JSON NULL,
    `deliverables_json` JSON NULL,
    `tech_stack_json` JSON NULL,
    `process_json` JSON NULL,
    `faqs_json` JSON NULL,
    `cta_heading` VARCHAR(200) NULL,
    `cta_text` VARCHAR(255) NULL,
    `is_featured` TINYINT(1) NOT NULL DEFAULT 1,
    `status` ENUM('draft', 'published') NOT NULL DEFAULT 'published',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_services_slug` (`slug`),
    KEY `idx_services_status` (`status`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `testimonials` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `author_name` VARCHAR(150) NOT NULL,
    `author_role` VARCHAR(150) NOT NULL,
    `company_name` VARCHAR(180) NOT NULL,
    `division` ENUM('it_solutions', 'consulting', 'academy', 'talent_solutions') NOT NULL DEFAULT 'it_solutions',
    `quote` TEXT NOT NULL,
    `rating` TINYINT UNSIGNED NULL,
    `is_verified` TINYINT(1) NOT NULL DEFAULT 0,
    `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
    `sort_order` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_testimonials_pub` (`status`, `is_verified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. Settings, SEO, Redirects, Logs & Subscriptions
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `website_settings` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `setting_group` VARCHAR(64) NOT NULL,
    `setting_key` VARCHAR(120) NOT NULL,
    `setting_value` TEXT NULL,
    `is_encrypted` TINYINT(1) NOT NULL DEFAULT 0,
    `updated_by` BIGINT UNSIGNED NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_settings_group_key` (`setting_group`, `setting_key`),
    CONSTRAINT `fk_ws_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `seo_metadata` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `route_pattern` VARCHAR(255) NOT NULL,
    `entity_type` VARCHAR(64) NOT NULL DEFAULT 'page',
    `entity_id` BIGINT UNSIGNED NULL,
    `seo_title` VARCHAR(180) NOT NULL,
    `meta_description` VARCHAR(320) NOT NULL,
    `canonical_url` VARCHAR(500) NULL,
    `og_title` VARCHAR(180) NULL,
    `og_description` VARCHAR(320) NULL,
    `og_image` VARCHAR(500) NULL,
    `focus_topic` VARCHAR(150) NULL,
    `robots_directive` VARCHAR(100) NOT NULL DEFAULT 'index, follow',
    `schema_type` VARCHAR(80) NOT NULL DEFAULT 'WebPage',
    `schema_json` LONGTEXT NULL,
    `updated_by` BIGINT UNSIGNED NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_seo_route` (`route_pattern`),
    KEY `idx_seo_entity` (`entity_type`, `entity_id`),
    CONSTRAINT `fk_seo_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `redirects` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `source_path` VARCHAR(255) NOT NULL,
    `target_url` VARCHAR(500) NOT NULL,
    `status_code` SMALLINT UNSIGNED NOT NULL DEFAULT 301,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `hit_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_redirects_source` (`source_path`),
    KEY `idx_redirects_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `email_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `recipient_email` VARCHAR(190) NOT NULL,
    `recipient_type` VARCHAR(64) NOT NULL DEFAULT 'notification',
    `subject` VARCHAR(255) NOT NULL,
    `template_name` VARCHAR(100) NULL,
    `status` ENUM('queued', 'sent', 'failed') NOT NULL DEFAULT 'queued',
    `error_message` TEXT NULL,
    `related_type` VARCHAR(64) NULL,
    `related_id` BIGINT UNSIGNED NULL,
    `sent_at` DATETIME NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_email_logs_status` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `action` VARCHAR(120) NOT NULL,
    `entity_type` VARCHAR(80) NOT NULL,
    `entity_id` VARCHAR(80) NULL,
    `details_json` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_audit_user` (`user_id`),
    KEY `idx_audit_action` (`action`, `created_at`),
    CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(190) NOT NULL,
    `full_name` VARCHAR(150) NULL,
    `source_page` VARCHAR(255) NULL,
    `status` ENUM('subscribed', 'unsubscribed') NOT NULL DEFAULT 'subscribed',
    `unsubscribe_token` CHAR(64) NOT NULL,
    `consent_given` TINYINT(1) NOT NULL DEFAULT 0,
    `ip_address` VARCHAR(45) NULL,
    `subscribed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `unsubscribed_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_newsletter_email` (`email`),
    UNIQUE KEY `uq_newsletter_token` (`unsubscribe_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rate_limits` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `bucket_key` VARCHAR(190) NOT NULL,
    `attempts` INT UNSIGNED NOT NULL DEFAULT 1,
    `window_start` DATETIME NOT NULL,
    `blocked_until` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_rate_bucket` (`bucket_key`),
    KEY `idx_rate_window` (`window_start`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
