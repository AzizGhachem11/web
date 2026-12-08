<?php $pageTitle = 'Assistant Nutritionnel Nour'; ?>
<main class="container" style="padding:2.5rem 1rem;max-width:820px;">
    <div class="card" style="padding:1.75rem;">
        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.25rem;">
            <img src="views/assets/images/nour-avatar.svg" alt="Nour" style="width:52px;height:52px;border-radius:50%;">
            <div>
                <h1 style="margin:0;font-size:1.5rem;">Nour — Coach Nutritionnel IA</h1>
                <p style="margin:0;font-size:0.88rem;color:#52606d;">Application autonome (`chatbot_db`) • Clé Gemini gérée côté serveur uniquement</p>
            </div>
        </div>
        <div id="chat-box" style="height:360px;overflow-y:auto;background:#F8FAF6;border-radius:12px;padding:1rem;display:flex;flex-direction:column;gap:0.75rem;margin-bottom:1rem;">
            <?php if (empty($messages)): ?>
                <div style="background:#fff;padding:0.85rem 1rem;border-radius:10px;max-width:80%;">
                    <strong>Nour :</strong> Marhba ! Posez-moi vos questions sur la nutrition tunisienne, l'équilibre alimentaire ou l'anti-gaspillage.
                </div>
            <?php else: foreach ($messages as $m): ?>
                <div style="background:<?php echo $m['sender_role'] === 'user' ? '#174C35;color:#fff;align-self:flex-end;' : '#fff;'; ?>padding:0.85rem 1rem;border-radius:10px;max-width:80%;">
                    <?php echo nl2br(htmlspecialchars($m['message_text'])); ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
        <form id="chat-form" style="display:flex;gap:0.5rem;">
            <input type="text" id="chat-input" class="form-control" placeholder="Écrivez votre question à Nour..." required>
            <button class="btn btn-primary" type="submit">Envoyer</button>
        </form>
    </div>
</main>
<script>
const chatBox = document.getElementById('chat-box');
document.getElementById('chat-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const input = document.getElementById('chat-input');
    const text = input.value.trim();
    if (!text) return;
    input.value = '';
    const uDiv = document.createElement('div');
    uDiv.style.cssText = 'background:#174C35;color:#fff;align-self:flex-end;padding:0.85rem 1rem;border-radius:10px;max-width:80%;';
    uDiv.textContent = text;
    chatBox.appendChild(uDiv);
    chatBox.scrollTop = chatBox.scrollHeight;

    const lang = localStorage.getItem('nutritunsi_lang') || 'fr';
    const res = await ApiClient.post('index.php?api=ask', { prompt: text, lang });
    const aDiv = document.createElement('div');
    aDiv.style.cssText = 'background:#fff;padding:0.85rem 1rem;border-radius:10px;max-width:80%;';
    aDiv.textContent = res.success ? res.data.reply : (res.message || 'Erreur serveur');
    chatBox.appendChild(aDiv);
    chatBox.scrollTop = chatBox.scrollHeight;
});
</script>
