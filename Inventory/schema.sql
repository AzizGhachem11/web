-- ==============================================================================
-- NutriTunsi - Inventory Standalone Database (inventory_db)
-- Independent Schema (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `inventory_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `inventory_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `pantry_recipe_ideas`;
DROP TABLE IF EXISTS `inventory_items`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE inventory_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    ingredient_ref INT UNSIGNED NULL,
    calories_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    protein_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00, -- Optional link to known ingredient
    custom_name VARCHAR(150) NOT NULL,
    quantity DECIMAL(8, 2) NOT NULL DEFAULT 1.00,
    unit VARCHAR(20) NOT NULL DEFAULT 'g',
    expiry_date DATE NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'other',
    added_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_inv_user (user_id),
    INDEX idx_inv_expiry (expiry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pantry_recipe_ideas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title_fr VARCHAR(200) NOT NULL,
    title_en VARCHAR(200) NOT NULL,
    title_ar VARCHAR(200) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'traditional',
    prep_time_min INT UNSIGNED NOT NULL DEFAULT 20,
    required_keywords VARCHAR(500) NOT NULL,
    calories_per_serving INT UNSIGNED NOT NULL DEFAULT 350,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
