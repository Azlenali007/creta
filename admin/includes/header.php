<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Nexus Gaming Platform</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 border-r border-slate-800 hidden md:block p-4 space-y-6">
        <div class="px-2">
            <h1 class="text-xl font-black bg-gradient-to-r from-indigo-400 to-cyan-400 bg-clip-text text-transparent">NEXUS ADMIN</h1>
            <p class="text-xs text-slate-400 mt-0.5">Management Panel</p>
        </div>
        <nav class="space-y-1 text-sm font-medium">
            <a href="/admin/dashboard.php" class="block px-3 py-2.5 rounded-xl hover:bg-slate-800 transition text-slate-300 hover:text-white">Dashboard</a>
            <a href="/admin/users/index.php" class="block px-3 py-2.5 rounded-xl hover:bg-slate-800 transition text-slate-300 hover:text-white">User Management</a>
            <a href="/admin/games/index.php" class="block px-3 py-2.5 rounded-xl hover:bg-slate-800 transition text-slate-300 hover:text-white">Game Management</a>
            <a href="/admin/deposits/index.php" class="block px-3 py-2.5 rounded-xl hover:bg-slate-800 transition text-slate-300 hover:text-white">Deposits</a>
            <a href="/admin/withdrawals/index.php" class="block px-3 py-2.5 rounded-xl hover:bg-slate-800 transition text-slate-300 hover:text-white">Withdrawals</a>
            <a href="/admin/logout.php" class="block px-3 py-2.5 rounded-xl hover:bg-rose-500/10 text-rose-400 transition mt-8">Sign Out</a>
        </nav>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="bg-slate-900 border-b border-slate-800 px-6 py-4 flex justify-between items-center">
            <span class="text-sm font-bold text-slate-300">Welcome, <?= htmlspecialchars($currentAdmin['username']) ?></span>
            <a href="/admin/logout.php" class="text-xs bg-rose-600/20 text-rose-300 px-3 py-1.5 rounded-xl font-bold hover:bg-rose-600/30 transition">Logout</a>
        </header>

        <main class="p-6 flex-1 overflow-y-auto">
