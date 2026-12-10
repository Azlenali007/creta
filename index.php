<?php
session_start();

if (!file_exists(__DIR__ . '/install/installed.lock')) {
    header('Location: /install/index.php');
    exit;
}

if (isset($_SESSION['user_id'])) {
    header('Location: /user/dashboard.php');
    exit;
} else {
    header('Location: /user/login.php');
    exit;
}
