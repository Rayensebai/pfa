<?php
class Router {
    public static function dispatch() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $base = '';
        $route = '/'. trim(str_replace($base, '', $uri), '/');
        if ($route === '/' || $route === '') {
            $controller = new App\Controllers\DashboardController();
            return $controller->index();
        }
        // API routes: /api/{resource}
        if (strpos($route, '/api') === 0) {
            $path = trim(substr($route, 4), '/'); // "auth" or "auth/login"
            if (!$path) {
                http_response_code(400);
                echo json_encode(['error' => 'No API resource specified']);
                return;
            }
            $parts = explode('/', $path);
            $resource = $parts[0];
            // normalize resource name (allow projets.php or projets)
            $resource = preg_replace('/\.php$/i', '', $resource);
            switch ($resource) {
                case 'auth':
                    $controller = new App\Controllers\Api\AuthController();
                    // dispatch by action param for compatibility
                    $action = $_GET['action'] ?? null;
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        if ($action === 'register') return $controller->register();
                        return $controller->login();
                    }
                    http_response_code(405);
                    echo json_encode(['error' => 'Method not allowed']);
                    return;
                case 'projets':
                    $controller = new App\Controllers\Api\ProjetsController();
                    return $controller->dispatch();
                case 'publications':
                    $controller = new App\Controllers\Api\PublicationsController();
                    return $controller->dispatch();
                case 'reservations':
                    $controller = new App\Controllers\Api\ReservationsController();
                    return $controller->dispatch();
                case 'equipements':
                    $controller = new App\Controllers\Api\EquipementsController();
                    return $controller->dispatch();
                case 'budgets':
                    $controller = new App\Controllers\Api\BudgetsController();
                    return $controller->dispatch();
                case 'salaires':
                    $controller = new App\Controllers\Api\SalairesController();
                    return $controller->dispatch();
                case 'utilisateurs':
                    $controller = new App\Controllers\Api\UtilisateursController();
                    return $controller->dispatch();
                case 'interventions':
                    $controller = new App\Controllers\Api\InterventionsController();
                    return $controller->dispatch();
                default:
                    http_response_code(404);
                    echo json_encode(['error' => 'API resource not found']);
                    return;
            }
        }

        if ($route === '/login') {
            $controller = new App\Controllers\AuthController();
            if ($_SERVER['REQUEST_METHOD'] === 'POST') return $controller->loginPost();
            return $controller->login();
        }
        if ($route === '/acceuil' || $route === '/home') {
            $controller = new App\Controllers\PageController();
            return $controller->acceuil();
        }
        if ($route === '/signup' || $route === '/register') {
            $controller = new App\Controllers\PageController();
            return $controller->signup();
        }
        if ($route === '/dashboard') {
    $controller = new App\Controllers\DashboardController();
    return $controller->index();
}
        http_response_code(404);
        echo 'Not found';
    }
}
