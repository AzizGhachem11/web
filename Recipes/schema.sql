-- ==============================================================================
-- NutriTunsi - Recipes Standalone Database (recipes_db)
-- Independent Schema (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `recipes_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `recipes_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `favorites`;
DROP TABLE IF EXISTS `recipe_ingredients`;
DROP TABLE IF EXISTS `recipes`;
DROP TABLE IF EXISTS `ingredient_allergens`;
DROP TABLE IF EXISTS `allergens`;
DROP TABLE IF EXISTS `ingredients`;
DROP TABLE IF EXISTS `recipe_categories`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE recipe_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name_fr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    name_ar VARCHAR(100) NOT NULL,
    icon VARCHAR(50) NOT NULL DEFAULT 'utensils',
    description_fr TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ingredients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name_fr VARCHAR(150) NOT NULL,
    name_en VARCHAR(150) NOT NULL,
    name_ar VARCHAR(150) NOT NULL,
    category ENUM('cereals', 'legumes', 'fats', 'spices', 'vegetables', 'fruits', 'seafood', 'meat', 'dairy', 'eggs', 'nuts_seeds', 'herbs', 'other') NOT NULL DEFAULT 'other',
    calories_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    protein_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    carbs_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    fat_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    fiber_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    sodium_100g DECIMAL(6, 2) NOT NULL DEFAULT 0.00,
    default_unit VARCHAR(20) NOT NULL DEFAULT 'g',
    price_per_unit DECIMAL(8, 4) NOT NULL DEFAULT 0.0000, -- DT per gram or unit
    grams_per_piece DECIMAL(6, 2) NULL DEFAULT 60.00,
    carbon_kg_co2_per_kg DECIMAL(6, 3) NOT NULL DEFAULT 0.500,
    is_local_tunisian BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ingredients_category (category),
    INDEX idx_ingredients_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE allergens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE,
    name_fr VARCHAR(100) NOT NULL,
    name_en VARCHAR(100) NOT NULL,
    name_ar VARCHAR(100) NOT NULL,
    icon VARCHAR(50) NOT NULL DEFAULT 'alert-circle',
    severity ENUM('mild', 'moderate', 'severe') NOT NULL DEFAULT 'moderate'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ingredient_allergens (
    ingredient_id INT UNSIGNED NOT NULL,
    allergen_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (ingredient_id, allergen_id),
    CONSTRAINT fk_ia_ingredient FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ia_allergen FOREIGN KEY (allergen_id) REFERENCES allergens(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_ia_ingredient (ingredient_id),
    INDEX idx_ia_allergen (allergen_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recipes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    author_id INT UNSIGNED NOT NULL,
    author_name VARCHAR(150) NOT NULL DEFAULT 'Chef NutriTunsi',
    slug VARCHAR(191) NOT NULL UNIQUE,
    title_fr VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    title_ar VARCHAR(255) NOT NULL,
    description_fr TEXT NOT NULL,
    description_en TEXT NOT NULL,
    description_ar TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    difficulty ENUM('easy', 'medium', 'hard') NOT NULL DEFAULT 'medium',
    prep_time_min INT UNSIGNED NOT NULL DEFAULT 15,
    cook_time_min INT UNSIGNED NOT NULL DEFAULT 20,
    default_servings INT UNSIGNED NOT NULL DEFAULT 4,
    rating DECIMAL(3, 2) NOT NULL DEFAULT 5.00,
    reviews_count INT UNSIGNED NOT NULL DEFAULT 0,
    is_featured BOOLEAN NOT NULL DEFAULT FALSE,
    instructions_json LONGTEXT NOT NULL, -- Multilingual steps: [{"fr":"...","en":"...","ar":"..."}]
    tags_json TEXT NULL, -- Stored tags: ["Oméga-3", "Terroir"]
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_recipes_category FOREIGN KEY (category_id) REFERENCES recipe_categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_recipes_category (category_id),
    INDEX idx_recipes_featured (is_featured),
    INDEX idx_recipes_difficulty (difficulty),
    INDEX idx_recipes_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE recipe_ingredients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipe_id INT UNSIGNED NOT NULL,
    ingredient_id INT UNSIGNED NOT NULL,
    amount DECIMAL(8, 2) NOT NULL,
    unit VARCHAR(20) NOT NULL DEFAULT 'g',
    amount_in_grams DECIMAL(8, 2) NOT NULL,
    notes_fr VARCHAR(255) NULL,
    notes_en VARCHAR(255) NULL,
    notes_ar VARCHAR(255) NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 1,
    CONSTRAINT fk_ri_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ri_ingredient FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    UNIQUE KEY uk_recipe_ingredient (recipe_id, ingredient_id),
    INDEX idx_ri_recipe (recipe_id),
    INDEX idx_ri_ingredient (ingredient_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE favorites (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    recipe_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_fav_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_user_favorite (user_id, recipe_id),
    INDEX idx_fav_user (user_id),
    INDEX idx_fav_recipe (recipe_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipe_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    reviewer_name VARCHAR(150) NOT NULL DEFAULT 'Membre NutriTunsi',
    rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NULL,
    is_approved BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rev_recipe FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_user_recipe_review (user_id, recipe_id),
    INDEX idx_rev_recipe (recipe_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
