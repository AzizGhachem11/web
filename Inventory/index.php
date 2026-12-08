<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/InventoryModel.php';
require_once __DIR__ . '/controllers/InventoryController.php';

use App\Controllers\InventoryController;

$controller = new InventoryController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
