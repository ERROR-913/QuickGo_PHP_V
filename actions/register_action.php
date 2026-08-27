<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $gender = trim($_POST['gender'] ?? 'Male');
    $skills = trim($_POST['skills'] ?? 'Home Cleaning');
    $experience = trim($_POST['experience'] ?? '1-2 years');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // Validations
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        header("Location: ../register.php?error=" . urlencode("Please fill in all required fields."));
        exit();
    }

    if ($password !== $confirmPassword) {
        header("Location: ../register.php?error=" . urlencode("Passwords do not match."));
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: ../register.php?error=" . urlencode("Password must be at least 6 characters long."));
        exit();
    }

    if (!$conn) {
        header("Location: ../register.php?error=" . urlencode("Database connection error."));
        exit();
    }

    // Check duplicate email
    $email_escaped = db_escape($email);
    $check_res = $conn->query("SELECT id FROM workers WHERE email = '$email_escaped'");
    if ($check_res && $check_res->num_rows > 0) {
        header("Location: ../register.php?error=" . urlencode("An account with this email already exists."));
        exit();
    }

    // Handle Profile Image Upload if provided
    $profile_img_path = 'assets/images/default-avatar.png';
    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profileImage']['tmp_name'];
        $fileName = $_FILES['profileImage']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $uploadDir = __DIR__ . '/../uploads/profile/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $profile_img_path = 'uploads/profile/' . $newFileName;
            }
        }
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $name_escaped = db_escape($name);
    $phone_escaped = db_escape($phone);
    $gender_escaped = db_escape($gender);
    $skills_escaped = db_escape($skills);
    $experience_escaped = db_escape($experience);
    $address_escaped = db_escape($address);
    $profile_img_escaped = db_escape($profile_img_path);

    $insert_query = "INSERT INTO workers (name, email, phone, password, gender, address, skills, experience, status, availability_status, profile_image, joinedDate) 
                    VALUES ('$name_escaped', '$email_escaped', '$phone_escaped', '$hashed_password', '$gender_escaped', '$address_escaped', '$skills_escaped', '$experience_escaped', 'Approved', 'Online', '$profile_img_escaped', CURRENT_DATE)";

    if ($conn->query($insert_query)) {
        $new_id = $conn->insert_id;

        // Auto login session
        $_SESSION['provider_id'] = $new_id;
        $_SESSION['provider_name'] = $name;
        $_SESSION['provider_email'] = $email;
        $_SESSION['provider_phone'] = $phone;
        $_SESSION['provider_skills'] = $skills;
        $_SESSION['provider_status'] = 'Approved';

        header("Location: ../index.php?msg=" . urlencode("Registration successful! Welcome to QuickGo Provider Panel."));
        exit();
    } else {
        header("Location: ../register.php?error=" . urlencode("Registration failed: " . $conn->error));
        exit();
    }
} else {
    header("Location: ../register.php");
    exit();
}
?>
