<?php $pageTitle = 'Ajouter une Recette'; ?>
<main class="container" style="padding:2.5rem 1rem;max-width:620px;">
    <div class="card" style="padding:2rem;">
        <h2>Ajouter une Recette</h2>
        <form id="create-recipe-form" style="display:grid;gap:1rem;margin-top:1rem;">
            <input type="text" name="title_fr" class="form-control" placeholder="Titre (FR)" required>
            <input type="text" name="title_en" class="form-control" placeholder="Titre (EN)">
            <input type="text" name="title_ar" class="form-control" placeholder="العنوان (AR)">
            <input type="text" name="author_name" class="form-control" placeholder="Nom du chef / auteur" required>
            <select name="category_id" class="form-control">
                <?php foreach ($categories as $c): ?>
                    <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['name_fr']); ?></option>
                <?php endforeach; ?>
            </select>
            <textarea name="description_fr" class="form-control" placeholder="Description..." required></textarea>
            <textarea name="instructions" class="form-control" placeholder="Étapes de préparation..." required></textarea>
            <button class="btn btn-primary" type="submit">Enregistrer la recette</button>
        </form>
    </div>
</main>
<script>
document.getElementById('create-recipe-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await ApiClient.post('index.php?api=create', Object.fromEntries(new FormData(e.target)));
    if (res.success) window.location.href = 'index.php?page=detail&id=' + res.data.id;
    else NutriTunsi.showToast(res.message || 'Erreur', 'error');
});
</script>
