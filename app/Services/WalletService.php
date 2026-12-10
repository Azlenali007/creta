<?php
namespace App\Services;
use App\Core\Database;

class WalletService {
    public static function credit(int $userId, float $amount, string $type, string $ref = null, string $desc = null): bool {
        if ($amount <= 0) return false;
        $db = Database::getInstance();
        try {
            $db->beginTransaction();

            // Lock wallet row
            $stmt = $db->prepare("SELECT * FROM wallets WHERE user_id = ? FOR UPDATE");
            $stmt->execute([$userId]);
            $wallet = $stmt->fetch();

            if (!$wallet) {
                $stmtIns = $db->prepare("INSERT INTO wallets (user_id, balance) VALUES (?, 0.00)");
                $stmtIns->execute([$userId]);
                $stmt->execute([$userId]);
                $wallet = $stmt->fetch();
            }

            $newBalance = $wallet['balance'] + $amount;
            $stmtUp = $db->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
            $stmtUp->execute([$newBalance, $userId]);

            $stmtTx = $db->prepare("INSERT INTO wallet_transactions (user_id, type, amount, reference_id, description) VALUES (?, ?, ?, ?, ?)");
            $stmtTx->execute([$userId, $type, $amount, $ref, $desc]);

            $db->commit();
            return true;
        } catch (\Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function debit(int $userId, float $amount, string $type, string $ref = null, string $desc = null): bool {
        if ($amount <= 0) return false;
        $db = Database::getInstance();
        try {
            $db->beginTransaction();

            $stmt = $db->prepare("SELECT * FROM wallets WHERE user_id = ? FOR UPDATE");
            $stmt->execute([$userId]);
            $wallet = $stmt->fetch();

            if (!$wallet || $wallet['balance'] < $amount) {
                $db->rollBack();
                return false; // Insufficient funds or no wallet
            }

            $newBalance = $wallet['balance'] - $amount;
            $stmtUp = $db->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
            $stmtUp->execute([$newBalance, $userId]);

            $stmtTx = $db->prepare("INSERT INTO wallet_transactions (user_id, type, amount, reference_id, description) VALUES (?, ?, ?, ?, ?)");
            $stmtTx->execute([$userId, $type, -$amount, $ref, $desc]);

            $db->commit();
            return true;
        } catch (\Exception $e) {
            $db->rollBack();
            return false;
        }
    }
}
