<?php
$current_page = $current_page ?? 'dashboard';

// Fetch unread notification count
$unread_notifications_count = 0;
if (isset($_SESSION['provider_id'])) {
    $provider_id = (int)$_SESSION['provider_id'];
    $unread_query = $conn->query("SELECT COUNT(*) as count FROM notifications WHERE workerId = $provider_id AND isRead = 0");
    if ($unread_query && $row = $unread_query->fetch_assoc()) {
        $unread_notifications_count = $row['count'];
    }
}
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <a href="index.php" class="sidebar-logo">
            <i class="fa-solid fa-bolt" style="color:#D4AF37;"></i> QuickGo <span>Provider</span>
        </a>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="index.php" class="<?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="my-services.php" class="<?php echo ($current_page == 'my_services') ? 'active' : ''; ?>">
                <i class="fa-solid fa-briefcase"></i> My Services
            </a>
        </li>
        <li>
            <a href="add-service.php" class="<?php echo ($current_page == 'add_service') ? 'active' : ''; ?>">
                <i class="fa-solid fa-circle-plus"></i> Add New Service
            </a>
        </li>
        <li>
            <a href="booking-requests.php" class="<?php echo ($current_page == 'booking_requests') ? 'active' : ''; ?>">
                <i class="fa-solid fa-calendar-check"></i> Booking Requests
            </a>
        </li>
        <li>
            <a href="earnings.php" class="<?php echo ($current_page == 'earnings') ? 'active' : ''; ?>">
                <i class="fa-solid fa-wallet"></i> Earnings & Payouts
            </a>
        </li>
        <li>
            <a href="reviews.php" class="<?php echo ($current_page == 'reviews') ? 'active' : ''; ?>">
                <i class="fa-solid fa-star"></i> Customer Reviews
            </a>
        </li>
        <li>
            <a href="notifications.php" class="<?php echo ($current_page == 'notifications') ? 'active' : ''; ?>">
                <i class="fa-solid fa-bell"></i> Notifications
                <?php if ($unread_notifications_count > 0): ?>
                    <span style="margin-left:auto; background:var(--danger); color:#fff; font-size:11px; padding:2px 8px; border-radius:10px;">
                        <?php echo $unread_notifications_count; ?>
                    </span>
                <?php endif; ?>
            </a>
        </li>
        <li>
            <a href="profile.php" class="<?php echo ($current_page == 'profile') ? 'active' : ''; ?>">
                <i class="fa-solid fa-user-gear"></i> Profile Management
            </a>
        </li>
        <li>
            <a href="settings.php" class="<?php echo ($current_page == 'settings') ? 'active' : ''; ?>">
                <i class="fa-solid fa-sliders"></i> Account Settings
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="logout.php" class="btn btn-danger" style="width:100%; justify-content:center;">
            <i class="fa-solid fa-right-from-bracket"></i> Log Out
        </a>
    </div>
</aside>
