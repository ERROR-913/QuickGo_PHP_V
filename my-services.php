<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "My Services";
$current_page = "my_services";

$provider_id = (int)$_SESSION['provider_id'];

$services_result = null;
if (isset($conn)) {
    $services_result = $conn->query("SELECT * FROM services WHERE workerId = $provider_id ORDER BY id DESC");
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
                <h1>My Offered Services</h1>
                <p>Manage your active listings, pricing, descriptions, and visibility.</p>
            </div>
            <a href="add-service.php" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Post New Service
            </a>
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

        <!-- Services Grid Cards -->
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:24px;">
            <?php if (isset($services_result) && $services_result->num_rows > 0): ?>
                <?php while ($s = $services_result->fetch_assoc()): ?>
                    <div class="table-card" style="margin-bottom:0; display:flex; flex-direction:column; justify-space-between;">
                        <div style="position:relative; height:180px; background:#1e293b; overflow:hidden;">
                            <?php if (!empty($s['image'])): ?>
                                <img src="<?php echo htmlspecialchars($s['image']); ?>" style="width:100%; height:100%; object-fit:cover;">
                            <?php else: ?>
                                <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:var(--text-muted); font-size:40px;">
                                    <i class="fa-solid fa-screwdriver-wrench"></i>
                                </div>
                            <?php endif; ?>
                            
                            <span class="badge <?php echo ($s['status'] === 'Active') ? 'badge-active' : 'badge-inactive'; ?>" style="position:absolute; top:12px; right:12px;">
                                <?php echo htmlspecialchars($s['status']); ?>
                            </span>

                            <span class="badge badge-completed" style="position:absolute; top:12px; left:12px; background:rgba(0,0,0,0.6); color:#fff; border:none;">
                                <?php echo htmlspecialchars($s['category']); ?>
                            </span>
                        </div>

                        <div style="padding:20px; flex:1; display:flex; flex-direction:column; justify-content:space-between;">
                            <div>
                                <h3 style="font-size:18px; color:#fff; font-weight:600; margin-bottom:8px;"><?php echo htmlspecialchars($s['title']); ?></h3>
                                <p style="color:var(--text-muted); font-size:13px; margin-bottom:15px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                    <?php echo htmlspecialchars($s['description']); ?>
                                </p>
                            </div>

                            <div>
                                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:15px; border-top:1px solid var(--border-color); pt:12px;">
                                    <span style="font-size:20px; font-weight:700; color:var(--accent-gold);">$<?php echo number_format($s['price'], 2); ?></span>
                                    <span style="font-size:12px; color:var(--text-muted);"><i class="fa-regular fa-clock"></i> <?php echo htmlspecialchars($s['duration'] ?? '2 Hours'); ?></span>
                                </div>

                                <div style="display:flex; gap:8px;">
                                    <a href="actions/manage_service_action.php?action=toggle_status&id=<?php echo $s['id']; ?>" class="btn btn-sm <?php echo ($s['status'] === 'Active') ? 'btn-danger' : 'btn-success'; ?>" style="flex:1;">
                                        <i class="fa-solid fa-power-off"></i> <?php echo ($s['status'] === 'Active') ? 'Deactivate' : 'Activate'; ?>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-indigo" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($s)); ?>)" style="flex:1;">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                    <a href="actions/manage_service_action.php?action=delete&id=<?php echo $s['id']; ?>" onclick="return confirm('Are you sure you want to delete this service?');" class="btn btn-sm btn-danger" style="padding:6px 10px;">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column:1/-1; background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:40px; text-align:center;">
                    <i class="fa-solid fa-box-open" style="font-size:48px; color:var(--text-muted); margin-bottom:15px;"></i>
                    <h3 style="color:#fff; margin-bottom:8px;">No Services Published Yet</h3>
                    <p style="color:var(--text-muted); font-size:14px; margin-bottom:20px;">Add your first service listing so customers can view and book your work.</p>
                    <a href="add-service.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Create Service Now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Edit Service Modal -->
<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); backdrop-filter:blur(8px); z-index:1000; align-items:center; justify-content:center;">
    <div class="form-card" style="width:90%; max-width:550px; position:relative;">
        <button onclick="closeEditModal()" style="position:absolute; right:20px; top:20px; background:none; border:none; color:#fff; font-size:20px; cursor:pointer;">&times;</button>
        <h2 style="color:#fff; margin-bottom:20px;"><i class="fa-solid fa-pen-to-square" style="color:var(--accent-gold);"></i> Edit Service</h2>
        <form action="actions/manage_service_action.php" method="POST">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_id">

            <div class="form-group" style="margin-bottom:15px;">
                <label>Title</label>
                <input type="text" name="title" id="edit_title" class="form-control" required>
            </div>

            <div class="form-group" style="margin-bottom:15px;">
                <label>Category</label>
                <input type="text" name="category" id="edit_category" class="form-control" required>
            </div>

            <div class="form-group" style="margin-bottom:15px;">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" id="edit_price" class="form-control" required>
            </div>

            <div class="form-group" style="margin-bottom:15px;">
                <label>Duration / Details</label>
                <input type="text" name="duration" id="edit_duration" class="form-control">
            </div>

            <div class="form-group" style="margin-bottom:20px;">
                <label>Description</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3" required></textarea>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Save Changes</button>
                <button type="button" onclick="closeEditModal()" class="btn" style="background:rgba(255,255,255,0.08); color:#fff;">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(service) {
    document.getElementById('edit_id').value = service.id;
    document.getElementById('edit_title').value = service.title;
    document.getElementById('edit_category').value = service.category;
    document.getElementById('edit_price').value = service.price;
    document.getElementById('edit_duration').value = service.duration || '';
    document.getElementById('edit_description').value = service.description;

    document.getElementById('editModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
