<?php $pageTitle = 'Mes Favoris'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h1>Mes Recettes Favorites</h1>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;margin-top:1.5rem;">
        <?php if (empty($recipes)): ?>
            <p>Aucun favori enregistré.</p>
        <?php else: foreach ($recipes as $r): ?>
            <div class="card" style="padding:1.25rem;">
                <h3><?php echo htmlspecialchars($r['title_fr']); ?></h3>
                <p style="font-size:0.9rem;color:#52606d;"><?php echo htmlspecialchars($r['description_fr']); ?></p>
                <a href="index.php?page=detail&id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-primary">Ouvrir</a>
            </div>
        <?php endforeach; endif; ?>
    </div>
</main>
