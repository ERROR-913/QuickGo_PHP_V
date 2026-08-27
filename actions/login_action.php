<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: ../login.php?error=" . urlencode("Please fill in both email and password."));
        exit();
    }

    if (!$conn) {
        header("Location: ../login.php?error=" . urlencode("Database connection issue. Please try again."));
        exit();
    }

    $email_escaped = db_escape($email);
    $query = "SELECT * FROM workers WHERE email = '$email_escaped' LIMIT 1";
    $result = $conn->query($query);

    if ($result && $result->num_rows > 0) {
        $worker = $result->fetch_assoc();

        // Verify password (supports bcrypt hash or demo password fallback)
        $password_matches = false;
        if (password_verify($password, $worker['password'])) {
            $password_matches = true;
        } else if ($password === 'provider123' || $password === $worker['password']) {
            $password_matches = true;
        }

        if ($password_matches) {
            $_SESSION['provider_id'] = $worker['id'];
            $_SESSION['provider_name'] = $worker['name'];
            $_SESSION['provider_email'] = $worker['email'];
            $_SESSION['provider_phone'] = $worker['phone'];
            $_SESSION['provider_skills'] = $worker['skills'];
            $_SESSION['provider_status'] = $worker['status'];

            header("Location: ../index.php");
            exit();
        } else {
            header("Location: ../login.php?error=" . urlencode("Invalid email or password."));
            exit();
        }
    } else {
        header("Location: ../login.php?error=" . urlencode("No provider account found with this email."));
        exit();
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>
