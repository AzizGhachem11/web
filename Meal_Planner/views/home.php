<?php $pageTitle = 'Planificateur de Repas'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h1><?php echo htmlspecialchars($plan['title'] ?? 'Mon Planning Hebdomadaire'); ?></h1>
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;margin-top:1.25rem;">
        <div class="card" style="padding:1.5rem;">
            <h3>Ajouter un repas</h3>
            <form id="meal-form" style="display:grid;gap:0.75rem;margin-top:1rem;">
                <input type="hidden" name="meal_plan_id" value="<?php echo (int)($plan['id'] ?? 1); ?>">
                <select name="day_of_week" class="form-control">
                    <option value="monday">Lundi</option><option value="tuesday">Mardi</option><option value="wednesday">Mercredi</option>
                    <option value="thursday">Jeudi</option><option value="friday">Vendredi</option><option value="saturday">Samedi</option><option value="sunday">Dimanche</option>
                </select>
                <select name="meal_slot" class="form-control">
                    <option value="breakfast">Petit-déjeuner</option><option value="lunch">Déjeuner</option><option value="dinner">Dîner</option><option value="snack">Collation</option>
                </select>
                <input type="text" name="custom_meal_title" class="form-control" placeholder="Nom du plat" required>
                <input type="number" name="calories" class="form-control" value="420" placeholder="Calories">
                <input type="text" name="notes" class="form-control" placeholder="Notes">
                <button class="btn btn-primary" type="submit">Ajouter</button>
            </form>
        </div>
        <div class="card" style="padding:1.5rem;">
            <h3>Repas planifiés (Snapshots locaux)</h3>
            <div style="display:grid;gap:0.75rem;margin-top:1rem;">
                <?php foreach ($items as $it): ?>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:0.85rem;background:#F8FAF6;border-radius:10px;">
                    <div>
                        <strong><?php echo htmlspecialchars(ucfirst($it['day_of_week']) . ' • ' . ucfirst($it['meal_slot'])); ?></strong> — <?php echo htmlspecialchars($it['custom_meal_title']); ?>
                        <div style="font-size:0.85rem;color:#52606d;"><?php echo (int)$it['calories']; ?> kcal • <?php echo htmlspecialchars($it['notes'] ?? ''); ?></div>
                    </div>
                    <button class="btn btn-sm btn-outline" onclick="delMeal(<?php echo (int)$it['id']; ?>)">Retirer</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>
<script>
document.getElementById('meal-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await ApiClient.post('index.php?api=add-meal', Object.fromEntries(new FormData(e.target)));
    if (res.success) location.reload();
});
async function delMeal(id) {
    const res = await ApiClient.post('index.php?api=delete-meal', { id });
    if (res.success) location.reload();
}
</script>
