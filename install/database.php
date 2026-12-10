<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $driver = $_POST['driver'] ?? 'sqlite';
    $dbConfigPath = __DIR__ . '/../config/database.php';
    
    // Test database or setup tables
    try {
        require_once __DIR__ . '/../app/Core/Database.php';
        $db = \App\Core\Database::getInstance();
        
        $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
        $db->exec($schema);
        
        $seed = file_get_contents(__DIR__ . '/../database/seed.sql');
        $db->exec($seed);

        header('Location: ?step=4');
        exit;
    } catch (\Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<form method="POST" class="space-y-4">
    <h2 class="text-xl font-semibold">Database Setup</h2>
    <?php if ($error): ?>
        <div class="p-3 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-lg text-sm"><?= $error ?></div>
    <?php endif; ?>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Database Driver</label>
        <select name="driver" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white">
            <option value="sqlite">SQLite (Instant Zero-Config)</option>
            <option value="mysql">MySQL / MariaDB</option>
        </select>
    </div>
    <div class="pt-4 flex justify-between">
        <a href="?step=2" class="text-slate-400 hover:text-white text-sm">Back</a>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2 rounded-xl transition">Install Database</button>
    </div>
</form>
