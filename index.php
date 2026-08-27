<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Provider Dashboard";
$current_page = "dashboard";

$provider_id = (int)$_SESSION['provider_id'];
$provider_name = $_SESSION['provider_name'];

// Fetch Stats from MySQL
$total_earnings = 0.00;
$active_bookings = 0;
$completed_jobs = 0;
$rating = 4.80;
$total_services = 0;

if (isset($conn)) {
    // Total Earnings
    $earn_res = $conn->query("SELECT SUM(price) as total FROM bookings WHERE workerId = $provider_id AND status = 'Completed'");
    if ($earn_res && $row = $earn_res->fetch_assoc()) {
        $total_earnings = (float)($row['total'] ?? 0.00);
    }

    // Active Bookings
    $act_res = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE workerId = $provider_id AND status IN ('Pending', 'Confirmed')");
    if ($act_res && $row = $act_res->fetch_assoc()) {
        $active_bookings = (int)$row['count'];
    }

    // Completed Jobs
    $comp_res = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE workerId = $provider_id AND status = 'Completed'");
    if ($comp_res && $row = $comp_res->fetch_assoc()) {
        $completed_jobs = (int)$row['count'];
    }

    // Worker rating & total services
    $w_res = $conn->query("SELECT rating FROM workers WHERE id = $provider_id");
    if ($w_res && $row = $w_res->fetch_assoc()) {
        $rating = (float)($row['rating'] ?? 4.80);
    }

    $serv_res = $conn->query("SELECT COUNT(*) as count FROM services WHERE workerId = $provider_id");
    if ($serv_res && $row = $serv_res->fetch_assoc()) {
        $total_services = (int)$row['count'];
    }

    // Fetch Recent Bookings
    $recent_bookings = $conn->query("SELECT * FROM bookings WHERE workerId = $provider_id ORDER BY id DESC LIMIT 5");
}

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="main-wrapper">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="content-body">
        <?php if (!empty($msg)): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($msg); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Welcome Banner -->
        <div style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(212, 175, 55, 0.15)); border: 1px solid var(--border-glow); border-radius: 16px; padding: 24px; margin-bottom: 30px; display:flex; align-items:center; justify-content:space-between;">
            <div>
                <h1 style="font-size:24px; color:#fff; font-weight:700;">Welcome Back, <?php echo htmlspecialchars($provider_name); ?>! 👋</h1>
                <p style="color:var(--text-muted); font-size:14px; margin-top:4px;">Here is what is happening with your services and bookings today.</p>
            </div>
            <div>
                <a href="add-service.php" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Post New Service
                </a>
            </div>
        </div>

        <!-- Metric Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>$<?php echo number_format($total_earnings, 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
                <div class="stat-icon gold">
                    <i class="fa-solid fa-dollar-sign"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $active_bookings; ?></h3>
                    <p>Active Requests</p>
                </div>
                <div class="stat-icon blue">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $completed_jobs; ?></h3>
                    <p>Completed Jobs</p>
                </div>
                <div class="stat-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo number_format($rating, 1); ?> ⭐</h3>
                    <p>Provider Rating</p>
                </div>
                <div class="stat-icon purple">
                    <i class="fa-solid fa-star"></i>
                </div>
            </div>
        </div>

        <!-- Recent Booking Requests Table -->
        <div class="table-card">
            <div class="table-header">
                <h3><i class="fa-solid fa-calendar-days" style="color:var(--accent-gold); margin-right:8px;"></i> Recent Booking Requests</h3>
                <a href="booking-requests.php" class="btn btn-sm btn-indigo">View All Bookings</a>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Service Title</th>
                            <th>Date & Time</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($recent_bookings) && $recent_bookings->num_rows > 0): ?>
                            <?php while ($b = $recent_bookings->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $b['id']; ?></td>
                                    <td>
                                        <div style="font-weight:600; color:#fff;"><?php echo htmlspecialchars($b['userName']); ?></div>
                                        <div style="font-size:12px; color:var(--text-muted);"><?php echo htmlspecialchars($b['userPhone'] ?? ''); ?></div>
                                    </td>
                                    <td><?php echo htmlspecialchars($b['title']); ?></td>
                                    <td>
                                        <?php echo date('M d, Y', strtotime($b['date'])); ?><br>
                                        <small style="color:var(--text-muted);"><?php echo htmlspecialchars($b['time'] ?? '10:00 AM'); ?></small>
                                    </td>
                                    <td style="font-weight:700; color:var(--accent-gold);">$<?php echo number_format($b['price'], 2); ?></td>
                                    <td>
                                        <?php
                                        $st = strtolower($b['status']);
                                        $badgeClass = 'badge-pending';
                                        if ($st === 'confirmed') $badgeClass = 'badge-confirmed';
                                        else if ($st === 'completed') $badgeClass = 'badge-completed';
                                        else if ($st === 'cancelled') $badgeClass = 'badge-cancelled';
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($b['status']); ?></span>
                                    </td>
                                    <td>
                                        <a href="booking-details.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-indigo">
                                            <i class="fa-solid fa-eye"></i> Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align:center; padding:30px; color:var(--text-muted);">
                                    No recent bookings found.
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
