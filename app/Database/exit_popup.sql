-- Exit Intent Pop-up Tables for Neon Stories
-- Note: These tables are also auto-created by App\Models\ExitPopupModel::ensureTables()

CREATE TABLE IF NOT EXISTS `exit_popups` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `highlight_text` VARCHAR(120) DEFAULT NULL,
  `badge_text` VARCHAR(120) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `coupon_code` VARCHAR(60) DEFAULT NULL,
  `cta_text` VARCHAR(120) DEFAULT NULL,
  `cta_url` VARCHAR(255) DEFAULT NULL,
  `collect_email` TINYINT(1) NOT NULL DEFAULT 1,
  `trigger_mouse_leave` TINYINT(1) NOT NULL DEFAULT 1,
  `inactivity_seconds` INT(11) NOT NULL DEFAULT 0,
  `cooldown_days` INT(11) NOT NULL DEFAULT 1,
  `show_on` VARCHAR(50) NOT NULL DEFAULT 'all',
  `impressions` INT(11) NOT NULL DEFAULT 0,
  `conversions` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT(11) DEFAULT NULL,
  `updated_by` INT(11) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `exit_popup_leads` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `popup_id` INT(11) UNSIGNED DEFAULT NULL,
  `email` VARCHAR(191) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `coupon_code` VARCHAR(60) DEFAULT NULL,
  `page_url` VARCHAR(500) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_popup_id` (`popup_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
