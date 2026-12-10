<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../app/Services/WalletService.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);
    $gateway = trim($_POST['gateway'] ?? 'manual_bank');
    $ref = trim($_POST['transaction_ref'] ?? '');

    if ($amount >= 10) {
        $stmt = $db->prepare("INSERT INTO deposits (user_id, amount, gateway, transaction_ref, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$userId, $amount, $gateway, $ref]);
        
        // For demo convenience, automatically approve and credit
        $depositId = $db->lastInsertId();
        $db->prepare("UPDATE deposits SET status = 'approved' WHERE id = ?")->execute([$depositId]);
        \App\Services\WalletService::credit($userId, $amount, 'deposit', 'DEP-' . $depositId, 'Deposit via ' . $gateway);

        $success = 'Deposit request successful! $' . number_format($amount, 2) . ' credited to your wallet.';
    } else {
        $error = 'Minimum deposit amount is $10.00.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-xl font-bold mb-1">Add Funds (Deposit)</h2>
    <p class="text-xs text-slate-400">Secure instant wallet funding</p>
</div>

<?php if ($success): ?>
    <div class="p-3 mb-4 bg-emerald-500/20 border border-emerald-500/50 text-emerald-300 rounded-xl text-xs"><?= $success ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="p-3 mb-4 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-xl text-xs"><?= $error ?></div>
<?php endif; ?>

<form method="POST" class="space-y-4">
    <div>
        <label class="block text-sm text-slate-400 mb-1">Amount ($)</label>
        <input type="number" step="0.01" name="amount" min="10" value="50" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Payment Method</label>
        <select name="gateway" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500">
            <option value="manual_bank">Bank Transfer / UPI</option>
            <option value="crypto">USDT / Crypto</option>
            <option value="stripe">Credit / Debit Card</option>
        </select>
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Transaction Reference / UTR</label>
        <input type="text" name="transaction_ref" placeholder="TXN123456789" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500">
    </div>
    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-indigo-600/30">Submit Deposit</button>
</form>

<?php require_once __DIR__ . '/includes/bottom-nav.php'; ?>
