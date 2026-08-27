<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$provider_id = (int)($_SESSION['provider_id'] ?? 0);

if ($provider_id > 0 && isset($conn)) {
    $res = $conn->query("SELECT availability_status FROM workers WHERE id = $provider_id");
    if ($res && $row = $res->fetch_assoc()) {
        $current = strtolower($row['availability_status']) === 'online' ? 'Offline' : 'Online';
        $conn->query("UPDATE workers SET availability_status = '$current' WHERE id = $provider_id");
    }
}

$referer = $_SERVER['HTTP_REFERER'] ?? '../index.php';
header("Location: " . $referer);
exit();
?>
