<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/UserModel.php';
require_once __DIR__ . '/controllers/UsersController.php';

use App\Controllers\UsersController;

$controller = new UsersController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
