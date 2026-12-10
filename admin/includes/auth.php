<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_id'])) {
    header('Location: /admin/login.php');
    exit;
}
$adminId = $_SESSION['admin_id'];
require_once __DIR__ . '/../../app/Core/Database.php';
$db = \App\Core\Database::getInstance();
$stmt = $db->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->execute([$adminId]);
$currentAdmin = $stmt->fetch();

if (!$currentAdmin) {
    session_destroy();
    header('Location: /admin/login.php');
    exit;
}
