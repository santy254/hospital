<?php
include('../includes/header.php');
include('../includes/db.php');

// Fetch laboratory tests
$tests = [];
$summary_stats = [
    'total_tests' => 0,
    'avg_price' => 0,
    'total_categories' => 0
];

// Fetch tests
$query = "SELECT * FROM laboratory ORDER BY test_name ASC";
$result = $conn->query($query);
if ($result) {
    $total_price = 0;
    $categories = [];
    while($row = $result->fetch_assoc()) {
        $tests[] = $row;
        $summary_stats['total_tests']++;
        $total_price += $row['price'];
        if (!in_array($row['category'], $categories)) {
            $categories[] = $row['category'];
        }
    }
    if ($summary_stats['total_tests'] > 0) {
        $summary_stats['avg_price'] = $total_price / $summary_stats['total_tests'];
    }
    $summary_stats['total_categories'] = count($categories);
}
?>
<?php include('../includes/sidebar.php'); ?>

<div class="ml-64 p-8 min-h-screen">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laboratory</h1>
            <p class="text-gray-500 text-sm mt-1">Test catalog and diagnostics management</p>
        </div>
        <button onclick="openAddTestModal()" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-5 py-2.5 rounded-xl font-medium transition">+ New Test</button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-5 mb-8">
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Tests</p>
            <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo $summary_stats['total_tests']; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Categories</p>
            <p class="text-3xl font-bold text-blue-600 mt-1"><?php echo $summary_stats['total_categories']; ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Average Price</p>
            <p class="text-3xl font-bold text-green-600 mt-1">KSh <?php echo number_format($summary_stats['avg_price'], 2); ?></p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Last Updated</p>
            <p class="text-sm font-medium text-gray-900 mt-1"><?php echo date('M d, Y'); ?></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="font-semibold text-gray-800">Available Tests</h2>
            <input type="text" placeholder="Search tests..." class="text-sm border border-slate-200 rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300 w-56">
        </div>
        <table class="w-full">
            <thead><tr class="border-b border-slate-100">
                <th class="text-left text-sm font-medium text-gray-700 px-6 py-3">Test Name</th>
                <th class="text-left text-sm font-medium text-gray-700 px-6 py-3">Category</th>
                <th class="text-left text-sm font-medium text-gray-700 px-6 py-3">Description</th>
                <th class="text-left text-sm font-medium text-gray-700 px-6 py-3">Price (KSh)</th>
                <th class="text-left text-sm font-medium text-gray-700 px-6 py-3">Actions</th>
            </tr></thead>
            <tbody>
                <?php if (empty($tests)): ?>
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            <p class="text-lg font-medium">No tests available</p>
                            <p class="text-sm">Add your first test using the button above</p>
                        </div>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($tests as $test): ?>
                <tr class="border-b border-slate-100 hover:bg-slate-50">
                    <td class="py-3 px-6 font-medium"><?php echo htmlspecialchars($test['test_name']); ?></td>
                    <td class="py-3 px-6"><?php echo htmlspecialchars($test['category'] ?? 'N/A'); ?></td>
                    <td class="py-3 px-6 text-sm text-gray-600"><?php echo htmlspecialchars(substr($test['description'] ?? 'N/A', 0, 50)); ?></td>
                    <td class="py-3 px-6 font-semibold text-blue-600">KSh <?php echo number_format($test['price'], 2); ?></td>
                    <td class="py-3 px-6">
                        <button onclick="editTest(<?php echo $test['id']; ?>)" class="text-blue-600 hover:text-blue-800 mr-2">Edit</button>
                        <button onclick="deleteTest(<?php echo $test['id']; ?>)" class="text-red-600 hover:text-red-800">Delete</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Test Modal -->
<div id="addTestModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-semibold text-gray-900">Add New Test</h3>
            </div>
            <form id="addTestForm" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Test Name *</label>
                        <input type="text" name="test_name" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="e.g., Full Blood Count">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <input type="text" name="category" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="e.g., Hematology">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="3" class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="Test description and procedure details"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (KSh) *</label>
                    <input type="number" name="price" step="0.01" min="0" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300" placeholder="0.00">
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeAddTestModal()" class="px-4 py-2 text-gray-600 border border-slate-200 rounded-xl hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Add Test</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Test Modal -->
<div id="editTestModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-semibold text-gray-900">Edit Test</h3>
            </div>
            <form id="editTestForm" class="p-6 space-y-4">
                <input type="hidden" id="editTestId" name="id">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Test Name *</label>
                        <input type="text" id="editTestName" name="test_name" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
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

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price (KSh) *</label>
                    <input type="number" id="editPrice" name="price" step="0.01" min="0" required class="w-full border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-300">
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeEditTestModal()" class="px-4 py-2 text-gray-600 border border-slate-200 rounded-xl hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">Update Test</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddTestModal() {
    document.getElementById('addTestModal').classList.remove('hidden');
}

function closeAddTestModal() {
    document.getElementById('addTestModal').classList.add('hidden');
    document.getElementById('addTestForm').reset();
}

function editTest(id) {
    // Fetch test data
    fetch(`../api/edit_test.php?id=${id}`)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const test = data.test;
            document.getElementById('editTestId').value = test.id;
            document.getElementById('editTestName').value = test.test_name;
            document.getElementById('editCategory').value = test.category || '';
            document.getElementById('editDescription').value = test.description || '';
            document.getElementById('editPrice').value = test.price;
            
            document.getElementById('editTestModal').classList.remove('hidden');
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while fetching test data.');
    });
}

function deleteTest(id) {
    if (confirm('Are you sure you want to delete this test? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('id', id);
        
        fetch('../api/delete_test.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Test deleted successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while deleting the test.');
        });
    }
}

function closeEditTestModal() {
    document.getElementById('editTestModal').classList.add('hidden');
    document.getElementById('editTestForm').reset();
}

// Handle form submissions
document.addEventListener('DOMContentLoaded', function() {
    // Add test form
    document.getElementById('addTestForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../api/add_test.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Test added successfully!');
                closeAddTestModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while adding the test.');
        });
    });

    // Edit test form
    document.getElementById('editTestForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../api/edit_test.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Test updated successfully!');
                closeEditTestModal();
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the test.');
        });
    });
});
</script>

<?php include('../includes/footer.php'); ?>
