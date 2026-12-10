<?php
require_once __DIR__ . '/header.php';
require_once __DIR__ . '/../../app/Core/Database.php';

$featuredGames = [];
$popularGames = [];
$newGames = [];
$categories = [];

try {
    $db = \App\Core\Database::getInstance();
    $featuredGames = $db->query("SELECT * FROM games WHERE status = 1 AND is_featured = 1 LIMIT 4")->fetchAll();
    $popularGames = $db->query("SELECT * FROM games WHERE status = 1 ORDER BY id DESC LIMIT 4")->fetchAll();
    $newGames = $db->query("SELECT * FROM games WHERE status = 1 ORDER BY id DESC LIMIT 4")->fetchAll();
    $categories = $db->query("SELECT DISTINCT category FROM games WHERE status = 1")->fetchAll();
} catch (\Exception $e) {}
?>

<!-- Hero Section -->
<section class="relative overflow-hidden py-20 px-6 text-center bg-gradient-to-b from-indigo-950/40 to-slate-950">
    <div class="max-w-4xl mx-auto space-y-6">
        <span class="inline-block bg-indigo-500/10 text-indigo-400 border border-indigo-500/30 text-xs px-4 py-1.5 rounded-full font-semibold">Next-Gen Gaming Platform</span>
        <h1 class="text-4xl md:text-6xl font-black tracking-tight bg-gradient-to-r from-white via-slate-200 to-indigo-300 bg-clip-text text-transparent">
            Play, Win & Earn Instant Rewards
        </h1>
        <p class="text-slate-400 text-base md:text-lg max-w-2xl mx-auto">
            Experience high-performance skill games, immersive slots, and secure wallet transactions on the world's most trusted gaming platform.
        </p>
        <div class="flex justify-center gap-4 pt-4">
            <a href="/register" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-8 py-3.5 rounded-2xl shadow-xl shadow-indigo-600/30 transition">Get Started ($100 Bonus)</a>
            <a href="/games" class="bg-slate-900 hover:bg-slate-800 border border-slate-800 text-slate-200 font-bold px-8 py-3.5 rounded-2xl transition">Explore Games</a>
        </div>
    </div>
</section>

<!-- Featured Games Section -->
<section class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold">Featured Games</h2>
            <p class="text-xs text-slate-400 mt-1">Top rated games with highest multipliers</p>
        </div>
        <a href="/games" class="text-xs font-semibold text-indigo-400 hover:underline">View All Games →</a>
    </div>

    <?php if (empty($featuredGames)): ?>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center">
            <p class="text-slate-400 text-sm">No featured games available currently.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($featuredGames as $game): ?>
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
        </div>
    <?php endif; ?>
</section>

<!-- Popular Games Section -->
<section class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold">Popular Games</h2>
            <p class="text-xs text-slate-400 mt-1">Most played by our community</p>
        </div>
    </div>
    <?php if (empty($popularGames)): ?>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center text-slate-400 text-sm">No popular games available.</div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($popularGames as $game): ?>
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between hover:border-indigo-500/50 transition">
                    <div class="h-36 bg-gradient-to-br from-purple-950 to-slate-900 rounded-xl mb-4 flex items-center justify-center relative">
                        <span class="text-4xl">🔥</span>
                        <span class="absolute top-2 right-2 bg-purple-600/80 text-[10px] px-2.5 py-1 rounded-full text-white font-bold"><?= htmlspecialchars($game['category']) ?></span>
                    </div>
                    <div>
                        <h3 class="font-bold text-base"><?= htmlspecialchars($game['title']) ?></h3>
                        <p class="text-xs text-slate-400 line-clamp-2 mt-1 mb-4"><?= htmlspecialchars($game['description']) ?></p>
                    </div>
                    <a href="/login" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-center py-2.5 rounded-xl text-xs font-bold transition">Play Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- New Games Section -->
