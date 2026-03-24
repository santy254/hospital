<?php
include('../includes/header.php');
include('../includes/db.php');

// Fetch patients and doctors for dropdowns
$patients = [];
$doctors = [];

// Fetch appointments with patient and doctor details
$appointments = [];
$appointment_stats = [
    'total_today' => 0,
    'completed' => 0,
    'scheduled' => 0,
    'cancelled' => 0
];

$patient_result = $conn->query("SELECT id, full_name FROM patients ORDER BY full_name");
if ($patient_result) {
    while($row = $patient_result->fetch_assoc()) {
        $patients[] = $row;
    }
}

$doctor_result = $conn->query("SELECT id, full_name, specialization FROM doctors ORDER BY full_name");
if ($doctor_result) {
    while($row = $doctor_result->fetch_assoc()) {
        $doctors[] = $row;
    }
}

// Fetch appointments
$appointment_query = "SELECT a.*, 
    p.full_name as patient_name, 
    d.full_name as doctor_name, 
    d.specialization as doctor_specialization
    FROM appointments a 
    JOIN patients p ON a.patient_id = p.id 
    JOIN doctors d ON a.doctor_id = d.id 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$appointment_result = $conn->query($appointment_query);
if ($appointment_result) {
    while($row = $appointment_result->fetch_assoc()) {
        $appointments[] = $row;
        
        // Calculate stats
        $today = date('Y-m-d');
        if ($row['appointment_date'] == $today) {
            $appointment_stats['total_today']++;
        }
        
        switch(strtolower($row['status'])) {
            case 'completed':
                $appointment_stats['completed']++;
                break;
            case 'confirmed':
            case 'pending':
                $appointment_stats['scheduled']++;
                break;
            case 'cancelled':
                $appointment_stats['cancelled']++;
                break;
        }
    }
}
?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Appointments</h1>
            <p class="text-gray-500 text-sm mt-1">Today's schedule and upcoming visits</p>
        </div>
        <button onclick="openAddAppointmentModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ New Appointment</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Today</p>
            <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo $appointment_stats['total_today']; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Completed</p>
            <p class="text-3xl font-bold text-green-600 mt-1"><?php echo $appointment_stats['completed']; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Scheduled</p>
            <p class="text-3xl font-bold text-blue-600 mt-1"><?php echo $appointment_stats['scheduled']; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Cancelled</p>
            <p class="text-3xl font-bold text-red-500 mt-1"><?php echo $appointment_stats['cancelled']; ?></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Appointment List</h2>
            <div class="flex gap-2">
                <span class="text-xs bg-slate-100 text-gray-600 px-3 py-1.5 rounded-lg cursor-pointer hover:bg-slate-200">Today</span>
                <span class="text-xs bg-slate-100 text-gray-600 px-3 py-1.5 rounded-lg cursor-pointer hover:bg-slate-200">This Week</span>
            </div>
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Patient</th>
                <th class="text-left">Doctor</th>
                <th class="text-left">Department</th>
                <th class="text-left">Date</th>
                <th class="text-left">Time</th>
                <th class="text-left">Type</th>
                <th class="text-left">Status</th>
            </tr></thead>
            <tbody>
                <?php if(empty($appointments)): ?>
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No appointments found. Add your first appointment!</td></tr>
                <?php else: ?>
                    <?php foreach($appointments as $appointment): 
                        // Format date
                        $formatted_date = date('M d, Y', strtotime($appointment['appointment_date']));
                        
                        // Format time
                        $formatted_time = date('h:i A', strtotime($appointment['appointment_time']));
                        
                        // Status badge
                        $status_class = '';
                        $status_text = ucfirst($appointment['status']);
                        switch(strtolower($appointment['status'])) {
                            case 'completed':
                                $status_class = 'bg-green-100 text-green-700';
                                break;
                            case 'confirmed':
                            case 'pending':
                                $status_class = strtolower($appointment['status']) === 'confirmed' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700';
                                break;
                            case 'cancelled':
                                $status_class = 'bg-red-100 text-red-600';
                                break;
                            default:
                                $status_class = 'bg-gray-100 text-gray-700';
                        }
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                        <td><?php echo htmlspecialchars($appointment['doctor_specialization']); ?></td>
                        <td><?php echo $formatted_date; ?></td>
                        <td><?php echo $formatted_time; ?></td>
                        <td><?php echo htmlspecialchars($appointment['reason'] ?: 'Consultation'); ?></td>
                        <td><span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Appointment Modal -->
<div id="addAppointmentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-2xl w-full mx-4 my-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add New Appointment</h2>
            <button onclick="closeAddAppointmentModal()" class="text-gray-500 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>

        <form id="addAppointmentForm" onsubmit="handleAddAppointment(event)">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient <span class="text-red-500">*</span></label>
                    <select name="patient_id" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Select patient</option>
                        <?php foreach($patients as $patient): ?>
                            <option value="<?php echo $patient['id']; ?>"><?php echo htmlspecialchars($patient['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Doctor <span class="text-red-500">*</span></label>
                    <select name="doctor_id" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Select doctor</option>
                        <?php foreach($doctors as $doctor): ?>
                            <option value="<?php echo $doctor['id']; ?>"><?php echo htmlspecialchars($doctor['full_name'] . ' (' . $doctor['specialization'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Date <span class="text-red-500">*</span></label>
                    <input type="date" name="appointment_date" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Time <span class="text-red-500">*</span></label>
                    <input type="time" name="appointment_time" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="Pending">Pending</option>
                        <option value="Confirmed">Confirmed</option>
                        <option value="Completed">Completed</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Reason</label>
                    <input type="text" name="reason" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="e.g., Consultation, Check-up">
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes" rows="3" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Additional notes about the appointment"></textarea>
                </div>
            </div>

            <div id="appointmentFormMessage" class="mt-4 hidden p-3 rounded-lg text-sm"></div>

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddAppointmentModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2.5 rounded-lg font-medium transition">Cancel</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-medium transition">Add Appointment</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddAppointmentModal() {
    document.getElementById('addAppointmentModal').classList.remove('hidden');
    document.getElementById('addAppointmentForm').reset();
    document.getElementById('appointmentFormMessage').classList.add('hidden');
}

function closeAddAppointmentModal() {
    document.getElementById('addAppointmentModal').classList.add('hidden');
    document.getElementById('appointmentFormMessage').classList.add('hidden');
}

function handleAddAppointment(event) {
    event.preventDefault();

    const formData = new FormData(document.getElementById('addAppointmentForm'));
    const messageDiv = document.getElementById('appointmentFormMessage');

    fetch('../api/add_appointment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        messageDiv.classList.remove('hidden');

        if (data.success) {
            messageDiv.textContent = data.message;
            messageDiv.className = 'mt-4 p-3 rounded-lg text-sm bg-green-100 text-green-700';
            document.getElementById('addAppointmentForm').reset();

            // Reload page to show new appointment
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            messageDiv.textContent = data.message;
            messageDiv.className = 'mt-4 p-3 rounded-lg text-sm bg-red-100 text-red-700';
        }
    })
    .catch(error => {
        messageDiv.classList.remove('hidden');
        messageDiv.textContent = 'Error: ' + error.message;
        messageDiv.className = 'mt-4 p-3 rounded-lg text-sm bg-red-100 text-red-700';
    });
}
</script>

<?php include('../includes/footer.php'); ?>
