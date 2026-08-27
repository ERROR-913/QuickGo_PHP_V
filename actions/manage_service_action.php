<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$provider_id = (int)$_SESSION['provider_id'];
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$service_id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($service_id > 0 && isset($conn)) {
    if ($action === 'toggle_status') {
        $res = $conn->query("SELECT status FROM services WHERE id = $service_id AND workerId = $provider_id");
        if ($res && $row = $res->fetch_assoc()) {
            $new_status = ($row['status'] === 'Active') ? 'Inactive' : 'Active';
            $conn->query("UPDATE services SET status = '$new_status' WHERE id = $service_id AND workerId = $provider_id");
            header("Location: ../my-services.php?msg=" . urlencode("Service status updated to $new_status."));
            exit();
        }
    } else if ($action === 'delete') {
        $conn->query("DELETE FROM services WHERE id = $service_id AND workerId = $provider_id");
        header("Location: ../my-services.php?msg=" . urlencode("Service deleted successfully."));
        exit();
    } else if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = db_escape(trim($_POST['title'] ?? ''));
        $category = db_escape(trim($_POST['category'] ?? 'General'));
        $price = (float)($_POST['price'] ?? 0);
        $description = db_escape(trim($_POST['description'] ?? ''));
        $duration = db_escape(trim($_POST['duration'] ?? '2 Hours'));

        $conn->query("UPDATE services SET title='$title', category='$category', price=$price, description='$description', duration='$duration' WHERE id=$service_id AND workerId=$provider_id");
        header("Location: ../my-services.php?msg=" . urlencode("Service details updated successfully."));
        exit();
    }
}

header("Location: ../my-services.php");
exit();
?>
