<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Test ID is required']);
        exit;
    }

    // Check if test exists
    $check_stmt = $conn->prepare("SELECT id FROM laboratory WHERE id = ?");
    $check_stmt->bind_param("i", $id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Test not found']);
        exit;
    }
    $check_stmt->close();

    // Delete the test
    $stmt = $conn->prepare("DELETE FROM laboratory WHERE id = ?");

    if ($stmt) {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Test deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete test: ' . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>
