# NutriTunsi — Final Architecture (7 Standalone 3-Folder MVC Apps)

Each of the 7 applications contains **only 3 folders** (`controllers/`, `models/`, `views/`) plus `config.php`:
- `controllers/` — MVC controller handling page rendering (`?page=...`) and JSON API (`?api=...`)
- `models/` — PDO data models & domain logic querying ONLY the app's own MySQL database
- `views/` — `partials/{header,navbar,footer}.php`, page views, and `views/assets/` (CSS, JS, FR/EN/AR translations)
- `config.php` — Self-contained `Env`, `Database`, `Session` (isolated cookie `NUTRITUNSI_<APP>_SID`), `Csrf`, `Validator`, `Response`
- `index.php`, `schema.sql`, `seed.sql`, `.env.example`, `README.md`

| # | Application | Database | Tables |
|---:|---|---|---:|
| 1 | `Users` | `users_db` | 7 |
| 2 | `Recipes` | `recipes_db` | 8 |
| 3 | `Inventory` | `inventory_db` | 2 |
| 4 | `Meal_Planner` | `meal_planner_db` | 4 |
| 5 | `Products` | `products_db` | 3 |
| 6 | `Anti_Gaspillage` | `waste_db` | 4 |
| 7 | `Chatbot_Nour` | `chatbot_db` | 2 |
