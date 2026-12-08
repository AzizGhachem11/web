<?php $pageTitle = 'Accueil Comptes'; ?>
<main class="container" style="padding:3rem 1rem;">
    <section class="hero-card" style="background:linear-gradient(135deg,#174C35,#23834F);color:#fff;padding:2.5rem;border-radius:20px;margin-bottom:2rem;">
        <h1 style="font-family:'Playfair Display',serif;font-size:2.2rem;margin-bottom:0.75rem;">NutriTunsi — Gestion des Comptes & Administration</h1>
        <p style="opacity:0.92;max-width:650px;margin-bottom:1.5rem;">Application MVC autonome dédiée aux comptes utilisateurs, rôles, préférences linguistiques (FR/EN/AR), notifications et modération (`users_db`).</p>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;">
            <a href="index.php?page=login" class="btn btn-fresh">Connexion</a>
            <a href="index.php?page=register" class="btn btn-outline" style="color:#fff;border-color:#fff;">Créer un compte</a>
            <?php if (!empty($user)): ?>
                <a href="index.php?page=profile" class="btn btn-fresh">Mon Profil</a>
            <?php endif; ?>
        </div>
    </section>
</main>
