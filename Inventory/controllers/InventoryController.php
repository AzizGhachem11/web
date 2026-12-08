<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Validator;
use App\Models\InventoryModel;

class InventoryController {
    private InventoryModel $model;

    public function __construct() {
        $this->model = new InventoryModel();
    }

    public function handlePage(string $page): void {
        $target = $page === 'match' ? 'match' : 'home';
        $data = $target === 'match'
            ? ['ideas' => $this->model->matchRecipes()]
            : ['items' => $this->model->listItems()];
        extract($data);
        $activePage = $target;
        require dirname(__DIR__) . '/views/partials/header.php';
        require dirname(__DIR__) . '/views/partials/navbar.php';
        require dirname(__DIR__) . "/views/{$target}.php";
        require dirname(__DIR__) . '/views/partials/footer.php';
    }

    public function handleApi(string $action): void {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'DELETE'], true)) {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['_csrf_token'] ?? '');
            if (!Csrf::validateToken($token)) Response::error('Jeton CSRF invalide.', 403);
        }
        switch ($action) {
            case 'list':
                Response::success(['items' => $this->model->listItems()]);
            case 'add':
                $name = Validator::sanitizeString($input['custom_name'] ?? '');
                if ($name === '') Response::error('Nom requis.', 422);
                $id = $this->model->addItem([
                    'custom_name' => $name,
                    'quantity' => (float)($input['quantity'] ?? 1),
                    'unit' => Validator::sanitizeString($input['unit'] ?? 'g'),
                    'expiry_date' => Validator::sanitizeString($input['expiry_date'] ?? ''),
                    'category' => Validator::sanitizeString($input['category'] ?? 'vegetables'),
                    'calories_100g' => (float)($input['calories_100g'] ?? 0),
                ]);
                Response::success(['id' => $id], 'Ingrédient ajouté au frigo.');
            case 'delete':
                $this->model->deleteItem((int)($input['id'] ?? 0));
                Response::success([], 'Ingrédient supprimé.');
            case 'match':
                Response::success(['ideas' => $this->model->matchRecipes()]);
            default:
                Response::error('Action inconnue.', 404);
        }
    }
}
