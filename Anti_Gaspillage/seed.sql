-- ==============================================================================
-- NutriTunsi - Anti_Gaspillage Seed Data (waste_db)
-- ==============================================================================

USE `waste_db`;

INSERT INTO waste_offers (id, merchant_ref, merchant_name, title, store_name, address, city, category, original_price_dt, discounted_price_dt, quantity_available, pickup_time_start, pickup_time_end, pickup_date, image_url, description, status) VALUES
(1, 1, 'Dr. Amira Trabelsi', 'Panier Boulangerie Artisanale - Pains & Viennoiseries', 'Boulangerie L\'Épi d\'Or', '12 Avenue Habib Bourguiba', 'Tunis', 'boulangerie', 18.00, 6.00, 3, '18:30:00', '20:00:00', CURDATE(), 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80', 'Assortiment de pains complets, baguettes traditionnelles et viennoiseries du jour encore croustillantes.', 'available'),
(2, 1, 'Dr. Amira Trabelsi', 'Cagette Primeur - Légumes & Fruits Maraîchers', 'Marché Frais Lafayette', '45 Rue de Palestine', 'Tunis', 'primeur', 22.00, 7.50, 4, '17:45:00', '19:30:00', CURDATE(), 'https://images.unsplash.com/photo-1610348725531-843dff563e2c?auto=format&fit=crop&w=600&q=80', 'Tomates bien mûres parfaites pour sauce ou Ojja, courgettes fraîches et blettes du terroir.', 'available'),
(3, 1, 'Dr. Amira Trabelsi', 'Box Poissonnerie Côtière - Filets & Poissons du Jour', 'Pêcherie La Goulette Bleue', 'Port de pêche de La Goulette', 'La Goulette', 'poissonnerie', 35.00, 14.00, 2, '18:00:00', '19:15:00', CURDATE(), 'https://images.unsplash.com/photo-1534483509719-3feaee7c30da?auto=format&fit=crop&w=600&q=80', 'Petits poissons de roche et découpes fraîches pour bouillon parfumé ou couscous.', 'available'),
(4, 1, 'Dr. Amira Trabelsi', 'Pâtisserie Tunisienne Légère du Jour', 'Maison Masmoudi', 'Ennasr 2', 'Ariana', 'patisserie', 25.00, 9.00, 1, '19:00:00', '20:30:00', CURDATE(), 'https://images.unsplash.com/photo-1579372786545-d24232daf58c?auto=format&fit=crop&w=600&q=80', 'Gâteaux traditionnels légers aux amandes et dattes de première qualité.', 'available'),
(5, 1, 'Dr. Amira Trabelsi', 'Panier Épicerie Fine Bio - Légumineuses & Vrac', 'Biomarché Menzah 6', 'Centre Makni', 'Tunis', 'epicerie', 20.00, 8.00, 5, '18:00:00', '20:00:00', CURDATE(), 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=600&q=80', 'Légumineuses sèches (lentilles, pois chiches) et flocons d\'avoine en DLUO proche.', 'available');

INSERT INTO challenges (id, code, title_fr, title_en, title_ar, description_fr, description_en, description_ar, badge_name, badge_icon, points, duration_days, is_active) VALUES
(1, 'pain-zero-perte', 'Semaine Pain Zéro Perte', 'Zero-Bread-Waste Week', 'أسبوع الخبز دون إهدار', 'Ne jetez plus aucun morceau de pain pendant 7 jours. Cuisinez-les en Lablabi ou faites-en de la chapelure.', 'Do not throw away any piece of bread for 7 days.', 'لا ترمِ أي قطعة خبز لمدة 7 أيام وحولها للبلابي أو بقسماط.', 'Sauveur du Pain Tunisien', 'wheat', 100, 7, TRUE),
(2, 'terroir-100-local', '100% Produits de Saison', '100% Seasonal Challenge', 'تحدي الموسمية 100%', 'Consommez exclusivement des fruits et légumes issus du calendrier saisonnier tunisien pendant une semaine.', 'Eat 100% seasonal local produce for a week.', 'استهلك خضار وغلال الموسم التونسي حصراً لمدة أسبوع.', 'Gardien du Terroir', 'sun', 150, 7, TRUE),
(3, 'bouillon-epluchures', 'Alchimiste des Épluchures', 'Peel Stock Alchemist', 'سيد مرق القشور', 'Collectez vos épluchures de légumes propres au congélateur et réalisez un bouillon maison parfumé.', 'Collect vegetable peels and brew a delicious homemade broth.', 'اجمع قشور الخضار النظيفة واصنع منها مرقاً منزلياً غنياً.', 'Alchimiste Éco', 'soup', 80, 5, TRUE),
(4, 'panier-sauve', 'Sauvetage Anti-Gaspi', 'Food Saver Hero', 'بطل إنقاذ الأغذية', 'Réservez et récupérez au moins un panier de surplus auprès d\'un commerce partenaire NutriTunsi.', 'Rescue at least one food surplus basket from a partner.', 'أنقذ سلة أطعمة فائضة واحدة على الأقل من متجر شريك.', 'Héros Zéro Gaspillage', 'shopping-bag', 120, 3, TRUE);

INSERT INTO user_challenges (id, user_ref, participant_name, challenge_id, progress_percent, is_completed, completed_at, points_earned) VALUES
(1, 2, 'Mehdi Ben Amor', 1, 100, TRUE, '2024-11-20 18:00:00', 100),
(2, 2, 'Mehdi Ben Amor', 2, 60, FALSE, NULL, 0),
(3, 2, 'Mehdi Ben Amor', 4, 100, TRUE, '2024-11-25 19:30:00', 120);
