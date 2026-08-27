<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Booking Requests";
$current_page = "booking_requests";

$provider_id = (int)$_SESSION['provider_id'];
$filter = strtolower($_GET['filter'] ?? 'all');

$where_clause = "WHERE workerId = $provider_id";
if (in_array($filter, ['pending', 'confirmed', 'completed', 'cancelled'])) {
    $filter_escaped = db_escape(ucfirst($filter));
    $where_clause .= " AND status = '$filter_escaped'";
}

$bookings_result = null;
if (isset($conn)) {
    $bookings_result = $conn->query("SELECT * FROM bookings $where_clause ORDER BY id DESC");
}

$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="main-wrapper">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="content-body">
        <div class="page-header">
            <div class="page-title">
                <h1>Booking Requests & Jobs</h1>
                <p>Track incoming job requests, accept bookings, and mark completed jobs.</p>
            </div>
        </div>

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

        <!-- Status Filter Tabs -->
        <div style="display:flex; gap:10px; margin-bottom:25px; flex-wrap:wrap;">
            <a href="booking-requests.php?filter=all" class="btn btn-sm <?php echo ($filter === 'all') ? 'btn-primary' : ''; ?>" style="<?php echo ($filter !== 'all') ? 'background:rgba(255,255,255,0.06); color:var(--text-muted);' : ''; ?>">All Jobs</a>
            <a href="booking-requests.php?filter=pending" class="btn btn-sm <?php echo ($filter === 'pending') ? 'btn-primary' : ''; ?>" style="<?php echo ($filter !== 'pending') ? 'background:rgba(255,255,255,0.06); color:var(--text-muted);' : ''; ?>">Pending</a>
            <a href="booking-requests.php?filter=confirmed" class="btn btn-sm <?php echo ($filter === 'confirmed') ? 'btn-primary' : ''; ?>" style="<?php echo ($filter !== 'confirmed') ? 'background:rgba(255,255,255,0.06); color:var(--text-muted);' : ''; ?>">Confirmed</a>
            <a href="booking-requests.php?filter=completed" class="btn btn-sm <?php echo ($filter === 'completed') ? 'btn-primary' : ''; ?>" style="<?php echo ($filter !== 'completed') ? 'background:rgba(255,255,255,0.06); color:var(--text-muted);' : ''; ?>">Completed</a>
            <a href="booking-requests.php?filter=cancelled" class="btn btn-sm <?php echo ($filter === 'cancelled') ? 'btn-primary' : ''; ?>" style="<?php echo ($filter !== 'cancelled') ? 'background:rgba(255,255,255,0.06); color:var(--text-muted);' : ''; ?>">Cancelled</a>
        </div>

        <!-- Bookings Table -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer Info</th>
                            <th>Service Title</th>
                            <th>Address / Location</th>
                            <th>Scheduled Date</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (isset($bookings_result) && $bookings_result->num_rows > 0): ?>
                            <?php while ($b = $bookings_result->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-weight:700;">#<?php echo $b['id']; ?></td>
                                    <td>
                                        <div style="font-weight:600; color:#fff;"><?php echo htmlspecialchars($b['userName']); ?></div>
                                        <div style="font-size:12px; color:var(--text-muted);"><?php echo htmlspecialchars($b['userPhone'] ?? '+91 98765 43210'); ?></div>
                                    </td>
                                    <td><?php echo htmlspecialchars($b['title']); ?></td>
                                    <td>
                                        <div style="max-width:200px; font-size:13px; color:var(--text-muted); text-overflow:ellipsis; overflow:hidden; white-space:nowrap;">
                                            <?php echo htmlspecialchars($b['address'] ?? 'Surat, Gujarat'); ?>
                                        </div>
                                    </td>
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
                                        <div style="display:flex; gap:6px;">
                                            <?php if ($st === 'pending'): ?>
                                                <a href="actions/update_booking_action.php?id=<?php echo $b['id']; ?>&status=Confirmed" class="btn btn-sm btn-success">
                                                    Accept
                                                </a>
                                                <a href="actions/update_booking_action.php?id=<?php echo $b['id']; ?>&status=Cancelled" class="btn btn-sm btn-danger" onclick="return confirm('Reject booking request?');">
                                                    Reject
                                                </a>
                                            <?php elseif ($st === 'confirmed'): ?>
                                                <a href="actions/update_booking_action.php?id=<?php echo $b['id']; ?>&status=Completed" class="btn btn-sm btn-indigo">
                                                    <i class="fa-solid fa-check"></i> Mark Complete
                                                </a>
                                            <?php endif; ?>

                                            <a href="booking-details.php?id=<?php echo $b['id']; ?>" class="btn btn-sm" style="background:rgba(255,255,255,0.08); color:#fff;">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align:center; padding:40px; color:var(--text-muted);">
                                    No booking requests found for this filter.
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
