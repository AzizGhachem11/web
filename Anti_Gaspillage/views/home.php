<?php $pageTitle = 'Paniers Anti-Gaspi'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;margin-bottom:1.5rem;">
        <h1>Paniers Anti-Gaspillage</h1>
        <form method="GET" action="index.php" style="display:flex;gap:0.5rem;">
            <input type="text" name="city" class="form-control" placeholder="Ville (ex: Tunis, Ariana)" value="<?php echo htmlspecialchars($city ?? ''); ?>">
            <button class="btn btn-primary" type="submit">Filtrer</button>
        </form>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:1.5rem;">
        <?php foreach ($offers as $o): ?>
        <article class="card" style="overflow:hidden;">
            <img src="<?php echo htmlspecialchars($o['image_url'] ?: 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80'); ?>" alt="" style="width:100%;height:175px;object-fit:cover;">
            <div style="padding:1.25rem;">
                <span class="badge" style="background:#fef3c7;color:#92400e;padding:0.2rem 0.6rem;border-radius:999px;font-size:0.78rem;"><?php echo htmlspecialchars($o['city']); ?> • <?php echo (int)$o['quantity_available']; ?> restant(s)</span>
                <h3 style="margin:0.5rem 0;"><?php echo htmlspecialchars($o['title']); ?></h3>
                <p style="font-size:0.85rem;color:#52606d;"><?php echo htmlspecialchars($o['store_name'] . ' — ' . $o['address']); ?></p>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:1rem;">
                    <span><del style="color:#94a3b8;"><?php echo htmlspecialchars($o['original_price_dt']); ?> DT</del> <strong style="color:#23834F;"><?php echo htmlspecialchars($o['discounted_price_dt']); ?> DT</strong></span>
                    <button class="btn btn-sm btn-primary" onclick="reserveOffer(<?php echo (int)$o['id']; ?>)">Réserver</button>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>
<script>
async function reserveOffer(id) {
    const name = prompt('Votre nom pour la réservation :', 'Mehdi Ben Amor');
    if (!name) return;
    const res = await ApiClient.post('index.php?api=reserve', { offer_id: id, customer_name: name, quantity: 1 });
    if (res.success) {
        alert(res.message);
        location.reload();
    } else {
        NutriTunsi.showToast(res.message || 'Erreur', 'error');
    }
}
</script>
