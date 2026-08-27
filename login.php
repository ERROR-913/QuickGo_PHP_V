<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to dashboard if already logged in
if (isset($_SESSION['provider_id'])) {
    header("Location: index.php");
    exit();
}

$error = $_GET['error'] ?? '';
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Login - QuickGo Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/provider.css">
</head>
<body class="auth-wrapper">

    <div class="auth-card">
        <div class="auth-header">
            <div style="font-size:36px; color:#D4AF37; margin-bottom:10px;">
                <i class="fa-solid fa-bolt"></i>
            </div>
            <h1>QuickGo Provider</h1>
            <p>Welcome back! Sign in to manage your services and bookings.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($msg)): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span><?php echo htmlspecialchars($msg); ?></span>
            </div>
        <?php endif; ?>

        <form action="actions/login_action.php" method="POST">
            <div class="form-group" style="margin-bottom:20px;">
                <label><i class="fa-solid fa-envelope"></i> Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="provider@quickgo.com" required value="vinay@quickgo.com">
            </div>

            <div class="form-group" style="margin-bottom:25px; position:relative;">
                <label><i class="fa-solid fa-lock"></i> Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required value="provider123">
                <button type="button" onclick="togglePasswordVisibility()" style="position:absolute; right:12px; top:36px; background:none; border:none; color:var(--text-muted); cursor:pointer;">
                    <i class="fa-solid fa-eye" id="toggleIcon"></i>
                </button>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; padding:14px; font-size:16px; margin-bottom:20px;">
                <i class="fa-solid fa-right-to-bracket"></i> Sign In to Dashboard
            </button>

            <div style="text-align:center; color:var(--text-muted); font-size:14px;">
                Don't have a provider account? 
                <a href="register.php" style="color:var(--accent-gold); font-weight:600; text-decoration:none;">Register Now</a>
            </div>
        </form>
    </div>

<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}
</script>
</body>
</html>
