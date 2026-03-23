<?php include('includes/header.php'); ?>
<?php include('includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <!-- Page Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Monday, 23 March 2026</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-2 bg-green-100 text-green-700 text-sm px-4 py-2 rounded-full font-medium">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span> System Online
            </span>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-4 gap-6 mb-8">
        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Patients Today</p>
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center text-xl">🧑‍⚕️</div>
            </div>
            <p class="text-3xl font-bold text-gray-900">120</p>
            <p class="text-xs text-green-600 mt-2 font-medium">↑ 8% from yesterday</p>
        </div>

        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Appointments</p>
                <div class="w-10 h-10 rounded-xl bg-green-50 flex items-center justify-center text-xl">📅</div>
            </div>
            <p class="text-3xl font-bold text-gray-900">85</p>
            <p class="text-xs text-green-600 mt-2 font-medium">↑ 5% from yesterday</p>
        </div>

        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Revenue</p>
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center text-xl">💰</div>
            </div>
            <p class="text-3xl font-bold text-gray-900">KSh 45K</p>
            <p class="text-xs text-green-600 mt-2 font-medium">↑ 12% this week</p>
        </div>

        <div class="card-hover bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500 font-medium">Available Beds</p>
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-xl">🛏️</div>
            </div>
            <p class="text-3xl font-bold text-gray-900">12</p>
            <p class="text-xs text-red-500 mt-2 font-medium">↓ 3 from yesterday</p>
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
                    <th class="text-left">Patient</th>
                    <th class="text-left">Doctor</th>
                    <th class="text-left">Time</th>
                    <th class="text-left">Status</th>
                </tr></thead>
                <tbody>
                    <tr><td>John Doe</td><td>Dr. Amina Wanjiru</td><td>09:00 AM</td><td><span class="badge bg-blue-100 text-blue-700">Scheduled</span></td></tr>
                    <tr><td>Jane Smith</td><td>Dr. Brian Otieno</td><td>10:30 AM</td><td><span class="badge bg-green-100 text-green-700">Completed</span></td></tr>
                    <tr><td>Ali Hassan</td><td>Dr. Clara Mwangi</td><td>11:00 AM</td><td><span class="badge bg-yellow-100 text-yellow-700">Pending</span></td></tr>
                    <tr><td>Grace Njeri</td><td>Dr. David Kamau</td><td>02:00 PM</td><td><span class="badge bg-blue-100 text-blue-700">Scheduled</span></td></tr>
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <h2 class="font-semibold text-gray-800 mb-5">Revenue Trends</h2>
            <canvas id="revenueChart" height="200"></canvas>
        </div>
    </div>

</div>

<?php include('includes/footer.php'); ?>
