<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalDeposits = $db->query("SELECT SUM(amount) FROM deposits WHERE status = 'approved'")->fetchColumn() ?: 0;
$totalWithdrawals = $db->query("SELECT SUM(amount) FROM withdrawals WHERE status = 'approved'")->fetchColumn() ?: 0;
$pendingDeposits = $db->query("SELECT COUNT(*) FROM deposits WHERE status = 'pending'")->fetchColumn();
$pendingWithdrawals = $db->query("SELECT COUNT(*) FROM withdrawals WHERE status = 'pending'")->fetchColumn();
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold">Admin Dashboard</h2>
    <p class="text-xs text-slate-400">Platform overview and statistics</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
        <span class="text-xs text-slate-400">Total Users</span>
        <h3 class="text-2xl font-bold mt-1"><?= number_format($totalUsers) ?></h3>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
        <span class="text-xs text-slate-400">Total Approved Deposits</span>
        <h3 class="text-2xl font-bold text-emerald-400 mt-1">$<?= number_format($totalDeposits, 2) ?></h3>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
        <span class="text-xs text-slate-400">Pending Deposits</span>
        <h3 class="text-2xl font-bold text-amber-400 mt-1"><?= number_format($pendingDeposits) ?></h3>
    </div>
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5">
        <span class="text-xs text-slate-400">Pending Withdrawals</span>
        <h3 class="text-2xl font-bold text-rose-400 mt-1"><?= number_format($pendingWithdrawals) ?></h3>
    </div>
</div>

<div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
    <h3 class="font-bold text-base mb-4">Financial Overview</h3>
    <canvas id="financialChart" height="100"></canvas>
</div>

<script>
const ctx = document.getElementById('financialChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Deposits', 'Withdrawals'],
        datasets: [{
            label: 'Amount ($)',
            data: [<?= $totalDeposits ?>, <?= $totalWithdrawals ?>],
            backgroundColor: ['#10b981', '#f43f5e']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
