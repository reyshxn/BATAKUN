-- ============================================================================
-- BATAKUN - Integrated Digital Form, Survey, Quiz, Complaint & Data Platform
-- Database Schema (MariaDB 10.4+ / MySQL 5.7+)
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `batakun_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `batakun_db`;

-- ============================================================================
-- 1. USER & ACCESS CONTROL
-- ============================================================================

CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `username` VARCHAR(80) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(30) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `position` VARCHAR(100) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `email_verified_at` DATETIME DEFAULT NULL,
  `last_login_at` DATETIME DEFAULT NULL,
  `last_login_ip` VARCHAR(45) DEFAULT NULL,
  `failed_login_attempts` INT UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` DATETIME DEFAULT NULL,
  `reset_token` VARCHAR(100) DEFAULT NULL,
  `reset_token_expires_at` DATETIME DEFAULT NULL,
  `totp_secret` VARCHAR(64) DEFAULT NULL,
  `totp_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_uuid` (`uuid`),
  UNIQUE KEY `uk_users_username` (`username`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `idx_users_active` (`is_active`, `deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `slug` VARCHAR(60) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `is_system` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `permissions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `module` VARCHAR(60) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_permissions_slug` (`slug`),
  KEY `idx_permissions_module` (`module`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_roles` (
  `user_id` BIGINT UNSIGNED NOT NULL,
  `role_id` INT UNSIGNED NOT NULL,
  `assigned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`, `role_id`),
  KEY `idx_user_roles_role` (`role_id`),
  CONSTRAINT `fk_user_roles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_user_roles_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_permissions` (
  `role_id` INT UNSIGNED NOT NULL,
  `permission_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `permission_id`),
  KEY `idx_role_permissions_perm` (`permission_id`),
  CONSTRAINT `fk_role_perms_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_role_perms_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_sessions` (
  `id` VARCHAR(128) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `user_agent` VARCHAR(512) DEFAULT NULL,
  `last_activity` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_sessions_user` (`user_id`),
  KEY `idx_user_sessions_expires` (`expires_at`),
  CONSTRAINT `fk_user_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `ci_sessions` (
  `id` VARCHAR(128) NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `timestamp` INT(10) UNSIGNED NOT NULL DEFAULT 0,
  `data` BLOB NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 2. FORM ENGINE
-- ============================================================================

CREATE TABLE `forms` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `short_code` VARCHAR(20) DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `form_type` ENUM('general','survey','quiz','complaint','report','registration','attendance','evaluation') NOT NULL DEFAULT 'general',
  `status` ENUM('draft','published','closed','archived') NOT NULL DEFAULT 'draft',
  `visibility` ENUM('public','private','token_only') NOT NULL DEFAULT 'public',
  `is_listed_public` TINYINT(1) NOT NULL DEFAULT 0,
  `current_version_id` BIGINT UNSIGNED DEFAULT NULL,
  `header_image` VARCHAR(255) DEFAULT NULL,
  `header_image_width` INT DEFAULT NULL,
  `header_image_height` INT DEFAULT NULL,
  `header_image_position` VARCHAR(20) DEFAULT 'center',
  `theme_color` VARCHAR(20) DEFAULT '#344E41',
  `accent_color` VARCHAR(20) DEFAULT '#5885B5',
  `publish_start_at` DATETIME DEFAULT NULL,
  `publish_end_at` DATETIME DEFAULT NULL,
  `max_responses` INT UNSIGNED DEFAULT NULL,
  `view_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `start_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `response_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_forms_uuid` (`uuid`),
  UNIQUE KEY `uk_forms_slug` (`slug`),
  UNIQUE KEY `uk_forms_short_code` (`short_code`),
  KEY `idx_forms_type_status` (`form_type`, `status`, `deleted_at`),
  KEY `idx_forms_creator` (`created_by`),
  CONSTRAINT `fk_forms_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `form_versions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `form_id` BIGINT UNSIGNED NOT NULL,
  `version_number` INT UNSIGNED NOT NULL DEFAULT 1,
  `is_published` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` VARCHAR(255) DEFAULT NULL,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_form_version_num` (`form_id`, `version_number`),
  KEY `idx_form_versions_form` (`form_id`),
  CONSTRAINT `fk_form_versions_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_form_versions_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `forms`
  ADD CONSTRAINT `fk_forms_current_version`
  FOREIGN KEY (`current_version_id`) REFERENCES `form_versions` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

CREATE TABLE `form_sections` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `version_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_form_sections_version` (`version_id`, `sort_order`),
  CONSTRAINT `fk_form_sections_version` FOREIGN KEY (`version_id`) REFERENCES `form_versions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `form_questions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `version_id` BIGINT UNSIGNED NOT NULL,
  `section_id` BIGINT UNSIGNED DEFAULT NULL,
  `question_key` VARCHAR(80) NOT NULL,
  `question_type` ENUM(
    'short_answer','paragraph','multiple_choice','checkboxes','dropdown',
    'linear_scale','rating','number','email','phone','url','date','time',
    'datetime','file_upload','image_upload','image_choice','signature',
    'multiple_choice_grid','checkbox_grid','ranking','yes_no','nps',
    'heading','description','section_break','hidden'
  ) NOT NULL,
  `label` TEXT NOT NULL,
  `description` TEXT DEFAULT NULL,
  `placeholder` VARCHAR(255) DEFAULT NULL,
  `default_value` TEXT DEFAULT NULL,
  `is_required` TINYINT(1) NOT NULL DEFAULT 0,
  `validation_rules` TEXT DEFAULT NULL COMMENT 'JSON rules: min, max, regex, etc.',
  `settings_json` TEXT DEFAULT NULL COMMENT 'JSON extra config: scale min/max, grid rows/cols, allowed mimes, max file size',
  `points` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  `correct_answer` TEXT DEFAULT NULL COMMENT 'JSON/string for quiz auto-grading',
  `sort_order` INT NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_form_questions_version` (`version_id`, `sort_order`),
  KEY `idx_form_questions_section` (`section_id`),
  CONSTRAINT `fk_form_questions_version` FOREIGN KEY (`version_id`) REFERENCES `form_versions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_form_questions_section` FOREIGN KEY (`section_id`) REFERENCES `form_sections` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `question_options` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question_id` BIGINT UNSIGNED NOT NULL,
  `option_label` VARCHAR(500) NOT NULL,
  `option_value` VARCHAR(255) NOT NULL,
  `image_path` VARCHAR(255) DEFAULT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `score_value` DECIMAL(8,2) DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_question_options_q` (`question_id`, `sort_order`),
  CONSTRAINT `fk_question_options_q` FOREIGN KEY (`question_id`) REFERENCES `form_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `question_conditions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `version_id` BIGINT UNSIGNED NOT NULL,
  `rule_group` VARCHAR(60) NOT NULL DEFAULT 'default',
  `logic_operator` ENUM('AND','OR') NOT NULL DEFAULT 'AND',
  `source_question_id` BIGINT UNSIGNED NOT NULL,
  `operator` ENUM('equals','not_equals','contains','not_contains','greater_than','less_than','is_empty','is_not_empty') NOT NULL,
  `compare_value` TEXT DEFAULT NULL,
  `action_type` ENUM('show_question','hide_question','go_to_section','skip_section','end_form','set_value','display_message') NOT NULL,
  `target_question_id` BIGINT UNSIGNED DEFAULT NULL,
  `target_section_id` BIGINT UNSIGNED DEFAULT NULL,
  `action_value` TEXT DEFAULT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_conditions_version` (`version_id`),
  KEY `idx_conditions_source` (`source_question_id`),
  CONSTRAINT `fk_conditions_version` FOREIGN KEY (`version_id`) REFERENCES `form_versions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_conditions_source` FOREIGN KEY (`source_question_id`) REFERENCES `form_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_conditions_target_q` FOREIGN KEY (`target_question_id`) REFERENCES `form_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_conditions_target_s` FOREIGN KEY (`target_section_id`) REFERENCES `form_sections` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `form_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `form_id` BIGINT UNSIGNED NOT NULL,
  `show_progress_bar` TINYINT(1) NOT NULL DEFAULT 1,
  `allow_draft` TINYINT(1) NOT NULL DEFAULT 1,
  `limit_one_response` TINYINT(1) NOT NULL DEFAULT 0,
  `require_login` TINYINT(1) NOT NULL DEFAULT 0,
  `collect_email` TINYINT(1) NOT NULL DEFAULT 0,
  `confirmation_title` VARCHAR(255) DEFAULT 'Terima Kasih!',
  `confirmation_message` TEXT DEFAULT NULL,
  `redirect_url` VARCHAR(500) DEFAULT NULL,
  `notify_emails` TEXT DEFAULT NULL,
  `custom_css` TEXT DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_form_settings_form` (`form_id`),
  CONSTRAINT `fk_form_settings_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `form_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `form_id` BIGINT UNSIGNED NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `label` VARCHAR(120) DEFAULT NULL,
  `max_uses` INT UNSIGNED DEFAULT NULL,
  `used_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `expires_at` DATETIME DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_form_tokens_token` (`token`),
  KEY `idx_form_tokens_form` (`form_id`),
  CONSTRAINT `fk_form_tokens_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 3. RESPONSE ENGINE
-- ============================================================================

CREATE TABLE `responses` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `form_id` BIGINT UNSIGNED NOT NULL,
  `version_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `respondent_name` VARCHAR(150) DEFAULT NULL,
  `respondent_email` VARCHAR(150) DEFAULT NULL,
  `status` ENUM('submitted','reviewed','flagged','archived') NOT NULL DEFAULT 'submitted',
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(512) DEFAULT NULL,
  `browser` VARCHAR(80) DEFAULT NULL,
  `os` VARCHAR(80) DEFAULT NULL,
  `device` VARCHAR(40) DEFAULT NULL,
  `started_at` DATETIME DEFAULT NULL,
  `submitted_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `duration_seconds` INT UNSIGNED DEFAULT NULL,
  `metadata_json` TEXT DEFAULT NULL,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_responses_uuid` (`uuid`),
  KEY `idx_responses_form` (`form_id`, `deleted_at`, `submitted_at`),
  KEY `idx_responses_version` (`version_id`),
  KEY `idx_responses_user` (`user_id`),
  CONSTRAINT `fk_responses_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_responses_version` FOREIGN KEY (`version_id`) REFERENCES `form_versions` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_responses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `response_answers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `response_id` BIGINT UNSIGNED NOT NULL,
  `question_id` BIGINT UNSIGNED NOT NULL,
  `answer_text` LONGTEXT DEFAULT NULL,
  `answer_json` LONGTEXT DEFAULT NULL,
  `numeric_value` DECIMAL(16,4) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_resp_answers_resp` (`response_id`),
  KEY `idx_resp_answers_q` (`question_id`),
  CONSTRAINT `fk_resp_answers_resp` FOREIGN KEY (`response_id`) REFERENCES `responses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resp_answers_q` FOREIGN KEY (`question_id`) REFERENCES `form_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `response_files` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `response_id` BIGINT UNSIGNED NOT NULL,
  `question_id` BIGINT UNSIGNED NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `stored_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `mime_type` VARCHAR(120) NOT NULL,
  `file_size` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_resp_files_resp` (`response_id`),
  CONSTRAINT `fk_resp_files_resp` FOREIGN KEY (`response_id`) REFERENCES `responses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resp_files_q` FOREIGN KEY (`question_id`) REFERENCES `form_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `response_drafts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `draft_token` VARCHAR(64) NOT NULL,
  `form_id` BIGINT UNSIGNED NOT NULL,
  `version_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `payload_json` LONGTEXT NOT NULL,
  `current_section` INT UNSIGNED NOT NULL DEFAULT 0,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `expires_at` DATETIME NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_response_drafts_token` (`draft_token`),
  KEY `idx_response_drafts_form` (`form_id`),
  CONSTRAINT `fk_resp_drafts_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resp_drafts_version` FOREIGN KEY (`version_id`) REFERENCES `form_versions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `response_tags` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `response_id` BIGINT UNSIGNED NOT NULL,
  `tag_name` VARCHAR(60) NOT NULL,
  `tag_color` VARCHAR(20) NOT NULL DEFAULT '#5885B5',
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_resp_tag` (`response_id`, `tag_name`),
  CONSTRAINT `fk_resp_tags_resp` FOREIGN KEY (`response_id`) REFERENCES `responses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `response_notes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `response_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `note` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_resp_notes_resp` (`response_id`),
  CONSTRAINT `fk_resp_notes_resp` FOREIGN KEY (`response_id`) REFERENCES `responses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resp_notes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 4. SURVEY MODULE
-- ============================================================================

CREATE TABLE `survey_settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `form_id` BIGINT UNSIGNED NOT NULL,
  `survey_category` ENUM('satisfaction','research','education','event','evaluation','other') NOT NULL DEFAULT 'satisfaction',
  `is_anonymous` TINYINT(1) NOT NULL DEFAULT 0,
  `show_live_summary` TINYINT(1) NOT NULL DEFAULT 0,
  `likert_scale_max` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `nps_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_survey_settings_form` (`form_id`),
  CONSTRAINT `fk_survey_settings_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `survey_analytics` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `form_id` BIGINT UNSIGNED NOT NULL,
  `question_id` BIGINT UNSIGNED DEFAULT NULL,
  `metric_key` VARCHAR(80) NOT NULL,
  `metric_value` TEXT NOT NULL,
  `calculated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_survey_analytics_form` (`form_id`, `question_id`),
  CONSTRAINT `fk_survey_analytics_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 5. COMPLAINT MODULE
-- ============================================================================

CREATE TABLE `complaint_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_complaint_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaint_sla` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `priority` ENUM('low','medium','high','urgent') NOT NULL,
  `response_target_hours` INT UNSIGNED NOT NULL DEFAULT 24,
  `resolution_target_hours` INT UNSIGNED NOT NULL DEFAULT 72,
  `warning_threshold_percent` TINYINT UNSIGNED NOT NULL DEFAULT 80,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_complaint_sla` (`category_id`, `priority`),
  CONSTRAINT `fk_complaint_sla_cat` FOREIGN KEY (`category_id`) REFERENCES `complaint_categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaints` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ticket_number` VARCHAR(40) NOT NULL,
  `tracking_token` VARCHAR(64) NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `form_id` BIGINT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `is_anonymous` TINYINT(1) NOT NULL DEFAULT 0,
  `reporter_name` VARCHAR(150) DEFAULT NULL,
  `reporter_email` VARCHAR(150) DEFAULT NULL,
  `reporter_phone` VARCHAR(30) DEFAULT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `incident_date` DATETIME DEFAULT NULL,
  `priority` ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `status` ENUM('submitted','received','under_review','in_progress','waiting_for_customer','resolved','closed','rejected') NOT NULL DEFAULT 'submitted',
  `assigned_to` BIGINT UNSIGNED DEFAULT NULL,
  `evidence_path` VARCHAR(500) DEFAULT NULL,
  `response_due_at` DATETIME DEFAULT NULL,
  `resolution_due_at` DATETIME DEFAULT NULL,
  `first_responded_at` DATETIME DEFAULT NULL,
  `resolved_at` DATETIME DEFAULT NULL,
  `closed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_complaints_ticket` (`ticket_number`),
  UNIQUE KEY `uk_complaints_token` (`tracking_token`),
  KEY `idx_complaints_status` (`status`, `priority`, `deleted_at`),
  KEY `idx_complaints_assigned` (`assigned_to`),
  KEY `idx_complaints_due` (`resolution_due_at`),
  CONSTRAINT `fk_complaints_cat` FOREIGN KEY (`category_id`) REFERENCES `complaint_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_complaints_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_complaints_assignee` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaint_assignments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `complaint_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `assigned_by` BIGINT UNSIGNED NOT NULL,
  `notes` VARCHAR(255) DEFAULT NULL,
  `assigned_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_comp_assign_comp` (`complaint_id`),
  CONSTRAINT `fk_comp_assign_comp` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comp_assign_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaint_replies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `complaint_id` BIGINT UNSIGNED NOT NULL,
  `sender_type` ENUM('officer','reporter') NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `sender_name` VARCHAR(150) DEFAULT NULL,
  `message` LONGTEXT NOT NULL,
  `attachment_path` VARCHAR(500) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_comp_replies_comp` (`complaint_id`),
  CONSTRAINT `fk_comp_replies_comp` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comp_replies_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaint_internal_notes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `complaint_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `note` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_comp_notes_comp` (`complaint_id`),
  CONSTRAINT `fk_comp_notes_comp` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_comp_notes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `complaint_timeline` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `complaint_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `actor_name` VARCHAR(150) NOT NULL,
  `event_type` VARCHAR(60) NOT NULL,
  `old_status` VARCHAR(40) DEFAULT NULL,
  `new_status` VARCHAR(40) DEFAULT NULL,
  `description` VARCHAR(500) NOT NULL,
  `is_public` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_comp_timeline_comp` (`complaint_id`, `created_at`),
  CONSTRAINT `fk_comp_timeline_comp` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 6. QUIZ & EXAM MODULE
-- ============================================================================

CREATE TABLE `question_banks` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category` VARCHAR(100) NOT NULL DEFAULT 'Umum',
  `subject` VARCHAR(100) DEFAULT NULL,
  `grade_level` VARCHAR(60) DEFAULT NULL,
  `academic_year` VARCHAR(30) DEFAULT NULL,
  `question_type` ENUM('multiple_choice','complex_choice','true_false','short_answer','essay','matching','dropdown','ordering') NOT NULL,
  `difficulty` ENUM('easy','medium','hard') NOT NULL DEFAULT 'medium',
  `question_text` LONGTEXT NOT NULL,
  `options_json` LONGTEXT DEFAULT NULL,
  `correct_answer_json` LONGTEXT DEFAULT NULL,
  `explanation` LONGTEXT DEFAULT NULL,
  `default_points` DECIMAL(8,2) NOT NULL DEFAULT 1.00,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_qbank_filter` (`category`, `subject`, `grade_level`, `deleted_at`),
  CONSTRAINT `fk_qbank_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quizzes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `form_id` BIGINT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `subject` VARCHAR(100) DEFAULT NULL,
  `grade_level` VARCHAR(60) DEFAULT NULL,
  `academic_year` VARCHAR(30) DEFAULT NULL,
  `start_at` DATETIME DEFAULT NULL,
  `end_at` DATETIME DEFAULT NULL,
  `duration_minutes` INT UNSIGNED NOT NULL DEFAULT 60,
  `max_attempts` INT UNSIGNED NOT NULL DEFAULT 1,
  `passing_grade` DECIMAL(5,2) NOT NULL DEFAULT 70.00,
  `shuffle_questions` TINYINT(1) NOT NULL DEFAULT 0,
  `shuffle_options` TINYINT(1) NOT NULL DEFAULT 0,
  `show_result_immediately` TINYINT(1) NOT NULL DEFAULT 1,
  `show_correct_answers` TINYINT(1) NOT NULL DEFAULT 0,
  `enable_certificate` TINYINT(1) NOT NULL DEFAULT 0,
  `anti_cheat_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `max_violations` INT UNSIGNED NOT NULL DEFAULT 3,
  `violation_action` ENUM('warn','terminate') NOT NULL DEFAULT 'terminate',
  `detect_tab_switch` TINYINT(1) NOT NULL DEFAULT 1,
  `detect_copy_paste` TINYINT(1) NOT NULL DEFAULT 1,
  `detect_context_menu` TINYINT(1) NOT NULL DEFAULT 1,
  `detect_shortcut` TINYINT(1) NOT NULL DEFAULT 1,
  `access_code` VARCHAR(32) DEFAULT NULL,
  `status` ENUM('draft','published','closed','archived') NOT NULL DEFAULT 'draft',
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_quizzes_uuid` (`uuid`),
  UNIQUE KEY `uk_quizzes_slug` (`slug`),
  KEY `idx_quizzes_status` (`status`, `deleted_at`),
  CONSTRAINT `fk_quizzes_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_quizzes_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_questions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quiz_id` BIGINT UNSIGNED NOT NULL,
  `question_bank_id` BIGINT UNSIGNED DEFAULT NULL,
  `question_type` ENUM('multiple_choice','complex_choice','true_false','short_answer','essay','matching','dropdown','ordering') NOT NULL,
  `question_text` LONGTEXT NOT NULL,
  `options_json` LONGTEXT DEFAULT NULL,
  `correct_answer_json` LONGTEXT DEFAULT NULL,
  `explanation` LONGTEXT DEFAULT NULL,
  `points` DECIMAL(8,2) NOT NULL DEFAULT 1.00,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_quiz_questions_quiz` (`quiz_id`, `sort_order`),
  CONSTRAINT `fk_quiz_questions_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quiz_questions_bank` FOREIGN KEY (`question_bank_id`) REFERENCES `question_banks` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_sessions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_token` VARCHAR(64) NOT NULL,
  `quiz_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `participant_name` VARCHAR(150) NOT NULL,
  `participant_identifier` VARCHAR(100) DEFAULT NULL COMMENT 'NIS/NIM/Email/No Peserta',
  `participant_email` VARCHAR(150) DEFAULT NULL,
  `attempt_number` INT UNSIGNED NOT NULL DEFAULT 1,
  `question_order_json` TEXT DEFAULT NULL,
  `started_at` DATETIME NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `submitted_at` DATETIME DEFAULT NULL,
  `terminated_at` DATETIME DEFAULT NULL,
  `termination_reason` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('in_progress','submitted','expired','graded','terminated') NOT NULL DEFAULT 'in_progress',
  `focus_loss_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(512) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_quiz_sessions_token` (`session_token`),
  KEY `idx_quiz_sessions_quiz` (`quiz_id`, `status`),
  CONSTRAINT `fk_quiz_sessions_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quiz_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_answers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` BIGINT UNSIGNED NOT NULL,
  `quiz_question_id` BIGINT UNSIGNED NOT NULL,
  `answer_json` LONGTEXT DEFAULT NULL,
  `is_correct` TINYINT(1) DEFAULT NULL,
  `points_earned` DECIMAL(8,2) DEFAULT NULL,
  `auto_graded` TINYINT(1) NOT NULL DEFAULT 0,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_quiz_answer_unique` (`session_id`, `quiz_question_id`),
  CONSTRAINT `fk_quiz_answers_sess` FOREIGN KEY (`session_id`) REFERENCES `quiz_sessions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quiz_answers_q` FOREIGN KEY (`quiz_question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_results` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` BIGINT UNSIGNED NOT NULL,
  `quiz_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `total_points` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `earned_points` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `final_score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `is_passed` TINYINT(1) NOT NULL DEFAULT 0,
  `is_disqualified` TINYINT(1) NOT NULL DEFAULT 0,
  `violation_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `grading_status` ENUM('pending_manual','completed') NOT NULL DEFAULT 'completed',
  `duration_seconds` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_quiz_results_sess` (`session_id`),
  KEY `idx_quiz_results_quiz` (`quiz_id`, `final_score`),
  CONSTRAINT `fk_quiz_results_sess` FOREIGN KEY (`session_id`) REFERENCES `quiz_sessions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quiz_results_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_violations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` BIGINT UNSIGNED NOT NULL,
  `quiz_id` BIGINT UNSIGNED NOT NULL,
  `violation_type` VARCHAR(50) NOT NULL,
  `detail` VARCHAR(255) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_qviol_session` (`session_id`, `created_at`),
  KEY `idx_qviol_quiz` (`quiz_id`, `violation_type`),
  CONSTRAINT `fk_qviol_session` FOREIGN KEY (`session_id`) REFERENCES `quiz_sessions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_qviol_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_grades` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `result_id` BIGINT UNSIGNED NOT NULL,
  `quiz_answer_id` BIGINT UNSIGNED NOT NULL,
  `points_awarded` DECIMAL(8,2) NOT NULL,
  `feedback` TEXT DEFAULT NULL,
  `graded_by` BIGINT UNSIGNED NOT NULL,
  `graded_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_quiz_grades_result` (`result_id`),
  CONSTRAINT `fk_quiz_grades_result` FOREIGN KEY (`result_id`) REFERENCES `quiz_results` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quiz_grades_answer` FOREIGN KEY (`quiz_answer_id`) REFERENCES `quiz_answers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_quiz_grades_user` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `quiz_certificates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `result_id` BIGINT UNSIGNED NOT NULL,
  `certificate_number` VARCHAR(60) NOT NULL,
  `issued_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `file_path` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_quiz_cert_num` (`certificate_number`),
  UNIQUE KEY `uk_quiz_cert_res` (`result_id`),
  CONSTRAINT `fk_quiz_cert_res` FOREIGN KEY (`result_id`) REFERENCES `quiz_results` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 7. REPORT MODULE
-- ============================================================================

CREATE TABLE `report_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `report_type` ENUM('activity','incident','damage','daily','weekly','monthly','operational','evaluation') NOT NULL DEFAULT 'activity',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_report_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reports` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_number` VARCHAR(40) NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` LONGTEXT NOT NULL,
  `report_date` DATE NOT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `reporter_id` BIGINT UNSIGNED DEFAULT NULL,
  `reporter_name` VARCHAR(150) NOT NULL,
  `pic_id` BIGINT UNSIGNED DEFAULT NULL,
  `status` ENUM('submitted','pending_verification','verified','follow_up','completed','rejected') NOT NULL DEFAULT 'submitted',
  `follow_up_notes` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_reports_number` (`report_number`),
  KEY `idx_reports_status_date` (`status`, `report_date`, `deleted_at`),
  CONSTRAINT `fk_reports_cat` FOREIGN KEY (`category_id`) REFERENCES `report_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_reports_reporter` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_reports_pic` FOREIGN KEY (`pic_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `report_attachments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` BIGINT UNSIGNED NOT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `mime_type` VARCHAR(120) NOT NULL,
  `file_size` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_report_attach_rep` (`report_id`),
  CONSTRAINT `fk_report_attach_rep` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `report_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `report_id` BIGINT UNSIGNED NOT NULL,
  `verified_by` BIGINT UNSIGNED NOT NULL,
  `decision` ENUM('verified','follow_up','completed','rejected') NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `verified_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_report_verif_rep` (`report_id`),
  CONSTRAINT `fk_report_verif_rep` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_report_verif_user` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 8. TEMPLATE LIBRARY
-- ============================================================================

CREATE TABLE `template_categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(80) NOT NULL,
  `icon` VARCHAR(60) DEFAULT 'bi-file-earmark-text',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_template_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `form_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `schema_json` LONGTEXT NOT NULL,
  `is_builtin` TINYINT(1) NOT NULL DEFAULT 0,
  `usage_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_form_templates_cat` (`category_id`),
  CONSTRAINT `fk_form_templates_cat` FOREIGN KEY (`category_id`) REFERENCES `template_categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_form_templates_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 9. QR CODE & MEDIA MANAGER
-- ============================================================================

CREATE TABLE `qr_codes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `entity_type` ENUM('form','survey','quiz','complaint_track','custom') NOT NULL,
  `entity_id` BIGINT UNSIGNED DEFAULT NULL,
  `short_code` VARCHAR(32) NOT NULL,
  `target_url` VARCHAR(500) NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `size_px` SMALLINT UNSIGNED NOT NULL DEFAULT 6,
  `ecc_level` ENUM('L','M','Q','H') NOT NULL DEFAULT 'M',
  `scan_count` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_qr_short_code` (`short_code`),
  KEY `idx_qr_entity` (`entity_type`, `entity_id`),
  CONSTRAINT `fk_qr_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `media_folders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` BIGINT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(120) NOT NULL,
  `created_by` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_media_folders_parent` (`parent_id`),
  CONSTRAINT `fk_media_folders_parent` FOREIGN KEY (`parent_id`) REFERENCES `media_folders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_media_folders_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `media_files` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `folder_id` BIGINT UNSIGNED DEFAULT NULL,
  `original_name` VARCHAR(255) NOT NULL,
  `stored_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `file_type` ENUM('image','document') NOT NULL,
  `mime_type` VARCHAR(120) NOT NULL,
  `file_size` BIGINT UNSIGNED NOT NULL,
  `uploaded_by` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_media_files_folder` (`folder_id`, `deleted_at`),
  CONSTRAINT `fk_media_files_folder` FOREIGN KEY (`folder_id`) REFERENCES `media_folders` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_media_files_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 10. ACTIVITY, VISITOR & LOGIN LOGS
-- ============================================================================

CREATE TABLE `admin_activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `username` VARCHAR(80) DEFAULT NULL,
  `module` VARCHAR(60) NOT NULL,
  `activity` VARCHAR(255) NOT NULL,
  `http_method` VARCHAR(10) NOT NULL,
  `url` VARCHAR(500) NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `mac_address` VARCHAR(32) DEFAULT NULL,
  `user_agent` VARCHAR(512) DEFAULT NULL,
  `browser` VARCHAR(80) DEFAULT NULL,
  `os` VARCHAR(80) DEFAULT NULL,
  `device` VARCHAR(40) DEFAULT NULL,
  `before_data` LONGTEXT DEFAULT NULL,
  `after_data` LONGTEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_admin_logs_user` (`user_id`, `created_at`),
  KEY `idx_admin_logs_module` (`module`, `created_at`),
  CONSTRAINT `fk_admin_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `visitor_activity_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `form_id` BIGINT UNSIGNED DEFAULT NULL,
  `event_type` ENUM('page_view','form_start','section_nav','draft_save','submission','submission_fail','quiz_access','quiz_submit','complaint_submit','tracking_access') NOT NULL,
  `target_slug` VARCHAR(150) DEFAULT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `mac_address` VARCHAR(32) DEFAULT NULL,
  `user_agent` VARCHAR(512) DEFAULT NULL,
  `browser` VARCHAR(80) DEFAULT NULL,
  `os` VARCHAR(80) DEFAULT NULL,
  `device` VARCHAR(40) DEFAULT NULL,
  `referer_url` VARCHAR(500) DEFAULT NULL,
  `metadata_json` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_visitor_logs_form` (`form_id`, `event_type`, `created_at`),
  KEY `idx_visitor_logs_created` (`created_at`),
  CONSTRAINT `fk_visitor_logs_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `login_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `identifier` VARCHAR(150) NOT NULL,
  `status` ENUM('success','failed','locked') NOT NULL,
  `ip_address` VARCHAR(45) NOT NULL,
  `user_agent` VARCHAR(512) DEFAULT NULL,
  `failure_reason` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_login_logs_ip` (`ip_address`, `created_at`),
  KEY `idx_login_logs_user` (`user_id`, `created_at`),
  CONSTRAINT `fk_login_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 11. IMPORT & EXPORT CENTER
-- ============================================================================

CREATE TABLE `import_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `form_id` BIGINT UNSIGNED DEFAULT NULL,
  `import_type` ENUM('form_questions','question_bank') NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `worksheet_name` VARCHAR(120) DEFAULT NULL,
  `total_rows` INT UNSIGNED NOT NULL DEFAULT 0,
  `success_rows` INT UNSIGNED NOT NULL DEFAULT 0,
  `failed_rows` INT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('pending','validated','completed','failed') NOT NULL DEFAULT 'pending',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_import_jobs_user` (`user_id`, `created_at`),
  CONSTRAINT `fk_import_jobs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_import_jobs_form` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `import_errors` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `import_job_id` BIGINT UNSIGNED NOT NULL,
  `row_number` INT UNSIGNED NOT NULL,
  `column_name` VARCHAR(80) NOT NULL,
  `cell_value` TEXT DEFAULT NULL,
  `error_reason` VARCHAR(255) NOT NULL,
  `suggestion` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_import_errors_job` (`import_job_id`),
  CONSTRAINT `fk_import_errors_job` FOREIGN KEY (`import_job_id`) REFERENCES `import_jobs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `export_jobs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `module` ENUM('responses','surveys','quizzes','complaints','reports','analytics') NOT NULL,
  `format` ENUM('xlsx','xls','pdf') NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `filters_json` TEXT DEFAULT NULL,
  `status` ENUM('processing','completed','failed') NOT NULL DEFAULT 'completed',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_export_jobs_user` (`user_id`, `created_at`),
  CONSTRAINT `fk_export_jobs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- 12. APPLICATION SETTINGS, BRANDING & NOTIFICATIONS
-- ============================================================================

CREATE TABLE `application_settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_group` VARCHAR(60) NOT NULL,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` LONGTEXT DEFAULT NULL,
  `value_type` ENUM('string','integer','boolean','json') NOT NULL DEFAULT 'string',
  `updated_by` BIGINT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_app_settings_key` (`setting_key`),
  KEY `idx_app_settings_group` (`setting_group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `application_branding` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `app_name` VARCHAR(120) NOT NULL DEFAULT 'BATAKUN',
  `tagline` VARCHAR(255) NOT NULL DEFAULT 'Satu Platform, Beragam Kebutuhan.',
  `description` TEXT DEFAULT NULL,
  `organization_name` VARCHAR(180) DEFAULT 'BATAKUN Platform',
  `logo_path` VARCHAR(255) DEFAULT NULL,
  `favicon_path` VARCHAR(255) DEFAULT NULL,
  `login_bg_path` VARCHAR(255) DEFAULT NULL,
  `hero_image_path` VARCHAR(255) DEFAULT NULL,
  `app_version` VARCHAR(30) NOT NULL DEFAULT '1.0.0',
  `version_code` INT UNSIGNED NOT NULL DEFAULT 100,
  `release_channel` VARCHAR(40) NOT NULL DEFAULT 'stable',
  `release_date` DATE DEFAULT NULL,
  `changelog` TEXT DEFAULT NULL,
  `copyright_text` VARCHAR(255) DEFAULT 'Hak Cipta BATAKUN. Seluruh hak dilindungi.',
  `footer_text` VARCHAR(255) DEFAULT 'BATAKUN — Satu Platform, Beragam Kebutuhan.',
  `contact_email` VARCHAR(150) DEFAULT NULL,
  `contact_phone` VARCHAR(40) DEFAULT NULL,
  `primary_color` VARCHAR(20) NOT NULL DEFAULT '#A3B18A',
  `secondary_color` VARCHAR(20) NOT NULL DEFAULT '#5885B5',
  `font_family` VARCHAR(100) NOT NULL DEFAULT 'system-ui, -apple-system, sans-serif',
  `default_theme` ENUM('light','dark') NOT NULL DEFAULT 'light',
  `public_form_branding` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `notifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(180) NOT NULL,
  `message` TEXT NOT NULL,
  `link_url` VARCHAR(500) DEFAULT NULL,
  `type` ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `read_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user` (`user_id`, `is_read`, `created_at`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
