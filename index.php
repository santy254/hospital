<?php 
include('includes/header.php');
include('includes/db.php');

// Fetch dashboard statistics
$stats = [
    'total_patients' => 0,
    'total_appointments' => 0,
    'total_revenue' => 0,
    'total_doctors' => 0,
    'total_tests' => 0,
    'total_medicines' => 0
];

// Get total patients
$result = $conn->query("SELECT COUNT(*) as count FROM patients");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['total_patients'] = $row['count'];
}

// Get total appointments
$result = $conn->query("SELECT COUNT(*) as count FROM appointments");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['total_appointments'] = $row['count'];
}

// Get total revenue from billing
$result = $conn->query("SELECT SUM(total_amount) as total FROM billing");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['total_revenue'] = $row['total'] ? floatval($row['total']) : 0;
}

// Get total doctors
$result = $conn->query("SELECT COUNT(*) as count FROM doctors");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['total_doctors'] = $row['count'];
}

// Get total tests
$result = $conn->query("SELECT COUNT(*) as count FROM laboratory");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['total_tests'] = $row['count'];
}

// Get total medicines
$result = $conn->query("SELECT COUNT(*) as count FROM pharmacy");
if ($result) {
    $row = $result->fetch_assoc();
    $stats['total_medicines'] = $row['count'];
}

// Get recent appointments with patient and doctor names
$recent_appointments = [];
$query = "SELECT a.appointment_id, p.full_name, d.full_name as doctor_name, 
          a.appointment_date, a.status FROM appointments a 
          LEFT JOIN patients p ON a.patient_id = p.id 
          LEFT JOIN doctors d ON a.doctor_id = d.id 
          ORDER BY a.appointment_date DESC LIMIT 4";
$result = $conn->query($query);
if ($result) {
    while($row = $result->fetch_assoc()) {
        $recent_appointments[] = $row;
    }
}

// Get department load data
$dept_load = [];
$query = "SELECT d.specialization, COUNT(a.appointment_id) as appointment_count 
          FROM doctors d 
          LEFT JOIN appointments a ON d.id = a.doctor_id 
          GROUP BY d.specialization 
          ORDER BY appointment_count DESC";
$result = $conn->query($query);
if ($result) {
    while($row = $result->fetch_assoc()) {
        $dept_load[] = $row;
    }
}

// Prepare data for chart
$dept_labels = [];
$dept_data = [];
foreach ($dept_load as $dept) {
    $dept_labels[] = $dept['specialization'] ?? 'Unknown';
    $dept_data[] = $dept['appointment_count'];
}
$dept_labels_json = json_encode($dept_labels);
$dept_data_json = json_encode($dept_data);
?>
<?php include('includes/sidebar.php'); ?>

<style>
@media print {
    body * { visibility: hidden; }
    #printReportContainer, #printReportContainer * { visibility: visible; }
    #printReportContainer { position: absolute; left: 0; top: 0; width: 100%; }
}
</style>

