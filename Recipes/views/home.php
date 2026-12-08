<?php $pageTitle = 'Recettes Tunisiennes'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
        <h1 style="font-family:'Playfair Display',serif;">Recettes du Terroir Tunisien</h1>
        <form method="GET" action="index.php" style="display:flex;gap:0.5rem;flex-wrap:wrap;">
            <input type="hidden" name="page" value="home">
            <input type="text" name="q" class="form-control" placeholder="Rechercher..." value="<?php echo htmlspecialchars($q ?? ''); ?>">
            <select name="cat" class="form-control">
                <option value="0">Toutes catégories</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?php echo (int)$c['id']; ?>" <?php echo ($cat ?? 0) === (int)$c['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name_fr']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary" type="submit">Filtrer</button>
        </form>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:1.5rem;">
        <?php foreach ($recipes as $r): ?>
        <article class="card" style="overflow:hidden;display:flex;flex-direction:column;">
            <img src="<?php echo htmlspecialchars($r['image_url'] ?: 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&fit=crop&w=800&q=80'); ?>" alt="" style="width:100%;height:190px;object-fit:cover;">
            <div style="padding:1.25rem;flex:1;display:flex;flex-direction:column;">
                <span class="badge" style="align-self:flex-start;background:#e8f5e9;color:#174C35;padding:0.25rem 0.6rem;border-radius:999px;font-size:0.78rem;"><?php echo htmlspecialchars($r['category_fr']); ?></span>
                <h3 style="margin:0.6rem 0 0.4rem;"><?php echo htmlspecialchars($r['title_fr']); ?></h3>
                <p style="font-size:0.9rem;color:#52606d;flex:1;"><?php echo htmlspecialchars($r['description_fr']); ?></p>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1rem;font-size:0.85rem;">
                    <span>⭐ <?php echo htmlspecialchars((string)$r['rating']); ?> • <?php echo (int)$r['prep_time_min'] + (int)$r['cook_time_min']; ?> min</span>
                    <a href="index.php?page=detail&id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-primary">Voir</a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>
