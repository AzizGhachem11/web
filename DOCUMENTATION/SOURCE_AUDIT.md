# NutriTunsi — Stage A Source Audit Report

**Date:** 2026-12-08  
**Source Inspected:** `wb/` (167 files total)  
**Target:** 7 independent PHP/MySQL MVC applications  

---

## 1. File Inventory Summary (167 Files)

| Category | Count | Location | Notes |
|---|---:|---|---|
| Root PHP entry points | 17 | `wb/*.php` | Include `header.php`, `navbar.php`, `views/*`, `auth-modal.php`, `footer.php` |
| API endpoints & bootstrap | 37 | `wb/api/**/*.php`, `wb/public/api/gemini-proxy.php` | Single `api/bootstrap.php`; `public/api/gemini-proxy.php` is a 5-line alias |
| Core & Shared PHP classes | 10 | `wb/app/Core/*.php`, `wb/app/Shared/**/*.php` | `Auth`, `Csrf`, `Database`, `Env`, `Response`, `Session`, `Validator`, `GeminiPrompt`, `GeminiService`, `NutritionCalculator` |
| Views (FrontOffice & BackOffice) | 17 | `wb/views/**/*.php` | 16 FrontOffice views + 1 BackOffice `admin.php` |
| Shared PHP includes | 5 | `wb/includes/*.php` | `header.php`, `navbar.php`, `footer.php`, `auth-modal.php`, `floating-chat.php` |
| Config & `.htaccess` / `.env` | 14 | `wb/config/*.php`, `wb/.env.example`, `**/.htaccess`, `.gitignore` | Apache rules & env config |
| SQL files | 3 | `wb/database/{schema,nutritunsi,seeds}.sql` | Single monolithic 29-table schema |
| CSS & Images | 7 | `wb/assets/css/*.css`, `wb/assets/images/nour-avatar.svg` | 6 stylesheets (incl. `rtl.css`, `print.css`) + 1 SVG |
| JS Core, Services, Pages, Demo, i18n | 39 | `wb/assets/js/**/*.js`, `wb/assets/translations/{fr,en,ar}.js` | 12 services, 11 page controllers, 9 demo datasets, 1 floating chat, 3 i18n, 3 core |
| Documentation & Tests & Storage | 18 | `wb/docs/*`, `wb/tests/*`, `wb/storage/*`, `README.md`, `MULTILINGUAL_AUDIT_REPORT.md` | 10 docs, 4 test files, 3 `.gitkeep` |

