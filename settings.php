<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Account Settings";
$current_page = "settings";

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
                <h1>Account Settings & Security</h1>
                <p>Manage security preferences and update your provider account credentials.</p>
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

        <div class="form-card" style="max-width: 600px;">
            <h3 style="color:#fff; font-size:18px; margin-bottom:20px;">
                <i class="fa-solid fa-key" style="color:var(--accent-gold); margin-right:8px;"></i> Change Password
            </h3>

            <form action="actions/change_password_action.php" method="POST">
                <div class="form-group" style="margin-bottom:18px;">
                    <label>Current Password *</label>
                    <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group" style="margin-bottom:18px;">
                    <label>New Password *</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min 6 characters" required>
                </div>

                <div class="form-group" style="margin-bottom:25px;">
                    <label>Confirm New Password *</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter new password" required>
                </div>

                <button type="submit" class="btn btn-primary" style="padding:12px 24px;">
                    <i class="fa-solid fa-lock"></i> Update Password
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
