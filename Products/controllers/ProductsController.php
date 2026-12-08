<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Validator;
use App\Models\ProductModel;

class ProductsController {
    private ProductModel $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function handlePage(string $page): void {
        $allowed = ['home', 'seasonal', 'producers'];
        $target = in_array($page, $allowed, true) ? $page : 'home';
        $data = ['producers' => $this->model->listProducers()];
        if ($target === 'home') {
            $region = trim((string)($_GET['region'] ?? ''));
            $data['products'] = $this->model->listProducts($region);
            $data['region'] = $region;
        } elseif ($target === 'seasonal') {
            $data['seasonal'] = $this->model->listSeasonal();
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
                Response::success(['products' => $this->model->listProducts((string)($_GET['region'] ?? ''))]);
            case 'seasonal':
                Response::success(['seasonal' => $this->model->listSeasonal()]);
            case 'add':
                $id = $this->model->addProduct([
                    'producer_id' => (int)($input['producer_id'] ?? 1),
                    'title_fr' => Validator::sanitizeString($input['title_fr'] ?? ''),
                    'category' => Validator::sanitizeString($input['category'] ?? 'terroir'),
                    'origin_region' => Validator::sanitizeString($input['origin_region'] ?? 'Tunisie'),
                    'price_dt' => (float)($input['price_dt'] ?? 10.0),
                    'unit_label' => Validator::sanitizeString($input['unit_label'] ?? '1kg'),
                    'description_fr' => Validator::sanitizeString($input['description_fr'] ?? ''),
                    'is_bio' => !empty($input['is_bio'])
                ]);
                Response::success(['id' => $id], 'Produit ajouté.');
            default:
                Response::error('Action inconnue.', 404);
        }
    }
}
