<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $provider_id = (int)$_SESSION['provider_id'];
    $provider_name = $_SESSION['provider_name'];

    $service_type = trim($_POST['service_type'] ?? 'Home Service');
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'General');
    $price = (float)($_POST['price'] ?? 0);
    $duration = trim($_POST['duration'] ?? '2 Hours');
    $location = trim($_POST['location'] ?? 'City Wide');
    $description = trim($_POST['description'] ?? '');

    if (empty($title) || $price <= 0 || empty($description)) {
        header("Location: ../add-service.php?error=" . urlencode("Please fill in all required service details and price."));
        exit();
    }

    if (!$conn) {
        header("Location: ../add-service.php?error=" . urlencode("Database connection error."));
        exit();
    }

    // Image Upload Handler
    $image_path = '';
    if (isset($_FILES['serviceImage']) && $_FILES['serviceImage']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['serviceImage']['tmp_name'];
        $fileName = $_FILES['serviceImage']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $uploadDir = __DIR__ . '/../uploads/services/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $image_path = 'uploads/services/' . $newFileName;
            }
        }
    }

    $title_escaped = db_escape($title);
    $category_escaped = db_escape($category);
    $service_type_escaped = db_escape($service_type);
    $duration_escaped = db_escape($duration);
    $location_escaped = db_escape($location);
    $description_escaped = db_escape($description);
    $image_escaped = db_escape($image_path);
    $provider_name_escaped = db_escape($provider_name);

    if ($service_type === 'Travel Partner') {
        // Also insert into travel_posts
        $conn->query("INSERT INTO travel_posts (workerId, workerName, type, title, destination, departureDate, slots, price, description, status) 
                      VALUES ($provider_id, '$provider_name_escaped', 'Trip Partner', '$title_escaped', '$location_escaped', CURRENT_DATE, 4, $price, '$description_escaped', 'Active')");
    }

    $insert_sql = "INSERT INTO services (workerId, workerName, title, category, service_type, price, duration, location, description, status, image) 
                   VALUES ($provider_id, '$provider_name_escaped', '$title_escaped', '$category_escaped', '$service_type_escaped', $price, '$duration_escaped', '$location_escaped', '$description_escaped', 'Active', '$image_escaped')";

    if ($conn->query($insert_sql)) {
        header("Location: ../my-services.php?msg=" . urlencode("New service listing published successfully!"));
        exit();
    } else {
        header("Location: ../add-service.php?error=" . urlencode("Failed to publish service: " . $conn->error));
        exit();
    }
} else {
    header("Location: ../add-service.php");
    exit();
}
?>
