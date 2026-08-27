<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $provider_id = (int)$_SESSION['provider_id'];

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $bank_name = trim($_POST['bank_name'] ?? '');
    $account_number = trim($_POST['account_number'] ?? '');
    $ifsc_code = trim($_POST['ifsc_code'] ?? '');

    if (empty($name) || empty($phone)) {
        header("Location: ../profile.php?error=" . urlencode("Name and phone number cannot be empty."));
        exit();
    }

    if (!$conn) {
        header("Location: ../profile.php?error=" . urlencode("Database error."));
        exit();
    }

    $name_escaped = db_escape($name);
    $phone_escaped = db_escape($phone);
    $skills_escaped = db_escape($skills);
    $experience_escaped = db_escape($experience);
    $address_escaped = db_escape($address);
    $bank_name_escaped = db_escape($bank_name);
    $account_number_escaped = db_escape($account_number);
    $ifsc_code_escaped = db_escape($ifsc_code);

    $img_update_sql = "";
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
                $img_path = 'uploads/profile/' . $newFileName;
                $img_update_sql = ", profile_image = '$img_path'";
            }
        }
    }

    $update_sql = "UPDATE workers SET 
                    name = '$name_escaped',
                    phone = '$phone_escaped',
                    skills = '$skills_escaped',
                    experience = '$experience_escaped',
                    address = '$address_escaped',
                    bank_name = '$bank_name_escaped',
                    account_number = '$account_number_escaped',
                    ifsc_code = '$ifsc_code_escaped'
                    $img_update_sql
                   WHERE id = $provider_id";

    if ($conn->query($update_sql)) {
        $_SESSION['provider_name'] = $name;
        $_SESSION['provider_phone'] = $phone;
        $_SESSION['provider_skills'] = $skills;

        header("Location: ../profile.php?msg=" . urlencode("Profile information updated successfully."));
        exit();
    } else {
        header("Location: ../profile.php?error=" . urlencode("Failed to update profile: " . $conn->error));
        exit();
    }
} else {
    header("Location: ../profile.php");
    exit();
}
?>
