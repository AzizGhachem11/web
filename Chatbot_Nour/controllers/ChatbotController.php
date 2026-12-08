<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\ChatbotModel;

class ChatbotController {
    private ChatbotModel $model;

    public function __construct() {
        $this->model = new ChatbotModel();
    }

    public function handlePage(string $page): void {
        $sid = session_id() ?: 'guest';
        $convId = $this->model->getOrCreateConversation($sid);
        $messages = $this->model->getMessages($convId);
        $activePage = 'home';
        require dirname(__DIR__) . '/views/partials/header.php';
        require dirname(__DIR__) . '/views/partials/navbar.php';
        require dirname(__DIR__) . '/views/home.php';
        require dirname(__DIR__) . '/views/partials/footer.php';
    }

    public function handleApi(string $action): void {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['_csrf_token'] ?? '');
            if (!Csrf::validateToken($token)) Response::error('Jeton CSRF invalide.', 403);
        }
        $sid = session_id() ?: 'guest';
        switch ($action) {
            case 'ask':
                $prompt = Validator::sanitizeString($input['prompt'] ?? '');
                if ($prompt === '') Response::error('Message vide.', 422);
                $lang = Validator::sanitizeString($input['lang'] ?? 'fr');
                $res = $this->model->askNour($sid, $prompt, $lang);
                Response::success($res);
            case 'history':
                $convId = $this->model->getOrCreateConversation($sid);
                Response::success(['messages' => $this->model->getMessages($convId)]);
            default:
                Response::error('Action inconnue.', 404);
        }
    }
}
