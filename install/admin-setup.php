<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username && $email && $password) {
        if ($password === $confirm) {
            require_once __DIR__ . '/../app/Core/Database.php';
            $db = \App\Core\Database::getInstance();
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE admins SET username = ?, email = ?, password = ? WHERE id = 1");
            $stmt->execute([$username, $email, $hash]);

            header('Location: ?step=6');
            exit;
        } else {
            $error = 'Passwords do not match.';
        }
    } else {
        $error = 'All fields are required.';
    }
}
?>
<form method="POST" class="space-y-4">
    <h2 class="text-xl font-semibold">Create Administrator Account</h2>
    <?php if ($error): ?>
        <div class="p-3 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-xl text-sm"><?= $error ?></div>
    <?php endif; ?>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Admin Full Name</label>
        <input type="text" name="name" value="Super Admin" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Admin Username</label>
        <input type="text" name="username" value="admin" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Admin Email</label>
        <input type="email" name="email" value="admin@nexusgaming.com" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Password</label>
        <input type="password" name="password" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Confirm Password</label>
        <input type="password" name="confirm_password" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div class="pt-4 flex justify-between">
        <a href="?step=4" class="text-slate-400 hover:text-white text-sm">Back</a>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">Create Admin</button>
    </div>
</form>
