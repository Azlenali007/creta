<?php
namespace App\Models;
use App\Core\Model;

class Wallet extends Model {
    protected static string $table = 'wallets';

    public static function getByUser(int $userId) {
        $db = self::db();
        $stmt = $db->prepare("SELECT * FROM wallets WHERE user_id = ?");
        $stmt->execute([$userId]);
        $wallet = $stmt->fetch();
        if (!$wallet) {
            $stmtInsert = $db->prepare("INSERT INTO wallets (user_id, balance, bonus_balance) VALUES (?, 0.00, 0.00)");
            $stmtInsert->execute([$userId]);
            return self::getByUser($userId);
        }
        return $wallet;
    }
}
