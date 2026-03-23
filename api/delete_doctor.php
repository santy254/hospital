<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($doctor_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid doctor ID']);
        exit;
    }

    // Prepare and execute the delete query
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id = ?");
    
    if ($stmt) {
        $stmt->bind_param("i", $doctor_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Doctor deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting doctor: ' . $stmt->error]);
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
