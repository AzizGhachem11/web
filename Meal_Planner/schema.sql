-- ==============================================================================
-- NutriTunsi - Meal_Planner Standalone Database (meal_planner_db)
-- Independent Schema (Zero cross-database foreign keys)
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS `meal_planner_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `meal_planner_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `shopping_list_items`;
DROP TABLE IF EXISTS `shopping_lists`;
DROP TABLE IF EXISTS `meal_plan_items`;
DROP TABLE IF EXISTS `meal_plans`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE meal_plans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL DEFAULT 'Mon Planning Hebdomadaire',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    total_budget_dt DECIMAL(8, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_mp_user (user_id),
    INDEX idx_mp_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE meal_plan_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    meal_plan_id INT UNSIGNED NOT NULL,
    day_of_week ENUM('monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday') NOT NULL,
    meal_slot ENUM('breakfast', 'lunch', 'dinner', 'snack') NOT NULL,
    recipe_ref INT UNSIGNED NULL,
    recipe_snapshot_json TEXT NULL,
    custom_meal_title VARCHAR(150) NULL,
    calories INT UNSIGNED NOT NULL DEFAULT 0,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mpi_plan FOREIGN KEY (meal_plan_id) REFERENCES meal_plans(id) ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY uk_plan_day_slot (meal_plan_id, day_of_week, meal_slot),
    INDEX idx_mpi_plan (meal_plan_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE shopping_lists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    meal_plan_id INT UNSIGNED NULL,
    title VARCHAR(150) NOT NULL DEFAULT 'Ma Liste de Courses',
    is_completed BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_sl_plan FOREIGN KEY (meal_plan_id) REFERENCES meal_plans(id) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_sl_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE shopping_list_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    shopping_list_id INT UNSIGNED NOT NULL,
    ingredient_ref INT UNSIGNED NULL,
    item_name VARCHAR(150) NOT NULL,
    quantity DECIMAL(8, 2) NOT NULL DEFAULT 1.00,
    unit VARCHAR(20) NOT NULL DEFAULT 'g',
    category VARCHAR(50) NOT NULL DEFAULT 'other',
    estimated_cost_dt DECIMAL(8, 2) NOT NULL DEFAULT 0.00,
    is_purchased BOOLEAN NOT NULL DEFAULT FALSE,
    in_pantry_deducted BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sli_list FOREIGN KEY (shopping_list_id) REFERENCES shopping_lists(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_sli_list (shopping_list_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
