<?php
include('../includes/header.php');
include('../includes/db.php');

// Fetch billing records with patient and appointment details
$billing_records = [];
$summary_stats = [
    'total_revenue' => 0,
    'paid_amount' => 0,
    'pending_amount' => 0,
    'overdue_amount' => 0,
    'paid_count' => 0,
    'pending_count' => 0,
    'overdue_count' => 0
];

// Fetch patients and doctors for dropdowns
$patients = [];
$doctors = [];
$appointments = [];

$patient_result = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name");
if ($patient_result) {
    while($row = $patient_result->fetch_assoc()) {
        $patients[] = $row;
    }
}

$doctor_result = $conn->query("SELECT id, full_name FROM doctors ORDER BY full_name");
if ($doctor_result) {
    while($row = $doctor_result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

$appointment_result = $conn->query("SELECT appointment_id, patient_id, doctor_id FROM appointments ORDER BY appointment_id DESC");
if ($appointment_result) {
    while($row = $appointment_result->fetch_assoc()) {
        $appointments[] = $row;
    }
}

// Fetch billing records
$query = "SELECT b.*, 
    p.full_name as patient_name,
    a.appointment_date,
    d.full_name as doctor_name
    FROM billing b 
    LEFT JOIN patients p ON b.patient_id = p.id 
    LEFT JOIN appointments a ON b.appointment_id = a.appointment_id 
    LEFT JOIN doctors d ON a.doctor_id = d.id 
    ORDER BY b.billing_date DESC";

$result = $conn->query($query);
if ($result) {
    while($row = $result->fetch_assoc()) {
        $billing_records[] = $row;
        
        // Calculate summary stats
        $summary_stats['total_revenue'] += $row['total_amount'];
        
        if ($row['payment_status'] == 'Paid') {
            $summary_stats['paid_amount'] += $row['total_amount'];
            $summary_stats['paid_count']++;
        } elseif ($row['payment_status'] == 'Pending') {
            $summary_stats['pending_amount'] += $row['total_amount'];
            $summary_stats['pending_count']++;
        } elseif ($row['payment_status'] == 'Partial') {
            $summary_stats['paid_amount'] += $row['amount_paid'];
            $summary_stats['pending_amount'] += $row['balance_due'];
            $summary_stats['pending_count']++;
        }
        
        // Check if overdue (simplified: if pending and billing_date > 30 days ago)
        if (($row['payment_status'] == 'Pending' || $row['payment_status'] == 'Partial') && 
            strtotime($row['billing_date']) < strtotime('-30 days')) {
            $summary_stats['overdue_amount'] += $row['balance_due'];
            $summary_stats['overdue_count']++;
        }
    }
}
?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Billing</h1>
            <p class="text-gray-500 text-sm mt-1">Patient invoices and payment records</p>
        </div>
        <div class="flex gap-2">
            <button onclick="renderInvoicePrintReport()" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">Print Invoice Report</button>
            <button onclick="openAddBillingModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ New Invoice</button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Revenue</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">KSh <?php echo number_format($summary_stats['total_revenue'], 0); ?></p>
            <p class="text-xs text-green-600 mt-1">↑ <?php echo $summary_stats['paid_count'] + $summary_stats['pending_count']; ?> invoices</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Paid</p>
            <p class="text-3xl font-bold text-green-600 mt-1">KSh <?php echo number_format($summary_stats['paid_amount'], 0); ?></p>
            <p class="text-xs text-gray-400 mt-1"><?php echo $summary_stats['paid_count']; ?> invoices</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Pending</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">KSh <?php echo number_format($summary_stats['pending_amount'], 0); ?></p>
            <p class="text-xs text-gray-400 mt-1"><?php echo $summary_stats['pending_count']; ?> invoices</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Overdue</p>
            <p class="text-3xl font-bold text-red-500 mt-1">KSh <?php echo number_format($summary_stats['overdue_amount'], 0); ?></p>
            <p class="text-xs text-red-400 mt-1"><?php echo $summary_stats['overdue_count']; ?> invoices</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Invoice Records</h2>
            <input type="text" placeholder="Search invoices..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left py-3 px-6">Invoice #</th>
                    <th class="text-left py-3 px-6">Patient</th>
                    <th class="text-left py-3 px-6">Service</th>
                    <th class="text-left py-3 px-6">Doctor</th>
                    <th class="text-left py-3 px-6">Date</th>
                    <th class="text-left py-3 px-6">Amount (KSh)</th>
                    <th class="text-left py-3 px-6">Status</th>
                    <th class="text-left py-3 px-6">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($billing_records)): ?>
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-500">No billing records found. Create your first invoice.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($billing_records as $record): ?>
                <tr class="border-t border-slate-100">
                    <td class="py-3 px-6 text-blue-600 font-medium">#<?php echo htmlspecialchars($record['invoice_number']); ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($record['patient_name'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6">
                        <?php 
                        $services = [];
                        if ($record['consultation_fee'] > 0) $services[] = 'Consultation';
                        if ($record['lab_fee'] > 0) $services[] = 'Lab Tests';
                        if ($record['medication_fee'] > 0) $services[] = 'Medication';
                        if ($record['procedure_fee'] > 0) $services[] = 'Procedure';
                        if ($record['other_charges'] > 0) $services[] = 'Other';
                        echo htmlspecialchars(implode(', ', $services) ?: 'General');
                        ?>
                    </td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($record['doctor_name'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6"><?php echo date('M d, Y', strtotime($record['billing_date'])); ?></td>
                    <td class="py-3 px-6"><?php echo number_format($record['total_amount'], 2); ?></td>
                    <td class="py-3 px-6">
                        <?php 
                        $status_class = '';
                        switch($record['payment_status']) {
                            case 'Paid': $status_class = 'bg-green-100 text-green-700'; break;
                            case 'Partial': $status_class = 'bg-yellow-100 text-yellow-700'; break;
                            case 'Pending': $status_class = 'bg-red-100 text-red-600'; break;
                        }
                        ?>
                        <span class="badge <?php echo $status_class; ?>"><?php echo $record['payment_status']; ?></span>
                    </td>
                    <td class="py-3 px-6">
                        <button onclick="editBilling(<?php echo $record['billing_id']; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button onclick="deleteBilling(<?php echo $record['billing_id']; ?>)" class="text-red-600 hover:text-red-800">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Billing Print Report Container -->
<div id="billingPrintContainer" class="hidden p-6 bg-white text-black">
    <h1 class="text-2xl font-bold mb-4">Invoice Data Report</h1>
    <p class="text-sm text-gray-600 mb-4">Generated: <?php echo date('l, d F Y g:i A'); ?></p>

    <table class="w-full text-left text-sm border border-slate-300 mb-6">
        <thead>
            <tr>
                <th class="border px-3 py-2">Invoice #</th>
                <th class="border px-3 py-2">Patient</th>
                <th class="border px-3 py-2">Doctor</th>
                <th class="border px-3 py-2">Amount</th>
                <th class="border px-3 py-2">Status</th>
                <th class="border px-3 py-2">Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($billing_records as $record): ?>
                <tr>
                    <td class="border px-3 py-2">#<?php echo htmlspecialchars($record['invoice_number']); ?></td>
                    <td class="border px-3 py-2"><?php echo htmlspecialchars($record['patient_name'] ?? 'N/A'); ?></td>
                    <td class="border px-3 py-2"><?php echo htmlspecialchars($record['doctor_name'] ?? 'N/A'); ?></td>
                    <td class="border px-3 py-2"><?php echo number_format($record['total_amount'], 2); ?></td>
                    <td class="border px-3 py-2"><?php echo htmlspecialchars($record['payment_status']); ?></td>
                    <td class="border px-3 py-2"><?php echo date('M d, Y', strtotime($record['billing_date'])); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Billing Modal -->
<div id="addBillingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-semibold text-gray-900">Create New Invoice</h3>
            </div>
            <form id="addBillingForm" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                        <select name="patient_id" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <option value="">Select Patient</option>
                            <?php foreach ($patients as $patient): ?>
                            <option value="<?php echo $patient['id']; ?>"><?php echo htmlspecialchars($patient['full_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Appointment (Optional)</label>
                        <select name="appointment_id" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <option value="">Select Appointment</option>
                            <?php foreach ($appointments as $appointment): ?>
                            <option value="<?php echo $appointment['appointment_id']; ?>">
                                <?php 
                                $patient_name = '';
                                foreach ($patients as $p) {
                                    if ($p['id'] == $appointment['patient_id']) {
                                        $patient_name = $p['full_name'];
                                        break;
                                    }
                                }
                                echo 'Appointment ' . $appointment['appointment_id'] . ' - ' . htmlspecialchars($patient_name);
                                ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Invoice Number *</label>
                        <input type="text" name="invoice_number" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="INV-001">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Billing Date</label>
                        <input type="date" name="billing_date" value="<?php echo date('Y-m-d'); ?>" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Consultation Fee</label>
                        <input type="number" name="consultation_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 fee-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lab Fee</label>
                        <input type="number" name="lab_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 fee-input">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Medication Fee</label>
                        <input type="number" name="medication_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 fee-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Procedure Fee</label>
                        <input type="number" name="procedure_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 fee-input">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Other Charges</label>
                        <input type="number" name="other_charges" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 fee-input">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount</label>
                        <input type="number" name="discount" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                        <input type="number" name="amount_paid" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                        <select name="payment_status" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <option value="Pending">Pending</option>
                            <option value="Partial">Partial</option>
                            <option value="Paid">Paid</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                    <select name="payment_method" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <option value="Cash">Cash</option>
                        <option value="M-Pesa">M-Pesa</option>
                        <option value="Insurance">Insurance</option>
                        <option value="Card">Card</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddBillingModal()" class="px-4 py-2 text-gray-600 border border-slate-200 rounded-xl hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Create Invoice</button>
                </div>
            </form>
        </div>
<!-- Edit Billing Modal -->
<div id="editBillingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-semibold text-gray-900">Edit Invoice</h3>
            </div>
            <form id="editBillingForm" class="p-6 space-y-4">
                <input type="hidden" id="editBillingId" name="billing_id">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Patient *</label>
                        <select id="editPatientId" name="patient_id" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <option value="">Select Patient</option>
                            <?php foreach ($patients as $patient): ?>
                            <option value="<?php echo $patient['id']; ?>"><?php echo htmlspecialchars($patient['full_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Appointment (Optional)</label>
                        <select id="editAppointmentId" name="appointment_id" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <option value="">Select Appointment</option>
                            <?php foreach ($appointments as $appointment): ?>
                            <option value="<?php echo $appointment['appointment_id']; ?>">
                                <?php 
                                $patient_name = '';
                                foreach ($patients as $p) {
                                    if ($p['id'] == $appointment['patient_id']) {
                                        $patient_name = $p['full_name'];
                                        break;
                                    }
                                }
                                echo 'Appointment ' . $appointment['appointment_id'] . ' - ' . htmlspecialchars($patient_name);
                                ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Invoice Number *</label>
                        <input type="text" id="editInvoiceNumber" name="invoice_number" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Billing Date</label>
                        <input type="date" id="editBillingDate" name="billing_date" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Consultation Fee</label>
                        <input type="number" id="editConsultationFee" name="consultation_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lab Fee</label>
                        <input type="number" id="editLabFee" name="lab_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Medication Fee</label>
                        <input type="number" id="editMedicationFee" name="medication_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Procedure Fee</label>
                        <input type="number" id="editProcedureFee" name="procedure_fee" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Other Charges</label>
                        <input type="number" id="editOtherCharges" name="other_charges" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Discount</label>
                        <input type="number" id="editDiscount" name="discount" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Amount Paid</label>
                        <input type="number" id="editAmountPaid" name="amount_paid" step="0.01" min="0" value="0.00" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Payment Status</label>
                        <select id="editPaymentStatus" name="payment_status" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                            <option value="Pending">Pending</option>
                            <option value="Partial">Partial</option>
                            <option value="Paid">Paid</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                    <select id="editPaymentMethod" name="payment_method" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <option value="Cash">Cash</option>
                        <option value="M-Pesa">M-Pesa</option>
                        <option value="Insurance">Insurance</option>
                        <option value="Card">Card</option>
                    </select>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeEditBillingModal()" class="px-4 py-2 text-gray-600 border border-slate-200 rounded-xl hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Update Invoice</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddBillingModal() {
    document.getElementById('addBillingModal').classList.remove('hidden');
}

function closeAddBillingModal() {
    document.getElementById('addBillingModal').classList.add('hidden');
    document.getElementById('addBillingForm').reset();
}

function renderInvoicePrintReport() {
    const report = document.getElementById('billingPrintContainer');
    if (!report) return;
    report.classList.remove('hidden');
    window.print();
    setTimeout(() => { report.classList.add('hidden'); }, 1000);
}

function editBilling(id) {
    // Fetch billing data
    fetch(`../api/edit_billing.php?billing_id=${id}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Populate the form with existing data
            const billing = data.billing;
            document.getElementById('editBillingId').value = billing.billing_id;
            document.getElementById('editPatientId').value = billing.patient_id;
            document.getElementById('editAppointmentId').value = billing.appointment_id || '';
            document.getElementById('editInvoiceNumber').value = billing.invoice_number;
            document.getElementById('editBillingDate').value = billing.billing_date.split(' ')[0];
            document.getElementById('editConsultationFee').value = billing.consultation_fee;
            document.getElementById('editLabFee').value = billing.lab_fee;
            document.getElementById('editMedicationFee').value = billing.medication_fee;
            document.getElementById('editProcedureFee').value = billing.procedure_fee;
            document.getElementById('editOtherCharges').value = billing.other_charges;
            document.getElementById('editDiscount').value = billing.discount;
            document.getElementById('editAmountPaid').value = billing.amount_paid;
            document.getElementById('editPaymentStatus').value = billing.payment_status;
            document.getElementById('editPaymentMethod').value = billing.payment_method;
            
            // Show edit modal
            document.getElementById('editBillingModal').classList.remove('hidden');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while fetching billing data.');
    });
}

function deleteBilling(id) {
    if (confirm('Are you sure you want to delete this billing record? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('billing_id', id);
        
        fetch('../api/delete_billing.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Billing record deleted successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the billing record.');
        });
    }
}

// Handle edit form submission
document.getElementById('editBillingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('../api/edit_billing.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Invoice updated successfully!');
            closeEditBillingModal();
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the invoice.');
    });
});

function closeEditBillingModal() {
    document.getElementById('editBillingModal').classList.add('hidden');
    document.getElementById('editBillingForm').reset();
}

// Auto-calculate total when fees change
document.addEventListener('DOMContentLoaded', function() {
    const feeInputs = document.querySelectorAll('.fee-input');
    const discountInput = document.querySelector('input[name="discount"]');
    
    function calculateTotal() {
        let total = 0;
        feeInputs.forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        total -= parseFloat(discountInput.value) || 0;
        // Note: In a real implementation, you'd update a total display field
    }
    
    feeInputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
    discountInput.addEventListener('input', calculateTotal);

    // Handle form submission
    document.getElementById('addBillingForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../api/add_billing.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Invoice created successfully!');
                closeAddBillingModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while creating the invoice.');
        });
    });

    // Handle edit form submission
    document.getElementById('editBillingForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../api/edit_billing.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Invoice updated successfully!');
                closeEditBillingModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the invoice.');
        });
    });
});
</script>

<?php include('../includes/footer.php'); ?>
