<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../../app/Core/Database.php';

$games = [];
try {
    $db = \App\Core\Database::getInstance();
    $games = $db->query("SELECT * FROM games WHERE status = 1 ORDER BY display_order ASC, id DESC")->fetchAll();
} catch (\Exception $e) {}
?>

<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-bold">Game Lobby</h1>
        <p class="text-sm text-slate-400 mt-1">Explore our complete collection of thrilling games</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php if (empty($games)): ?>
            <div class="col-span-full bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
                <p class="text-slate-400 text-sm">No games available currently.</p>
            </div>
        <?php else: ?>
            <?php foreach($games as $game): ?>
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between hover:border-indigo-500/50 transition">
                    <div class="h-36 bg-gradient-to-br from-indigo-950 to-slate-900 rounded-xl mb-4 flex items-center justify-center relative">
                        <span class="text-4xl">🎮</span>
                        <span class="absolute top-2 right-2 bg-indigo-600/80 text-[10px] px-2.5 py-1 rounded-full text-white font-bold"><?= htmlspecialchars($game['category']) ?></span>
                    </div>
                    <div>
                        <h3 class="font-bold text-base"><?= htmlspecialchars($game['title']) ?></h3>
                        <p class="text-xs text-slate-400 line-clamp-2 mt-1 mb-4"><?= htmlspecialchars($game['description']) ?></p>
                    </div>
                    <a href="/login" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-center py-2.5 rounded-xl text-xs font-bold transition">Play Now</a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
