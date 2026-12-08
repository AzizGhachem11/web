-- ==============================================================================
-- NutriTunsi - Products Standalone Database (products_db)
-- Independent Schema (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `products_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `products_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `seasonal_products`;
DROP TABLE IF EXISTS `local_products`;
DROP TABLE IF EXISTS `producers`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE producers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_ref INT UNSIGNED NULL,
    owner_name VARCHAR(150) NULL, -- Optional link to user account
    business_name VARCHAR(150) NOT NULL,
    region VARCHAR(100) NOT NULL,
    city VARCHAR(100) NOT NULL,
    bio TEXT NULL,
    phone VARCHAR(30) NULL,
    email VARCHAR(191) NULL,
    is_certified_organic BOOLEAN NOT NULL DEFAULT FALSE,
    avatar_url VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_producers_region (region)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE local_products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producer_id INT UNSIGNED NOT NULL,
    name_fr VARCHAR(150) NOT NULL,
    name_en VARCHAR(150) NOT NULL,
    name_ar VARCHAR(150) NOT NULL,
    category ENUM('oils', 'spices', 'cereals', 'fruits', 'honey', 'artisanal', 'other') NOT NULL DEFAULT 'other',
    price_dt DECIMAL(8, 2) NOT NULL,
    unit VARCHAR(20) NOT NULL DEFAULT 'pièce',
    image_url VARCHAR(500) NOT NULL,
    terroir_description TEXT NOT NULL,
    benefits_fr TEXT NULL,
    in_stock BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_lp_producer FOREIGN KEY (producer_id) REFERENCES producers(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_lp_producer (producer_id),
    INDEX idx_lp_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE seasonal_products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    month_number TINYINT UNSIGNED NOT NULL CHECK (month_number BETWEEN 1 AND 12),
    category ENUM('vegetables', 'fruits', 'herbs', 'seafood') NOT NULL,
    name_fr VARCHAR(150) NOT NULL,
    name_en VARCHAR(150) NOT NULL,
    name_ar VARCHAR(150) NOT NULL,
    harvest_region VARCHAR(150) NOT NULL,
    season ENUM('winter', 'spring', 'summer', 'autumn') NOT NULL,
    eco_tip TEXT NULL,
    recommended_recipe_title VARCHAR(200) NULL,
    INDEX idx_sp_month (month_number),
    INDEX idx_sp_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
