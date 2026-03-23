<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Validation
    if (empty($full_name) || empty($gender) || empty($phone) || empty($date_of_birth) || empty($address)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    // Prepare and execute the query
    $stmt = $conn->prepare("INSERT INTO patients (full_name, gender, phone, date_of_birth, address) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("sssss", $full_name, $gender, $phone, $date_of_birth, $address);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Patient added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding patient: ' . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Error preparing statement: ' . $conn->error]);
    }
    
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
