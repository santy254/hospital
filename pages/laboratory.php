<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laboratory</h1>
            <p class="text-gray-500 text-sm mt-1">Test requests, results and diagnostics</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ New Test</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Tests Today</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">64</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Completed</p>
            <p class="text-3xl font-bold text-green-600 mt-1">41</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Pending</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">18</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Abnormal</p>
            <p class="text-3xl font-bold text-red-500 mt-1">5</p>
            <p class="text-xs text-red-400 mt-1">Needs review</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Test Results</h2>
            <input type="text" placeholder="Search tests..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Test ID</th>
                <th class="text-left">Patient</th>
                <th class="text-left">Test Type</th>
                <th class="text-left">Requested By</th>
                <th class="text-left">Date</th>
                <th class="text-left">Turnaround</th>
                <th class="text-left">Result</th>
            </tr></thead>
            <tbody>
                <tr><td class="text-blue-600 font-medium">#LAB-001</td><td>John Doe</td><td>Full Blood Count</td><td>Dr. Amina Wanjiru</td><td>Mar 22</td><td>2 hrs</td><td><span class="badge bg-green-100 text-green-700">Normal</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#LAB-002</td><td>Jane Smith</td><td>X-Ray (Chest)</td><td>Dr. Brian Otieno</td><td>Mar 23</td><td>—</td><td><span class="badge bg-yellow-100 text-yellow-700">Pending</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#LAB-003</td><td>Ali Hassan</td><td>Urinalysis</td><td>Dr. David Kamau</td><td>Mar 21</td><td>1 hr</td><td><span class="badge bg-red-100 text-red-600">Abnormal</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#LAB-004</td><td>Grace Njeri</td><td>Blood Glucose</td><td>Dr. Clara Mwangi</td><td>Mar 22</td><td>30 min</td><td><span class="badge bg-red-100 text-red-600">Abnormal</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#LAB-005</td><td>Moses Odhiambo</td><td>ECG</td><td>Dr. Amina Wanjiru</td><td>Mar 23</td><td>1 hr</td><td><span class="badge bg-green-100 text-green-700">Normal</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#LAB-006</td><td>Fatuma Kamau</td><td>Ultrasound (Abdomen)</td><td>Dr. Brian Otieno</td><td>Mar 23</td><td>—</td><td><span class="badge bg-yellow-100 text-yellow-700">Pending</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#LAB-007</td><td>Peter Waweru</td><td>Sputum Culture</td><td>Dr. Felix Mutua</td><td>Mar 20</td><td>48 hrs</td><td><span class="badge bg-yellow-100 text-yellow-700">Pending</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#LAB-008</td><td>Lucy Muthoni</td><td>HIV Screening</td><td>Dr. Esther Njoroge</td><td>Mar 17</td><td>1 hr</td><td><span class="badge bg-green-100 text-green-700">Normal</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
