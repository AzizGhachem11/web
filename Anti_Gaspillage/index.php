<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/WasteModel.php';
require_once __DIR__ . '/controllers/WasteController.php';

use App\Controllers\WasteController;

$controller = new WasteController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
