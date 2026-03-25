<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $test_name = trim($_POST['test_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0.00;
    $description = trim($_POST['description'] ?? '');

    // Validation
    if (empty($test_name) || $price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Test name and price are required']);
        exit;
    }

    // Prepare and execute the query
    $stmt = $conn->prepare("INSERT INTO laboratory (test_name, category, price, description) VALUES (?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("ssds", $test_name, $category, $price, $description);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Test added successfully', 'id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add test: ' . $stmt->error]);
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
