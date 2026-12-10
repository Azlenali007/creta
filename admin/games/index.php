<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = strtolower(trim($_POST['slug'] ?? ''));
    $category = trim($_POST['category'] ?? 'Slots');
    $description = trim($_POST['description'] ?? '');

    if ($title && $slug) {
        $stmt = $db->prepare("INSERT INTO games (title, slug, category, description, status) VALUES (?, ?, ?, ?, 1)");
        $stmt->execute([$title, $slug, $category, $description]);
        header('Location: /admin/games/index.php');
        exit;
    }
}

$games = $db->query("SELECT * FROM games ORDER BY id DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-6 flex justify-between items-center" x-data="{ open: false }">
    <div>
        <h2 class="text-2xl font-bold">Game Management</h2>
        <p class="text-xs text-slate-400">Add and manage platform games</p>
    </div>
    <button @click="open = true" class="bg-indigo-600 hover:bg-indigo-500 text-white font-medium px-4 py-2 rounded-xl text-xs transition">+ Add Game</button>
</div>

<!-- Add Game Modal -->
<div x-show="open" class="fixed inset-0 bg-slate-950/80 flex items-center justify-center p-4 z-50" style="display: none;">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-6">
        <h3 class="font-bold text-lg mb-4">Add New Game</h3>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm text-slate-400 mb-1">Game Title</label>
                <input type="text" name="title" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Slug</label>
                <input type="text" name="slug" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Category</label>
                <input type="text" name="category" value="Slots" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white">
            </div>
            <div>
                <label class="block text-sm text-slate-400 mb-1">Description</label>
                <textarea name="description" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-2 text-white h-20"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="open = false" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded-xl text-xs">Cancel</button>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-2 rounded-xl text-xs font-bold">Save Game</button>
            </div>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <?php foreach($games as $game): ?>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between">
            <div>
                <span class="text-[10px] bg-indigo-600/20 text-indigo-400 px-2 py-0.5 rounded-full font-bold"><?= htmlspecialchars($game['category']) ?></span>
                <h3 class="font-bold text-base mt-2"><?= htmlspecialchars($game['title']) ?></h3>
                <p class="text-xs text-slate-400 line-clamp-2 mt-1"><?= htmlspecialchars($game['description']) ?></p>
            </div>
            <div class="mt-4 pt-4 border-t border-slate-800 flex justify-between items-center text-xs">
                <span class="<?= $game['status'] ? 'text-emerald-400' : 'text-rose-400' ?>"><?= $game['status'] ? 'Active' : 'Inactive' ?></span>
                <a href="/user/game.php?id=<?= $game['id'] ?>" target="_blank" class="text-indigo-400 hover:underline">Play Demo →</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
