<?php
include('../includes/header.php');
include('../includes/db.php');

// Fetch pharmacy data
$medicines = [];
$summary_stats = [
    'total_drugs' => 0,
    'in_stock' => 0,
    'low_stock' => 0,
    'out_of_stock' => 0
];

// Fetch medicines
$query = "SELECT * FROM pharmacy ORDER BY medicine_name ASC";
$result = $conn->query($query);
if ($result) {
    while($row = $result->fetch_assoc()) {
        $medicines[] = $row;
        
        // Calculate summary stats
        $summary_stats['total_drugs']++;
        
        if ($row['stock_quantity'] <= 0) {
            $summary_stats['out_of_stock']++;
        } elseif ($row['stock_quantity'] <= 10) { // Assuming low stock is <= 10
            $summary_stats['low_stock']++;
        } else {
            $summary_stats['in_stock']++;
        }
    }
}
?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pharmacy</h1>
            <p class="text-gray-500 text-sm mt-1">Drug inventory and dispensing records</p>
        </div>
        <button onclick="openAddMedicineModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ Add Drug</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Drugs</p>
            <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo $summary_stats['total_drugs']; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">In Stock</p>
            <p class="text-3xl font-bold text-green-600 mt-1"><?php echo $summary_stats['in_stock']; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Low Stock</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1"><?php echo $summary_stats['low_stock']; ?></p>
            <p class="text-xs text-yellow-500 mt-1">Reorder needed</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Out of Stock</p>
            <p class="text-3xl font-bold text-red-500 mt-1"><?php echo $summary_stats['out_of_stock']; ?></p>
            <p class="text-xs text-red-400 mt-1">Urgent restock</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Drug Inventory</h2>
            <input type="text" placeholder="Search drugs..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead>
                <tr>
                    <th class="text-left py-3 px-6">Drug Name</th>
                    <th class="text-left py-3 px-6">Category</th>
                    <th class="text-left py-3 px-6">Description</th>
                    <th class="text-left py-3 px-6">Stock (units)</th>
                    <th class="text-left py-3 px-6">Unit Price (KSh)</th>
                    <th class="text-left py-3 px-6">Expiry</th>
                    <th class="text-left py-3 px-6">Supplier</th>
                    <th class="text-left py-3 px-6">Status</th>
                    <th class="text-left py-3 px-6">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($medicines)): ?>
                <tr>
                    <td colspan="9" class="text-center py-8 text-gray-500">No medicines found. Add your first medicine.</td>
                </tr>
                <?php else: ?>
                <?php foreach ($medicines as $medicine): ?>
                <tr class="border-t border-slate-100">
                    <td class="py-3 px-6 font-medium"><?php echo htmlspecialchars($medicine['medicine_name']); ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($medicine['category'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars(substr($medicine['description'] ?? '', 0, 50) . (strlen($medicine['description'] ?? '') > 50 ? '...' : '')); ?></td>
                    <td class="py-3 px-6"><?php echo $medicine['stock_quantity']; ?></td>
                    <td class="py-3 px-6"><?php echo number_format($medicine['unit_price'], 2); ?></td>
                    <td class="py-3 px-6"><?php echo $medicine['expiry_date'] ? date('M d, Y', strtotime($medicine['expiry_date'])) : 'N/A'; ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($medicine['supplier'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6">
                        <?php 
                        $status = '';
                        $status_class = '';
                        if ($medicine['stock_quantity'] <= 0) {
                            $status = 'Out of Stock';
                            $status_class = 'bg-red-100 text-red-600';
                        } elseif ($medicine['stock_quantity'] <= 10) {
                            $status = 'Low Stock';
                            $status_class = 'bg-yellow-100 text-yellow-700';
                        } else {
                            $status = 'In Stock';
                            $status_class = 'bg-green-100 text-green-700';
                        }
                        ?>
                        <span class="badge <?php echo $status_class; ?>"><?php echo $status; ?></span>
                    </td>
                    <td class="py-3 px-6">
                        <button onclick="editMedicine(<?php echo $medicine['id']; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button onclick="deleteMedicine(<?php echo $medicine['id']; ?>)" class="text-red-600 hover:text-red-800">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Medicine Modal -->
<div id="addMedicineModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-semibold text-gray-900">Add New Medicine</h3>
            </div>
            <form id="addMedicineForm" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Medicine Name *</label>
                        <input type="text" name="medicine_name" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="Enter medicine name">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <input type="text" name="category" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="e.g., Antibiotics, Pain Relief">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="Medicine description and usage instructions"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price (KSh) *</label>
                        <input type="number" name="unit_price" step="0.01" min="0" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity</label>
                        <input type="number" name="stock_quantity" min="0" value="0" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="0">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                        <input type="date" name="expiry_date" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                        <input type="text" name="supplier" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="Supplier name">
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddMedicineModal()" class="px-4 py-2 text-gray-600 border border-slate-200 rounded-xl hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Add Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Medicine Modal -->
<div id="editMedicineModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-semibold text-gray-900">Edit Medicine</h3>
            </div>
            <form id="editMedicineForm" class="p-6 space-y-4">
                <input type="hidden" id="editMedicineId" name="id">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Medicine Name *</label>
                        <input type="text" id="editMedicineName" name="medicine_name" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <input type="text" id="editCategory" name="category" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="editDescription" name="description" rows="3" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Unit Price (KSh) *</label>
                        <input type="number" id="editUnitPrice" name="unit_price" step="0.01" min="0" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock Quantity</label>
                        <input type="number" id="editStockQuantity" name="stock_quantity" min="0" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                        <input type="date" id="editExpiryDate" name="expiry_date" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                        <input type="text" id="editSupplier" name="supplier" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeEditMedicineModal()" class="px-4 py-2 text-gray-600 border border-slate-200 rounded-xl hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Update Medicine</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddMedicineModal() {
    document.getElementById('addMedicineModal').classList.remove('hidden');
}

function closeAddMedicineModal() {
    document.getElementById('addMedicineModal').classList.add('hidden');
    document.getElementById('addMedicineForm').reset();
}

function editMedicine(id) {
    // Fetch medicine data
    fetch(`../api/edit_medicine.php?id=${id}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const medicine = data.medicine;
            document.getElementById('editMedicineId').value = medicine.id;
            document.getElementById('editMedicineName').value = medicine.medicine_name;
            document.getElementById('editCategory').value = medicine.category || '';
            document.getElementById('editDescription').value = medicine.description || '';
            document.getElementById('editUnitPrice').value = medicine.unit_price;
            document.getElementById('editStockQuantity').value = medicine.stock_quantity;
            document.getElementById('editExpiryDate').value = medicine.expiry_date || '';
            document.getElementById('editSupplier').value = medicine.supplier || '';
            
            document.getElementById('editMedicineModal').classList.remove('hidden');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while fetching medicine data.');
    });
}

function deleteMedicine(id) {
    if (confirm('Are you sure you want to delete this medicine? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('id', id);
        
        fetch('../api/delete_medicine.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Medicine deleted successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the medicine.');
        });
    }
}

function closeEditMedicineModal() {
    document.getElementById('editMedicineModal').classList.add('hidden');
    document.getElementById('editMedicineForm').reset();
}

// Handle form submissions
document.addEventListener('DOMContentLoaded', function() {
    // Add medicine form
    document.getElementById('addMedicineForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../api/add_medicine.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Medicine added successfully!');
                closeAddMedicineModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while adding the medicine.');
        });
    });

    // Edit medicine form
    document.getElementById('editMedicineForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../api/edit_medicine.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Medicine updated successfully!');
                closeEditMedicineModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the medicine.');
        });
    });
});
</script>

<?php include('../includes/footer.php'); ?>
            <tbody>
                <?php if (empty($medicines)): ?>
                <tr>
                    <td colspan="7" class="text-center py-8 text-gray-500">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <p class="text-lg font-medium">No medicines in inventory</p>
                            <p class="text-sm">Add your first medicine using the button above</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($medicines as $medicine): ?>
                <tr>
                    <td class="py-3 px-6 font-medium"><?php echo htmlspecialchars($medicine['medicine_name']); ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($medicine['category'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($medicine['description'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6">KSh <?php echo number_format($medicine['unit_price'], 2); ?></td>
                    <td class="py-3 px-6"><?php echo $medicine['stock_quantity']; ?></td>
                    <td class="py-3 px-6"><?php echo $medicine['expiry_date'] ? date('M d, Y', strtotime($medicine['expiry_date'])) : 'N/A'; ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($medicine['supplier'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6">
                        <?php 
                        $status = '';
                        $status_class = '';
                        if ($medicine['stock_quantity'] <= 0) {
                            $status = 'Out of Stock';
                            $status_class = 'bg-red-100 text-red-600';
                        } elseif ($medicine['stock_quantity'] <= 10) {
                            $status = 'Low Stock';
                            $status_class = 'bg-yellow-100 text-yellow-700';
                        } else {
                            $status = 'In Stock';
                            $status_class = 'bg-green-100 text-green-700';
                        }
                        ?>
                        <span class="badge <?php echo $status_class; ?>"><?php echo $status; ?></span>
                    </td>
                    <td class="py-3 px-6">
                        <button onclick="editMedicine(<?php echo $medicine['id']; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button onclick="deleteMedicine(<?php echo $medicine['id']; ?>)" class="text-red-600 hover:text-red-800">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
