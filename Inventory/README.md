# NutriTunsi — Inventory (3-Folder MVC + config.php)

- **Database:** `inventory_db`
- **Structure:** `controllers/`, `models/`, `views/` (with `views/assets/`), `config.php`, `index.php`, `schema.sql`, `seed.sql`

## Setup
1. Import `schema.sql` and `seed.sql` into MySQL (`inventory_db`).
2. Copy `.env.example` to `.env` and configure DB credentials.
3. Run `php -S localhost:8000` and open `http://localhost:8000/index.php`.
