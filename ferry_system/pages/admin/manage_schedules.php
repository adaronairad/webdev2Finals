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
    
    // --- ADD SCHEDULE ---
    if ($_POST['action'] === 'add_schedule') {
        $ferry_id = intval($_POST['ferry_id']);
        $route_id = intval($_POST['route_id']);
        $departure_date = $_POST['departure_date']; // Specific Date
        $departure_time = trim($_POST['departure_time']);
        $arrival_time = trim($_POST['arrival_time']);
        
        if (add_schedule($ferry_id, $route_id, $departure_date, $departure_time, $arrival_time)) {
            $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Schedule added successfully!</div>';
        } else {
            $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error adding schedule.</div>';
        }
    } 
    
    // --- UPDATE SCHEDULE ---
    elseif ($_POST['action'] === 'update_schedule') {
        $id = intval($_POST['schedule_id']);
        $ferry_id = intval($_POST['ferry_id']);
        $route_id = intval($_POST['route_id']);
        $departure_date = $_POST['departure_date'];
        $departure_time = trim($_POST['departure_time']);
        $arrival_time = trim($_POST['arrival_time']);

        if (update_schedule($id, $ferry_id, $route_id, $departure_date, $departure_time, $arrival_time)) {
            $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Schedule updated successfully!</div>';
        } else {
            $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error updating schedule</div>';
        }
    }

    // --- DELETE SCHEDULE ---
    elseif ($_POST['action'] === 'delete_schedule') {
        $id = intval($_POST['schedule_id']);
        // The function returns false if there are active bookings
        if (delete_schedule($id)) {
            $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Schedule deleted successfully!</div>';
        } else {
            $message = '<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg mb-6">Cannot delete: Active bookings exist for this schedule.</div>';
        }
    }
}

// -----------------------------------------
// 2. FETCH DATA FOR EDITING
// -----------------------------------------
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_data = get_schedule_by_id($edit_id);
}

