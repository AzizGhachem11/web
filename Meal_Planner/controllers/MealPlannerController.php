<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Validator;
use App\Models\MealPlanModel;

class MealPlannerController {
    private MealPlanModel $model;

    public function __construct() {
        $this->model = new MealPlanModel();
    }

    public function handlePage(string $page): void {
        $target = $page === 'shopping' ? 'shopping' : 'home';
        $data = $target === 'shopping'
            ? $this->model->getShoppingList()
            : $this->model->getActivePlan();
        extract($data);
        $activePage = $target;
        require dirname(__DIR__) . '/views/partials/header.php';
        require dirname(__DIR__) . '/views/partials/navbar.php';
        require dirname(__DIR__) . "/views/{$target}.php";
        require dirname(__DIR__) . '/views/partials/footer.php';
    }

    public function handleApi(string $action): void {
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($input['_csrf_token'] ?? '');
            if (!Csrf::validateToken($token)) Response::error('Jeton CSRF invalide.', 403);
        }
        switch ($action) {
            case 'add-meal':
                $id = $this->model->addMealItem(
                    (int)($input['meal_plan_id'] ?? 1),
                    Validator::sanitizeString($input['day_of_week'] ?? 'monday'),
                    Validator::sanitizeString($input['meal_slot'] ?? 'lunch'),
                    Validator::sanitizeString($input['custom_meal_title'] ?? 'Repas tunisien'),
                    (int)($input['calories'] ?? 400),
                    Validator::sanitizeString($input['notes'] ?? '')
                );
                Response::success(['id' => $id], 'Repas ajouté au planning.');
            case 'delete-meal':
                $this->model->deleteMealItem((int)($input['id'] ?? 0));
                Response::success([], 'Repas retiré.');
            case 'add-shopping':
                $id = $this->model->addShoppingItem(2, Validator::sanitizeString($input['item_name'] ?? ''), (float)($input['quantity'] ?? 1), Validator::sanitizeString($input['unit'] ?? 'unit'));
                Response::success(['id' => $id], 'Article ajouté.');
            case 'toggle-shopping':
                $this->model->toggleShoppingItem((int)($input['id'] ?? 0));
                Response::success([], 'Article mis à jour.');
            case 'generate-shopping':
                $n = $this->model->generateFromPlan(2);
                Response::success(['count' => $n], "{$n} éléments générés depuis le planning local.");
            default:
                Response::error('Action inconnue.', 404);
        }
    }
}
