<?php $pageTitle = 'Calendrier Saisonnier'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h1>Calendrier Saisonnier Tunisien</h1>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem;margin-top:1.5rem;">
        <?php foreach ($seasonal as $s): ?>
        <div class="card" style="padding:1.25rem;">
            <span class="badge" style="background:#f0fdf4;color:#23834F;padding:0.2rem 0.6rem;border-radius:999px;"><?php echo htmlspecialchars(ucfirst($s['season'])); ?></span>
            <h3 style="margin:0.5rem 0;"><?php echo htmlspecialchars($s['name_fr']); ?></h3>
            <p style="font-size:0.9rem;color:#52606d;"><?php echo htmlspecialchars($s['eco_tip'] ?? ''); ?></p>
            <?php if (!empty($s['recommended_recipe_title'])): ?>
                <p style="font-size:0.85rem;color:#174C35;margin-top:0.5rem;"><strong>Idée recette :</strong> <?php echo htmlspecialchars($s['recommended_recipe_title']); ?></p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</main>
