<?php
$phpVersion = version_compare(PHP_VERSION, '8.2.0', '>=');
$pdoCheck = extension_loaded('pdo');
$writableCheck = is_writable(__DIR__ . '/../storage');
?>
<div class="space-y-4">
    <h2 class="text-xl font-semibold">Server Requirements</h2>
    <div class="space-y-2 text-sm">
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>PHP 8.2+</span>
            <span class="<?= $phpVersion ? 'text-emerald-400' : 'text-rose-400' ?>"><?= $phpVersion ? 'Passed (v' . PHP_VERSION . ')' : 'Failed' ?></span>
        </div>
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>PDO Extension</span>
            <span class="<?= $pdoCheck ? 'text-emerald-400' : 'text-rose-400' ?>"><?= $pdoCheck ? 'Enabled' : 'Missing' ?></span>
        </div>
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>Storage Writable</span>
            <span class="<?= $writableCheck ? 'text-emerald-400' : 'text-rose-400' ?>"><?= $writableCheck ? 'Writable' : 'Not Writable' ?></span>
        </div>
    </div>
    <div class="pt-4 flex justify-between">
        <a href="?step=1" class="text-slate-400 hover:text-white text-sm">Back</a>
        <a href="?step=3" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2 rounded-xl transition">Next: Database</a>
    </div>
</div>
