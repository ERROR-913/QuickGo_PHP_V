<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Customer Reviews";
$current_page = "reviews";

$provider_id = (int)$_SESSION['provider_id'];

$rating = 4.8;
$reviews = null;

if (isset($conn)) {
    $w_res = $conn->query("SELECT rating FROM workers WHERE id = $provider_id");
    if ($w_res && $row = $w_res->fetch_assoc()) {
        $rating = (float)($row['rating'] ?? 4.8);
    }

    $reviews = $conn->query("SELECT * FROM reviews WHERE workerId = $provider_id ORDER BY id DESC");
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="main-wrapper">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="content-body">
        <div class="page-header">
            <div class="page-title">
                <h1>Customer Reviews & Ratings</h1>
                <p>See feedback and star ratings submitted by customers after job completions.</p>
            </div>
        </div>

        <!-- Rating Summary Card -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:30px; margin-bottom:30px; display:flex; align-items:center; gap:40px;">
            <div style="text-align:center; border-right:1px solid var(--border-color); pr:40px;">
                <div style="font-size:48px; font-weight:700; color:var(--accent-gold); line-height:1;"><?php echo number_format($rating, 1); ?></div>
                <div style="color:var(--accent-gold); font-size:18px; margin:8px 0;">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star-half-stroke"></i>
                </div>
                <div style="color:var(--text-muted); font-size:13px;">Overall Rating</div>
            </div>

            <div>
                <h3 style="color:#fff; font-size:18px; margin-bottom:6px;">Your Reputation Score</h3>
                <p style="color:var(--text-muted); font-size:14px; max-width:500px;">
                    Maintaining a rating above 4.5 ensures higher search placement and unlocks premium booking requests on QuickGo.
                </p>
            </div>
        </div>

        <!-- Reviews List -->
        <div style="display:flex; flex-direction:column; gap:16px;">
            <?php if (isset($reviews) && $reviews->num_rows > 0): ?>
                <?php while ($r = $reviews->fetch_assoc()): ?>
                    <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:14px; padding:20px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:40px; height:40px; border-radius:50%; background:var(--primary); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700;">
                                    <?php echo strtoupper(substr($r['userName'], 0, 1)); ?>
                                </div>
                                <div>
                                    <div style="font-weight:600; color:#fff;"><?php echo htmlspecialchars($r['userName']); ?></div>
                                    <div style="font-size:12px; color:var(--text-muted);"><?php echo date('M d, Y', strtotime($r['createdAt'])); ?></div>
                                </div>
                            </div>
                            <div style="color:var(--accent-gold); font-size:14px;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fa-<?php echo ($i <= $r['rating']) ? 'solid' : 'regular'; ?> fa-star"></i>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <p style="color:var(--text-main); font-size:14px; line-height:1.6;">
                            "<?php echo htmlspecialchars($r['comment']); ?>"
                        </p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:40px; text-align:center; color:var(--text-muted);">
                    No customer reviews published yet.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
