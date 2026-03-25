<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billing_id = isset($_POST['billing_id']) ? intval($_POST['billing_id']) : 0;

    if (empty($billing_id)) {
        echo json_encode(['success' => false, 'message' => 'Billing ID is required']);
        exit;
    }

    // Check if billing record exists
    $check_stmt = $conn->prepare("SELECT billing_id FROM billing WHERE billing_id = ?");
    $check_stmt->bind_param("i", $billing_id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Billing record not found']);
        exit;
    }
    $check_stmt->close();

    // Delete the billing record
    $stmt = $conn->prepare("DELETE FROM billing WHERE billing_id = ?");
    $stmt->bind_param("i", $billing_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Billing record deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete billing record: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>