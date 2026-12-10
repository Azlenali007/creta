<?php
namespace App\Core;

class Database {
    private static ?\PDO $instance = null;

    public static function getInstance(): \PDO {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../../config/database.php';
            
            try {
                if ($config['driver'] === 'mysql') {
                    $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
                    self::$instance = new \PDO($dsn, $config['username'], $config['password'], [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                        \PDO::ATTR_EMULATE_PREPARES => false,
                    ]);
                } else {
                    // Fallback or explicit SQLite
                    $sqlitePath = $config['sqlite_path'];
                    $dir = dirname($sqlitePath);
                    if (!is_dir($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    self::$instance = new \PDO("sqlite:{$sqlitePath}", null, null, [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    ]);
                }
            } catch (\PDOException $e) {
                // Automatic fallback to SQLite if MySQL fails so app works immediately without external daemon
                try {
                    $sqlitePath = __DIR__ . '/../../storage/database.sqlite';
                    $dir = dirname($sqlitePath);
                    if (!is_dir($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    self::$instance = new \PDO("sqlite:{$sqlitePath}", null, null, [
                        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                    ]);
                } catch (\PDOException $ex) {
                    die("Database Connection Error: " . $ex->getMessage());
                }
            }
        }
        return self::$instance;
    }
}
