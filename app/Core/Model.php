<?php
namespace App\Core;

abstract class Model {
    protected static \PDO $db;
    protected static string $table = '';

    public static function db(): \PDO {
        if (!isset(self::$db)) {
            self::$db = Database::getInstance();
        }
        return self::$db;
    }

    public static function find(int $id) {
        $db = self::db();
        $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function all(): array {
        $db = self::db();
        $stmt = $db->query("SELECT * FROM " . static::$table . " ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public static function where(string $column, $value): array {
        $db = self::db();
        $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE {$column} = ?");
        $stmt->execute([$value]);
        return $stmt->fetchAll();
    }

    public static function findOneBy(string $column, $value) {
        $db = self::db();
        $stmt = $db->prepare("SELECT * FROM " . static::$table . " WHERE {$column} = ? LIMIT 1");
        $stmt->execute([$value]);
        $res = $stmt->fetch();
        return $res ? $res : null;
    }
}
