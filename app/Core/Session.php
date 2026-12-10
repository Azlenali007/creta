<?php
namespace App\Core;

class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set(string $key, $value) {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, $default = null) {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function remove(string $key) {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function setFlash(string $key, string $message) {
        self::set('flash_' . $key, $message);
    }

    public static function getFlash(string $key): ?string {
        self::start();
        $flashKey = 'flash_' . $key;
        if (isset($_SESSION[$flashKey])) {
            $msg = $_SESSION[$flashKey];
            unset($_SESSION[$flashKey]);
            return $msg;
        }
        return null;
    }
}
