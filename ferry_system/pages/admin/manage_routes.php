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
// 1. HANDLE FORM SUBMISSIONS
// -----------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    // --- ADD ROUTE ---
    if ($_POST['action'] === 'add_route') {
        $route_name = to_title_case($_POST['route_name']);
        $origin = to_title_case($_POST['origin']);
        $destination = to_title_case($_POST['destination']);
        $distance_km = floatval($_POST['distance_km']);
        $estimated_duration = intval($_POST['estimated_duration']);
        $price = floatval($_POST['price']);
        
        if (add_route($route_name, $origin, $destination, $distance_km, $estimated_duration, $price)) {
            $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Route added successfully!</div>';
        } else {
            $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error adding route</div>';
        }
    } 
    
    // --- UPDATE ROUTE ---
    elseif ($_POST['action'] === 'update_route') {
        $id = intval($_POST['route_id']);
        $route_name = to_title_case($_POST['route_name']);
        $origin = to_title_case($_POST['origin']);
        $destination = to_title_case($_POST['destination']);
        $distance_km = floatval($_POST['distance_km']);
        $estimated_duration = intval($_POST['estimated_duration']);
        $price = floatval($_POST['price']);

        if (update_route($id, $route_name, $origin, $destination, $distance_km, $estimated_duration, $price)) {
            $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Route updated successfully!</div>';
        } else {
            $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error updating route</div>';
        }
    }

    // --- DELETE ROUTE ---
    elseif ($_POST['action'] === 'delete_route') {
        $id = intval($_POST['route_id']);
        
        // Safety check: Ensure route isn't used in active schedules
        $check = $conn->query("SELECT id FROM schedules WHERE route_id = $id AND status = 'active'");
        
        if ($check && $check->num_rows > 0) {
            $message = '<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg mb-6">Cannot delete route. It is currently used in active schedules.</div>';
        } else {
            if (delete_route($id)) {
                $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Route deleted (set to inactive) successfully!</div>';
            } else {
                $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error deleting route</div>';
            }
        }
    }
}

// -----------------------------------------
// 2. FETCH DATA FOR EDITING
// -----------------------------------------
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_data = get_route_by_id($edit_id);
}

$routes = get_all_routes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Routes - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { padding-top: 64px; }
        .admin-main { margin-left: 256px; min-height: calc(100vh - 64px); }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
    </style>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_navbar.php'; ?>
    <?php include '../../includes/admin_sidebar.php'; ?>

    <main class="admin-main pt-8 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-2 text-gray-900">Manage Routes</h1>
            <p class="text-gray-600 mb-8">Create and manage ferry routes</p>

            <?php echo $message; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-lg h-fit">
                    <h2 class="text-2xl font-bold mb-6">
                        <?php echo $edit_data ? 'Edit Route' : 'Add New Route'; ?>
                    </h2>
                    
                    <form method="POST" action="manage_routes.php">
                        <input type="hidden" name="action" value="<?php echo $edit_data ? 'update_route' : 'add_route'; ?>">
                        
                        <?php if ($edit_data): ?>
                            <input type="hidden" name="route_id" value="<?php echo $edit_data['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Route Name</label>
                            <input type="text" name="route_name" 
                                   value="<?php echo $edit_data ? htmlspecialchars($edit_data['route_name']) : (isset($_POST['route_name']) ? htmlspecialchars($_POST['route_name']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" 
                                   placeholder="e.g., Port A to Port B" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Origin</label>
                            <input type="text" name="origin" 
                                   value="<?php echo $edit_data ? htmlspecialchars($edit_data['origin']) : (isset($_POST['origin']) ? htmlspecialchars($_POST['origin']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" 
                                   placeholder="Starting port" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Destination</label>
                            <input type="text" name="destination" 
                                   value="<?php echo $edit_data ? htmlspecialchars($edit_data['destination']) : (isset($_POST['destination']) ? htmlspecialchars($_POST['destination']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" 
                                   placeholder="Ending port" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Distance (km)</label>
                            <input type="number" name="distance_km" 
                                   value="<?php echo $edit_data ? $edit_data['distance_km'] : (isset($_POST['distance_km']) ? htmlspecialchars($_POST['distance_km']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" 
                                   step="0.01" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Estimated Duration (minutes)</label>
                            <input type="number" name="estimated_duration" 
                                   value="<?php echo $edit_data ? $edit_data['estimated_duration_minutes'] : (isset($_POST['estimated_duration']) ? htmlspecialchars($_POST['estimated_duration']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-bold mb-2">Price per Passenger</label>
                            <input type="number" name="price" 
                                   value="<?php echo $edit_data ? $edit_data['price_per_passenger'] : (isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" 
                                   step="0.01" required>
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition duration-300">
                                <?php echo $edit_data ? 'Update Route' : 'Add Route'; ?>
                            </button>
                            
                            <?php if ($edit_data): ?>
                                <a href="manage_routes.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-600 transition duration-300 text-center flex items-center justify-center">
                                    Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <h2 class="text-2xl font-bold mb-6">Active Routes</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Route</th>
                                        <th class="px-4 py-2 text-left">Origin → Destination</th>
                                        <th class="px-4 py-2 text-left">Distance</th>
                                        <th class="px-4 py-2 text-left">Duration</th>
                                        <th class="px-4 py-2 text-left">Price</th>
                                        <th class="px-4 py-2 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($routes && $routes->num_rows > 0) {
                                        while($route = $routes->fetch_assoc()) {
                                            $highlight = ($edit_data && $edit_data['id'] == $route['id']) ? 'bg-blue-50' : 'hover:bg-gray-50';
                                            echo '
                                            <tr class="border-b ' . $highlight . ' transition">
                                                <td class="px-4 py-3 font-bold">' . htmlspecialchars($route['route_name']) . '</td>
                                                <td class="px-4 py-3">' . htmlspecialchars($route['origin']) . ' → ' . htmlspecialchars($route['destination']) . '</td>
                                                <td class="px-4 py-3">' . $route['distance_km'] . ' km</td>
                                                <td class="px-4 py-3">' . $route['estimated_duration_minutes'] . ' min</td>
                                                <td class="px-4 py-3">₱' . number_format($route['price_per_passenger'], 2) . '</td>
                                                <td class="px-4 py-3 flex justify-center gap-2">
                                                    <a href="?edit=' . $route['id'] . '" class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg transition shadow-md" title="Edit">
                                                        <span class="material-icons text-sm block">edit</span>
                                                    </a>
                                                    
                                                    <button onclick="openDeleteModal(' . $route['id'] . ')" 
                                                            class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition shadow-md" 
                                                            title="Delete">
                                                        <span class="material-icons text-sm block">delete</span>
                                                    </button>
                                                </td>
                                            </tr>
                                            ';
                                        }
                                    } else {
                                        echo '<tr><td colspan="6" class="px-4 py-4 text-center text-gray-600 italic">No routes found</td></tr>';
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
                                <h3 class="text-lg font-semibold leading-6 text-gray-900" id="modal-title">Delete Route</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Are you sure you want to delete this route? This action cannot be undone.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <form method="POST" action="manage_routes.php">
                            <input type="hidden" name="action" value="delete_route">
                            <input type="hidden" name="route_id" id="modalRouteId" value="">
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
        function openDeleteModal(routeId) {
            document.getElementById('modalRouteId').value = routeId;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
        
        document.onkeydown = function(evt) {
            evt = evt || window.event;
            if (evt.keyCode == 27) {
                closeDeleteModal();
            }
        };
    </script>
</body>
</html>