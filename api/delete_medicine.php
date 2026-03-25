<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Medicine ID is required']);
        exit;
    }

    // Check if medicine exists
    $check_stmt = $conn->prepare("SELECT id FROM pharmacy WHERE id = ?");
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Medicine not found']);
        exit;
    }
    $check_stmt->close();

    // Delete the medicine
    $stmt = $conn->prepare("DELETE FROM pharmacy WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Medicine deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete medicine: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>