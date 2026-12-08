<?php $pageTitle = 'Administration Comptes'; ?>
<main class="container" style="padding:2.5rem 1rem;">
    <h2>Administration des Utilisateurs & Signalements</h2>
    <div class="card" style="padding:1.5rem;margin-top:1rem;overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;">
            <thead><tr style="text-align:left;border-bottom:2px solid #e2e8f0;"><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th></tr></thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td><?php echo (int)$u['id']; ?></td>
                    <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td><?php echo htmlspecialchars($u['label_fr']); ?></td>
                    <td>
                        <select onchange="updateStatus(<?php echo (int)$u['id']; ?>, this.value)">
                            <?php foreach (['active','inactive','banned','pending'] as $st): ?>
                                <option value="<?php echo $st; ?>" <?php echo $u['status'] === $st ? 'selected' : ''; ?>><?php echo $st; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<script>
async function updateStatus(id, status) {
    const res = await ApiClient.post('index.php?api=admin-status', { id, status });
    NutriTunsi.showToast(res.message || 'Statut mis à jour', res.success ? 'success' : 'error');
}
</script>
