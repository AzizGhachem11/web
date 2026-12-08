# NutriTunsi — Stage A Migration Plan (MVC Architecture)

**Date:** 2026-12-08  
**Target:** 7 independent PHP/MySQL MVC applications under `NutriTunsi_Separated/`

---

## 1. Proposed Per-App MVC Directory Structure

Per your request for an **MVC structure** (`models/`, `views/`, `config/`, plus `controllers/` or front-controller routing), each of the 7 applications will be structured cleanly as:

```text
<AppName>/
├── config/                  # App config, DB connection, Env, Session, CSRF, Response, Auth helpers
├── models/                  # Data models (PDO queries, local snapshots, business logic)
├── views/                   # HTML/PHP views (partials/header, footer, page views) + local assets/
├── controllers/             # (If approved) MVC Controllers handling page & JSON API actions
├── database/                # App-specific schema.sql & seed.sql (can live in config/ if strict 3-folder is required)
├── index.php                # Single Front Controller / Router (routes both pages & ?action=/api/*)
├── .env.example             # Safe app-local DB/API configuration example
└── README.md                # Standalone installation & test instructions
```

> [!IMPORTANT]
> **Approval Question on Folder Layout:** You requested *"i want the work to be mvc i want only models views config floder thats how i want it"*.  
> In PHP MVC, do you want:
> - **Option A (Recommended):** `models/`, `views/`, `controllers/`, `config/` + root `index.php` (router) + `assets/` & `database/` (for CSS/JS/i18n and `schema.sql`/`seed.sql`), OR
> - **Option B (Strict 3-folder):** Literally only `models/`, `views/`, `config/` (with `index.php` routing directly to `models/` + `views/`, and `schema.sql`/`seed.sql` + `assets/` placed inside `config/` and `views/assets/`)?

---

## 2. Target Applications & Databases

| # | Folder | Database | Owned Tables | Key Local Snapshots |
|---:|---|---|---|---|
| 1 | `Users/` | `users_db` | `roles`, `users`, `user_preferences`, `password_reset_tokens`, `notifications`, `reports`, `audit_logs` | `reports` stores `target_type`/`target_id`/`target_label` without FKs |
| 2 | `Recipes/` | `recipes_db` | `recipe_categories`, `ingredients`, `recipes`, `recipe_ingredients`, `favorites`, `reviews`, `allergens`, `ingredient_allergens` | `author_name`, `reviewer_name`, `user_ref` stored locally |
| 3 | `Inventory/` | `inventory_db` | `inventory_items` (+ local `pantry_recipe_ideas` snapshot if needed for matching) | `owner_ref`, `ingredient_name`, `unit`, `calories_100g`, `category` |
| 4 | `Meal_Planner/` | `meal_planner_db` | `meal_plans`, `meal_plan_items`, `shopping_lists`, `shopping_list_items` | `recipe_snapshot_json`, `item_name`, `unit`, `owner_ref` |
| 5 | `Products/` | `products_db` | `producers`, `local_products`, `seasonal_products` | `producer` contact fields, `recommended_recipe_title` |
| 6 | `Anti_Gaspillage/` | `waste_db` | `waste_offers`, `waste_reservations`, `challenges`, `user_challenges` | `merchant_name`, `customer_name`, `participant_ref` |
| 7 | `Chatbot_Nour/` | `chatbot_db` | `ai_conversations`, `ai_messages` | `session_id`, `user_ref`, local Nour nutrition prompt context |

---

## 3. Data Migration & Snapshot Strategy

1. **Preserve IDs & Seed Data:** Migrate all 21 seeded tables' records from `wb/database/seeds.sql` into their owning app's `seed.sql` preserving original primary keys (`id`) so intra-app relationships remain intact.
2. **Denormalize Cross-App FKs:** For every cross-app FK (e.g., `recipes.author_id` -> `users.id`), populate the new snapshot column (e.g., `author_name = 'Amira Ben Salem'`) during seed generation.
3. **No Shared Auth/Session:** Each app uses its own `Session` cookie/namespace and local `config/database.php` pointing only to its own `*_db`.
4. **Preserve Design & i18n:** Copy `main.css`, `components.css`, `animations.css`, `rtl.css`, `print.css`, `i18n.js`, and `translations/{fr,en,ar}.js` locally into each app so all 7 apps keep the `#174C35` / `#23834F` / `#A7C957` / `#F8FAF6` theme and FR/EN/AR + RTL support.

---

## 4. Stage B Execution Order (After User Approval)

1. Preserve `wb/` untouched as `NutriTunsi_Separated/original-source/`.
2. Scaffold the 7 MVC apps using the approved folder structure.
3. Generate the 7 `schema.sql` and `seed.sql` files and verify all 29 tables and seeded rows are accounted for.
4. Implement MVC Models, Views, Config, and Controllers/Router per app, removing `api/sync/bootstrap.php` and all cross-app calls.
5. Run Stage C independent verification per app (DB import, routes, CRUD, CSRF, FR/EN/AR + RTL, zero cross-app calls) and Stage D packaging into ZIP archives.
