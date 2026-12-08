<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/MealPlanModel.php';
require_once __DIR__ . '/controllers/MealPlannerController.php';

use App\Controllers\MealPlannerController;

$controller = new MealPlannerController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
