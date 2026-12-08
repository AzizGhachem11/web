# NutriTunsi — Stage A Dependency Report

**Date:** 2026-12-08  
**Scope:** Cross-module dependencies in `wb/` that violate the 7-app independence rules.

---

## 1. Cross-Database Foreign Keys (12 of 36 FKs)

Out of 36 foreign keys in `wb/database/schema.sql`, **24 are intra-module** and **12 cross proposed app boundaries**:

| # | Source Table & Column | Target Table & Column | Crossing | Remediation in Target Schema |
|---:|---|---|---|---|
| 1 | `recipes.author_id` | `users.id` | Recipes → Users | Drop FK; store `author_name` & optional `author_ref` locally in `recipes` |
| 2 | `favorites.user_id` | `users.id` | Recipes → Users | Drop FK; store local `user_ref` / local account identifier |
| 3 | `reviews.user_id` | `users.id` | Recipes → Users | Drop FK; store `reviewer_name` & `user_ref` locally in `reviews` |
| 4 | `producers.user_id` | `users.id` | Products → Users | Drop FK; store `contact_email` / `owner_ref` locally in `producers` |
| 5 | `seasonal_products.recommended_recipe_id` | `recipes.id` | Products → Recipes | Drop FK; store `recommended_recipe_title` / summary text locally |
| 6 | `meal_plans.user_id` | `users.id` | Meal_Planner → Users | Drop FK; store local `owner_ref` / `owner_name` |
| 7 | `meal_plan_items.recipe_id` | `recipes.id` | Meal_Planner → Recipes | Drop FK; store `recipe_snapshot_json` (title, calories, macros, ingredients) |
| 8 | `user_inventory.user_id` | `users.id` | Inventory → Users | Drop FK; store local `owner_ref` |
| 9 | `user_inventory.ingredient_id` | `ingredients.id` | Inventory → Recipes | Drop FK; store local ingredient snapshot (`custom_name`, `unit`, `calories_100g`, `category`) |
| 10 | `waste_offers.merchant_user_id` | `users.id` | Anti_Gaspillage → Users | Drop FK; store `merchant_name` & `merchant_contact` locally |
| 11 | `waste_reservations.user_id` | `users.id` | Anti_Gaspillage → Users | Drop FK; store `customer_name`, `customer_email`, `customer_ref` locally |
| 12 | `shopping_lists.user_id` | `users.id` | Meal_Planner → Users | Drop FK; store local `owner_ref` |
| 13* | `shopping_list_items.ingredient_id` | `ingredients.id` | Meal_Planner → Recipes | Drop FK; store `item_name`, `unit`, `category` locally |
| 14* | `user_challenges.user_id` | `users.id` | Anti_Gaspillage → Users | Drop FK; store `participant_ref` & `participant_name` locally |
| 15* | `ai_conversations.user_id` | `users.id` | Chatbot_Nour → Users | Drop FK; rely on `session_id` + optional local `user_ref` |

*(Note: 15 cross-boundary FKs total when counting `shopping_list_items.ingredient_id`, `user_challenges.user_id`, and `ai_conversations.user_id` individually alongside the 12 grouped transformations in the Separation Map.)*

---

## 2. Cross-Module PHP Backend & API Couplings

| File | Tables Accessed | Violation | Remediation |
|---|---|---|---|
| `api/sync/bootstrap.php` | 16 tables across all 7 apps | Global state sync | **Remove completely** |
| `api/admin/catalog.php` | `local_products`, `waste_offers` | Mixes Products + Anti-Gaspillage | Split into Products and Anti-Gaspillage controllers |
| `api/admin/metrics.php` | `users`, `audit_logs`, `recipes`, `ingredients`, `reviews`, `local_products`, `waste_offers`, `waste_reservations` | Cross-app dashboard metrics | Split metrics per owning app |
| `api/admin/moderation.php` | `reports`, `users`, `recipes`, `reviews` | Users admin queries Recipes tables | Keep `reports` in Users using non-FK `target_type`/`target_id`/`target_label` |
| `api/recipes/list.php`, `detail.php` | `recipes`, `reviews`, `users` | JOINs `users` for author/reviewer names | Use local snapshot columns (`author_name`, `reviewer_name`) |
| `api/inventory/items.php` | `user_inventory`, `ingredients` | JOINs `ingredients` (Recipes) | Store ingredient metadata locally in `inventory_items` |
| `api/inventory/match.php` | `user_inventory`, `recipes`, `recipe_ingredients`, `ingredients` | Queries Recipes DB to match pantry | Match against a local recipe-ideas snapshot table or local pantry rules inside `inventory_db` |
| `api/meal-planner/plan.php` | `meal_plans`, `meal_plan_items`, `recipes`, `categories` | JOINs `recipes` & `categories` | Store recipe snapshots in `meal_plan_items` + local recipe catalog snapshot in `meal_planner_db` |
| `api/shopping-list/generate.php`, `items.php` | `shopping_lists`, `shopping_list_items`, `meal_plans`, `meal_plan_items`, `recipes`, `recipe_ingredients`, `ingredients`, `user_inventory` | Queries Recipes & Inventory | Generate shopping list from local `meal_plan_items` ingredient snapshots only |
| `api/products/seasonal.php` | `seasonal_products`, `recipes` | JOINs `recipes` | Store `recommended_recipe_title` locally in `seasonal_products` |
| `api/waste/offers.php` | `waste_offers`, `users` | JOINs `users` | Store `merchant_name` locally in `waste_offers` |
| `api/waste/reserve.php` | `waste_offers`, `waste_reservations`, `notifications` | Inserts into `notifications` (Users) | Remove `notifications` insert; return local reservation confirmation |
| `api/gemini-proxy.php` | `users` | Queries `users` table | Remove `users` query; use local chatbot session/preferences |
| `app/Shared/AI/GeminiService.php` | `ai_conversations`, `ai_messages`, `recipes`, `ingredients`, `user_inventory` | Queries Recipes & Inventory for prompt context | Remove cross-DB queries; use local Chatbot knowledge store/context |

---

## 3. Frontend & JS Cross-Module Couplings

- `includes/header.php`: Loads all 9 `demo-*.js`, all 12 `services/*.js`, and `floating-chat.js`. Must be rewritten per app to load only that app's assets.
- `includes/navbar.php` & `includes/footer.php`: Hardcode links to all 7 apps (`recipes.php`, `products.php`, `waste.php`, `ai-assistant.php`, `meal-planner.php`, `inventory.php`, `dashboard.php`, `admin.php`) and include `floating-chat.php`. Must be scoped per app.
- `assets/js/app.js` & `assets/js/services/ApiClient.js`: Call `ApiClient.syncFromServer()` (`api/sync/bootstrap.php`) on every page load. Must be removed.
- `assets/js/services/InventoryService.js`: References `DEMO_RECIPES` and `DEMO_SUBSTITUTIONS`.
- `assets/js/services/MealPlanService.js`: Calls `RecipeService` and `InventoryService`.
- `assets/js/services/ProductService.js`: Calls `api/admin/catalog.php`.
- `assets/js/services/ReviewService.js`: Calls `api/admin/moderation.php`.
- `assets/js/pages/dashboard.js` & `admin.js`: Aggregate all services (`AuthService`, `RecipeService`, `InventoryService`, `MealPlanService`, `ProductService`, `WasteService`, `ReviewService`). Must be split per app.
