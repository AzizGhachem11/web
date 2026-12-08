<?php
namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Models\UserModel;

class UsersController {
    private UserModel $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function handlePage(string $page): void {
        $user = Session::get('user');
        if ($page === 'profile' && !$user) {
            header('Location: index.php?page=login');
            exit;
        }
        if ($page === 'admin' && (!$user || ($user['role_name'] ?? '') !== 'admin')) {
            header('Location: index.php?page=login');
            exit;
        }

        $viewData = ['user' => $user];
        if ($page === 'profile' && $user) {
            $viewData['profile'] = $this->model->findById((int)$user['id']);
            $viewData['notifications'] = $this->model->listNotifications((int)$user['id']);
        }
        if ($page === 'admin') {
            $viewData['users'] = $this->model->listAll();
            $viewData['reports'] = $this->model->listReports();
        }

        $allowed = ['home', 'login', 'register', 'profile', 'admin'];
        $target = in_array($page, $allowed, true) ? $page : 'home';
        extract($viewData);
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
            if (!Csrf::validateToken($token)) {
                Response::error('Jeton CSRF invalide.', 403);
            }
        }

        try {
            switch ($action) {
                case 'login':
                    $email = Validator::sanitizeString($input['email'] ?? '');
                    $password = (string)($input['password'] ?? '');
                    $user = $this->model->authenticate($email, $password);
                    if (!$user) {
                        Response::error('Email ou mot de passe incorrect.', 401);
                    }
                    Session::regenerate(true);
                    Session::set('user', $user);
                    Response::success(['user' => $user], 'Connexion réussie.');

                case 'register':
                    $name = Validator::sanitizeString($input['full_name'] ?? '');
                    $email = Validator::sanitizeString($input['email'] ?? '');
                    $password = (string)($input['password'] ?? '');
                    $lang = Validator::sanitizeString($input['language'] ?? 'fr');
                    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
                        Response::error('Veuillez fournir un nom, un email valide et un mot de passe (6+ caractères).', 422);
                    }
                    $user = $this->model->register($name, $email, $password, $lang);
                    Session::regenerate(true);
                    Session::set('user', $user);
                    Response::success(['user' => $user], 'Compte créé avec succès.');

                case 'logout':
                    Session::destroy();
                    Response::success([], 'Déconnexion réussie.');

                case 'update-profile':
                    $sessionUser = Session::get('user');
                    if (!$sessionUser) Response::error('Non authentifié.', 401);
                    $updated = $this->model->updateProfile(
                        (int)$sessionUser['id'],
                        Validator::sanitizeString($input['full_name'] ?? $sessionUser['full_name']),
                        Validator::sanitizeString($input['bio'] ?? ''),
                        Validator::sanitizeString($input['language'] ?? 'fr'),
                        Validator::sanitizeString($input['dietary_preference'] ?? 'balanced')
                    );
                    Session::set('user', $updated);
                    Response::success(['user' => $updated], 'Profil mis à jour.');

                case 'admin-status':
                    $sessionUser = Session::get('user');
                    if (!$sessionUser || ($sessionUser['role_name'] ?? '') !== 'admin') {
                        Response::error('Accès refusé.', 403);
                    }
                    $ok = $this->model->updateStatus((int)($input['id'] ?? 0), Validator::sanitizeString($input['status'] ?? ''));
                    $ok ? Response::success([], 'Statut mis à jour.') : Response::error('Statut invalide.', 422);

                default:
                    Response::error('Action API inconnue.', 404);
            }
        } catch (\Throwable $e) {
            Response::error($e->getMessage(), 400);
        }
    }
}
