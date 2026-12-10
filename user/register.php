<?php
session_start();
require_once __DIR__ . '/../app/Core/Database.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $email && $password) {
        $db = \App\Core\Database::getInstance();
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Username or email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $refCode = 'NEXUS' . rand(1000, 9999);
            $stmtIns = $db->prepare("INSERT INTO users (username, email, mobile, password, referral_code) VALUES (?, ?, ?, ?, ?)");
            $stmtIns->execute([$username, $email, $mobile, $hash, $refCode]);
            $userId = $db->lastInsertId();

            $db->prepare("INSERT INTO wallets (user_id, balance) VALUES (?, 100.00)")->execute([$userId]); // Signup bonus
            
            $_SESSION['user_id'] = $userId;
            header('Location: /user/dashboard.php');
            exit;
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Nexus Gaming Platform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-black bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">CREATE ACCOUNT</h1>
            <p class="text-slate-400 text-sm mt-1">Join Nexus Gaming and claim $100 bonus</p>
        </div>

        <?php if ($error): ?>
            <div class="p-3 mb-4 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-xl text-sm"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Username</label>
                <input type="text" name="username" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Email Address</label>
                <input type="email" name="email" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Mobile Number</label>
                <input type="text" name="mobile" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-indigo-500">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-xl transition shadow-lg shadow-indigo-600/30">Register & Play</button>
        </form>

        <p class="text-center text-sm text-slate-400 mt-6">
            Already have an account? <a href="/user/login.php" class="text-indigo-400 font-medium hover:underline">Sign In</a>
        </p>
    </div>
</body>
</html>
