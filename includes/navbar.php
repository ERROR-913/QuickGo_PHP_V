<?php
$provider_id = (int)($_SESSION['provider_id'] ?? 0);
$provider_name = $_SESSION['provider_name'] ?? 'Provider';
$provider_email = $_SESSION['provider_email'] ?? '';
$availability = 'Online';
$profile_img = 'assets/images/default-avatar.png';

if ($provider_id > 0 && isset($conn)) {
    $p_res = $conn->query("SELECT availability_status, profile_image FROM workers WHERE id = $provider_id");
    if ($p_res && $p_row = $p_res->fetch_assoc()) {
        $availability = $p_row['availability_status'] ?? 'Online';
        if (!empty($p_row['profile_image'])) {
            $profile_img = $p_row['profile_image'];
        }
    }
}
$is_online = (strtolower($availability) === 'online');
?>
<header class="navbar">
    <div class="navbar-title">
        <h2><?php echo isset($page_title) ? htmlspecialchars($page_title) : "Provider Portal"; ?></h2>
    </div>

    <div class="navbar-actions">
        <!-- Availability Toggle Form -->
        <form action="actions/toggle_availability.php" method="POST" style="display:inline;">
            <button type="submit" class="availability-pill <?php echo $is_online ? 'online' : 'offline'; ?>" title="Click to toggle availability">
                <span class="status-dot"></span>
                <span><?php echo $is_online ? 'Available / Online' : 'Offline / Busy'; ?></span>
            </button>
        </form>

        <!-- Notifications Dropdown / Icon -->
        <a href="notifications.php" style="color:var(--text-muted); font-size:18px; position:relative; text-decoration:none;">
            <i class="fa-solid fa-bell"></i>
            <?php if (isset($unread_notifications_count) && $unread_notifications_count > 0): ?>
                <span style="position:absolute; top:-6px; right:-6px; background:var(--danger); width:8px; height:8px; border-radius:50%;"></span>
            <?php endif; ?>
        </a>

        <!-- User Profile Quick Link -->
        <a href="profile.php" class="nav-profile">
            <img src="<?php echo htmlspecialchars($profile_img); ?>" alt="Profile" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($provider_name); ?>&background=D4AF37&color=111';">
            <div>
                <div style="font-size:14px; font-weight:600; color:#fff;"><?php echo htmlspecialchars($provider_name); ?></div>
                <div style="font-size:12px; color:var(--text-muted);"><?php echo htmlspecialchars($provider_email); ?></div>
            </div>
        </a>
    </div>
</header>
