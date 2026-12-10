<?php
require_once __DIR__ . '/includes/auth.php';

$gameId = (int)($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM games WHERE id = ? AND status = 1");
$stmt->execute([$gameId]);
$game = $stmt->fetch();

if (!$game) {
    header('Location: /user/games.php');
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4 flex items-center justify-between">
    <a href="/user/games.php" class="text-xs text-indigo-400 hover:underline">← Back to Lobby</a>
    <span class="text-xs px-2.5 py-1 bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 rounded-full font-medium"><?= htmlspecialchars($game['category']) ?></span>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 mb-6 text-center">
    <h2 class="text-xl font-bold mb-1"><?= htmlspecialchars($game['title']) ?></h2>
    <p class="text-xs text-slate-400 mb-4"><?= htmlspecialchars($game['description']) ?></p>

    <!-- Interactive Game Module / Canvas Simulator -->
    <div class="bg-slate-950 border border-slate-800 rounded-xl h-64 flex flex-col items-center justify-center p-4 relative overflow-hidden" x-data="{ spinning: false, result: 'Click Spin to Play!', winAmount: 0 }">
        <div class="text-4xl mb-3 animate-pulse" x-text="spinning ? '🎰' : '🎲'"></div>
        <p class="text-sm font-bold text-indigo-300 mb-4" x-text="result"></p>
        <button @click="
            if(spinning) return;
            spinning = true;
            result = 'Spinning... Good luck!';
            setTimeout(() => {
                spinning = false;
                let win = Math.random() > 0.5;
                if(win) {
                    winAmount = (Math.random() * 50 + 10).toFixed(2);
                    result = '🎉 Congratulations! You won $' + winAmount + '!';
                } else {
                    result = '😢 Better luck next spin!';
                }
            }, 1500);
        " :disabled="spinning" class="bg-gradient-to-r from-indigo-600 to-cyan-600 hover:opacity-90 text-white font-bold px-8 py-3 rounded-xl shadow-lg transition disabled:opacity-50">
            Spin / Play ($5.00)
        </button>
    </div>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-2xl p-4">
    <h3 class="font-bold text-sm mb-2">Game Rules & Instructions</h3>
    <p class="text-xs text-slate-400 leading-relaxed">Place your bet, spin the reels or roll the dice, and match winning combinations to score instant cash rewards directly into your wallet balance. Enjoy responsibly!</p>
</div>

<?php require_once __DIR__ . '/includes/bottom-nav.php'; ?>
