<?php
$error = '';
$installed = false;

try {
    require_once __DIR__ . '/../app/Core/Database.php';
    $db = \App\Core\Database::getInstance();
    
    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    $db->exec($schema);
    
    $seed = file_get_contents(__DIR__ . '/../database/seed.sql');
    $db->exec($seed);

    $installed = true;
} catch (\Exception $e) {
    $error = $e->getMessage();
}
?>
<div class="space-y-6 text-center">
    <h2 class="text-xl font-semibold">Database Table Installation</h2>
    <?php if ($error): ?>
        <div class="p-3 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-xl text-sm"><?= $error ?></div>
        <div class="pt-4">
            <a href="?step=3" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2.5 rounded-xl">Retry Database Configuration</a>
        </div>
    <?php elseif ($installed): ?>
        <div class="p-4 bg-emerald-500/20 border border-emerald-500/50 text-emerald-300 rounded-xl text-sm">
            All database tables, indexes, and seed data were installed successfully!
        </div>
        <div class="pt-4 flex justify-between">
            <a href="?step=3" class="text-slate-400 hover:text-white text-sm">Back</a>
            <a href="?step=5" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">Next: Create Admin Account</a>
        </div>
    <?php endif; ?>
</div>
