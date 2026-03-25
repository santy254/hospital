<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $test_name = trim($_POST['test_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0.00;
    $description = trim($_POST['description'] ?? '');

    // Validation
    if (empty($id) || empty($test_name) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID, test name, and price are required']);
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

    // Prepare and execute the update query
    $stmt = $conn->prepare("UPDATE laboratory SET test_name = ?, category = ?, price = ?, description = ? WHERE id = ?");

    if ($stmt) {
        $stmt->bind_param("ssdsi", $test_name, $category, $price, $description, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Test updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update test: ' . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get test for editing
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Test ID is required']);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM laboratory WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $test = $result->fetch_assoc();
        echo json_encode(['success' => true, 'test' => $test]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Test not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>
