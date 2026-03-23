<?php 
include('../includes/header.php'); 
include('../includes/db.php');

// Fetch all doctors from database
$doctors = [];
$totalDoctors = 0;
$onDuty = 0;
$offDuty = 0;
$onLeave = 0;

$result = $conn->query("SELECT * FROM doctors ORDER BY created_at DESC");
if ($result) {
    while($row = $result->fetch_assoc()) {
        $doctors[] = $row;
        $totalDoctors++;
        
        // Count doctors by status
        $status = strtolower($row['status']);
        if ($status === 'active') {
            $onDuty++;
        } elseif ($status === 'on_leave') {
            $onLeave++;
        } else {
            $offDuty++;
        }
    }
}
?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Doctors</h1>
            <p class="text-gray-500 text-sm mt-1">Medical staff directory and schedules</p>
        </div>
        <button onclick="openAddDoctorModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ Add Doctor</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Doctors</p>
            <p class="text-3xl font-bold text-gray-900 mt-1" id="totalCount"><?php echo $totalDoctors; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">On Duty</p>
            <p class="text-3xl font-bold text-green-600 mt-1"><?php echo $onDuty; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Off Duty</p>
            <p class="text-3xl font-bold text-gray-400 mt-1"><?php echo $offDuty; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">On Leave</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1"><?php echo $onLeave; ?></p>
        </div>
    </div>

    <!-- Doctor Cards Grid -->
    <div class="grid grid-cols-3 gap-5 mb-8" id="doctorCardsGrid">
        <?php if(empty($doctors)): ?>
            <div class="col-span-3 text-center py-8 text-gray-500">No doctors found. Add your first doctor!</div>
        <?php else: ?>
            <?php foreach($doctors as $d): 
                $initials = strtoupper(substr($d['full_name'], 0, 1)) . strtoupper(substr(explode(' ', $d['full_name'])[1] ?? 'D', 0, 1));
                $colors = ['bg-blue-100 text-blue-700', 'bg-red-100 text-red-700', 'bg-pink-100 text-pink-700', 'bg-purple-100 text-purple-700', 'bg-rose-100 text-rose-700', 'bg-orange-100 text-orange-700'];
                $color = $colors[ord($d['full_name'][0]) % count($colors)];
            ?>
            <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 card-hover">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-12 h-12 rounded-2xl <?php echo $color; ?> flex items-center justify-center font-bold text-lg"><?php echo $initials; ?></div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm"><?php echo htmlspecialchars($d['full_name']); ?></p>
                        <p class="text-xs text-gray-500"><?php echo htmlspecialchars($d['specialization']); ?></p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-500 border-t border-slate-100 pt-3">
                    <span>📞 <?php echo htmlspecialchars($d['phone'] ?? 'N/A'); ?></span>
                    <span class="text-gray-400"><?php echo htmlspecialchars($d['experience'] ?? 0); ?> yrs</span>
                </div>
                <div class="mt-3">
                    <span class="badge bg-green-100 text-green-700"><?php echo htmlspecialchars($d['status']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Full Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">All Doctors</h2>
            <input type="text" id="searchInput" placeholder="Search doctors..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Name</th>
                <th class="text-left">Specialization</th>
                <th class="text-left">Phone</th>
                <th class="text-left">Email</th>
                <th class="text-left">Experience</th>
                <th class="text-left">Consultation Fee</th>
                <th class="text-left">Status</th>
                <th class="text-left">Action</th>
            </tr></thead>
            <tbody id="doctorTableBody">
                <?php if(empty($doctors)): ?>
                    <tr><td colspan="8" class="text-center py-8 text-gray-500">No doctors found. Add your first doctor!</td></tr>
                <?php else: ?>
                    <?php foreach($doctors as $d): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($d['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($d['specialization']); ?></td>
                        <td><?php echo htmlspecialchars($d['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($d['email'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($d['experience'] ?? 0); ?> years</td>
                        <td><?php echo htmlspecialchars('KES ' . number_format($d['consultation_fee'] ?? 0, 2)); ?></td>
                        <td><span class="badge bg-green-100 text-green-700"><?php echo htmlspecialchars($d['status']); ?></span></td>
                        <td>
                            <button onclick="deleteDoctorConfirm(<?php echo $d['id']; ?>, '<?php echo htmlspecialchars($d['full_name']); ?>')" class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Doctor Modal -->
<div id="addDoctorModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-2xl w-full mx-4 my-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Add New Doctor</h2>
            <button onclick="closeAddDoctorModal()" class="text-gray-500 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>

        <form id="addDoctorForm" onsubmit="handleAddDoctor(event)">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Doctor's full name">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Specialization <span class="text-red-500">*</span></label>
                    <input type="text" name="specialization" required class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="e.g., Cardiologist">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="tel" name="phone" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="+254 700 000 000">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="doctor@example.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                    <select name="gender" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="">Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Experience (Years)</label>
                    <input type="number" name="experience" min="0" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="0">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Consultation Fee (KES)</label>
                    <input type="number" name="consultation_fee" min="0" step="0.01" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="0.00">
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Qualification</label>
                    <input type="text" name="qualification" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="e.g., MB ChB, MD">
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                    <textarea name="address" rows="2" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400" placeholder="Doctor's address"></textarea>
                </div>

                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="on_leave">On Leave</option>
                    </select>
                </div>
            </div>

            <div id="formMessage" class="mt-4 hidden p-3 rounded-lg text-sm"></div>

            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeAddDoctorModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2.5 rounded-lg font-medium transition">Cancel</button>
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-medium transition">Add Doctor</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md w-full mx-4">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-gray-900">Confirm Delete</h2>
            <p class="text-gray-500 text-sm mt-2">Are you sure you want to delete <span id="deleteDoctorName" class="font-semibold text-gray-900"></span>?</p>
            <p class="text-gray-400 text-xs mt-3">This action cannot be undone.</p>
        </div>

        <input type="hidden" id="deleteDoctorId">

        <div class="flex gap-3">
            <button onclick="closeDeleteConfirmModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 py-2.5 rounded-lg font-medium transition">Cancel</button>
            <button onclick="confirmDeleteDoctor()" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-lg font-medium transition">Delete</button>
        </div>
    </div>
</div>

<script>
function openAddDoctorModal() {
    document.getElementById('addDoctorModal').classList.remove('hidden');
    document.getElementById('addDoctorForm').reset();
    document.getElementById('formMessage').classList.add('hidden');
}

function closeAddDoctorModal() {
    document.getElementById('addDoctorModal').classList.add('hidden');
    document.getElementById('formMessage').classList.add('hidden');
}

function handleAddDoctor(event) {
    event.preventDefault();
    
    const formData = new FormData(document.getElementById('addDoctorForm'));
    const messageDiv = document.getElementById('formMessage');
    
    fetch('../api/add_doctor.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        messageDiv.classList.remove('hidden');
        
        if (data.success) {
            messageDiv.textContent = data.message;
            messageDiv.className = 'mt-4 p-3 rounded-lg text-sm bg-green-100 text-green-700';
            document.getElementById('addDoctorForm').reset();
            
            // Reload doctor list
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

// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('#doctorTableBody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Delete Doctor functionality
function deleteDoctorConfirm(doctorId, doctorName) {
    document.getElementById('deleteDoctorId').value = doctorId;
    document.getElementById('deleteDoctorName').textContent = doctorName;
    document.getElementById('deleteConfirmModal').classList.remove('hidden');
}

function closeDeleteConfirmModal() {
    document.getElementById('deleteConfirmModal').classList.add('hidden');
}

function confirmDeleteDoctor() {
    const doctorId = document.getElementById('deleteDoctorId').value;
    const formData = new FormData();
    formData.append('id', doctorId);
    
    fetch('../api/delete_doctor.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeDeleteConfirmModal();
            // Reload doctor list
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

// Close modals when clicking outside
document.getElementById('addDoctorModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeAddDoctorModal();
    }
});

document.getElementById('deleteConfirmModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteConfirmModal();
    }
});
</script>

<?php include('../includes/footer.php'); ?>
