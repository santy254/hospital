<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pharmacy</h1>
            <p class="text-gray-500 text-sm mt-1">Drug inventory and dispensing records</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ Add Drug</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Drugs</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">186</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">In Stock</p>
            <p class="text-3xl font-bold text-green-600 mt-1">142</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Low Stock</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">28</p>
            <p class="text-xs text-yellow-500 mt-1">Reorder needed</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Out of Stock</p>
            <p class="text-3xl font-bold text-red-500 mt-1">16</p>
            <p class="text-xs text-red-400 mt-1">Urgent restock</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Drug Inventory</h2>
            <input type="text" placeholder="Search drugs..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Drug Name</th>
                <th class="text-left">Category</th>
                <th class="text-left">Dosage</th>
                <th class="text-left">Stock (units)</th>
                <th class="text-left">Unit Price (KSh)</th>
                <th class="text-left">Expiry</th>
                <th class="text-left">Status</th>
            </tr></thead>
            <tbody>
                <tr><td class="font-medium">Amoxicillin</td><td>Antibiotic</td><td>500mg</td><td>200</td><td>45</td><td>Dec 2026</td><td><span class="badge bg-green-100 text-green-700">In Stock</span></td></tr>
                <tr><td class="font-medium">Paracetamol</td><td>Analgesic</td><td>500mg</td><td>15</td><td>10</td><td>Aug 2026</td><td><span class="badge bg-yellow-100 text-yellow-700">Low Stock</span></td></tr>
                <tr><td class="font-medium">Metformin</td><td>Antidiabetic</td><td>850mg</td><td>0</td><td>60</td><td>—</td><td><span class="badge bg-red-100 text-red-600">Out of Stock</span></td></tr>
                <tr><td class="font-medium">Atorvastatin</td><td>Statin</td><td>20mg</td><td>320</td><td>85</td><td>Mar 2027</td><td><span class="badge bg-green-100 text-green-700">In Stock</span></td></tr>
                <tr><td class="font-medium">Ibuprofen</td><td>NSAID</td><td>400mg</td><td>8</td><td>20</td><td>Jun 2026</td><td><span class="badge bg-yellow-100 text-yellow-700">Low Stock</span></td></tr>
                <tr><td class="font-medium">Ciprofloxacin</td><td>Antibiotic</td><td>250mg</td><td>150</td><td>55</td><td>Jan 2027</td><td><span class="badge bg-green-100 text-green-700">In Stock</span></td></tr>
                <tr><td class="font-medium">Omeprazole</td><td>Antacid</td><td>20mg</td><td>0</td><td>35</td><td>—</td><td><span class="badge bg-red-100 text-red-600">Out of Stock</span></td></tr>
                <tr><td class="font-medium">Amlodipine</td><td>Antihypertensive</td><td>5mg</td><td>95</td><td>70</td><td>Nov 2026</td><td><span class="badge bg-green-100 text-green-700">In Stock</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
