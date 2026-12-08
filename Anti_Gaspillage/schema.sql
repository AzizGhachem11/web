-- ==============================================================================
-- NutriTunsi - Anti_Gaspillage Standalone Database (waste_db)
-- Independent Schema (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `waste_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `waste_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `user_challenges`;
DROP TABLE IF EXISTS `challenges`;
DROP TABLE IF EXISTS `waste_reservations`;
DROP TABLE IF EXISTS `waste_offers`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE waste_offers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    merchant_ref INT UNSIGNED NULL,
    merchant_name VARCHAR(150) NOT NULL DEFAULT 'Partenaire NutriTunsi',
    title VARCHAR(200) NOT NULL,
    store_name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'boulangerie',
    original_price_dt DECIMAL(8, 2) NOT NULL,
    discounted_price_dt DECIMAL(8, 2) NOT NULL,
    quantity_available INT UNSIGNED NOT NULL DEFAULT 1,
    pickup_time_start TIME NOT NULL,
    pickup_time_end TIME NOT NULL,
    pickup_date DATE NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    description TEXT NULL,
    status ENUM('available', 'sold_out', 'expired', 'cancelled') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_wo_status (status),
    INDEX idx_wo_city (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE waste_reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    offer_id INT UNSIGNED NOT NULL,
    user_ref INT UNSIGNED NULL,
    customer_name VARCHAR(150) NOT NULL DEFAULT 'Client NutriTunsi',
    customer_email VARCHAR(191) NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    total_price_dt DECIMAL(8, 2) NOT NULL,
    reservation_code VARCHAR(32) NOT NULL UNIQUE,
    status ENUM('confirmed', 'collected', 'cancelled') NOT NULL DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_wr_offer FOREIGN KEY (offer_id) REFERENCES waste_offers(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_wr_user (user_ref),
    INDEX idx_wr_offer (offer_id),
    INDEX idx_wr_code (reservation_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE challenges (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    title_fr VARCHAR(150) NOT NULL,
    title_en VARCHAR(150) NOT NULL,
    title_ar VARCHAR(150) NOT NULL,
    description_fr TEXT NOT NULL,
    description_en TEXT NOT NULL,
    description_ar TEXT NOT NULL,
    badge_name VARCHAR(100) NOT NULL,
    badge_icon VARCHAR(50) NOT NULL DEFAULT 'award',
    points INT UNSIGNED NOT NULL DEFAULT 50,
    duration_days INT UNSIGNED NOT NULL DEFAULT 7,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE user_challenges (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_ref INT UNSIGNED NOT NULL,
    participant_name VARCHAR(150) NOT NULL DEFAULT 'Membre NutriTunsi',
    challenge_id INT UNSIGNED NOT NULL,
    progress_percent TINYINT UNSIGNED NOT NULL DEFAULT 0 CHECK (progress_percent BETWEEN 0 AND 100),
    is_completed BOOLEAN NOT NULL DEFAULT FALSE,
    completed_at DATETIME NULL,
    points_earned INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_uc_challenge FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_user_challenge (user_ref, challenge_id),
    INDEX idx_uc_user (user_ref)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
