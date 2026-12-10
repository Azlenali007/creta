<?php
namespace App\Core;

class Request {
    public static function method(): string {
        return $_SERVER['REQUEST_METHOD'];
    }

    public static function isPost(): bool {
        return self::method() === 'POST';
    }

    public static function isGet(): bool {
        return self::method() === 'GET';
    }

    public static function get(string $key, $default = null) {
        return $_GET[$key] ?? $_POST[$key] ?? $default;
    }

    public static function all(): array {
        return array_merge($_GET, $_POST);
    }

    public static function input(string $key, $default = null) {
        $json = json_decode(file_get_contents('php://input'), true);
        if ($json && isset($json[$key])) {
            return $json[$key];
        }
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
}
