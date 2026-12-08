-- ==============================================================================
-- NutriTunsi - Meal_Planner Seed Data (meal_planner_db)
-- ==============================================================================

USE `meal_planner_db`;

INSERT INTO meal_plans (id, user_id, title, start_date, end_date, total_budget_dt) VALUES
(1, 2, 'Planning Sport & Terroir de la Semaine', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 6 DAY), 85.50);

INSERT INTO meal_plan_items (id, meal_plan_id, day_of_week, meal_slot, recipe_ref, recipe_snapshot_json, custom_meal_title, calories, notes) VALUES
(1, 1, 'monday', 'lunch', 2, '{\"title\":\"Ojja aux œufs fermiers\",\"calories\":410}', 'Ojja aux œufs fermiers', 410, 'Post-footing'),
(2, 1, 'monday', 'dinner', 4, '{\"title\":\"Salade tunisienne croquante\",\"calories\":320}', 'Salade tunisienne croquante', 320, 'Léger'),
(3, 1, 'tuesday', 'lunch', 6, '{\"title\":\"Tajine tunisien au poulet fermier\",\"calories\":480}', 'Tajine tunisien au poulet fermier', 480, 'Riche en protéines'),
(4, 1, 'tuesday', 'dinner', 5, '{\"title\":\"Chakchouka verte\",\"calories\":290}', 'Chakchouka verte', 290, 'Fibres et fer'),
(5, 1, 'wednesday', 'lunch', 1, '{\"title\":\"Couscous complet au poisson\",\"calories\":520}', 'Couscous complet au poisson', 520, 'Glucides lents'),
(6, 1, 'wednesday', 'dinner', 3, '{\"title\":\"Lablabi réconfortant\",\"calories\":460}', 'Lablabi réconfortant', 460, 'Anti-gaspi');
