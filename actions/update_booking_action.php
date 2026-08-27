<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/db.php';

$provider_id = (int)$_SESSION['provider_id'];
$booking_id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$status = trim($_GET['status'] ?? $_POST['status'] ?? '');

$allowed_statuses = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];

if ($booking_id > 0 && in_array($status, $allowed_statuses) && isset($conn)) {
    $status_escaped = db_escape($status);

    // Fetch booking details first
    $b_res = $conn->query("SELECT * FROM bookings WHERE id = $booking_id AND workerId = $provider_id");
    if ($b_res && $b = $b_res->fetch_assoc()) {
        // Update booking status
        $conn->query("UPDATE bookings SET status = '$status_escaped' WHERE id = $booking_id AND workerId = $provider_id");

        // If marked completed, add transaction log if not already logged
        if ($status === 'Completed') {
            $check_txn = $conn->query("SELECT id FROM transactions WHERE bookingId = $booking_id LIMIT 1");
            if ($check_txn && $check_txn->num_rows === 0) {
                $price = (float)$b['price'];
                $txn_code = 'TXN-' . rand(100000, 999999);
                $conn->query("INSERT INTO transactions (workerId, bookingId, transactionId, amount, type, status) VALUES ($provider_id, $booking_id, '$txn_code', $price, 'Earning', 'Completed')");
            }
        }

        // Add Notification
        $title_escaped = db_escape("Booking Status Updated: #$booking_id");
        $msg_escaped = db_escape("Booking for {$b['userName']} marked as $status.");
        $conn->query("INSERT INTO notifications (workerId, title, message, type, isRead) VALUES ($provider_id, '$title_escaped', '$msg_escaped', 'booking', 0)");

        header("Location: ../booking-requests.php?msg=" . urlencode("Booking #$booking_id updated to $status."));
        exit();
    }
}

header("Location: ../booking-requests.php?error=" . urlencode("Unable to update booking status."));
exit();
?>
