<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/db.php';

$page_title = "Post New Service";
$current_page = "add_service";

$error = $_GET['error'] ?? '';

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
?>

<div class="main-wrapper">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="content-body">
        <div class="page-header">
            <div class="page-title">
                <h1>Add New Service or Ride Listing</h1>
                <p>Create a service offering for customers to book directly.</p>
            </div>
            <a href="my-services.php" class="btn btn-secondary" style="background:rgba(255,255,255,0.08); color:#fff;">
                <i class="fa-solid fa-arrow-left"></i> Back to My Services
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="form-card" style="max-width: 900px;">
            <form action="actions/add_service_action.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fa-solid fa-layer-group"></i> Service Type *</label>
                        <select name="service_type" class="form-control" required>
                            <option value="Home Service">Home Service (Cleaning, Repair, Plumbing, Electrician)</option>
                            <option value="Travel Partner">Travel Partner / Ride Sharing / Outstation</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-tag"></i> Category *</label>
                        <select name="category" class="form-control" required>
                            <option value="Home Cleaning">Home Cleaning</option>
                            <option value="Electrician">Electrician</option>
                            <option value="Plumbing">Plumbing</option>
                            <option value="Appliance Repair">Appliance Repair</option>
                            <option value="Pest Control">Pest Control</option>
                            <option value="Travel Ride">Travel Ride / Driver</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-heading"></i> Service Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Deep Full Apartment Cleaning Service" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-indian-rupee-sign"></i> Price ($ USD or ₹ INR) *</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="e.g. 150.00" required>
                    </div>

                    <div class="form-group">
                        <label><i class="fa-solid fa-clock"></i> Service Duration / Slots</label>
                        <input type="text" name="duration" class="form-control" placeholder="e.g. 3 Hours or 4 Slots">
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-map-location-dot"></i> Service Location / Destination Covered</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g. Entire Surat City / Adajan / Vesu">
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-align-left"></i> Service Description *</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Provide details on what is included in this service, equipment used, requirements, etc." required></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label><i class="fa-solid fa-image"></i> Cover Photo (Optional)</label>
                        <input type="file" name="serviceImage" class="form-control" accept="image/*">
                    </div>
                </div>

                <div style="margin-top:30px; display:flex; gap:15px;">
                    <button type="submit" class="btn btn-primary" style="padding:14px 30px; font-size:16px;">
                        <i class="fa-solid fa-paper-plane"></i> Publish Service Listing
                    </button>
                    <a href="my-services.php" class="btn" style="background:rgba(255,255,255,0.08); color:#fff; padding:14px 24px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
