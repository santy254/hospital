<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $medicine_name = trim($_POST['medicine_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $unit_price = isset($_POST['unit_price']) ? floatval($_POST['unit_price']) : 0.00;
    $stock_quantity = isset($_POST['stock_quantity']) ? intval($_POST['stock_quantity']) : 0;
    $expiry_date = trim($_POST['expiry_date'] ?? '');
    $supplier = trim($_POST['supplier'] ?? '');

    // Validation
    if (empty($id) || empty($medicine_name) || $unit_price <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID, medicine name, and unit price are required']);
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

    // Prepare and execute the update query
    $stmt = $conn->prepare("UPDATE pharmacy SET medicine_name = ?, category = ?, description = ?, unit_price = ?, stock_quantity = ?, expiry_date = ?, supplier = ? WHERE id = ?");

    if ($stmt) {
        $stmt->bind_param("ssssdissi", $medicine_name, $category, $description, $unit_price, $stock_quantity, $expiry_date, $supplier, $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Medicine updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update medicine: ' . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get medicine for editing
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'Medicine ID is required']);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM pharmacy WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $medicine = $result->fetch_assoc();
        echo json_encode(['success' => true, 'medicine' => $medicine]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Medicine not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>