<section class="max-w-7xl mx-auto px-6 py-12">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold">New Releases</h2>
            <p class="text-xs text-slate-400 mt-1">Recently added titles</p>
        </div>
    </div>
    <?php if (empty($newGames)): ?>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 text-center text-slate-400 text-sm">No new games available.</div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($newGames as $game): ?>
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between hover:border-indigo-500/50 transition">
                    <div class="h-36 bg-gradient-to-br from-cyan-950 to-slate-900 rounded-xl mb-4 flex items-center justify-center relative">
                        <span class="text-4xl">🚀</span>
                        <span class="absolute top-2 right-2 bg-cyan-600/80 text-[10px] px-2.5 py-1 rounded-full text-white font-bold"><?= htmlspecialchars($game['category']) ?></span>
                    </div>
                    <div>
                        <h3 class="font-bold text-base"><?= htmlspecialchars($game['title']) ?></h3>
                        <p class="text-xs text-slate-400 line-clamp-2 mt-1 mb-4"><?= htmlspecialchars($game['description']) ?></p>
                    </div>
                    <a href="/login" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white text-center py-2.5 rounded-xl text-xs font-bold transition">Play Now</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Game Categories Section -->
<section class="max-w-7xl mx-auto px-6 py-12">
    <h2 class="text-2xl font-bold mb-6">Game Categories</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <?php if (empty($categories)): ?>
            <div class="col-span-full text-slate-400 text-xs">No categories found.</div>
        <?php else: ?>
            <?php foreach($categories as $cat): ?>
                <a href="/games?category=<?= urlencode($cat['category']) ?>" class="bg-slate-900 border border-slate-800 hover:border-indigo-500 p-6 rounded-2xl text-center transition group">
                    <span class="text-3xl mb-2 block group-hover:scale-110 transition">🎯</span>
                    <h3 class="font-bold text-sm text-white"><?= htmlspecialchars($cat['category']) ?></h3>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- How It Works Section -->
<section class="bg-slate-900/50 border-y border-slate-800 py-16 px-6">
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

<!-- Features Section -->
<section class="max-w-7xl mx-auto px-6 py-16">
    <div class="text-center max-w-xl mx-auto mb-12">
        <h2 class="text-2xl font-bold">Platform Features</h2>
        <p class="text-xs text-slate-400 mt-1">Built for performance and security</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h3 class="font-bold text-base mb-2">User Account & Wallet</h3>
            <p class="text-xs text-slate-400 leading-relaxed">Secure player profile with real-time balance tracking, deposit history, and withdrawal ledgers.</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h3 class="font-bold text-base mb-2">Dynamic Game Library</h3>
            <p class="text-xs text-slate-400 leading-relaxed">Extensive catalog of certified skill games, puzzle challenges, and slots with instant demo play.</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h3 class="font-bold text-base mb-2">24/7 Customer Support</h3>
            <p class="text-xs text-slate-400 leading-relaxed">Dedicated support tickets and instant assistance for all account and transaction inquiries.</p>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="max-w-4xl mx-auto px-6 py-16" x-data="{ selected: null }">
    <div class="text-center mb-12">
        <h2 class="text-2xl font-bold">Frequently Asked Questions</h2>
        <p class="text-xs text-slate-400 mt-1">Got questions? We've got answers.</p>
    </div>
    <div class="space-y-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <button @click="selected !== 1 ? selected = 1 : selected = null" class="w-full flex justify-between items-center text-left font-bold text-sm">
                <span>How do I create an account?</span>
                <span>↓</span>
            </button>
            <p x-show="selected === 1" class="text-xs text-slate-400 mt-3 leading-relaxed" style="display: none;">Click on the Register button in the top navigation, fill in your username, email, and password, and you're ready to start playing instantly.</p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
            <button @click="selected !== 2 ? selected = 2 : selected = null" class="w-full flex justify-between items-center text-left font-bold text-sm">
                <span>Are the games fair and secure?</span>
                <span>↓</span>
            </button>
            <p x-show="selected === 2" class="text-xs text-slate-400 mt-3 leading-relaxed" style="display: none;">Yes! All games run on verified certified algorithms with complete transaction ledgers and row-level database locking.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
