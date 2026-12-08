<?php $pageTitle = 'Producteurs Partenaires'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h1>Nos Producteurs du Terroir</h1>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:1.25rem;margin-top:1.5rem;">
        <?php foreach ($producers as $pr): ?>
        <div class="card" style="padding:1.25rem;">
            <h3><?php echo htmlspecialchars($pr['business_name']); ?></h3>
            <p style="font-size:0.85rem;color:#23834F;font-weight:600;"><?php echo htmlspecialchars($pr['city'] . ', ' . $pr['region']); ?></p>
            <p style="font-size:0.9rem;color:#52606d;"><?php echo htmlspecialchars($pr['description'] ?? ''); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</main>
