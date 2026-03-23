<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Patients</h1>
            <p class="text-gray-500 text-sm mt-1">Manage and view all patient records</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ Add Patient</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Patients</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">348</p>
            <p class="text-xs text-green-600 mt-1">↑ 12 this week</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Admitted</p>
            <p class="text-3xl font-bold text-blue-600 mt-1">54</p>
            <p class="text-xs text-gray-400 mt-1">Inpatient ward</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Outpatient</p>
            <p class="text-3xl font-bold text-green-600 mt-1">210</p>
            <p class="text-xs text-gray-400 mt-1">Visiting today</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Critical</p>
            <p class="text-3xl font-bold text-red-600 mt-1">8</p>
            <p class="text-xs text-red-400 mt-1">Needs attention</p>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Patient Records</h2>
            <input type="text" placeholder="Search patients..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Patient</th>
                <th class="text-left">Age</th>
                <th class="text-left">Gender</th>
                <th class="text-left">Condition</th>
                <th class="text-left">Ward</th>
                <th class="text-left">Admitted</th>
                <th class="text-left">Status</th>
            </tr></thead>
            <tbody>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-semibold text-sm">JD</div>John Doe</div></td><td>34</td><td>Male</td><td>Malaria</td><td>Ward A</td><td>Mar 20</td><td><span class="badge bg-blue-100 text-blue-700">Admitted</span></td></tr>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-pink-100 text-pink-700 flex items-center justify-center font-semibold text-sm">JS</div>Jane Smith</div></td><td>28</td><td>Female</td><td>Fracture</td><td>Ortho</td><td>Mar 22</td><td><span class="badge bg-green-100 text-green-700">Outpatient</span></td></tr>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-yellow-100 text-yellow-700 flex items-center justify-center font-semibold text-sm">AH</div>Ali Hassan</div></td><td>52</td><td>Male</td><td>Hypertension</td><td>Ward B</td><td>Mar 18</td><td><span class="badge bg-yellow-100 text-yellow-700">Observation</span></td></tr>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-purple-100 text-purple-700 flex items-center justify-center font-semibold text-sm">GN</div>Grace Njeri</div></td><td>41</td><td>Female</td><td>Diabetes</td><td>Ward C</td><td>Mar 21</td><td><span class="badge bg-blue-100 text-blue-700">Admitted</span></td></tr>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-red-100 text-red-700 flex items-center justify-center font-semibold text-sm">MO</div>Moses Odhiambo</div></td><td>67</td><td>Male</td><td>Cardiac Arrest</td><td>ICU</td><td>Mar 23</td><td><span class="badge bg-red-100 text-red-700">Critical</span></td></tr>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center font-semibold text-sm">FK</div>Fatuma Kamau</div></td><td>23</td><td>Female</td><td>Appendicitis</td><td>Surgery</td><td>Mar 23</td><td><span class="badge bg-blue-100 text-blue-700">Admitted</span></td></tr>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-semibold text-sm">PW</div>Peter Waweru</div></td><td>45</td><td>Male</td><td>Pneumonia</td><td>Ward A</td><td>Mar 19</td><td><span class="badge bg-yellow-100 text-yellow-700">Observation</span></td></tr>
                <tr><td><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-semibold text-sm">LM</div>Lucy Muthoni</div></td><td>31</td><td>Female</td><td>Anemia</td><td>Ward B</td><td>Mar 17</td><td><span class="badge bg-green-100 text-green-700">Outpatient</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
