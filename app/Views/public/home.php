<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../../app/Core/Database.php';

$games = [];
$categories = [];
try {
    $db = \App\Core\Database::getInstance();
    $games = $db->query("SELECT * FROM games WHERE status = 1 ORDER BY is_featured DESC LIMIT 6")->fetchAll();
    $categories = $db->query("SELECT DISTINCT category FROM games WHERE status = 1")->fetchAll();
} catch (\Exception $e) {
    // Database might not be installed yet
}
?>

<!-- Hero Section -->
<section class="relative overflow-hidden py-20 px-6 text-center bg-gradient-to-b from-indigo-950/40 to-slate-950">
    <div class="max-w-4xl mx-auto space-y-6">
        <span class="inline-block bg-indigo-500/10 text-indigo-400 border border-indigo-500/30 text-xs px-4 py-1.5 rounded-full font-semibold">Next-Gen Gaming Platform</span>
        <h1 class="text-4xl md:text-6xl font-black tracking-tight bg-gradient-to-r from-white via-slate-200 to-indigo-300 bg-clip-text text-transparent">
            Play, Win & Earn Instant Rewards
        </h1>
        <p class="text-slate-400 text-base md:text-lg max-w-2xl mx-auto">
            Experience high-performance skill games, immersive slots, and instant secure payouts on the world's most trusted gaming platform.
        </p>
        <div class="flex justify-center gap-4 pt-4">
            <a href="/register" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3.5 rounded-2xl shadow-xl shadow-indigo-600/30 transition">Get Started ($100 Bonus)</a>
            <a href="/games" class="bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-200 font-bold px-8 py-3.5 rounded-2xl transition">Explore Games</a>
        </div>
    </div>
</section>

<!-- Featured Games Section -->
<section class="max-w-7xl mx-auto px-6 py-16">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold">Featured Games</h2>
            <p class="text-xs text-slate-400 mt-1">Top rated games with highest win multipliers</p>
        </div>
        <a href="/games" class="text-xs font-semibold text-indigo-400 hover:underline">View All Games →</a>
    </div>

    <?php if (empty($games)): ?>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
            <span class="text-4xl mb-3 block">🎮</span>
            <h3 class="font-bold text-base text-white">Games Are Being Loaded</h3>
            <p class="text-xs text-slate-400 mt-1">Please complete the installation wizard or check back soon.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php foreach($games as $game): ?>
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between hover:border-indigo-500/50 transition group">
                    <div class="h-36 bg-gradient-to-br from-indigo-950 to-slate-900 rounded-xl mb-4 flex items-center justify-center relative overflow-hidden group-hover:scale-[1.02] transition">
                        <span class="text-4xl">🎲</span>
                        <span class="absolute top-2 right-2 bg-indigo-600/80 text-[10px] px-2.5 py-1 rounded-full text-white font-bold"><?= htmlspecialchars($game['category']) ?></span>
                    </div>
                    <div>
                        <h3 class="font-bold text-base"><?= htmlspecialchars($game['title']) ?></h3>
                        <p class="text-xs text-slate-400 line-clamp-2 mt-1 mb-4"><?= htmlspecialchars($game['description']) ?></p>
                    </div>
                    <a href="/login" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-center py-2.5 rounded-xl text-xs font-bold transition shadow-md shadow-indigo-600/20">Play Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- How It Works Section -->
<section class="bg-slate-950/50 border-y border-slate-900 py-16 px-6">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-xl mx-auto mb-12">
            <h2 class="text-2xl font-bold">How It Works</h2>
            <p class="text-xs text-slate-400 mt-1">Start playing and earning in 3 simple steps</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 text-center space-y-3">
                <div class="w-12 h-12 bg-indigo-600/20 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto text-xl font-bold border border-indigo-500/30">1</div>
                <h3 class="font-bold text-base">Create Account</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Sign up in seconds and claim your instant welcome bonus to kickstart your journey.</p>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 text-center space-y-3">
                <div class="w-12 h-12 bg-indigo-600/20 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto text-xl font-bold border border-indigo-500/30">2</div>
                <h3 class="font-bold text-base">Choose Game</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Browse our vast lobby of skill-based games, slots, and interactive casino titles.</p>
            </div>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 text-center space-y-3">
                <div class="w-12 h-12 bg-indigo-600/20 text-indigo-400 rounded-2xl flex items-center justify-center mx-auto text-xl font-bold border border-indigo-500/30">3</div>
                <h3 class="font-bold text-base">Instant Payouts</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Win rewards and withdraw your earnings directly to your bank account or crypto wallet.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
