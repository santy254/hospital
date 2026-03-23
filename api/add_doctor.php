<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $date_of_birth = trim($_POST['date_of_birth'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $experience = isset($_POST['experience']) ? intval($_POST['experience']) : 0;
    $consultation_fee = isset($_POST['consultation_fee']) ? floatval($_POST['consultation_fee']) : 0;
    $status = trim($_POST['status'] ?? 'active');

    // Validation
    if (empty($full_name) || empty($specialization)) {
        echo json_encode(['success' => false, 'message' => 'Full name and specialization are required']);
        exit;
    }

    // Prepare and execute the query
    $stmt = $conn->prepare("INSERT INTO doctors (full_name, specialization, phone, email, gender, date_of_birth, address, qualification, experience, consultation_fee, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bind_param("sssssssssds", $full_name, $specialization, $phone, $email, $gender, $date_of_birth, $address, $qualification, $experience, $consultation_fee, $status);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Doctor added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding doctor: ' . $stmt->error]);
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
