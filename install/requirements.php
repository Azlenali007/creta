<?php
$phpVersion = version_compare(PHP_VERSION, '8.2.0', '>=');
$pdoCheck = extension_loaded('pdo');
$pdoMysqlCheck = extension_loaded('pdo_mysql');
$storageWritable = is_writable(__DIR__ . '/../storage');
$configWritable = is_writable(__DIR__ . '/../config');

$allPassed = $phpVersion && $pdoCheck && $pdoMysqlCheck && $storageWritable && $configWritable;
?>
<div class="space-y-4">
    <h2 class="text-xl font-semibold">Server Requirements</h2>
    <div class="space-y-2 text-sm">
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>PHP Version 8.2+</span>
            <span class="<?= $phpVersion ? 'text-emerald-400 font-bold' : 'text-rose-400 font-bold' ?>"><?= $phpVersion ? 'Passed (v' . PHP_VERSION . ')' : 'Failed (Needs 8.2+)' ?></span>
        </div>
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>PDO Extension</span>
            <span class="<?= $pdoCheck ? 'text-emerald-400 font-bold' : 'text-rose-400 font-bold' ?>"><?= $pdoCheck ? 'Enabled' : 'Missing' ?></span>
        </div>
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>PDO MySQL Extension</span>
            <span class="<?= $pdoMysqlCheck ? 'text-emerald-400 font-bold' : 'text-rose-400 font-bold' ?>"><?= $pdoMysqlCheck ? 'Enabled' : 'Missing' ?></span>
        </div>
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>Storage Directory Writable</span>
            <span class="<?= $storageWritable ? 'text-emerald-400 font-bold' : 'text-rose-400 font-bold' ?>"><?= $storageWritable ? 'Writable' : 'Not Writable' ?></span>
        </div>
        <div class="flex justify-between items-center p-3 bg-slate-800 rounded-lg">
            <span>Config Directory Writable</span>
            <span class="<?= $configWritable ? 'text-emerald-400 font-bold' : 'text-rose-400 font-bold' ?>"><?= $configWritable ? 'Writable' : 'Not Writable' ?></span>
        </div>
    </div>
    <div class="pt-4 flex justify-between">
        <a href="?step=1" class="text-slate-400 hover:text-white text-sm">Back</a>
        <?php if ($allPassed): ?>
            <a href="?step=3" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2.5 rounded-xl transition">Next: Database Configuration</a>
        <?php else: ?>
            <button disabled class="bg-slate-800 text-slate-500 px-6 py-2.5 rounded-xl cursor-not-allowed">Requirements Not Met</button>
        <?php endif; ?>
    </div>
</div>
