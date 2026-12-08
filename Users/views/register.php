<?php $pageTitle = 'Inscription'; ?>
<main class="container" style="padding:3rem 1rem;max-width:480px;">
    <div class="card" style="padding:2rem;">
        <h2 style="margin-bottom:1rem;">Créer un compte</h2>
        <form id="register-form">
            <div class="form-group" style="margin-bottom:1rem;">
                <label>Nom complet</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom:1rem;">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom:1rem;">
                <label>Mot de passe (6+ caractères)</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
            </div>
            <div class="form-group" style="margin-bottom:1.25rem;">
                <label>Langue préférée</label>
                <select name="language" class="form-control">
                    <option value="fr">Français</option>
                    <option value="en">English</option>
                    <option value="ar">العربية</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">S'inscrire</button>
        </form>
    </div>
</main>
<script>
document.getElementById('register-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const res = await ApiClient.post('index.php?api=register', Object.fromEntries(fd));
    if (res.success) {
        window.location.href = 'index.php?page=profile';
    } else {
        NutriTunsi.showToast(res.message || 'Erreur', 'error');
    }
});
</script>
