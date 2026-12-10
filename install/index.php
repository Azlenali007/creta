<?php
session_start();
$step = (int)($_GET['step'] ?? 1);

if (file_exists(__DIR__ . '/installed.lock') && $step != 7) {
    header('Location: /');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Gaming Platform - Installation Wizard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="/install/assets/installer.css">
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-xl w-full bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">Nexus Gaming Platform</h1>
            <p class="text-slate-400 text-sm mt-1">MySQL Installation Wizard - Step <?= $step ?> of 7</p>
        </div>

        <?php if ($step === 1): ?>
            <div class="space-y-4">
                <h2 class="text-xl font-semibold">Welcome to Installation</h2>
                <p class="text-slate-300 text-sm leading-relaxed">This professional installation wizard will configure your MySQL database, create administrator credentials, and set up your gaming platform securely.</p>
                <div class="pt-4">
                    <a href="?step=2" class="w-full block text-center bg-indigo-600 hover:bg-indigo-500 text-white font-medium py-3 rounded-xl transition shadow-lg shadow-indigo-600/30">Start Server Requirements Check</a>
                </div>
            </div>
        <?php elseif ($step === 2): ?>
            <?php require __DIR__ . '/requirements.php'; ?>
        <?php elseif ($step === 3): ?>
            <?php require __DIR__ . '/database-config.php'; ?>
        <?php elseif ($step === 4): ?>
            <?php require __DIR__ . '/database-install.php'; ?>
        <?php elseif ($step === 5): ?>
            <?php require __DIR__ . '/admin-setup.php'; ?>
        <?php elseif ($step === 6): ?>
            <?php require __DIR__ . '/config-setup.php'; ?>
        <?php elseif ($step === 7): ?>
            <?php require __DIR__ . '/finish.php'; ?>
        <?php endif; ?>
    </div>
</body>
</html>
