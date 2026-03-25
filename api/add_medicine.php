<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicine_name = trim($_POST['medicine_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $unit_price = isset($_POST['unit_price']) ? floatval($_POST['unit_price']) : 0.00;
    $stock_quantity = isset($_POST['stock_quantity']) ? intval($_POST['stock_quantity']) : 0;
    $expiry_date = trim($_POST['expiry_date'] ?? '');
    $supplier = trim($_POST['supplier'] ?? '');

    // Validation
    if (empty($medicine_name) || $unit_price <= 0) {
        echo json_encode(['success' => false, 'message' => 'Medicine name and unit price are required']);
        exit;
    }

    // Prepare and execute the query
    $stmt = $conn->prepare("INSERT INTO pharmacy (medicine_name, category, description, unit_price, stock_quantity, expiry_date, supplier) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("sssdiss", $medicine_name, $category, $description, $unit_price, $stock_quantity, $expiry_date, $supplier);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Medicine added successfully', 'id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add medicine: ' . $stmt->error]);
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