<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $billing_id = isset($_POST['billing_id']) ? intval($_POST['billing_id']) : 0;
    $patient_id = isset($_POST['patient_id']) ? intval($_POST['patient_id']) : 0;
    $appointment_id = isset($_POST['appointment_id']) && !empty($_POST['appointment_id']) ? intval($_POST['appointment_id']) : null;
    $invoice_number = trim($_POST['invoice_number'] ?? '');
    $billing_date = trim($_POST['billing_date'] ?? '');
    $consultation_fee = isset($_POST['consultation_fee']) ? floatval($_POST['consultation_fee']) : 0.00;
    $lab_fee = isset($_POST['lab_fee']) ? floatval($_POST['lab_fee']) : 0.00;
    $medication_fee = isset($_POST['medication_fee']) ? floatval($_POST['medication_fee']) : 0.00;
    $procedure_fee = isset($_POST['procedure_fee']) ? floatval($_POST['procedure_fee']) : 0.00;
    $other_charges = isset($_POST['other_charges']) ? floatval($_POST['other_charges']) : 0.00;
    $discount = isset($_POST['discount']) ? floatval($_POST['discount']) : 0.00;
    $amount_paid = isset($_POST['amount_paid']) ? floatval($_POST['amount_paid']) : 0.00;
    $payment_status = trim($_POST['payment_status'] ?? 'Pending');
    $payment_method = trim($_POST['payment_method'] ?? 'Cash');

    // Validation
    if (empty($billing_id) || empty($patient_id) || empty($invoice_number)) {
        echo json_encode(['success' => false, 'message' => 'Billing ID, patient, and invoice number are required']);
        exit;
    }

    // Check if billing record exists
    $check_stmt = $conn->prepare("SELECT billing_id FROM billing WHERE billing_id = ?");
    $check_stmt->bind_param("i", $billing_id);
    $check_stmt->execute();
    if ($check_stmt->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Billing record not found']);
        exit;
    }
    $check_stmt->close();

    // Validate patient exists
    $patient_check = $conn->prepare("SELECT id FROM patients WHERE id = ?");
    $patient_check->bind_param("i", $patient_id);
    $patient_check->execute();
    if ($patient_check->get_result()->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid patient selected']);
        exit;
    }
    $patient_check->close();

    // Validate appointment if provided
    if ($appointment_id) {
        $appointment_check = $conn->prepare("SELECT appointment_id FROM appointments WHERE appointment_id = ?");
        $appointment_check->bind_param("i", $appointment_id);
        $appointment_check->execute();
        if ($appointment_check->get_result()->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid appointment selected']);
            exit;
        }
        $appointment_check->close();
    }

    // Check if invoice number already exists (excluding current record)
    $invoice_check = $conn->prepare("SELECT billing_id FROM billing WHERE invoice_number = ? AND billing_id != ?");
    $invoice_check->bind_param("si", $invoice_number, $billing_id);
    $invoice_check->execute();
    if ($invoice_check->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Invoice number already exists']);
        exit;
    }
    $invoice_check->close();

    // Validate payment status
    $valid_statuses = ['Pending', 'Partial', 'Paid'];
    if (!in_array($payment_status, $valid_statuses)) {
        $payment_status = 'Pending';
    }

    // Validate payment method
    $valid_methods = ['Cash', 'M-Pesa', 'Insurance', 'Card'];
    if (!in_array($payment_method, $valid_methods)) {
        $payment_method = 'Cash';
    }

    // Prepare and execute the update query
    $stmt = $conn->prepare("UPDATE billing SET patient_id = ?, appointment_id = ?, invoice_number = ?, billing_date = ?, consultation_fee = ?, lab_fee = ?, medication_fee = ?, procedure_fee = ?, other_charges = ?, discount = ?, amount_paid = ?, payment_status = ?, payment_method = ? WHERE billing_id = ?");

    if ($stmt) {
        $stmt->bind_param("iissdddddddsssi", $patient_id, $appointment_id, $invoice_number, $billing_date, $consultation_fee, $lab_fee, $medication_fee, $procedure_fee, $other_charges, $discount, $amount_paid, $payment_status, $payment_method, $billing_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Invoice updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update invoice: ' . $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get billing record for editing
    $billing_id = isset($_GET['billing_id']) ? intval($_GET['billing_id']) : 0;

    if (empty($billing_id)) {
        echo json_encode(['success' => false, 'message' => 'Billing ID is required']);
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM billing WHERE billing_id = ?");
    $stmt->bind_param("i", $billing_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $billing = $result->fetch_assoc();
        echo json_encode(['success' => true, 'billing' => $billing]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Billing record not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}

$conn->close();
?>