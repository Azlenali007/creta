<?php
namespace App\Models;
use App\Core\Model;

class User extends Model {
    protected static string $table = 'users';

    public static function create(array $data) {
        $db = self::db();
        $stmt = $db->prepare("INSERT INTO users (username, email, mobile, password, referral_code) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['username'],
            $data['email'],
            $data['mobile'] ?? null,
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['referral_code'] ?? 'NEXUS' . rand(1000, 9999)
        ]);
        return $db->lastInsertId();
    }
}
