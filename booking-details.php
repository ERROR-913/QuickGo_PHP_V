<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Booking Details";
$current_page = "booking_requests";

$provider_id = (int)$_SESSION['provider_id'];
$booking_id = (int)($_GET['id'] ?? 0);

$booking = null;
if ($booking_id > 0 && isset($conn)) {
    $res = $conn->query("SELECT * FROM bookings WHERE id = $booking_id AND workerId = $provider_id");
    if ($res && $res->num_rows > 0) {
        $booking = $res->fetch_assoc();
    }
}

if (!$booking) {
    header("Location: booking-requests.php?error=" . urlencode("Booking not found or permission denied."));
    exit();
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="main-wrapper">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="content-body">
        <div class="page-header">
            <div class="page-title">
                <h1>Booking Details #<?php echo $booking['id']; ?></h1>
                <p>Scheduled on <?php echo date('F d, Y', strtotime($booking['date'])); ?> at <?php echo htmlspecialchars($booking['time'] ?? '10:00 AM'); ?></p>
            </div>
            <a href="booking-requests.php" class="btn" style="background:rgba(255,255,255,0.08); color:#fff;">
                <i class="fa-solid fa-arrow-left"></i> Back to Requests
            </a>
        </div>

        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
            <!-- Left Info Column -->
            <div class="table-card" style="padding:24px;">
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-color); pb:16px; margin-bottom:20px;">
                    <h3 style="color:#fff; font-size:18px;"><i class="fa-solid fa-file-contract" style="color:var(--accent-gold); margin-right:8px;"></i> <?php echo htmlspecialchars($booking['title']); ?></h3>
                    <?php
                    $st = strtolower($booking['status']);
                    $badgeClass = 'badge-pending';
                    if ($st === 'confirmed') $badgeClass = 'badge-confirmed';
                    else if ($st === 'completed') $badgeClass = 'badge-completed';
                    else if ($st === 'cancelled') $badgeClass = 'badge-cancelled';
                    ?>
                    <span class="badge <?php echo $badgeClass; ?>" style="font-size:14px; padding:6px 14px;"><?php echo ucfirst($booking['status']); ?></span>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:25px;">
                    <div>
                        <div style="color:var(--text-muted); font-size:13px; margin-bottom:4px;">Customer Name</div>
                        <div style="font-size:16px; color:#fff; font-weight:600;"><?php echo htmlspecialchars($booking['userName']); ?></div>
                    </div>

                    <div>
                        <div style="color:var(--text-muted); font-size:13px; margin-bottom:4px;">Contact Phone</div>
                        <div style="font-size:16px; color:#fff; font-weight:600;"><?php echo htmlspecialchars($booking['userPhone'] ?? '+91 98765 43210'); ?></div>
                    </div>

                    <div>
                        <div style="color:var(--text-muted); font-size:13px; margin-bottom:4px;">Service Type</div>
                        <div style="font-size:15px; color:#fff;"><?php echo htmlspecialchars($booking['serviceType']); ?></div>
                    </div>

                    <div>
                        <div style="color:var(--text-muted); font-size:13px; margin-bottom:4px;">Date & Time</div>
                        <div style="font-size:15px; color:#fff;"><?php echo date('M d, Y', strtotime($booking['date'])); ?> (<?php echo htmlspecialchars($booking['time'] ?? '10:00 AM'); ?>)</div>
                    </div>
                </div>

                <div style="margin-bottom:25px; border-top:1px solid var(--border-color); pt:20px;">
                    <div style="color:var(--text-muted); font-size:13px; margin-bottom:6px;"><i class="fa-solid fa-location-dot" style="color:var(--danger);"></i> Service Location Address</div>
                    <div style="background:rgba(15,23,42,0.8); border:1px solid var(--border-color); border-radius:10px; padding:14px; color:#fff;">
                        <?php echo htmlspecialchars($booking['address'] ?? 'A-402, Royal Palace, Surat, Gujarat'); ?>
                    </div>
                </div>

                <?php if (!empty($booking['note'])): ?>
                    <div style="margin-bottom:25px;">
                        <div style="color:var(--text-muted); font-size:13px; margin-bottom:6px;"><i class="fa-solid fa-sticky-note" style="color:var(--warning);"></i> Special Customer Instructions</div>
                        <div style="background:rgba(245,158,11,0.1); border:1px solid rgba(245,158,11,0.3); border-radius:10px; padding:14px; color:var(--warning);">
                            <?php echo htmlspecialchars($booking['note']); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right Action Card -->
            <div class="table-card" style="padding:24px; align-self:start;">
                <h3 style="color:#fff; font-size:16px; margin-bottom:15px;"><i class="fa-solid fa-receipt" style="color:var(--accent-gold);"></i> Payment Summary</h3>
                
                <div style="display:flex; justify-content:space-between; margin-bottom:10px; color:var(--text-muted); font-size:14px;">
                    <span>Base Fare</span>
                    <span>$<?php echo number_format($booking['price'], 2); ?></span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:15px; color:var(--text-muted); font-size:14px;">
                    <span>Taxes & Fees</span>
                    <span>$0.00</span>
                </div>

                <div style="display:flex; justify-content:space-between; border-top:1px solid var(--border-color); pt:12px; margin-bottom:25px; font-size:18px; font-weight:700; color:#fff;">
                    <span>Total Amount</span>
                    <span style="color:var(--accent-gold);">$<?php echo number_format($booking['price'], 2); ?></span>
                </div>

                <h4 style="color:#fff; font-size:14px; margin-bottom:12px;">Update Status</h4>
                <div style="display:flex; flex-direction:column; gap:10px;">
                    <?php if ($st === 'pending'): ?>
                        <a href="actions/update_booking_action.php?id=<?php echo $booking['id']; ?>&status=Confirmed" class="btn btn-success" style="width:100%;">
                            <i class="fa-solid fa-check"></i> Accept Booking
                        </a>
                        <a href="actions/update_booking_action.php?id=<?php echo $booking['id']; ?>&status=Cancelled" onclick="return confirm('Reject this booking?');" class="btn btn-danger" style="width:100%;">
                            <i class="fa-solid fa-xmark"></i> Reject Booking
                        </a>
                    <?php elseif ($st === 'confirmed'): ?>
                        <a href="actions/update_booking_action.php?id=<?php echo $booking['id']; ?>&status=Completed" class="btn btn-indigo" style="width:100%;">
                            <i class="fa-solid fa-circle-check"></i> Mark Job Completed
                        </a>
                        <a href="actions/update_booking_action.php?id=<?php echo $booking['id']; ?>&status=Cancelled" onclick="return confirm('Cancel this confirmed booking?');" class="btn btn-danger" style="width:100%;">
                            <i class="fa-solid fa-ban"></i> Cancel Job
                        </a>
                    <?php else: ?>
                        <div style="text-align:center; padding:10px; background:rgba(255,255,255,0.05); border-radius:8px; color:var(--text-muted); font-size:13px;">
                            Job is completed or cancelled. Status is locked.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
