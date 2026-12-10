<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$query = "SELECT * FROM games WHERE status = 1";
$params = [];
if ($search) {
    $query .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
}
if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}
$query .= " ORDER BY display_order ASC, id DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$games = $stmt->fetchAll();

$categories = $db->query("SELECT DISTINCT category FROM games WHERE status = 1")->fetchAll();
?>

<div class="mb-6">
    <h2 class="text-xl font-bold mb-4">Game Lobby</h2>
    <form method="GET" class="space-y-3">
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search games..." class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
        <div class="flex gap-2 overflow-x-auto pb-2">
            <a href="/user/games.php" class="px-3 py-1.5 rounded-xl text-xs font-medium whitespace-nowrap <?= !$category ? 'bg-indigo-600 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' ?>">All Categories</a>
            <?php foreach ($categories as $cat): ?>
                <a href="/user/games.php?category=<?= urlencode($cat['category']) ?>" class="px-3 py-1.5 rounded-xl text-xs font-medium whitespace-nowrap <?= $category === $cat['category'] ? 'bg-indigo-600 text-white' : 'bg-slate-900 text-slate-400 border border-slate-800' ?>"><?= htmlspecialchars($cat['category']) ?></a>
            <?php endforeach; ?>
        </div>
    </form>
</div>

<div class="grid grid-cols-2 gap-4">
    <?php if (empty($games)): ?>
        <p class="col-span-2 text-center text-slate-500 py-8">No games found.</p>
    <?php else: ?>
        <?php foreach($games as $game): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-3 flex flex-col justify-between hover:border-indigo-500/50 transition">
                <div class="h-28 bg-gradient-to-br from-indigo-950 to-slate-900 rounded-xl mb-3 flex items-center justify-center relative">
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
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/bottom-nav.php'; ?>
