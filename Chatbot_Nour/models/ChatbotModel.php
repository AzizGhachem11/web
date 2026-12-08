<?php
namespace App\Models;

use App\Core\Database;
use App\Core\Env;
use PDO;

class ChatbotModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getOrCreateConversation(string $sessionId): int {
        $stmt = $this->db->prepare("SELECT id FROM ai_conversations WHERE session_id = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$sessionId]);
        if ($row = $stmt->fetch()) {
            return (int)$row['id'];
        }
        $ins = $this->db->prepare("INSERT INTO ai_conversations (user_id, session_id, title) VALUES (NULL, ?, 'Discussion avec Nour')");
        $ins->execute([$sessionId]);
        return (int)$this->db->lastInsertId();
    }

    public function getMessages(int $convId): array {
        $stmt = $this->db->prepare("SELECT * FROM ai_messages WHERE conversation_id = ? ORDER BY id ASC");
        $stmt->execute([$convId]);
        return $stmt->fetchAll();
    }

    public function addMessage(int $convId, string $role, string $text): void {
        $stmt = $this->db->prepare("INSERT INTO ai_messages (conversation_id, sender_role, message_text) VALUES (?, ?, ?)");
        $stmt->execute([$convId, $role, $text]);
    }

    public function askNour(string $sessionId, string $prompt, string $lang = 'fr'): array {
        $convId = $this->getOrCreateConversation($sessionId);
        $this->addMessage($convId, 'user', $prompt);

        $apiKey = Env::get('GEMINI_API_KEY', '');
        $model = Env::get('GEMINI_MODEL', 'gemini-2.5-flash');
        $systemPrompt = "Tu es Nour, coach nutritionnel tunisien bienveillant de NutriTunsi. Réponds dans la langue demandée ({$lang}) avec des conseils pratiques sur la cuisine tunisienne saine et l'anti-gaspillage.";

        $reply = '';
        if ($apiKey !== '' && $apiKey !== 'your_gemini_api_key_here' && function_exists('curl_init')) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);
            $payload = json_encode([
                'systemInstruction' => ['parts' => [['text' => $systemPrompt]]],
                'contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]]
            ]);
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_TIMEOUT => 20
            ]);
            $res = curl_exec($ch);
            curl_close($ch);
            if ($res) {
                $json = json_decode($res, true);
                $reply = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
            }
        }

        if ($reply === '') {
            $reply = "Bonjour ! Je suis Nour. (Mode local sans clé GEMINI_API_KEY configurée dans .env). Pour votre question « {$prompt} », privilégiez l'huile d'olive vierge extra, les légumineuses tunisiennes (pois chiches, lentilles) et les légumes de saison !";
        }

        $this->addMessage($convId, 'assistant', $reply);
        return ['conversation_id' => $convId, 'reply' => $reply];
    }
}
