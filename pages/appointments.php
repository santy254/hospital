<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Appointments</h1>
            <p class="text-gray-500 text-sm mt-1">Today's schedule and upcoming visits</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ New Appointment</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Today</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">85</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Completed</p>
            <p class="text-3xl font-bold text-green-600 mt-1">42</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Scheduled</p>
            <p class="text-3xl font-bold text-blue-600 mt-1">31</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Cancelled</p>
            <p class="text-3xl font-bold text-red-500 mt-1">12</p>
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
                <tr><td>John Doe</td><td>Dr. Amina Wanjiru</td><td>Cardiology</td><td>Mar 24, 2026</td><td>09:00 AM</td><td>Consultation</td><td><span class="badge bg-blue-100 text-blue-700">Scheduled</span></td></tr>
                <tr><td>Jane Smith</td><td>Dr. Brian Otieno</td><td>Surgery</td><td>Mar 23, 2026</td><td>10:30 AM</td><td>Follow-up</td><td><span class="badge bg-green-100 text-green-700">Completed</span></td></tr>
                <tr><td>Ali Hassan</td><td>Dr. Clara Mwangi</td><td>Pediatrics</td><td>Mar 25, 2026</td><td>11:00 AM</td><td>Check-up</td><td><span class="badge bg-yellow-100 text-yellow-700">Pending</span></td></tr>
                <tr><td>Grace Njeri</td><td>Dr. David Kamau</td><td>Neurology</td><td>Mar 24, 2026</td><td>02:00 PM</td><td>Consultation</td><td><span class="badge bg-blue-100 text-blue-700">Scheduled</span></td></tr>
                <tr><td>Moses Odhiambo</td><td>Dr. Amina Wanjiru</td><td>Cardiology</td><td>Mar 23, 2026</td><td>08:30 AM</td><td>Emergency</td><td><span class="badge bg-green-100 text-green-700">Completed</span></td></tr>
                <tr><td>Fatuma Kamau</td><td>Dr. Felix Mutua</td><td>Orthopedics</td><td>Mar 26, 2026</td><td>03:00 PM</td><td>Surgery Prep</td><td><span class="badge bg-yellow-100 text-yellow-700">Pending</span></td></tr>
                <tr><td>Peter Waweru</td><td>Dr. Brian Otieno</td><td>Surgery</td><td>Mar 23, 2026</td><td>01:00 PM</td><td>Post-op</td><td><span class="badge bg-red-100 text-red-600">Cancelled</span></td></tr>
                <tr><td>Lucy Muthoni</td><td>Dr. Esther Njoroge</td><td>Maternity</td><td>Mar 27, 2026</td><td>10:00 AM</td><td>Antenatal</td><td><span class="badge bg-blue-100 text-blue-700">Scheduled</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
