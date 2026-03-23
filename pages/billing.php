<?php include('../includes/header.php'); ?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Billing</h1>
            <p class="text-gray-500 text-sm mt-1">Patient invoices and payment records</p>
        </div>
        <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ New Invoice</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Revenue</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">KSh 284K</p>
            <p class="text-xs text-green-600 mt-1">↑ 18% this month</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Paid</p>
            <p class="text-3xl font-bold text-green-600 mt-1">KSh 198K</p>
            <p class="text-xs text-gray-400 mt-1">32 invoices</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Pending</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">KSh 54K</p>
            <p class="text-xs text-gray-400 mt-1">11 invoices</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Overdue</p>
            <p class="text-3xl font-bold text-red-500 mt-1">KSh 32K</p>
            <p class="text-xs text-red-400 mt-1">5 invoices</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Invoice Records</h2>
            <input type="text" placeholder="Search invoices..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead><tr>
                <th class="text-left">Invoice #</th>
                <th class="text-left">Patient</th>
                <th class="text-left">Service</th>
                <th class="text-left">Doctor</th>
                <th class="text-left">Date</th>
                <th class="text-left">Amount (KSh)</th>
                <th class="text-left">Status</th>
            </tr></thead>
            <tbody>
                <tr><td class="text-blue-600 font-medium">#INV-001</td><td>John Doe</td><td>Consultation</td><td>Dr. Amina Wanjiru</td><td>Mar 20</td><td>2,500</td><td><span class="badge bg-green-100 text-green-700">Paid</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#INV-002</td><td>Jane Smith</td><td>Surgery</td><td>Dr. Brian Otieno</td><td>Mar 22</td><td>45,000</td><td><span class="badge bg-red-100 text-red-600">Unpaid</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#INV-003</td><td>Ali Hassan</td><td>Lab Tests</td><td>Dr. David Kamau</td><td>Mar 18</td><td>3,800</td><td><span class="badge bg-yellow-100 text-yellow-700">Partial</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#INV-004</td><td>Grace Njeri</td><td>Admission + Meds</td><td>Dr. Clara Mwangi</td><td>Mar 21</td><td>18,500</td><td><span class="badge bg-green-100 text-green-700">Paid</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#INV-005</td><td>Moses Odhiambo</td><td>ICU Care</td><td>Dr. Amina Wanjiru</td><td>Mar 23</td><td>72,000</td><td><span class="badge bg-red-100 text-red-600">Unpaid</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#INV-006</td><td>Fatuma Kamau</td><td>Appendectomy</td><td>Dr. Brian Otieno</td><td>Mar 23</td><td>38,000</td><td><span class="badge bg-yellow-100 text-yellow-700">Partial</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#INV-007</td><td>Peter Waweru</td><td>X-Ray + Meds</td><td>Dr. Felix Mutua</td><td>Mar 19</td><td>5,200</td><td><span class="badge bg-green-100 text-green-700">Paid</span></td></tr>
                <tr><td class="text-blue-600 font-medium">#INV-008</td><td>Lucy Muthoni</td><td>Antenatal Visit</td><td>Dr. Esther Njoroge</td><td>Mar 17</td><td>4,000</td><td><span class="badge bg-green-100 text-green-700">Paid</span></td></tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
