<?php
class Controller {
    protected function render($view, $params = []) {
        extract($params);
        $viewFile = dirname(__DIR__) . '/app/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo "View not found: $viewFile";
            return;
        }
        require $viewFile;
    }

    protected function redirect($path) {
        header('Location: ' . $path);
        exit;
    }
}
