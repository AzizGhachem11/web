# NutriTunsi — Final Separated Solution

This deliverable separates the monolithic `wb/` NutriTunsi application into **7 independent PHP/MySQL MVC applications**, each containing **only 3 folders** (`controllers/`, `models/`, `views/`) + `config.php` (`index.php`, `schema.sql`, `seed.sql`, `.env.example`, `README.md`):

1. `Users/` (`users_db`)
2. `Recipes/` (`recipes_db`)
3. `Inventory/` (`inventory_db`)
4. `Meal_Planner/` (`meal_planner_db`)
5. `Products/` (`products_db`)
6. `Anti_Gaspillage/` (`waste_db`)
7. `Chatbot_Nour/` (`chatbot_db`)

See `DOCUMENTATION/INSTALLATION_GUIDE.md` for per-app setup and `DOCUMENTATION/TEST_REPORT.md` for verification status.
