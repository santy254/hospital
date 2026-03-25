<?php 
include('../includes/header.php'); 
include('../includes/db.php');

// Fetch all patients from database
$patients = [];
$totalPatients = 0;
$admittedThisWeek = 0;
$outpatient = 0;
$maleCount = 0;
$femaleCount = 0;

$result = $conn->query("SELECT * FROM patients ORDER BY created_at DESC");
if ($result) {
    while($row = $result->fetch_assoc()) {
        $patients[] = $row;
        $totalPatients++;
        
        // Count patients admitted this week (last 7 days)
        $createdDate = new DateTime($row['created_at']);
        $weekAgo = new DateTime('-7 days');
        if ($createdDate > $weekAgo) {
            $admittedThisWeek++;
        } else {
            $outpatient++;
        }
        
        // Count by gender
        $gender = strtolower($row['gender']);
        if ($gender === 'male') {
            $maleCount++;
        } elseif ($gender === 'female') {
            $femaleCount++;
        }
    }
}

$otherPatients = $totalPatients - $maleCount - $femaleCount;
?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Patients</h1>
            <p class="text-gray-500 text-sm mt-1">Manage and view all patient records</p>
        </div>
        <div class="flex gap-2">
            <button onclick="renderPatientPrintReport()" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">Print Patient Report</button>
            <button onclick="openAddPatientModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ Add Patient</button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Patients</p>
            <p class="text-3xl font-bold text-gray-900 mt-1" id="totalCount"><?php echo $totalPatients; ?></p>
            <p class="text-xs text-green-600 mt-1">↑ Updated now</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Admitted</p>
            <p class="text-3xl font-bold text-blue-600 mt-1"><?php echo $admittedThisWeek; ?></p>
            <p class="text-xs text-gray-400 mt-1">This week</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Returning</p>
            <p class="text-3xl font-bold text-green-600 mt-1"><?php echo $outpatient; ?></p>
            <p class="text-xs text-gray-400 mt-1">Previous visits</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Female Patients</p>
            <p class="text-3xl font-bold text-pink-600 mt-1"><?php echo $femaleCount; ?></p>
            <p class="text-xs text-gray-400 mt-1">Of total <?php echo $totalPatients; ?></p>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Patient Records</h2>
            <input type="text" id="searchInput" placeholder="Search patients..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Patient</th>
                <th class="text-left">Gender</th>
                <th class="text-left">Phone</th>
                <th class="text-left">Date of Birth</th>
                <th class="text-left">Address</th>
                <th class="text-left">Date Added</th>
                <th class="text-left">Action</th>
            </tr></thead>
            <tbody id="patientTableBody">
                <?php if(empty($patients)): ?>
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No patients found. Add your first patient!</td></tr>
                <?php else: ?>
                    <?php foreach($patients as $p): 
                        $initials = strtoupper(substr($p['full_name'], 0, 1)) . strtoupper(substr(explode(' ', $p['full_name'])[1] ?? 'P', 0, 1));
                        $colors = ['bg-blue-100 text-blue-700', 'bg-pink-100 text-pink-700', 'bg-yellow-100 text-yellow-700', 'bg-purple-100 text-purple-700', 'bg-red-100 text-red-700', 'bg-teal-100 text-teal-700', 'bg-orange-100 text-orange-700', 'bg-indigo-100 text-indigo-700'];
                        $color = $colors[ord($p['full_name'][0]) % count($colors)];
                    ?>
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full <?php echo $color; ?> flex items-center justify-center font-semibold text-sm"><?php echo $initials; ?></div>
                                <?php echo htmlspecialchars($p['full_name']); ?>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($p['gender']); ?></td>
                        <td><?php echo htmlspecialchars($p['phone']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($p['date_of_birth'])); ?></td>
                        <td><?php echo htmlspecialchars($p['address']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
                        <td>
                            <button onclick="deletePatient(<?php echo $p['id']; ?>, '<?php echo htmlspecialchars($p['full_name']); ?>')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Patient Print Report Container -->
<div id="patientPrintContainer" class="hidden p-6 bg-white text-black">
    <h1 class="text-2xl font-bold mb-4">Patient Data Report</h1>
    <p class="text-sm text-gray-600 mb-4">Generated: <?php echo date('l, d F Y g:i A'); ?></p>

    <table class="w-full text-left text-sm border border-slate-300 mb-6">
        <thead>
            <tr>
                <th class="border px-3 py-2">Patient Name</th>
                <th class="border px-3 py-2">Gender</th>
                <th class="border px-3 py-2">Phone</th>
                <th class="border px-3 py-2">DOB</th>
                <th class="border px-3 py-2">Address</th>
                <th class="border px-3 py-2">Added</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($patients as $p): ?>
            <tr>
                <td class="border px-3 py-2"><?php echo htmlspecialchars($p['full_name']); ?></td>
                <td class="border px-3 py-2"><?php echo htmlspecialchars($p['gender']); ?></td>
                <td class="border px-3 py-2"><?php echo htmlspecialchars($p['phone']); ?></td>
                <td class="border px-3 py-2"><?php echo date('M d, Y', strtotime($p['date_of_birth'])); ?></td>
                <td class="border px-3 py-2"><?php echo htmlspecialchars($p['address']); ?></td>
                <td class="border px-3 py-2"><?php echo date('M d, Y', strtotime($p['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Add Patient Modal -->
<div id="addPatientModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md w-full mx-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add New Patient</h2>
            <button onclick="closeAddPatientModal()" class="text-gray-500 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>

        <form id="addPatientForm" onsubmit="handleAddPatient(event)">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="full_name" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Patient's full name">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gender <span class="text-red-500">*</span></label>
                <select name="gender" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <option value="">Select gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone <span class="text-red-500">*</span></label>
                <input type="tel" name="phone" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="+254 700 000 000">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth <span class="text-red-500">*</span></label>
                <input type="date" name="date_of_birth" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Address <span class="text-red-500">*</span></label>
                <textarea name="address" required rows="3" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Patient's address"></textarea>
            </div>

            <div id="formMessage" class="mb-4 hidden p-3 rounded-lg text-sm"></div>

            <div class="flex gap-3">
                <button type="button" onclick="closeAddPatientModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2.5 rounded-lg font-medium transition">Cancel</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-medium transition">Add Patient</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md w-full mx-4">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Confirm Delete</h2>
            <p class="text-gray-500 text-sm mt-2">Are you sure you want to delete <span id="deletePatientName" class="font-semibold text-gray-900"></span>?</p>
            <p class="text-gray-400 text-xs mt-3">This action cannot be undone.</p>
        </div>

        <input type="hidden" id="deletePatientId">

        <div class="flex gap-3">
            <button onclick="closeDeleteConfirmModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2.5 rounded-lg font-medium transition">Cancel</button>
            <button onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg font-medium transition">Delete</button>
        </div>
    </div>
</div>

<script>
function openAddPatientModal() {
    document.getElementById('addPatientModal').classList.remove('hidden');
    document.getElementById('addPatientForm').reset();
    document.getElementById('formMessage').classList.add('hidden');
}

function closeAddPatientModal() {
    document.getElementById('addPatientModal').classList.add('hidden');
    document.getElementById('formMessage').classList.add('hidden');
}

function handleAddPatient(event) {
    event.preventDefault();
    
    const formData = new FormData(document.getElementById('addPatientForm'));
    const messageDiv = document.getElementById('formMessage');
    
    fetch('../api/add_patient.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        messageDiv.classList.remove('hidden');
        
        if (data.success) {
            messageDiv.textContent = data.message;
            messageDiv.className = 'mb-4 p-3 rounded-lg text-sm bg-green-100 text-green-700';
            document.getElementById('addPatientForm').reset();
            
            // Reload patient list
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            messageDiv.textContent = data.message;
            messageDiv.className = 'mb-4 p-3 rounded-lg text-sm bg-red-100 text-red-700';
        }
    })
    .catch(error => {
        messageDiv.classList.remove('hidden');
        messageDiv.textContent = 'Error: ' + error.message;
        messageDiv.className = 'mb-4 p-3 rounded-lg text-sm bg-red-100 text-red-700';
    });
}

// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#patientTableBody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Close modal when clicking outside
document.getElementById('addPatientModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddPatientModal();
    }
});

// Print Patient Report functionality
function renderPatientPrintReport() {
    const report = document.getElementById('patientPrintContainer');
    if (!report) return;
    report.classList.remove('hidden');
    window.print();
    setTimeout(() => { report.classList.add('hidden'); }, 1000);
}

// Delete Patient functionality
function deletePatient(patientId, patientName) {
    document.getElementById('deletePatientId').value = patientId;
    document.getElementById('deletePatientName').textContent = patientName;
    document.getElementById('deleteConfirmModal').classList.remove('hidden');
}

function closeDeleteConfirmModal() {
    document.getElementById('deleteConfirmModal').classList.add('hidden');
}

function confirmDelete() {
    const patientId = document.getElementById('deletePatientId').value;
    const formData = new FormData();
    formData.append('id', patientId);
    
    fetch('../api/delete_patient.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeDeleteConfirmModal();
            // Reload patient list
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
    });
}

// Close delete modal when clicking outside
document.getElementById('deleteConfirmModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteConfirmModal();
    }
});
</script>

<?php include('../includes/footer.php'); ?>
