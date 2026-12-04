-- AI Sales Chatbot Tables for Neon Stories
-- Note: Also auto-created safely on first access via App\Models\ChatbotModel::ensureTables()

CREATE TABLE IF NOT EXISTS `chatbot_settings` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `is_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `bot_name` VARCHAR(100) NOT NULL DEFAULT 'Neon AI Assistant',
  `welcome_message` TEXT NOT NULL,
  `system_instructions` TEXT DEFAULT NULL,
  `ai_provider` VARCHAR(40) NOT NULL DEFAULT 'gemini',
  `ai_model` VARCHAR(100) NOT NULL DEFAULT 'gemini-2.5-flash',
  `api_key` TEXT DEFAULT NULL,
  `whatsapp_number` VARCHAR(30) DEFAULT NULL,
  `whatsapp_message` VARCHAR(255) DEFAULT NULL,
  `temperature` DECIMAL(3,2) NOT NULL DEFAULT 0.40,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `chatbot_faqs` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `question` VARCHAR(500) NOT NULL,
  `answer` TEXT NOT NULL,
  `category` VARCHAR(100) NOT NULL DEFAULT 'General',
  `keywords` VARCHAR(500) DEFAULT NULL,
  `sort_order` INT(11) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `chatbot_documents` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `file_name` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `extracted_text` LONGTEXT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `chatbot_conversations` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_token` VARCHAR(100) NOT NULL,
  `user_id` INT(11) DEFAULT NULL,
  `visitor_ip` VARCHAR(45) DEFAULT NULL,
  `page_url` VARCHAR(500) DEFAULT NULL,
  `message_count` INT(11) NOT NULL DEFAULT 0,
  `last_message_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_session_token` (`session_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `chatbot_messages` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `conversation_id` INT(11) UNSIGNED NOT NULL,
  `sender` ENUM('user','bot') NOT NULL DEFAULT 'user',
  `message` TEXT NOT NULL,
  `products_json` TEXT DEFAULT NULL,
  `intent` VARCHAR(80) DEFAULT NULL,
  `is_unanswered` TINYINT(1) NOT NULL DEFAULT 0,
  `response_ms` INT(11) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_conv_id` (`conversation_id`),
  KEY `idx_unanswered` (`is_unanswered`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
