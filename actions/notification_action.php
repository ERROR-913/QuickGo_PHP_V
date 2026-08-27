<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$provider_id = (int)$_SESSION['provider_id'];
$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (isset($conn)) {
    if ($action === 'mark_all_read') {
        $conn->query("UPDATE notifications SET isRead = 1 WHERE workerId = $provider_id");
    } else if ($action === 'mark_read' && $id > 0) {
        $conn->query("UPDATE notifications SET isRead = 1 WHERE id = $id AND workerId = $provider_id");
    } else if ($action === 'delete' && $id > 0) {
        $conn->query("DELETE FROM notifications WHERE id = $id AND workerId = $provider_id");
    }
}

header("Location: ../notifications.php");
exit();
?>
