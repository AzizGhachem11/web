-- ==============================================================================
-- NutriTunsi - Users Seed Data (users_db)
-- ==============================================================================

USE `users_db`;

INSERT INTO roles (id, name, label_fr, description) VALUES
(1, 'admin', 'Administrateur', 'Accès complet au panneau de gestion, modération et configurations système'),
(2, 'user', 'Consommateur', 'Utilisateur standard : favoris, frigo, planificateur et réservations anti-gaspi'),
(3, 'producer', 'Producteur Partenaire', 'Agriculteurs et artisans du terroir tunisien'),
(4, 'moderator', 'Modérateur', 'Gestion des avis et modération des offres');

INSERT INTO users (id, role_id, email, password_hash, full_name, avatar_url, bio, status, created_at) VALUES
(1, 1, 'admin@nutritunsi.tn', '$2y$10$Y7z4Tp1WmugjVdCVsxsSyeYdOesM.26ngyR245Uq21IPI/g297F4.', 'Dr. Amira Trabelsi', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80', 'Docteure en Nutrition & Coordinatrice Générale NutriTunsi', 'active', '2024-01-10 09:00:00'),
(2, 2, 'user@nutritunsi.tn', '$2y$10$G5Yk7HFPbCIU3N7gkL5XgeaWDm2wvjmMnNpLHv7ATHx9gkdf9bEfy', 'Mehdi Ben Amor', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80', 'Sportif amateur de course à pied & passionné de terroir tunisien', 'active', '2024-03-15 14:30:00'),
(3, 3, 'producer@nutritunsi.tn', '$2y$10$jn/WdOZV1Io.Yy0OyVvdmuTvnCju4u4Lh.pl1ef/cIbMlhyNndmgu', 'Youssef Belhadj', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80', 'Agriculteur Bio certifié & Oléiculteur à Téboursouk', 'active', '2024-02-01 11:15:00');

INSERT INTO user_preferences (id, user_id, language, dietary_preference, notifications_enabled, weekly_budget_limit_dt) VALUES
(1, 1, 'fr', 'balanced', TRUE, 200.00),
(2, 2, 'fr', 'high-protein', TRUE, 120.00),
(3, 3, 'fr', 'organic', TRUE, 150.00);

INSERT INTO notifications (id, user_id, type, title, message, link, is_read) VALUES
(1, 2, 'warning', 'Alerte Péremption Imminente !', 'Votre pain rassis et vos œufs doivent être consommés dans les prochaines 48 heures. Pensez au Lablabi !', 'inventory.php', FALSE),
(2, 2, 'success', 'Défi Éco Validé 🎉', 'Félicitations ! Vous avez complété avec succès le défi "Semaine Pain Zéro Perte" (+100 pts).', 'waste.php', FALSE),
(3, 2, 'info', 'Panier Anti-Gaspi Disponible', 'Une cagette primeur vient d\'être mise en ligne à proximité de Lafayette à -65%.', 'waste.php', TRUE);
