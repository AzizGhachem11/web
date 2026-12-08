# NutriTunsi — Data Migration Report

- **Source:** `wb/database/schema.sql` (29 tables, 36 FKs) and `wb/database/seeds.sql` (21 seeded tables, 8 empty tables).
- **Target:** 7 independent `schema.sql` and `seed.sql` files (30 tables total: 29 original tables + `pantry_recipe_ideas` local snapshot table in `inventory_db`).
- **Cross-App FKs Removed & Replaced with Local Snapshots:**
  - `recipes.author_id` -> `author_name` populated from `users` (`Dr. Amira Trabelsi`, `Mehdi Ben Amor`)
  - `reviews.user_id` -> `reviewer_name` populated from `users`
  - `producers.user_id` -> `owner_ref`, `owner_name` populated from `users` (`Youssef Belhadj`)
  - `seasonal_products.recommended_recipe_id` -> `recommended_recipe_title` populated from `recipes`
  - `meal_plan_items.recipe_id` -> `recipe_ref`, `recipe_snapshot_json` populated from `recipes`
  - `inventory_items.ingredient_id` -> `ingredient_ref`, `calories_100g`, `protein_100g` populated from `ingredients`
  - `waste_offers.merchant_user_id` -> `merchant_ref`, `merchant_name` populated from `users`
  - `user_challenges.user_id` -> `user_ref`, `participant_name` populated from `users`
  - `reports.target_id` -> added `target_label` non-FK metadata column
- **Preserved Seed Rows:** All 21 seeded tables' rows were migrated with original primary key IDs intact.
