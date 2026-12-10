<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../app/Services/WalletService.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float)($_POST['amount'] ?? 0);
    $details = trim($_POST['payment_details'] ?? '');

    if ($amount >= 20) {
        if ($currentWallet['balance'] >= $amount) {
            $stmt = $db->prepare("INSERT INTO withdrawals (user_id, amount, payment_details, status) VALUES (?, ?, ?, 'pending')");
            $stmt->execute([$userId, $amount, $details]);
            
            // Debit wallet
            \App\Services\WalletService::debit($userId, $amount, 'withdrawal', 'WDR-' . $db->lastInsertId(), 'Withdrawal request to ' . $details);

            $success = 'Withdrawal request submitted successfully! Pending admin approval.';
        } else {
            $error = 'Insufficient wallet balance.';
        }
    } else {
        $error = 'Minimum withdrawal amount is $20.00.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-6">
    <h2 class="text-xl font-bold mb-1">Withdraw Funds</h2>
    <p class="text-xs text-slate-400">Request payout to your bank or crypto wallet</p>
</div>

<?php if ($success): ?>
    <div class="p-3 mb-4 bg-emerald-500/20 border border-emerald-500/50 text-emerald-300 rounded-xl text-xs"><?= $success ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="p-3 mb-4 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-xl text-xs"><?= $error ?></div>
<?php endif; ?>

<form method="POST" class="space-y-4">
    <div>
        <label class="block text-sm text-slate-400 mb-1">Withdrawal Amount ($)</label>
        <input type="number" step="0.01" name="amount" min="20" value="50" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500">
    </div>
    <div>
        <label class="block text-sm text-slate-400 mb-1">Bank / UPI / Crypto Details</label>
        <textarea name="payment_details" placeholder="Account Number, IFSC / UPI ID / Wallet Address" required class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-white focus:outline-none focus:border-indigo-500 h-24"></textarea>
    </div>
    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 rounded-xl transition shadow-lg shadow-indigo-600/30">Request Withdrawal</button>
</form>

<?php require_once __DIR__ . '/includes/bottom-nav.php'; ?>