Complete file-by-file classification is in [`FILE_MAPPING.csv`](file:///c:/Users/aziz/Downloads/NutriTunsi_multilingual_revised/NutriTunsi_Separated/DOCUMENTATION/FILE_MAPPING.csv).

---

## 2. SQL Schema & Seed Comparison

We compared `wb/database/schema.sql`, `wb/database/nutritunsi.sql`, and `wb/database/seeds.sql`:

- **Table count:** Both `schema.sql` and `nutritunsi.sql` define the exact same **29 tables** and **36 foreign keys**.
- **Structural diff:** 6 tables (`ingredients`, `recipes`, `producers`, `user_inventory`, `ai_conversations`, `ai_messages`) showed text diffs between `schema.sql` and `nutritunsi.sql`, **solely due to inline `--` SQL comments** stripped in `nutritunsi.sql`. Column definitions, types, indexes, and FKs are 100% identical.
- **Seed coverage (`seeds.sql` vs `nutritunsi.sql`):** Both files insert identical row counts across **21 tables**, while **8 tables have 0 seed rows**:
  - Seeded (21): `roles` (4), `users` (3), `user_preferences` (3), `categories` (5), `ingredients` (20), `recipes` (6), `recipe_ingredients` (44), `favorites` (2), `reviews` (3), `allergens` (6), `ingredient_allergens` (6), `producers` (3), `local_products` (6), `seasonal_products` (5), `meal_plans` (1), `meal_plan_items` (6), `user_inventory` (6), `waste_offers` (5), `notifications` (3), `challenges` (4), `user_challenges` (3).
  - Empty (8): `password_reset_tokens`, `waste_reservations`, `shopping_lists`, `shopping_list_items`, `ai_conversations`, `ai_messages`, `reports`, `audit_logs`.

Complete table-by-table mapping is in [`DATABASE_MAPPING.csv`](file:///c:/Users/aziz/Downloads/NutriTunsi_multilingual_revised/NutriTunsi_Separated/DOCUMENTATION/DATABASE_MAPPING.csv).

---

## 3. Feature-to-Backend Trace & Implementation Status

| Feature / Page | JS Controller & Service | PHP API Endpoint(s) | Primary Tables | Status in Source |
|---|---|---|---|---|
| Auth & Profile (`login.php`, `register.php`) | `AuthService.js` | `api/auth/{login,register,logout,me,update-profile,change-password,forgot-password,reset-password}.php` | `users`, `roles`, `user_preferences`, `password_reset_tokens`, `audit_logs` | DB-backed (with `DEMO_USERS` offline fallback) |
| Recipes (`recipes.php`, `recipe-detail.php`) | `recipes.js`, `recipe-detail.js`, `RecipeService.js`, `ReviewService.js`, `NutritionService.js` | `api/recipes/{list,detail,manage,favorite,review,compare,search-nl,substitutions}.php`, `api/categories/list.php`, `api/ingredients/list.php` | `recipes`, `categories`, `ingredients`, `recipe_ingredients`, `allergens`, `ingredient_allergens`, `favorites`, `reviews` | DB-backed (with `DEMO_RECIPES` / `DEMO_SUBSTITUTIONS` fallback) |
| Inventory (`inventory.php`) | `inventory.js`, `InventoryService.js` | `api/inventory/{items,match}.php` | `user_inventory`, `ingredients`, `recipes`, `recipe_ingredients` | DB-backed (cross-DB JOINs to `ingredients`/`recipes`!) |
| Meal Planner (`meal-planner.php`) | `meal-planner.js`, `MealPlanService.js` | `api/meal-planner/plan.php`, `api/shopping-list/{generate,items}.php` | `meal_plans`, `meal_plan_items`, `shopping_lists`, `shopping_list_items` | DB-backed (cross-DB JOINs to `recipes`, `ingredients`, `user_inventory`!) |
| Local Products (`products.php`) | `products.js`, `ProductService.js` | `api/products/{list,seasonal}.php`, `api/admin/catalog.php` | `producers`, `local_products`, `seasonal_products` | DB-backed (`seasonal.php` JOINs `recipes`; `ProductService` posts to `admin/catalog.php`) |
| Anti-Gaspillage (`waste.php`) | `waste.js`, `WasteService.js` | `api/waste/{offers,reserve}.php`, `api/challenges/list.php`, `api/admin/catalog.php` | `waste_offers`, `waste_reservations`, `challenges`, `user_challenges` | DB-backed (`offers.php` JOINs `users`; `reserve.php` writes `notifications`) |
| Chatbot Nour (`ai-assistant.php` + widget) | `ai-assistant.js`, `floating-chat.js`, `GeminiService.js` | `api/gemini-proxy.php`, `api/ai/conversations.php` | `ai_conversations`, `ai_messages` | DB-backed (`GeminiService.php` queries `recipes`, `ingredients`, `user_inventory`; `gemini-proxy.php` queries `users`) |
| Dashboard (`dashboard.php`) | `dashboard.js` | Relies on `ApiClient.syncFromServer()` + `StorageService` | Mixed across 6 domains | **Must be split** per owning app |
| Admin (`admin.php`) | `admin.js` | `api/admin/{users,catalog,metrics,moderation}.php`, `api/ingredients/list.php` | Mixed across 5 domains | **Must be split** per owning app |

---

## 4. Key Architectural Risks Identified

1. **Monolithic Client Sync (`api/sync/bootstrap.php` & `ApiClient.syncFromServer()`):** On every page load, `app.js` fetches `api/sync/bootstrap.php` which queries **16 tables** across all modules and caches them in `localStorage`. Must be completely removed.
2. **Global Header/Footer/Navbar (`includes/*.php`):** Every page loads all 9 `demo-*.js` datasets, all 12 JS services, and links to all 7 apps + `floating-chat.php`.
3. **12 Cross-Boundary Foreign Keys** and **13 Cross-Module PHP/SQL Endpoints** (detailed in `DEPENDENCY_REPORT.md`).
4. **User MVC Requirement:** User explicitly requested MVC structure (`models/`, `views/`, `config/` — and `controllers/` for MVC separation). Current `wb/` is procedural root PHP pages + `api/` scripts + `views/`. Stage B will refactor each app into clean MVC.
