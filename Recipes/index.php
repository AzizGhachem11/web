<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/models/RecipeModel.php';
require_once __DIR__ . '/controllers/RecipesController.php';

use App\Controllers\RecipesController;

$controller = new RecipesController();
if (isset($_GET['api'])) {
    $controller->handleApi((string)$_GET['api']);
} else {
    $controller->handlePage((string)($_GET['page'] ?? 'home'));
}
