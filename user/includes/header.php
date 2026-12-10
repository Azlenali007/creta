<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus Gaming Platform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="manifest" href="/manifest.json">
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen pb-20">
    <!-- Top Bar -->
    <header class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50 px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <span class="text-xl font-black bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">NEXUS</span>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-slate-800 border border-slate-700 rounded-full px-3 py-1 flex items-center space-x-2 text-sm">
                <span class="text-emerald-400 font-bold">$<?= number_format($currentWallet['balance'] ?? 0, 2) ?></span>
                <a href="/user/deposit.php" class="bg-indigo-600 hover:bg-indigo-500 text-white text-xs px-2 py-0.5 rounded-full font-medium">+ Add</a>
            </div>
        </div>
    </header>
    <main class="max-w-md mx-auto p-4">
