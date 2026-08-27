<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Profile Management";
$current_page = "profile";

$provider_id = (int)$_SESSION['provider_id'];

$worker = null;
if (isset($conn)) {
    $res = $conn->query("SELECT * FROM workers WHERE id = $provider_id");
    if ($res && $res->num_rows > 0) {
        $worker = $res->fetch_assoc();
    }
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
                <h1>Provider Profile Management</h1>
                <p>Update your public details, experience level, contact info, and bank payout details.</p>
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

        <div class="form-card" style="max-width: 850px;">
            <form action="actions/update_profile_action.php" method="POST" enctype="multipart/form-data">
                <div style="display:flex; align-items:center; gap:20px; margin-bottom:30px; border-bottom:1px solid var(--border-color); pb:20px;">
                    <img src="<?php echo htmlspecialchars($worker['profile_image'] ?? 'assets/images/default-avatar.png'); ?>" alt="Avatar" style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:3px solid var(--accent-gold);" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($worker['name']); ?>&background=D4AF37&color=111';">
                    <div>
                        <h3 style="color:#fff; font-size:20px;"><?php echo htmlspecialchars($worker['name']); ?></h3>
                        <p style="color:var(--text-muted); font-size:13px;"><?php echo htmlspecialchars($worker['email']); ?> • Member since <?php echo date('M Y', strtotime($worker['joinedDate'] ?? 'now')); ?></p>
                        <label style="display:inline-block; margin-top:8px; font-size:12px; color:var(--accent-gold); cursor:pointer; font-weight:600;">
                            <i class="fa-solid fa-camera"></i> Change Photo
                            <input type="file" name="profileImage" accept="image/*" style="display:none;" onchange="this.form.submit();">
                        </label>
                    </div>
                </div>

                <h3 style="color:#fff; font-size:16px; margin-bottom:15px;"><i class="fa-solid fa-id-card" style="color:var(--accent-gold);"></i> Personal Information</h3>
                <div class="form-grid" style="margin-bottom:30px;">
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($worker['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($worker['phone']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Primary Skill Category</label>
                        <input type="text" name="skills" class="form-control" value="<?php echo htmlspecialchars($worker['skills']); ?>">
                    </div>

                    <div class="form-group">
                        <label>Experience Level</label>
                        <select name="experience" class="form-control">
                            <option value="1-2 years" <?php echo ($worker['experience'] == '1-2 years') ? 'selected' : ''; ?>>1 - 2 years</option>
                            <option value="3-5 years" <?php echo ($worker['experience'] == '3-5 years') ? 'selected' : ''; ?>>3 - 5 years</option>
                            <option value="5+ years" <?php echo ($worker['experience'] == '5+ years') ? 'selected' : ''; ?>>5+ years</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Address / Operational Area</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($worker['address'] ?? ''); ?>">
                    </div>
                </div>

                <h3 style="color:#fff; font-size:16px; margin-bottom:15px; border-top:1px solid var(--border-color); pt:20px;">
                    <i class="fa-solid fa-building-columns" style="color:var(--accent-gold);"></i> Bank Payout Account Details
                </h3>
                <div class="form-grid" style="margin-bottom:25px;">
                    <div class="form-group">
                        <label>Bank Name</label>
                        <input type="text" name="bank_name" class="form-control" placeholder="e.g. HDFC Bank" value="<?php echo htmlspecialchars($worker['bank_name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Account Number</label>
                        <input type="text" name="account_number" class="form-control" placeholder="e.g. 5010023456789" value="<?php echo htmlspecialchars($worker['account_number'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>IFSC Code / Routing Code</label>
                        <input type="text" name="ifsc_code" class="form-control" placeholder="e.g. HDFC0001234" value="<?php echo htmlspecialchars($worker['ifsc_code'] ?? ''); ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="padding:14px 30px; font-size:16px;">
                    <i class="fa-solid fa-floppy-disk"></i> Save Profile Details
                </button>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
