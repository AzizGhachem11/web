# NutriTunsi — Known Issues & Limitations

1. **Live Runtime Execution Not Verified on Build Host:** PHP and MySQL are not installed on the current Windows host, so live HTTP/MySQL tests are marked `NOT TESTED` in `TEST_REPORT.md` and should be executed on target XAMPP/Laragon/LAMP hosting.
2. **Chatbot Nour Local Knowledge:** Because `Chatbot_Nour` is decoupled from `recipes_db` and `inventory_db`, Nour answers using Gemini (when `GEMINI_API_KEY` is configured in `.env`) or its local fallback prompt rather than querying live recipes/pantry tables.
3. **Demo Seed Credentials:** Seeded user passwords in `Users/database/seed.sql` match the original `wb/database/seeds.sql` hashes (`admin123`, `user123`, `producer123`) for local testing only—change them before any production deployment.
