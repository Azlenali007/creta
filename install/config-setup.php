<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appName = trim($_POST['app_name'] ?? 'Nexus Gaming Platform');
    $timezone = trim($_POST['timezone'] ?? 'UTC');
    $currency = trim($_POST['currency'] ?? 'USD');

    $appConfig = "<?php\nreturn [\n    'name' => '{$appName}',\n    'env' => 'production',\n    'debug' => false,\n    'url' => 'http://localhost:3000',\n    'timezone' => '{$timezone}',\n    'currency' => '{$currency}',\n    'session_lifetime' => 86400,\n];\n";
    file_put_contents(__DIR__ . '/../config/app.php', $appConfig);

    // Create install lock
    file_put_contents(__DIR__ . '/installed.lock', date('Y-m-d H:i:s'));

    header('Location: ?step=7');
    exit;
}
?>
<form method="POST" class="space-y-4">
    <h2 class="text-xl font-semibold">Website Configuration</h2>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Website Name</label>
        <input type="text" name="app_name" value="Nexus Gaming Platform" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Default Timezone</label>
        <input type="text" name="timezone" value="UTC" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Currency</label>
        <input type="text" name="currency" value="USD" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2.5 text-white">
    </div>
    <div class="pt-4 flex justify-between">
        <a href="?step=5" class="text-slate-400 hover:text-white text-sm">Back</a>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-6 py-2.5 rounded-xl transition shadow-lg shadow-indigo-600/30">Complete Installation</button>
    </div>
</form>
