<?php $pageTitle = 'Mon Profil'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;">
        <div class="card" style="padding:1.75rem;">
            <h2>Mon Profil (<?php echo htmlspecialchars($profile['role_label'] ?? ''); ?>)</h2>
            <form id="profile-form" style="margin-top:1rem;">
                <div class="form-group" style="margin-bottom:1rem;">
                    <label>Nom complet</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($profile['full_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="form-group" style="margin-bottom:1rem;">
                    <label>Bio</label>
                    <textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($profile['bio'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="form-group" style="margin-bottom:1rem;">
                    <label>Langue</label>
                    <select name="language" class="form-control">
                        <?php foreach (['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'] as $k => $lbl): ?>
                            <option value="<?php echo $k; ?>" <?php echo ($profile['language'] ?? 'fr') === $k ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" style="margin-bottom:1rem;">
                    <label>Préférence alimentaire</label>
                    <input type="text" name="dietary_preference" class="form-control" value="<?php echo htmlspecialchars($profile['dietary_preference'] ?? 'balanced', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div style="display:flex;gap:0.75rem;">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <button type="button" id="logout-btn" class="btn btn-outline">Déconnexion</button>
                </div>
            </form>
        </div>
        <div class="card" style="padding:1.75rem;">
            <h3>Notifications</h3>
            <ul style="list-style:none;padding:0;margin-top:1rem;display:flex;flex-direction:column;gap:0.75rem;">
                <?php if (empty($notifications)): ?>
                    <li>Aucune notification.</li>
                <?php else: foreach ($notifications as $n): ?>
                    <li style="padding:0.75rem;border-radius:10px;background:#F8FAF6;border-left:4px solid #23834F;">
                        <strong><?php echo htmlspecialchars($n['title']); ?></strong>
                        <p style="margin:0.25rem 0 0;font-size:0.9rem;"><?php echo htmlspecialchars($n['message']); ?></p>
                    </li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>
</main>
<script>
document.getElementById('profile-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const res = await ApiClient.post('index.php?api=update-profile', Object.fromEntries(new FormData(e.target)));
    NutriTunsi.showToast(res.message || 'Mis à jour', res.success ? 'success' : 'error');
});
document.getElementById('logout-btn').addEventListener('click', async () => {
    await ApiClient.post('index.php?api=logout', {});
    window.location.href = 'index.php?page=login';
});
</script>
