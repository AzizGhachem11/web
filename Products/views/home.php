<?php $pageTitle = 'Produits du Terroir'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
        <h1>Produits du Terroir Tunisien</h1>
        <form method="GET" action="index.php" style="display:flex;gap:0.5rem;">
            <input type="text" name="region" class="form-control" placeholder="Région (ex: Béja, Tozeur)" value="<?php echo htmlspecialchars($region ?? ''); ?>">
            <button class="btn btn-primary" type="submit">Filtrer</button>
        </form>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;">
        <?php foreach ($products as $p): ?>
        <article class="card" style="overflow:hidden;">
            <img src="<?php echo htmlspecialchars($p['image_url'] ?: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?auto=format&fit=crop&w=600&q=80'); ?>" alt="" style="width:100%;height:180px;object-fit:cover;">
            <div style="padding:1.25rem;">
                <span class="badge" style="background:#e8f5e9;color:#174C35;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.78rem;"><?php echo htmlspecialchars($p['origin_region']); ?></span>
                <h3 style="margin:0.5rem 0;"><?php echo htmlspecialchars($p['title_fr']); ?></h3>
                <p style="font-size:0.88rem;color:#52606d;"><?php echo htmlspecialchars($p['description_fr']); ?></p>
                <div style="display:flex;justify-content:space-between;margin-top:0.85rem;font-weight:700;color:#174C35;">
                    <span><?php echo htmlspecialchars($p['price_dt'] . ' DT / ' . $p['unit_label']); ?></span>
                    <span style="font-weight:400;font-size:0.85rem;"><?php echo htmlspecialchars($p['producer_name']); ?></span>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>
