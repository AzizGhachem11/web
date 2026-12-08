<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Validator;
use App\Models\RecipeModel;

class RecipesController {
    private RecipeModel $model;

    public function __construct() {
        $this->model = new RecipeModel();
    }

    public function handlePage(string $page): void {
        $allowed = ['home', 'detail', 'favorites', 'manage'];
        $target = in_array($page, $allowed, true) ? $page : 'home';
        $data = ['categories' => $this->model->listCategories()];

        if ($target === 'home') {
            $q = trim((string)($_GET['q'] ?? ''));
            $cat = (int)($_GET['cat'] ?? 0);
            $data['recipes'] = $this->model->listRecipes($q, $cat);
            $data['q'] = $q;
            $data['cat'] = $cat;
        } elseif ($target === 'detail') {
            $id = (int)($_GET['id'] ?? 1);
            $data['recipe'] = $this->model->getDetail($id);
        } elseif ($target === 'favorites') {
            $data['recipes'] = $this->model->listFavorites();
        }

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
            case 'list':
                Response::success(['recipes' => $this->model->listRecipes((string)($_GET['q'] ?? ''), (int)($_GET['cat'] ?? 0))]);
            case 'favorite':
                $added = $this->model->toggleFavorite((int)($input['recipe_id'] ?? 0));
                Response::success(['favorited' => $added], $added ? 'Ajouté aux favoris.' : 'Retiré des favoris.');
            case 'review':
                $this->model->addReview(
                    (int)($input['recipe_id'] ?? 0),
                    Validator::sanitizeString($input['reviewer_name'] ?? 'Membre NutriTunsi'),
                    (int)($input['rating'] ?? 5),
                    Validator::sanitizeString($input['comment'] ?? '')
                );
                Response::success([], 'Avis enregistré.');
            case 'create':
                $id = $this->model->createRecipe([
                    'category_id' => (int)($input['category_id'] ?? 1),
                    'author_name' => Validator::sanitizeString($input['author_name'] ?? 'Chef NutriTunsi'),
                    'title_fr' => Validator::sanitizeString($input['title_fr'] ?? ''),
                    'title_en' => Validator::sanitizeString($input['title_en'] ?? ''),
                    'title_ar' => Validator::sanitizeString($input['title_ar'] ?? ''),
                    'description_fr' => Validator::sanitizeString($input['description_fr'] ?? ''),
                    'difficulty' => Validator::sanitizeString($input['difficulty'] ?? 'easy'),
                    'prep_time_min' => (int)($input['prep_time_min'] ?? 15),
                    'cook_time_min' => (int)($input['cook_time_min'] ?? 20),
                    'default_servings' => (int)($input['default_servings'] ?? 2),
                    'instructions' => Validator::sanitizeString($input['instructions'] ?? '')
                ]);
                Response::success(['id' => $id], 'Recette créée.');
            default:
                Response::error('Action inconnue.', 404);
        }
    }
}
