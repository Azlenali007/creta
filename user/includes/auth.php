<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: /user/login.php');
    exit;
}
$userId = $_SESSION['user_id'];
require_once __DIR__ . '/../../app/Core/Database.php';
$db = \App\Core\Database::getInstance();
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$currentUser = $stmt.fetch();

if (!$currentUser || $currentUser['status'] === 'blocked') {
    session_destroy();
    header('Location: /user/login.php?error=account_blocked');
    exit;
}

$walletStmt = $db->prepare("SELECT * FROM wallets WHERE user_id = ?");
$walletStmt->execute([$userId]);
$currentWallet = $walletStmt->fetch();
if (!$currentWallet) {
    $db->prepare("INSERT INTO wallets (user_id, balance) VALUES (?, 0.00)")->execute([$userId]);
    $walletStmt->execute([$userId]);
    $currentWallet = $walletStmt->fetch();
}
