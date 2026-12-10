<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $email && $password) {
        require_once __DIR__ . '/../app/Core/Database.php';
        $db = \App\Core\Database::getInstance();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE admins SET username = ?, email = ?, password = ? WHERE id = 1");
        $stmt->execute([$username, $email, $hash]);

        file_put_contents(__DIR__ . '/installed.lock', date('Y-m-d H:i:s'));
        header('Location: ?step=5');
        exit;
    } else {
        $error = 'All fields are required.';
    }
}
?>
<form method="POST" class="space-y-4">
    <h2 class="text-xl font-semibold">Create Administrator Account</h2>
    <?php if ($error): ?>
        <div class="p-3 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-lg text-sm"><?= $error ?></div>
    <?php endif; ?>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Admin Username</label>
        <input type="text" name="username" value="admin" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Admin Email</label>
        <input type="email" name="email" value="admin@nexusgaming.com" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Admin Password</label>
        <input type="password" name="password" placeholder="••••••••" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white">
    </div>
    <div class="pt-4 flex justify-between">
        <a href="?step=3" class="text-slate-400 hover:text-white text-sm">Back</a>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2 rounded-xl transition">Create Admin</button>
    </div>
</form>
