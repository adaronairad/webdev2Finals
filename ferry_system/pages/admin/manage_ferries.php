<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Redirect to login if not logged in or not admin
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit;
}

$message = '';
$edit_data = null;

// -----------------------------------------
// 1. HANDLE FORM SUBMISSIONS (Add, Update, Delete)
// -----------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    // --- ADD FERRY ---
    if ($_POST['action'] === 'add_ferry') {
        $name = to_title_case($_POST['name']);
        $capacity = intval($_POST['capacity']);
        $registration_number = strtoupper(trim($_POST['registration_number']));
        $manufactured_year = intval($_POST['manufactured_year']);
        
        if (add_ferry($name, $capacity, $registration_number, $manufactured_year)) {
            $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Ferry added successfully!</div>';
        } else {
            $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error adding ferry</div>';
        }
    } 
    
    // --- UPDATE FERRY ---
    elseif ($_POST['action'] === 'update_ferry') {
        $id = intval($_POST['ferry_id']);
        $name = to_title_case($_POST['name']);
        $capacity = intval($_POST['capacity']);
        $registration_number = strtoupper(trim($_POST['registration_number']));
        $manufactured_year = intval($_POST['manufactured_year']);

        if (update_ferry($id, $name, $capacity, $registration_number, $manufactured_year)) {
             $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Ferry updated successfully!</div>';
        } else {
             $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error updating ferry.</div>';
        }
    }

    // --- DELETE FERRY ---
    elseif ($_POST['action'] === 'delete_ferry') {
        $id = intval($_POST['ferry_id']);
        
        // Safety check: Ensure ferry isn't in active schedules
        $check = $conn->query("SELECT id FROM schedules WHERE ferry_id = $id AND status = 'active'");
        
        if ($check && $check->num_rows > 0) {
            $message = '<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg mb-6">Cannot delete ferry. It is currently assigned to active schedules.</div>';
        } else {
            if (delete_ferry($id)) {
                $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Ferry deleted successfully!</div>';
            } else {
                $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error deleting ferry.</div>';
            }
        }
    }
}

// -----------------------------------------
// 2. FETCH DATA FOR EDITING
// -----------------------------------------
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_data = get_ferry_by_id($edit_id);
}

// Fetch all ferries for the list
$ferries = get_all_ferries();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Ferries - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { padding-top: 64px; }
        .admin-main { margin-left: 256px; min-height: calc(100vh - 64px); }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
        /* Modal Animation */
        .modal-enter { opacity: 0; transform: scale(0.95); }
        .modal-enter-active { opacity: 1; transform: scale(1); transition: opacity 0.3s ease, transform 0.3s ease; }
        .modal-exit { opacity: 1; transform: scale(1); }
        .modal-exit-active { opacity: 0; transform: scale(0.95); transition: opacity 0.2s ease, transform 0.2s ease; }
    </style>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_navbar.php'; ?>
    <?php include '../../includes/admin_sidebar.php'; ?>

    <main class="admin-main pt-8 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-2 text-gray-900">Manage Ferries</h1>
            <p class="text-gray-600 mb-8">Add, edit, and manage ferries in your fleet</p>

            <?php echo $message; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-lg h-fit">
                    <h2 class="text-2xl font-bold mb-6">
                        <?php echo $edit_data ? 'Edit Ferry' : 'Add New Ferry'; ?>
                    </h2>
                    
                    <form method="POST" action="manage_ferries.php">
                        <input type="hidden" name="action" value="<?php echo $edit_data ? 'update_ferry' : 'add_ferry'; ?>">
                        
                        <?php if ($edit_data): ?>
                            <input type="hidden" name="ferry_id" value="<?php echo $edit_data['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Ferry Name</label>
                            <input type="text" name="name" 
                                   value="<?php echo $edit_data ? htmlspecialchars($edit_data['name']) : (isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Capacity</label>
                            <input type="number" name="capacity" 
                                   value="<?php echo $edit_data ? $edit_data['capacity'] : (isset($_POST['capacity']) ? htmlspecialchars($_POST['capacity']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Registration Number</label>
                            <input type="text" name="registration_number" 
                                   value="<?php echo $edit_data ? htmlspecialchars($edit_data['registration_number']) : (isset($_POST['registration_number']) ? htmlspecialchars($_POST['registration_number']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2">Manufactured Year</label>
                            <input type="number" name="manufactured_year" 
                                   value="<?php echo $edit_data ? $edit_data['manufactured_year'] : (isset($_POST['manufactured_year']) ? htmlspecialchars($_POST['manufactured_year']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" min="1900" max="<?php echo date('Y'); ?>">
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition duration-300">
                                <?php echo $edit_data ? 'Update Ferry' : 'Add Ferry'; ?>
                            </button>
                            
                            <?php if ($edit_data): ?>
                                <a href="manage_ferries.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-600 transition duration-300 text-center flex items-center justify-center">
                                    Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <h2 class="text-2xl font-bold mb-6">Active Ferries</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Name</th>
                                        <th class="px-4 py-2 text-left">Capacity</th>
                                        <th class="px-4 py-2 text-left">Reg. Number</th>
                                        <th class="px-4 py-2 text-left">Year</th>
                                        <th class="px-4 py-2 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($ferries && $ferries->num_rows > 0) {
                                        while($ferry = $ferries->fetch_assoc()) {
                                            $highlight = ($edit_data && $edit_data['id'] == $ferry['id']) ? 'bg-blue-50' : 'hover:bg-gray-50';
                                            echo '
                                            <tr class="border-b ' . $highlight . ' transition">
                                                <td class="px-4 py-3 font-medium">' . htmlspecialchars($ferry['name']) . '</td>
                                                <td class="px-4 py-3">' . $ferry['capacity'] . '</td>
                                                <td class="px-4 py-3">' . htmlspecialchars($ferry['registration_number']) . '</td>
                                                <td class="px-4 py-3">' . $ferry['manufactured_year'] . '</td>
                                                <td class="px-4 py-3 flex justify-center gap-2">
                                                    <a href="?edit=' . $ferry['id'] . '" class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg transition shadow-md" title="Edit">
                                                        <span class="material-icons text-sm block">edit</span>
                                                    </a>
                                                    
                                                    <button onclick="openDeleteModal(' . $ferry['id'] . ')" 
                                                            class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition shadow-md" 
                                                            title="Delete">
                                                        <span class="material-icons text-sm block">delete</span>
                                                    </button>
                                                </td>
                                            </tr>
                                            ';
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="px-4 py-4 text-center text-gray-500 italic">No ferries found in the database.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="deleteModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" onclick="closeDeleteModal()"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <span class="material-icons text-red-600">warning</span>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-semibold leading-6 text-gray-900" id="modal-title">Delete Ferry</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Are you sure you want to delete this ferry? This action cannot be undone.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <form method="POST" action="manage_ferries.php">
                            <input type="hidden" name="action" value="delete_ferry">
                            <input type="hidden" name="ferry_id" id="modalFerryId" value="">
                            <button type="submit" class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:ml-3 sm:w-auto">
                                Delete
                            </button>
                        </form>
                        <button type="button" onclick="closeDeleteModal()" class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(ferryId) {
            // Set the hidden input value
            document.getElementById('modalFerryId').value = ferryId;
            // Show the modal
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            // Hide the modal
            document.getElementById('deleteModal').classList.add('hidden');
        }
        
        // Close modal when pressing Escape key
        document.onkeydown = function(evt) {
            evt = evt || window.event;
            if (evt.keyCode == 27) {
                closeDeleteModal();
            }
        };
    </script>
</body>
</html>