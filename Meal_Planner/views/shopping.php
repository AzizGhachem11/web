<?php $pageTitle = 'Liste de Courses'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
        <h1>Liste de Courses</h1>
        <button class="btn btn-fresh" onclick="genShopping()">Générer depuis le planning</button>
    </div>
    <div class="card" style="padding:1.5rem;margin-top:1.25rem;">
        <form id="shop-form" style="display:flex;gap:0.5rem;margin-bottom:1.25rem;">
            <input type="text" name="item_name" class="form-control" placeholder="Nouvel article..." required>
            <input type="number" step="0.1" name="quantity" class="form-control" value="1" style="max-width:100px;">
            <input type="text" name="unit" class="form-control" value="kg" style="max-width:90px;">
            <button class="btn btn-primary" type="submit">Ajouter</button>
        </form>
        <ul style="list-style:none;padding:0;display:grid;gap:0.5rem;">
            <?php foreach ($items as $it): ?>
            <li style="display:flex;align-items:center;gap:0.75rem;padding:0.65rem;background:#F8FAF6;border-radius:8px;">
                <input type="checkbox" <?php echo $it['is_purchased'] ? 'checked' : ''; ?> onchange="toggleShop(<?php echo (int)$it['id']; ?>)">
                <span style="<?php echo $it['is_purchased'] ? 'text-decoration:line-through;opacity:0.6;' : ''; ?>">
                    <?php echo htmlspecialchars($it['item_name'] . ' (' . $it['quantity'] . ' ' . $it['unit'] . ')'); ?>
                </span>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</main>
<script>
document.getElementById('shop-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await ApiClient.post('index.php?api=add-shopping', Object.fromEntries(new FormData(e.target)));
    if (res.success) location.reload();
});
async function toggleShop(id) {
    await ApiClient.post('index.php?api=toggle-shopping', { id });
    location.reload();
}
async function genShopping() {
    const res = await ApiClient.post('index.php?api=generate-shopping', {});
    if (res.success) location.reload();
}
</script>
