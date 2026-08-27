<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Notifications";
$current_page = "notifications";

$provider_id = (int)$_SESSION['provider_id'];

$notifications = null;
if (isset($conn)) {
    $notifications = $conn->query("SELECT * FROM notifications WHERE workerId = $provider_id ORDER BY id DESC");
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="main-wrapper">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="content-body">
        <div class="page-header">
            <div class="page-title">
                <h1>Notification Center</h1>
                <p>System updates, new customer bookings, and payout status alerts.</p>
            </div>
            <a href="actions/notification_action.php?action=mark_all_read" class="btn btn-sm btn-indigo">
                <i class="fa-solid fa-check-double"></i> Mark All as Read
            </a>
        </div>

        <div style="display:flex; flex-direction:column; gap:12px; max-width:800px;">
            <?php if (isset($notifications) && $notifications->num_rows > 0): ?>
                <?php while ($n = $notifications->fetch_assoc()): ?>
                    <div style="background:var(--bg-card); border:1px solid <?php echo ($n['isRead'] == 0) ? 'var(--border-glow)' : 'var(--border-color)'; ?>; border-radius:12px; padding:18px 22px; display:flex; align-items:center; justify-content:space-between;">
                        <div style="display:flex; align-items:center; gap:16px;">
                            <div style="width:40px; height:40px; border-radius:10px; background:rgba(99,102,241,0.15); color:var(--primary); display:flex; align-items:center; justify-content:center; font-size:18px;">
                                <i class="fa-solid fa-bell"></i>
                            </div>
                            <div>
                                <div style="font-weight:600; color:#fff; font-size:15px; margin-bottom:2px; display:flex; align-items:center; gap:8px;">
                                    <?php echo htmlspecialchars($n['title']); ?>
                                    <?php if ($n['isRead'] == 0): ?>
                                        <span class="badge badge-pending" style="font-size:10px; padding:2px 6px;">New</span>
                                    <?php endif; ?>
                                </div>
                                <div style="color:var(--text-muted); font-size:13px;"><?php echo htmlspecialchars($n['message']); ?></div>
                                <div style="color:var(--text-sub); font-size:11px; margin-top:4px;"><?php echo date('M d, Y h:i A', strtotime($n['createdAt'])); ?></div>
                            </div>
                        </div>

                        <div style="display:flex; gap:8px;">
                            <?php if ($n['isRead'] == 0): ?>
                                <a href="actions/notification_action.php?action=mark_read&id=<?php echo $n['id']; ?>" class="btn btn-sm btn-success" title="Mark Read">
                                    <i class="fa-solid fa-check"></i>
                                </a>
                            <?php endif; ?>
                            <a href="actions/notification_action.php?action=delete&id=<?php echo $n['id']; ?>" class="btn btn-sm btn-danger" title="Delete">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:14px; padding:40px; text-align:center; color:var(--text-muted);">
                    <i class="fa-solid fa-bell-slash" style="font-size:36px; margin-bottom:12px;"></i>
                    <p>No notifications available right now.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