<div class="ml-64 p-8 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1"><?php echo date('l, d F Y'); ?></p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm px-4 py-2 rounded-full font-medium">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span> System Online
            </span>
            <button
                type="button"
                onclick="prepareAndPrintReport()"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition"
            >Print Report</button>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-4 gap-6 mb-8">
        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Total Patients</p>
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-xl">🧑‍⚕️</div>
            </div>
            <p class="text-3xl font-bold text-gray-900"><?php echo $stats['total_patients']; ?></p>
            <p class="text-xs text-blue-600 mt-2 font-medium">Active in system</p>
        </div>

        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Appointments</p>
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl">📅</div>
            </div>
            <p class="text-3xl font-bold text-gray-900"><?php echo $stats['total_appointments']; ?></p>
            <p class="text-xs text-green-600 mt-2 font-medium">Total scheduled</p>
        </div>

        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Revenue</p>
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-xl">💰</div>
            </div>
            <p class="text-3xl font-bold text-gray-900">KSh <?php echo number_format($stats['total_revenue'], 0); ?></p>
            <p class="text-xs text-purple-600 mt-2 font-medium">From billing</p>
        </div>

        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Staff</p>
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-xl">👨‍⚕️</div>
            </div>
            <p class="text-3xl font-bold text-gray-900"><?php echo $stats['total_doctors']; ?></p>
            <p class="text-xs text-red-600 mt-2 font-medium">Doctors available</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-semibold text-gray-800">Patient Trends</h2>
                <span class="text-xs text-gray-400 bg-slate-100 px-3 py-1 rounded-full">This Week</span>
            </div>
            <canvas id="patientChart" height="100"></canvas>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-semibold text-gray-800">Dept. Load</h2>
                <span class="text-xs text-gray-400 bg-slate-100 px-3 py-1 rounded-full">Today</span>
            </div>
            <canvas id="deptChart" height="160"></canvas>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="grid grid-cols-3 gap-6">
        <div class="col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-5">
                <h2 class="font-semibold text-gray-800">Recent Appointments</h2>
                <a href="pages/appointments.php" class="text-blue-600 text-sm hover:underline">View all</a>
            </div>
            <table class="w-full">
                <thead><tr>
                    <th class="text-left text-sm font-medium text-gray-600">Patient</th>
                    <th class="text-left text-sm font-medium text-gray-600">Doctor</th>
                    <th class="text-left text-sm font-medium text-gray-600">Date</th>
                    <th class="text-left text-sm font-medium text-gray-600">Status</th>
                </tr></thead>
                <tbody>
                    <?php if (empty($recent_appointments)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-500">No appointments yet</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($recent_appointments as $appt): ?>
                    <tr class="border-t border-slate-100">
                        <td class="py-3"><?php echo htmlspecialchars($appt['full_name'] ?? 'Unknown'); ?></td>
                        <td class="py-3"><?php echo htmlspecialchars($appt['doctor_name'] ?? 'Unknown'); ?></td>
                        <td class="py-3 text-sm text-gray-600"><?php echo $appt['appointment_date'] ? date('M d, Y', strtotime($appt['appointment_date'])) : 'N/A'; ?></td>
                        <td class="py-3">
                            <?php 
                            $status = strtolower($appt['status'] ?? 'pending');
                            $badge_classes = 'badge bg-gray-100 text-gray-700';
                            if ($status === 'scheduled') {
                                $badge_classes = 'badge bg-blue-100 text-blue-700';
                            } elseif ($status === 'completed') {
                                $badge_classes = 'badge bg-green-100 text-green-700';
                            } elseif ($status === 'cancelled') {
                                $badge_classes = 'badge bg-red-100 text-red-600';
                            } elseif ($status === 'pending') {
                                $badge_classes = 'badge bg-yellow-100 text-yellow-700';
                            }
                            ?>
                            <span class="<?php echo $badge_classes; ?>"><?php echo ucfirst($status); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <h2 class="font-semibold text-gray-800 mb-5">System Summary</h2>
            <div class="space-y-4">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-600">Tests Available</span>
                        <span class="text-lg font-semibold text-blue-600"><?php echo $stats['total_tests']; ?></span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: <?php echo min(100, ($stats['total_tests'] / 50) * 100); ?>%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm text-gray-600">Medicines in Stock</span>
                        <span class="text-lg font-semibold text-green-600"><?php echo $stats['total_medicines']; ?></span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo min(100, ($stats['total_medicines'] / 100) * 100); ?>%"></div>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-xs text-gray-500 text-center py-2">
                        Last updated: <?php echo date('M d, Y g:i A'); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Print report container -->
<div id="printReportContainer" class="hidden p-6 bg-white text-black">
    <h1 class="text-2xl font-bold mb-4">MediCare System Report</h1>
    <p class="text-sm text-gray-600 mb-6">Generated: <?php echo date('l, d F Y g:i A'); ?></p>

    <h2 class="text-lg font-semibold">Summary</h2>
    <table class="w-full text-left text-sm border border-slate-300 mb-6">
        <tbody>
            <tr><td class="border px-3 py-2">Total Patients</td><td id="pr_total_patients" class="border px-3 py-2"><?php echo $stats['total_patients']; ?></td></tr>
            <tr><td class="border px-3 py-2">Appointments</td><td id="pr_total_appointments" class="border px-3 py-2"><?php echo $stats['total_appointments']; ?></td></tr>
            <tr><td class="border px-3 py-2">Revenue</td><td id="pr_total_revenue" class="border px-3 py-2">KSh <?php echo number_format($stats['total_revenue'], 2); ?></td></tr>
            <tr><td class="border px-3 py-2">Doctors</td><td id="pr_total_doctors" class="border px-3 py-2"><?php echo $stats['total_doctors']; ?></td></tr>
            <tr><td class="border px-3 py-2">Tests</td><td id="pr_total_tests" class="border px-3 py-2"><?php echo $stats['total_tests']; ?></td></tr>
            <tr><td class="border px-3 py-2">Medicines</td><td id="pr_total_medicines" class="border px-3 py-2"><?php echo $stats['total_medicines']; ?></td></tr>
        </tbody>
    </table>

    <h2 class="text-lg font-semibold">Department Load</h2>
    <table class="w-full text-left text-sm border border-slate-300 mb-6">
        <thead><tr><th class="border px-3 py-2">Department</th><th class="border px-3 py-2">Appointments</th></tr></thead>
        <tbody>
            <?php foreach ($dept_load as $dept): ?>
            <tr><td class="border px-3 py-2"><?php echo htmlspecialchars($dept['specialization']); ?></td><td class="border px-3 py-2"><?php echo $dept['appointment_count']; ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2 class="text-lg font-semibold">Recent Appointments</h2>
    <table class="w-full text-left text-sm border border-slate-300">
        <thead><tr><th class="border px-3 py-2">Patient</th><th class="border px-3 py-2">Doctor</th><th class="border px-3 py-2">Date</th><th class="border px-3 py-2">Status</th></tr></thead>
        <tbody>
            <?php foreach ($recent_appointments as $appt): ?>
            <tr>
                <td class="border px-3 py-2"><?php echo htmlspecialchars($appt['full_name']); ?></td>
                <td class="border px-3 py-2"><?php echo htmlspecialchars($appt['doctor_name']); ?></td>
                <td class="border px-3 py-2"><?php echo $appt['appointment_date']; ?></td>
                <td class="border px-3 py-2"><?php echo ucfirst($appt['status']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Department Load Chart
    const deptCtx = document.getElementById('deptChart');
    if (deptCtx) {
        new Chart(deptCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo $dept_labels_json; ?>,
                datasets: [{
                    label: 'Appointments',
                    data: <?php echo $dept_data_json; ?>,
                    backgroundColor: [
                        '#3b82f6',
                        '#ef4444',
                        '#10b981',
                        '#f59e0b',
                        '#8b5cf6',
                        '#ec4899',
                        '#14b8a6',
                        '#f97316'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            },
                            color: '#666'
                        }
                    }
                }
                    }
                }
            });
        }

    function prepareAndPrintReport() {
        const report = document.getElementById('printReportContainer');
        if (!report) return;

        report.classList.remove('hidden');
        window.print();

        // hide report panel after print dialog closes
        setTimeout(() => {
            report.classList.add('hidden');
        }, 1000);
    }
</script>
