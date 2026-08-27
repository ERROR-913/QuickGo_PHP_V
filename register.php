<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['provider_id'])) {
    header("Location: index.php");
    exit();
}

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Registration - QuickGo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/provider.css">
</head>
<body class="auth-wrapper">

    <div class="auth-card" style="max-width: 650px;">
        <div class="auth-header">
            <div style="font-size:36px; color:#D4AF37; margin-bottom:10px;">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h1>Join QuickGo as a Provider</h1>
            <p>Expand your business and reach thousands of customers in your area.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form action="actions/register_action.php" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label><i class="fa-solid fa-user"></i> Full Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Rajesh Kumar" required>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-envelope"></i> Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="rajesh@example.com" required>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-phone"></i> Phone Number *</label>
                    <input type="text" name="phone" class="form-control" placeholder="+91 98765 43210" required>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-venus-mars"></i> Gender *</label>
                    <select name="gender" class="form-control" required>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-briefcase"></i> Primary Skill/Category *</label>
                    <select name="skills" class="form-control" required>
                        <option value="Home Cleaning">Home Cleaning</option>
                        <option value="Electrician">Electrician</option>
                        <option value="Plumbing Services">Plumbing Services</option>
                        <option value="Appliance Repair">Appliance Repair</option>
                        <option value="Pest Control">Pest Control</option>
                        <option value="Travel Partner / Driver">Travel Partner / Driver</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-award"></i> Experience Level</label>
                    <select name="experience" class="form-control">
                        <option value="1-2 years">1 - 2 years</option>
                        <option value="3-5 years">3 - 5 years</option>
                        <option value="5+ years">5+ years</option>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label><i class="fa-solid fa-location-dot"></i> Service Address / City</label>
                    <input type="text" name="address" class="form-control" placeholder="Ring Road, Surat, Gujarat">
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-lock"></i> Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>

                <div class="form-group">
                    <label><i class="fa-solid fa-lock"></i> Confirm Password *</label>
                    <input type="password" name="confirmPassword" class="form-control" placeholder="Re-enter password" required>
                </div>

                <div class="form-group full-width">
                    <label><i class="fa-solid fa-image"></i> Profile Picture (Optional)</label>
                    <input type="file" name="profileImage" class="form-control" accept="image/*">
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; font-size:16px; margin-top:25px; margin-bottom:20px;">
                <i class="fa-solid fa-user-check"></i> Register Account
            </button>

            <div style="text-align:center; color:var(--text-muted); font-size:14px;">
                Already registered? 
                <a href="login.php" style="color:var(--accent-gold); font-weight:600; text-decoration:none;">Sign In</a>
            </div>
        </form>
    </div>

</body>
</html>
