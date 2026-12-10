<?php
require_once __DIR__ . '/../includes/auth.php';

$deposits = $db->query("SELECT d.*, u.username FROM deposits d JOIN users u ON d.user_id = u.id ORDER BY d.id DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold">Deposit Management</h2>
    <p class="text-xs text-slate-400">Review player deposits and payment references</p>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-800/50 text-xs text-slate-400 uppercase border-b border-slate-800">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">User</th>
                <th class="p-4">Amount</th>
                <th class="p-4">Gateway</th>
                <th class="p-4">Reference</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php foreach($deposits as $d): ?>
                <tr>
                    <td class="p-4 font-mono text-xs">#<?= $d['id'] ?></td>
                    <td class="p-4 font-bold"><?= htmlspecialchars($d['username']) ?></td>
                    <td class="p-4 font-bold text-emerald-400">$<?= number_format($d['amount'], 2) ?></td>
                    <td class="p-4 uppercase text-xs"><?= htmlspecialchars($d['gateway']) ?></td>
                    <td class="p-4 font-mono text-xs text-slate-400"><?= htmlspecialchars($d['transaction_ref'] ?? '-') ?></td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-400">
                            <?= ucfirst($d['status']) ?>
                        </span>
                    </td>
                    <td class="p-4 text-right text-xs text-slate-400"><?= $d['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
