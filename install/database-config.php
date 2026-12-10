<?php
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['host'] ?? 'localhost');
    $port = trim($_POST['port'] ?? '3306');
    $database = trim($_POST['database'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($database && $username) {
        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
            $pdo = new \PDO($dsn, $username, $password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION
            ]);

            // Save config
            $configContent = "<?php\nreturn [\n    'host' => '{$host}',\n    'port' => '{$port}',\n    'database' => '{$database}',\n    'username' => '{$username}',\n    'password' => '{$password}',\n    'charset' => 'utf8mb4',\n];\n";
            file_put_contents(__DIR__ . '/../config/database.php', $configContent);

            $_SESSION['db_connected'] = true;
            header('Location: ?step=4');
            exit;
        } catch (\PDOException $e) {
            $error = 'Connection Failed: ' . $e->getMessage();
        }
    } else {
        $error = 'Please fill in database name, username, and host.';
    }
}
?>
<form method="POST" class="space-y-4">
    <h2 class="text-xl font-semibold">MySQL Database Configuration</h2>
    <?php if ($error): ?>
        <div class="p-3 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-xl text-sm"><?= $error ?></div>
    <?php endif; ?>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Database Host</label>
        <input type="text" name="host" value="127.0.0.1" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Database Port</label>
        <input type="text" name="port" value="3306" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Database Name</label>
        <input type="text" name="database" value="nexus_gaming" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Database Username</label>
        <input type="text" name="username" value="root" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Database Password</label>
        <input type="password" name="password" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div class="pt-4 flex justify-between">
        <a href="?step=2" class="text-slate-400 hover:text-white text-sm">Back</a>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">Test Connection & Continue</button>
    </div>
</form>
