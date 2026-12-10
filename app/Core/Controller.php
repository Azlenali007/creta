<?php
namespace App\Core;

class Controller {
    protected function view(string $viewName, array $data = []) {
        extract($data);
        $viewPath = __DIR__ . "/../Views/{$viewName}.php";
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "View {$viewName} not found.";
        }
    }

    protected function json(array $data, int $statusCode = 200) {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $url) {
        header("Location: {$url}");
        exit;
    }
}
