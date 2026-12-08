# NutriTunsi — Installation Guide

Each of the 7 applications installs independently:

1. Start MySQL 5.7+ / 8.0+ / MariaDB 10.3+ and PHP 8.1+ (with `pdo_mysql`, `mbstring`, `json`, `curl`).
2. For each app (`Users`, `Recipes`, `Inventory`, `Meal_Planner`, `Products`, `Anti_Gaspillage`, `Chatbot_Nour`):
   - Import `schema.sql` (creates the app's database automatically).
   - Import `seed.sql` (if non-empty).
   - Copy `.env.example` to `.env` and update `DB_USER` / `DB_PASS` (and `GEMINI_API_KEY` for `Chatbot_Nour`).
   - Run `php -S localhost:800X` inside the app folder (e.g., `8001`..`8007`) and open `http://localhost:800X/index.php`.
