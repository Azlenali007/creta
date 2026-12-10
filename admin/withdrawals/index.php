<?php
require_once __DIR__ . '/../includes/auth.php';

$withdrawals = $db->query("SELECT w.*, u.username FROM withdrawals w JOIN users u ON w.user_id = u.id ORDER BY w.id DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold">Withdrawal Management</h2>
    <p class="text-xs text-slate-400">Review and process player withdrawal requests</p>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-800/50 text-xs text-slate-400 uppercase border-b border-slate-800">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">User</th>
                <th class="p-4">Amount</th>
                <th class="p-4">Payment Details</th>
                <th class="p-4">Status</th>
                <th class="p-4 text-right">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            <?php foreach($withdrawals as $w): ?>
                <tr>
                    <td class="p-4 font-mono text-xs">#<?= $w['id'] ?></td>
                    <td class="p-4 font-bold"><?= htmlspecialchars($w['username']) ?></td>
                    <td class="p-4 font-bold text-rose-400">$<?= number_format($w['amount'], 2) ?></td>
                    <td class="p-4 text-xs text-slate-300"><?= htmlspecialchars($w['payment_details']) ?></td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400">
                            <?= ucfirst($w['status']) ?>
                        </span>
                    </td>
                    <td class="p-4 text-right text-xs text-slate-400"><?= $w['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
