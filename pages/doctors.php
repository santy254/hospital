<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Doctors</h1>
            <p class="text-gray-500 text-sm mt-1">Medical staff directory and schedules</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ Add Doctor</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Doctors</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">42</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">On Duty</p>
            <p class="text-3xl font-bold text-green-600 mt-1">28</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Off Duty</p>
            <p class="text-3xl font-bold text-gray-400 mt-1">10</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">On Leave</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">4</p>
        </div>
    </div>

    <!-- Doctor Cards Grid -->
    <div class="grid grid-cols-3 gap-5 mb-8">
        <?php
        $doctors = [
            ['AW','Dr. Amina Wanjiru','Cardiologist','Cardiology','bg-blue-100 text-blue-700','On Duty','bg-green-100 text-green-700','12 yrs exp.'],
            ['BO','Dr. Brian Otieno','Surgeon','Surgery','bg-red-100 text-red-700','On Duty','bg-green-100 text-green-700','9 yrs exp.'],
            ['CM','Dr. Clara Mwangi','Pediatrician','Pediatrics','bg-pink-100 text-pink-700','Off Duty','bg-gray-100 text-gray-500','7 yrs exp.'],
            ['DK','Dr. David Kamau','Neurologist','Neurology','bg-purple-100 text-purple-700','On Duty','bg-green-100 text-green-700','15 yrs exp.'],
            ['EN','Dr. Esther Njoroge','Gynecologist','Maternity','bg-rose-100 text-rose-700','On Leave','bg-yellow-100 text-yellow-700','11 yrs exp.'],
            ['FM','Dr. Felix Mutua','Orthopedic','Orthopedics','bg-orange-100 text-orange-700','On Duty','bg-green-100 text-green-700','6 yrs exp.'],
        ];
        foreach($doctors as $d): ?>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 card-hover">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-2xl <?= $d[4] ?> flex items-center justify-center font-bold text-lg"><?= $d[0] ?></div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm"><?= $d[1] ?></p>
                    <p class="text-xs text-gray-500"><?= $d[2] ?></p>
                </div>
            </div>
            <div class="flex items-center justify-between text-xs text-gray-500 border-t border-slate-100 pt-3">
                <span>🏥 <?= $d[3] ?></span>
                <span class="text-gray-400"><?= $d[7] ?></span>
            </div>
            <div class="mt-3">
                <span class="badge <?= $d[6] ?>"><?= $d[5] ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Full Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">All Staff</h2>
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Name</th>
                <th class="text-left">Specialization</th>
                <th class="text-left">Department</th>
                <th class="text-left">Phone</th>
                <th class="text-left">Patients Today</th>
                <th class="text-left">Status</th>
            </tr></thead>
            <tbody>
                <tr><td>Dr. Amina Wanjiru</td><td>Cardiologist</td><td>Cardiology</td><td>+254 700 111 001</td><td>14</td><td><span class="badge bg-green-100 text-green-700">On Duty</span></td></tr>
                <tr><td>Dr. Brian Otieno</td><td>Surgeon</td><td>Surgery</td><td>+254 700 111 002</td><td>8</td><td><span class="badge bg-green-100 text-green-700">On Duty</span></td></tr>
                <tr><td>Dr. Clara Mwangi</td><td>Pediatrician</td><td>Pediatrics</td><td>+254 700 111 003</td><td>0</td><td><span class="badge bg-gray-100 text-gray-500">Off Duty</span></td></tr>
                <tr><td>Dr. David Kamau</td><td>Neurologist</td><td>Neurology</td><td>+254 700 111 004</td><td>11</td><td><span class="badge bg-green-100 text-green-700">On Duty</span></td></tr>
                <tr><td>Dr. Esther Njoroge</td><td>Gynecologist</td><td>Maternity</td><td>+254 700 111 005</td><td>0</td><td><span class="badge bg-yellow-100 text-yellow-700">On Leave</span></td></tr>
                <tr><td>Dr. Felix Mutua</td><td>Orthopedic</td><td>Orthopedics</td><td>+254 700 111 006</td><td>9</td><td><span class="badge bg-green-100 text-green-700">On Duty</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