// Fetch lists for dropdowns and table
$schedules = get_all_schedules();
$ferries = get_all_ferries();
$routes = get_all_routes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schedules - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { padding-top: 64px; }
        .admin-main { margin-left: 256px; min-height: calc(100vh - 64px); }
        @media (max-width: 768px) { .admin-main { margin-left: 0; } }
        /* Modal Animation */
        .modal-enter { opacity: 0; transform: scale(0.95); }
        .modal-enter-active { opacity: 1; transform: scale(1); transition: opacity 0.3s ease, transform 0.3s ease; }
    </style>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_navbar.php'; ?>
    <?php include '../../includes/admin_sidebar.php'; ?>

    <main class="admin-main pt-8 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-2 text-gray-900">Manage Schedules</h1>
            <p class="text-gray-600 mb-8">Set specific dates and times for ferry trips</p>

            <?php echo $message; ?>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-lg h-fit">
                    <h2 class="text-2xl font-bold mb-6">
                        <?php echo $edit_data ? 'Edit Schedule' : 'Add New Schedule'; ?>
                    </h2>
                    
                    <form method="POST" action="manage_schedules.php">
                        <input type="hidden" name="action" value="<?php echo $edit_data ? 'update_schedule' : 'add_schedule'; ?>">
                        
                        <?php if ($edit_data): ?>
                            <input type="hidden" name="schedule_id" value="<?php echo $edit_data['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Ferry</label>
                            <select name="ferry_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                <option value="">Select Ferry</option>
                                <?php
                                if ($ferries && $ferries->num_rows > 0) {
                                    while($ferry = $ferries->fetch_assoc()) {
                                        $selected = ($edit_data && $edit_data['ferry_id'] == $ferry['id']) ? 'selected' : '';
                                        echo '<option value="' . $ferry['id'] . '" ' . $selected . '>' . htmlspecialchars($ferry['name']) . '</option>';
                                    }
                                    $ferries->data_seek(0); 
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Route</label>
                            <select name="route_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                                <option value="">Select Route</option>
                                <?php
                                if ($routes && $routes->num_rows > 0) {
                                    while($route = $routes->fetch_assoc()) {
                                        $selected = ($edit_data && $edit_data['route_id'] == $route['id']) ? 'selected' : '';
                                        echo '<option value="' . $route['id'] . '" ' . $selected . '>' . htmlspecialchars($route['route_name']) . '</option>';
                                    }
                                    $routes->data_seek(0);
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Departure Date</label>
                            <input type="date" name="departure_date" 
                                   value="<?php echo $edit_data ? $edit_data['departure_date'] : ''; ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Departure Time</label>
                                <input type="time" name="departure_time" 
                                       value="<?php echo $edit_data ? $edit_data['departure_time'] : ''; ?>" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Arrival Time</label>
                                <input type="time" name="arrival_time" 
                                       value="<?php echo $edit_data ? $edit_data['arrival_time'] : ''; ?>" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition duration-300">
                                <?php echo $edit_data ? 'Update Schedule' : 'Add Schedule'; ?>
                            </button>
                            
                            <?php if ($edit_data): ?>
                                <a href="manage_schedules.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-600 transition text-center flex items-center justify-center">
                                    Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <h2 class="text-2xl font-bold mb-6">Scheduled Trips</h2>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-200">
                                    <tr>
                                        <th class="px-4 py-2 text-left">Ferry Name</th>
                                        <th class="px-4 py-2 text-left">Route</th>
                                        <th class="px-4 py-2 text-left">Date</th>
                                        <th class="px-4 py-2 text-left">Time</th>
                                        <th class="px-4 py-2 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($schedules && $schedules->num_rows > 0) {
                                        while($schedule = $schedules->fetch_assoc()) {
                                            $highlight = ($edit_data && $edit_data['id'] == $schedule['id']) ? 'bg-blue-50' : 'hover:bg-gray-50';
                                            // Format: Dec 25, 2025
                                            $formatted_date = date('M d, Y', strtotime($schedule['departure_date']));
                                            // Format: 10:00 - 12:00
                                            $formatted_time = date('H:i', strtotime($schedule['departure_time'])) . ' - ' . date('H:i', strtotime($schedule['arrival_time']));
                                            
                                            echo '
                                            <tr class="border-b ' . $highlight . ' transition">
                                                <td class="px-4 py-3 font-bold">' . htmlspecialchars($schedule['ferry_name']) . '</td>
                                                <td class="px-4 py-3">' . htmlspecialchars($schedule['origin'] . ' → ' . $schedule['destination']) . '</td>
                                                <td class="px-4 py-3 text-blue-600 font-medium">' . $formatted_date . '</td>
                                                <td class="px-4 py-3">' . $formatted_time . '</td>
                                                <td class="px-4 py-3 flex justify-center gap-2">
                                                    <a href="manage_schedule_classes.php?schedule_id=' . $schedule['id'] . '" class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg shadow-md flex items-center" title="Manage Seats">
                                                        <span class="material-icons text-sm">event_seat</span>
                                                    </a>

                                                    <a href="?edit=' . $schedule['id'] . '" class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg shadow-md flex items-center" title="Edit">
                                                        <span class="material-icons text-sm">edit</span>
                                                    </a>
                                                    
                                                    <button onclick="openDeleteModal(' . $schedule['id'] . ')" class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg shadow-md flex items-center" title="Delete">
                                                        <span class="material-icons text-sm">delete</span>
                                                    </button>
                                                </td>
                                            </tr>
                                            ';
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="px-4 py-4 text-center text-gray-500 italic">No scheduled trips found</td></tr>';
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
                                <h3 class="text-lg font-semibold leading-6 text-gray-900" id="modal-title">Delete Schedule</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Are you sure you want to delete this scheduled trip? This action cannot be undone.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                        <form method="POST" action="manage_schedules.php">
                            <input type="hidden" name="action" value="delete_schedule">
                            <input type="hidden" name="schedule_id" id="modalScheduleId" value="">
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
        function openDeleteModal(id) {
            document.getElementById('modalScheduleId').value = id;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
        
        // Close on Escape key
        document.onkeydown = function(evt) {
            evt = evt || window.event;
            if (evt.keyCode == 27) {
                closeDeleteModal();
            }
        };
    </script>
</body>
</html>