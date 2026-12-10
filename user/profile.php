<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-xl font-bold mb-1">Player Profile</h2>
    <p class="text-xs text-slate-400">Manage your account details and security</p>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-6 space-y-4">
    <div class="flex items-center space-x-4">
        <div class="w-14 h-14 bg-indigo-600 rounded-full flex items-center justify-center text-xl font-bold text-white">
            <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
        </div>
        <div>
            <h3 class="font-bold text-lg"><?= htmlspecialchars($currentUser['username']) ?></h3>
            <p class="text-xs text-slate-400">ID: #<?= $currentUser['id'] ?> | <?= htmlspecialchars($currentUser['email']) ?></p>
        </div>
    </div>
    <div class="border-t border-slate-800 pt-4 space-y-2 text-xs">
        <div class="flex justify-between py-1">
            <span class="text-slate-400">Mobile</span>
            <span class="font-medium"><?= htmlspecialchars($currentUser['mobile'] ?? 'Not set') ?></span>
        </div>
        <div class="flex justify-between py-1">
            <span class="text-slate-400">Referral Code</span>
            <span class="font-medium text-indigo-400"><?= htmlspecialchars($currentUser['referral_code']) ?></span>
        </div>
        <div class="flex justify-between py-1">
            <span class="text-slate-400">Account Status</span>
            <span class="font-medium text-emerald-400 uppercase"><?= htmlspecialchars($currentUser['status']) ?></span>
        </div>
    </div>
</div>

<a href="/user/logout.php" class="w-full block text-center bg-rose-600/20 border border-rose-500/50 hover:bg-rose-600/30 text-rose-300 font-bold py-3 rounded-xl transition">Sign Out</a>

<?php require_once __DIR__ . '/includes/bottom-nav.php'; ?>
