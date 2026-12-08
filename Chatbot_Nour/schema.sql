-- ==============================================================================
-- NutriTunsi - Chatbot_Nour Standalone Database (chatbot_db)
-- Independent Schema (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `chatbot_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `chatbot_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `ai_messages`;
DROP TABLE IF EXISTS `ai_conversations`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE ai_conversations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL, -- NULL allowed for authenticated guest session
    session_id VARCHAR(128) NOT NULL, -- Client session identifier
    title VARCHAR(150) NOT NULL DEFAULT 'Discussion avec Nour',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_aic_user (user_id),
    INDEX idx_aic_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ai_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conversation_id INT UNSIGNED NOT NULL,
    sender_role ENUM('user', 'assistant', 'system') NOT NULL,
    message_text MEDIUMTEXT NOT NULL,
    suggestions_json TEXT NULL, -- Stored quick reply suggestions
    tokens_used INT UNSIGNED NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_aim_conv FOREIGN KEY (conversation_id) REFERENCES ai_conversations(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_aim_conv (conversation_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
