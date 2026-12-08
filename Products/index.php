<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/ProductModel.php';
require_once __DIR__ . '/controllers/ProductsController.php';

use App\Controllers\ProductsController;

$controller = new ProductsController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
