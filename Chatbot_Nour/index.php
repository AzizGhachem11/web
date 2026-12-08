<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/ChatbotModel.php';
require_once __DIR__ . '/controllers/ChatbotController.php';

use App\Controllers\ChatbotController;

$controller = new ChatbotController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
