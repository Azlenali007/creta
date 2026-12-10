<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

$txStmt = $db->prepare("SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY id DESC LIMIT 20");
$txStmt->execute([$userId]);
$transactions = $txStmt->fetchAll();
?>

<div class="bg-gradient-to-r from-indigo-900/50 to-purple-900/50 border border-indigo-500/30 rounded-2xl p-6 mb-6 text-center">
    <span class="text-xs text-indigo-300 uppercase tracking-wider font-semibold">Available Balance</span>
    <h1 class="text-3xl font-black text-emerald-400 mt-1">$<?= number_format($currentWallet['balance'], 2) ?></h1>
    <div class="mt-4 flex gap-3">
        <a href="/user/deposit.php" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white text-center py-2.5 rounded-xl text-xs font-bold transition">Deposit</a>
        <a href="/user/withdraw.php" class="flex-1 bg-slate-800 hover:bg-slate-700 text-white text-center py-2.5 rounded-xl text-xs font-bold transition">Withdraw</a>
    </div>
</div>

<div class="space-y-3">
    <h3 class="font-bold text-sm text-slate-400">Transaction Ledger</h3>
    <?php if (empty($transactions)): ?>
        <p class="text-center text-xs text-slate-500 py-6">No recent transactions.</p>
    <?php else: ?>
        <?php foreach($transactions as $tx): ?>
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-3 flex justify-between items-center text-xs">
                <div>
                    <span class="font-bold capitalize text-white"><?= htmlspecialchars($tx['type']) ?></span>
                    <p class="text-slate-400 text-[10px] mt-0.5"><?= $tx['created_at'] ?></p>
                </div>
                <span class="font-bold <?= $tx['amount'] > 0 ? 'text-emerald-400' : 'text-rose-400' ?>">
                    <?= $tx['amount'] > 0 ? '+' : '' ?><?= number_format($tx['amount'], 2) ?>
                </span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/bottom-nav.php'; ?>
