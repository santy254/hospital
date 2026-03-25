<?php
header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = isset($_POST['patient_id']) ? intval($_POST['patient_id']) : 0;
    $appointment_id = isset($_POST['appointment_id']) && !empty($_POST['appointment_id']) ? intval($_POST['appointment_id']) : null;
    $invoice_number = trim($_POST['invoice_number'] ?? '');
    $billing_date = trim($_POST['billing_date'] ?? date('Y-m-d'));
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
    if (empty($patient_id) || empty($invoice_number)) {
        echo json_encode(['success' => false, 'message' => 'Patient and invoice number are required']);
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

    // Check if invoice number already exists
    $invoice_check = $conn->prepare("SELECT billing_id FROM billing WHERE invoice_number = ?");
    $invoice_check->bind_param("s", $invoice_number);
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

    // Calculate total amount (this will be handled by the database as STORED GENERATED, but we can calculate it here for validation)
    $total_amount = $consultation_fee + $lab_fee + $medication_fee + $procedure_fee + $other_charges - $discount;

    // Prepare and execute the query
    $stmt = $conn->prepare("INSERT INTO billing (patient_id, appointment_id, invoice_number, billing_date, consultation_fee, lab_fee, medication_fee, procedure_fee, other_charges, discount, amount_paid, payment_status, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if ($stmt) {
        $stmt->bind_param("iissdddddddss", $patient_id, $appointment_id, $invoice_number, $billing_date, $consultation_fee, $lab_fee, $medication_fee, $procedure_fee, $other_charges, $discount, $amount_paid, $payment_status, $payment_method);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Invoice created successfully', 'billing_id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to create invoice: ' . $stmt->error]);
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