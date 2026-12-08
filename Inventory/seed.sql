-- ==============================================================================
-- NutriTunsi - Inventory Seed Data (inventory_db)
-- ==============================================================================

USE `inventory_db`;

INSERT INTO inventory_items (id, user_id, ingredient_ref, calories_100g, protein_100g, custom_name, quantity, unit, expiry_date, category, added_date) VALUES
(1, 2, 9, 265.00, 9.00, 'Pain rassis traditionnel', 300.00, 'g', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'cereals', CURDATE()),
(2, 2, 7, 143.00, 12.60, 'Œufs fermiers frais', 6.00, 'piece', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'eggs', CURDATE()),
(3, 2, 5, 18.00, 0.90, 'Tomates fraîches', 450.00, 'g', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'vegetables', CURDATE()),
(4, 2, 6, 20.00, 1.00, 'Piments verts', 150.00, 'g', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'vegetables', CURDATE()),
(5, 2, 2, 164.00, 8.90, 'Pois chiches cuits', 500.00, 'g', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'legumes', CURDATE()),
(6, 2, 3, 884.00, 0.00, 'Huile d\'olive vierge extra', 750.00, 'ml', DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'fats', CURDATE());

INSERT INTO pantry_recipe_ideas (id, title_fr, title_en, title_ar, category, prep_time_min, required_keywords, calories_per_serving) VALUES
(1, 'Lablabi authentique anti-gaspillage', 'Authentic Zero-Waste Lablabi', 'لبلابي تونسي أصيل', 'waste-reduction', 30, 'pain,pois chiches,huile,œuf', 460),
(2, 'Ojja traditionnelle aux œufs', 'Traditional Tunisian Ojja', 'عجة تونسية تقليدية', 'sport', 25, 'tomates,piments,œuf,huile', 410),
(3, 'Salade Tunisienne croquante', 'Crunchy Tunisian Salad', 'سلاطة تونسية مقرمشة', 'wellness', 15, 'tomates,piments,huile', 180);
