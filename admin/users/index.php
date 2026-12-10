<?php
require_once __DIR__ . '/../includes/auth.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];
    if ($action === 'block') {
        $db->prepare("UPDATE users SET status = 'blocked' WHERE id = ?")->execute([$id]);
    } elseif ($action === 'unblock') {
        $db->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$id]);
    }
    header('Location: /admin/users/index.php');
    exit;
}

$users = $db->query("SELECT u.*, w.balance FROM users u LEFT JOIN wallets w ON u.id = w.user_id ORDER BY u.id DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold">User Management</h2>
        <p class="text-xs text-slate-400">View and manage registered players</p>
    </div>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-800/50 text-xs text-slate-400 uppercase border-b border-slate-800">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Username</th>
                <th class="p-4">Email</th>
                <th class="p-4">Balance</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php foreach($users as $u): ?>
                <tr>
                    <td class="p-4 font-mono text-xs">#<?= $u['id'] ?></td>
                    <td class="p-4 font-bold"><?= htmlspecialchars($u['username']) ?></td>
                    <td class="p-4 text-slate-400 text-xs"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="p-4 font-bold text-emerald-400">$<?= number_format($u['balance'] ?? 0, 2) ?></td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $u['status'] === 'active' ? 'bg-emerald-500/20 text-emerald-400' : 'bg-rose-500/20 text-rose-400' ?>">
                            <?= ucfirst($u['status']) ?>
                        </span>
                    </td>
                    <td class="p-4 text-right">
                        <?php if ($u['status'] === 'active'): ?>
                            <a href="?action=block&id=<?= $u['id'] ?>" class="text-xs text-rose-400 hover:underline">Block</a>
                        <?php else: ?>
                            <a href="?action=unblock&id=<?= $u['id'] ?>" class="text-xs text-emerald-400 hover:underline">Unblock</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
