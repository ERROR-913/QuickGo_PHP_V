<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Earnings & Payouts";
$current_page = "earnings";

$provider_id = (int)$_SESSION['provider_id'];

$total_earned = 0.00;
$pending_payout = 0.00;
$completed_payouts = 0.00;
$transactions = null;

if (isset($conn)) {
    // Total Earned
    $e_res = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE workerId = $provider_id AND status = 'Completed' AND type = 'Earning'");
    if ($e_res && $row = $e_res->fetch_assoc()) {
        $total_earned = (float)($row['total'] ?? 0.00);
    }

    // Pending Payout
    $p_res = $conn->query("SELECT SUM(amount) as total FROM transactions WHERE workerId = $provider_id AND status = 'Pending'");
    if ($p_res && $row = $p_res->fetch_assoc()) {
        $pending_payout = (float)($row['total'] ?? 0.00);
    }

    // Transaction list
    $transactions = $conn->query("SELECT * FROM transactions WHERE workerId = $provider_id ORDER BY id DESC");
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="main-wrapper">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="content-body">
        <div class="page-header">
            <div class="page-title">
                <h1>Earnings Overview & Payouts</h1>
                <p>Track your job income, settlement status, and bank payout history.</p>
            </div>
            <a href="profile.php" class="btn btn-primary">
                <i class="fa-solid fa-building-columns"></i> Manage Bank Details
            </a>
        </div>

        <!-- Metric Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>$<?php echo number_format($total_earned, 2); ?></h3>
                    <p>Total Lifetime Earnings</p>
                </div>
                <div class="stat-icon gold">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>$<?php echo number_format($pending_payout, 2); ?></h3>
                    <p>Pending Processing</p>
                </div>
                <div class="stat-icon blue">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3>$<?php echo number_format($total_earned - $pending_payout, 2); ?></h3>
                    <p>Settled Payouts</p>
                </div>
                <div class="stat-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
        </div>

        <!-- Transactions History Table -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fa-solid fa-list-check" style="color:var(--accent-gold); margin-right:8px;"></i> Transaction Log</h3>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Transaction Code</th>
                            <th>Job ID</th>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($transactions) && $transactions->num_rows > 0): ?>
                            <?php while ($t = $transactions->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-weight:600; color:#fff;"><?php echo htmlspecialchars($t['transactionId']); ?></td>
                                    <td><?php echo $t['bookingId'] ? '#'.$t['bookingId'] : 'N/A'; ?></td>
                                    <td>
                                        <span class="badge badge-completed"><?php echo htmlspecialchars($t['type']); ?></span>
                                    </td>
                                    <td style="font-weight:700; color:var(--accent-gold);">$<?php echo number_format($t['amount'], 2); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($t['date'])); ?></td>
                                    <td>
                                        <?php $st = strtolower($t['status']); ?>
                                        <span class="badge <?php echo ($st === 'completed') ? 'badge-confirmed' : 'badge-pending'; ?>">
                                            <?php echo ucfirst($t['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center; padding:40px; color:var(--text-muted);">
                                    No financial transactions recorded yet.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
