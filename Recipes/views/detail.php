<?php $pageTitle = $recipe['title_fr'] ?? 'Détail Recette'; ?>
<main class="container" style="padding:2.5rem 1rem;">
<?php if (!$recipe): ?>
    <div class="card" style="padding:2rem;"><p>Recette introuvable.</p><a href="index.php" class="btn btn-primary">Retour</a></div>
<?php else: ?>
    <div class="card" style="padding:2rem;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:1rem;">
            <div>
                <span class="badge" style="background:#e8f5e9;color:#174C35;padding:0.25rem 0.7rem;border-radius:999px;"><?php echo htmlspecialchars($recipe['category_fr']); ?></span>
                <h1 style="font-family:'Playfair Display',serif;margin-top:0.5rem;"><?php echo htmlspecialchars($recipe['title_fr']); ?></h1>
                <p style="color:#52606d;">Par <strong><?php echo htmlspecialchars($recipe['author_name']); ?></strong> • ⭐ <?php echo htmlspecialchars((string)$recipe['rating']); ?> (<?php echo (int)$recipe['reviews_count']; ?> avis)</p>
            </div>
            <button class="btn btn-outline" onclick="toggleFav(<?php echo (int)$recipe['id']; ?>)">❤️ Favori</button>
        </div>
        <p style="margin:1rem 0;"><?php echo htmlspecialchars($recipe['description_fr']); ?></p>
        <?php if (!empty($recipe['allergens'])): ?>
            <p style="color:#b91c1c;font-size:0.9rem;"><strong>Allergènes :</strong> <?php echo htmlspecialchars(implode(', ', array_column($recipe['allergens'], 'name_fr'))); ?></p>
        <?php endif; ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:1.5rem;">
            <div>
                <h3>Ingrédients</h3>
                <ul>
                    <?php foreach ($recipe['ingredients'] as $ing): ?>
                        <li><?php echo htmlspecialchars($ing['quantity'] . ' ' . $ing['unit'] . ' — ' . $ing['name_fr']); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h3>Préparation</h3>
                <ol>
                    <?php $steps = json_decode($recipe['instructions_json'], true) ?: []; foreach ($steps as $st): ?>
                        <li style="margin-bottom:0.5rem;"><?php echo htmlspecialchars($st['fr'] ?? ''); ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
        <hr style="margin:2rem 0;">
        <h3>Avis & Commentaires</h3>
        <form id="review-form" style="display:grid;gap:0.75rem;max-width:500px;margin:1rem 0 1.5rem;">
            <input type="hidden" name="recipe_id" value="<?php echo (int)$recipe['id']; ?>">
            <input type="text" name="reviewer_name" class="form-control" placeholder="Votre nom" required>
            <select name="rating" class="form-control"><option value="5">5 étoiles</option><option value="4">4 étoiles</option><option value="3">3 étoiles</option></select>
            <textarea name="comment" class="form-control" placeholder="Votre avis..." required></textarea>
            <button class="btn btn-primary" type="submit">Publier l'avis</button>
        </form>
        <?php foreach ($recipe['reviews'] as $rev): ?>
            <div style="padding:0.75rem;background:#F8FAF6;border-radius:10px;margin-bottom:0.75rem;">
                <strong><?php echo htmlspecialchars($rev['reviewer_name']); ?></strong> — ⭐ <?php echo (int)$rev['rating']; ?>/5
                <p style="margin:0.25rem 0 0;"><?php echo htmlspecialchars($rev['comment']); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</main>
<script>
async function toggleFav(id) {
    const res = await ApiClient.post('index.php?api=favorite', { recipe_id: id });
    NutriTunsi.showToast(res.message || 'OK', res.success ? 'success' : 'error');
}
document.getElementById('review-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await ApiClient.post('index.php?api=review', Object.fromEntries(new FormData(e.target)));
    if (res.success) location.reload();
    else NutriTunsi.showToast(res.message || 'Erreur', 'error');
});
</script>
