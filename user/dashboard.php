<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

$games = $db->query("SELECT * FROM games WHERE status = 1 ORDER BY is_featured DESC LIMIT 6")->fetchAll();
$notifications = $db->query("SELECT * FROM notifications WHERE user_id IS NULL OR user_id = $userId ORDER BY id DESC LIMIT 3")->fetchAll();
?>

<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-indigo-900/50 to-purple-900/50 border border-indigo-500/30 rounded-2xl p-5 mb-6">
    <h2 class="text-xl font-bold mb-1">Welcome back, <?= htmlspecialchars($currentUser['username']) ?>!</h2>
    <p class="text-xs text-indigo-300">User ID: #<?= $currentUser['id'] ?> | Referral: <?= $currentUser['referral_code'] ?></p>
    <div class="mt-4 flex gap-3">
        <a href="/user/deposit.php" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white text-center py-2.5 rounded-xl text-sm font-medium transition shadow-lg shadow-indigo-600/30">Deposit</a>
        <a href="/user/withdraw.php" class="flex-1 bg-slate-800 hover:bg-slate-700 text-white text-center py-2.5 rounded-xl text-sm font-medium transition">Withdraw</a>
    </div>
</div>

<!-- Announcements / Notifications -->
<?php if (!empty($notifications)): ?>
<div class="mb-6 space-y-2">
    <h3 class="text-sm font-semibold text-slate-400">Announcements</h3>
    <?php foreach($notifications as $notif): ?>
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-3 text-xs flex justify-between items-center">
            <div>
                <span class="font-bold text-indigo-400"><?= htmlspecialchars($notif['title']) ?></span>
                <p class="text-slate-300 mt-0.5"><?= htmlspecialchars($notif['message']) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Featured Games Lobby -->
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold text-lg">Featured Games</h3>
        <a href="/user/games.php" class="text-xs text-indigo-400 hover:underline">View All</a>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <?php foreach($games as $game): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-3 flex flex-col justify-between hover:border-indigo-500/50 transition group">
                <div class="h-28 bg-gradient-to-br from-indigo-950 to-slate-900 rounded-xl mb-3 flex items-center justify-center relative overflow-hidden group-hover:scale-[1.02] transition">
                    <span class="text-3xl">🎮</span>
                    <span class="absolute top-2 right-2 bg-indigo-600/80 text-[10px] px-2 py-0.5 rounded-full text-white font-bold"><?= htmlspecialchars($game['category']) ?></span>
                </div>
                <div>
                    <h4 class="font-bold text-sm truncate"><?= htmlspecialchars($game['title']) ?></h4>
                    <p class="text-[11px] text-slate-400 line-clamp-1 mb-3"><?= htmlspecialchars($game['description']) ?></p>
                </div>
                <a href="/user/game.php?id=<?= $game['id'] ?>" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-center py-2 rounded-xl text-xs font-bold transition">Play Now</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/bottom-nav.php'; ?>
