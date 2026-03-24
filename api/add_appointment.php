<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = isset($_POST['patient_id']) ? intval($_POST['patient_id']) : 0;
    $doctor_id = isset($_POST['doctor_id']) ? intval($_POST['doctor_id']) : 0;
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $status = trim($_POST['status'] ?? 'Pending');
    $reason = trim($_POST['reason'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    // Validation
    if (empty($patient_id) || empty($doctor_id) || empty($appointment_date) || empty($appointment_time)) {
        echo json_encode(['success' => false, 'message' => 'Patient, doctor, date, and time are required']);
        exit;
    }

    // Validate patient exists
    $patient_check = $conn->prepare("SELECT id FROM patients WHERE id = ?");
    $patient_check->bind_param("i", $patient_id);
    $patient_check->execute();
    if ($patient_check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid patient selected']);
        exit;
    }
    $patient_check->close();

    // Validate doctor exists
    $doctor_check = $conn->prepare("SELECT id FROM doctors WHERE id = ?");
    $doctor_check->bind_param("i", $doctor_id);
    $doctor_check->execute();
    if ($doctor_check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid doctor selected']);
        exit;
    }
    $doctor_check->close();

    // Validate status
    $valid_statuses = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];
    if (!in_array($status, $valid_statuses)) {
        $status = 'Pending';
    }

    // Prepare and execute the query
    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status, reason, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("iisssss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $status, $reason, $notes);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Appointment added successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error adding appointment: ' . $stmt->error]);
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