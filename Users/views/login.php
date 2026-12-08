<?php $pageTitle = 'Connexion'; ?>
<main class="container" style="padding:3rem 1rem;max-width:480px;">
    <div class="card" style="padding:2rem;">
        <h2 style="margin-bottom:1rem;">Connexion</h2>
        <p style="font-size:0.85rem;color:#52606d;margin-bottom:1.25rem;">Comptes seed: <code>admin@nutritunsi.tn</code> / <code>admin123</code> ou <code>user@nutritunsi.tn</code> / <code>user123</code></p>
        <form id="login-form">
            <div class="form-group" style="margin-bottom:1rem;">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom:1.25rem;">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Se connecter</button>
        </form>
    </div>
</main>
<script>
document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const res = await ApiClient.post('index.php?api=login', Object.fromEntries(fd));
    if (res.success) {
        window.location.href = 'index.php?page=profile';
    } else {
        NutriTunsi.showToast(res.message || 'Erreur de connexion', 'error');
    }
});
</script>
