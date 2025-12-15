<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['schedule_id'])) {
    header('Location: manage_schedules.php');
    exit;
}

$schedule_id = intval($_GET['schedule_id']);
$message = '';

// -----------------------------------------
// 1. FETCH SCHEDULE & CAPACITY DETAILS
// -----------------------------------------
$stmt = $conn->prepare("
    SELECT s.*, f.name as ferry_name, f.capacity as max_capacity, r.route_name 
    FROM schedules s 
    LEFT JOIN ferries f ON s.ferry_id = f.id 
    LEFT JOIN routes r ON s.route_id = r.id 
    WHERE s.id = ?
");
$stmt->bind_param("i", $schedule_id);
$stmt->execute();
$result = $stmt->get_result();
$schedule = $result->fetch_assoc();

if (!$schedule) {
    die("Schedule not found.");
}

// Calculate currently allocated seats
$seats_query = $conn->query("SELECT SUM(available_seats) as total FROM schedule_classes WHERE schedule_id = $schedule_id");
$current_allocated = intval($seats_query->fetch_assoc()['total']);
$remaining_capacity = $schedule['max_capacity'] - $current_allocated;

// -----------------------------------------
// 2. HANDLE FORM SUBMISSIONS
// -----------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // [Security] Verify CSRF Token (Ensure you added the hidden input in the HTML form below!)
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Security Token Invalid. Please refresh.</div>';
    }
    // Add Class Allocation
    elseif (isset($_POST['add_class'])) {
        $class_id = intval($_POST['class_id']);
        $seats = intval($_POST['available_seats']);
        
        $conn->begin_transaction();
        
        try {
            // 1. [LOCK] Get current total allocated seats and max capacity
            // We lock the specific schedule row to prevent others from modifying it while we check
            $stmt_check = $conn->prepare("
                SELECT f.capacity, 
                       (SELECT COALESCE(SUM(available_seats), 0) FROM schedule_classes WHERE schedule_id = s.id) as allocated 
                FROM schedules s 
                JOIN ferries f ON s.ferry_id = f.id 
                WHERE s.id = ? 
                FOR UPDATE
            ");
            $stmt_check->bind_param("i", $schedule_id);
            $stmt_check->execute();
            $check_res = $stmt_check->get_result()->fetch_assoc();
            $stmt_check->close();

            $max_capacity = $check_res['capacity'];
            $current_allocated = $check_res['allocated'];
            $remaining = $max_capacity - $current_allocated;

            // 2. Validate
            if ($seats > $remaining) {
                throw new Exception("Capacity Exceeded! Only $remaining seats are remaining.");
            }
            
            // 3. Check duplicate class
            $dup_check = $conn->prepare("SELECT id FROM schedule_classes WHERE schedule_id = ? AND class_id = ?");
            $dup_check->bind_param("ii", $schedule_id, $class_id);
            $dup_check->execute();
            if ($dup_check->get_result()->num_rows > 0) {
                throw new Exception("This class is already added. Please delete it first.");
            }
            $dup_check->close();

            // 4. Insert
            $stmt_insert = $conn->prepare("INSERT INTO schedule_classes (schedule_id, class_id, available_seats) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("iii", $schedule_id, $class_id, $seats);
            if (!$stmt_insert->execute()) {
                throw new Exception("Database error: " . $stmt_insert->error);
            }
            $stmt_insert->close();

            $conn->commit();
            $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Class added successfully!</div>';
            
            // Update display variables immediately
            $current_allocated += $seats;
            $remaining_capacity -= $seats;

        } catch (Exception $e) {
            $conn->rollback();
            $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">' . $e->getMessage() . '</div>';
        }
    } 
    // Delete Allocation
    elseif (isset($_POST['delete_id'])) {
        $id = intval($_POST['delete_id']);
        
        // [SECURITY FIX] Use Prepared Statement instead of raw query
        $stmt_del = $conn->prepare("DELETE FROM schedule_classes WHERE id = ?");
        $stmt_del->bind_param("i", $id);
        
        if ($stmt_del->execute()) {
             $message = '<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">Removed successfully.</div>';
             echo "<meta http-equiv='refresh' content='0'>"; // Refresh to update capacity bars
             exit;
        } else {
             $message = '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">Error removing class.</div>';
        }
    }
}

// Fetch existing allocations for display
$allocations = $conn->query("SELECT sc.*, tc.class_name 
                            FROM schedule_classes sc 
                            JOIN ticket_classes tc ON sc.class_id = tc.id 
                            WHERE sc.schedule_id = $schedule_id");

// Fetch classes
$all_classes = $conn->query("SELECT * FROM ticket_classes");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Seats - ByahIsla</title>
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
        <div class="max-w-4xl mx-auto px-4">
            <a href="manage_schedules.php" class="text-blue-600 hover:underline mb-4 inline-block font-bold">← Back to Schedules</a>
            
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Manage Seat Allocation</h1>
            <p class="text-gray-600 mb-6">
                Assign seats for <strong><?php echo htmlspecialchars($schedule['route_name']); ?></strong> 
                (<?php echo htmlspecialchars($schedule['ferry_name']); ?>)
            </p>

            <?php echo $message; ?>

            <div class="bg-white p-6 rounded-lg shadow-lg mb-8 border-l-4 border-blue-600">
                <h3 class="text-lg font-bold mb-4">Vessel Capacity: <?php echo htmlspecialchars($schedule['ferry_name']); ?></h3>
                
                <div class="grid grid-cols-3 gap-4 text-center mb-4">
                    <div class="bg-gray-100 p-3 rounded">
                        <p class="text-xs text-gray-500 uppercase font-bold">Max Capacity</p>
                        <p class="text-2xl font-bold text-gray-800"><?php echo $schedule['max_capacity']; ?></p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded">
                        <p class="text-xs text-blue-500 uppercase font-bold">Allocated</p>
                        <p class="text-2xl font-bold text-blue-600"><?php echo $current_allocated; ?></p>
                    </div>
                    <div class="bg-green-50 p-3 rounded">
                        <p class="text-xs text-green-500 uppercase font-bold">Remaining</p>
                        <p class="text-2xl font-bold text-green-600"><?php echo $remaining_capacity; ?></p>
                    </div>
                </div>
                
                <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                    <div class="bg-blue-600 h-4 rounded-full transition-all duration-500" 
                         style="width: <?php echo ($schedule['max_capacity'] > 0) ? ($current_allocated / $schedule['max_capacity'] * 100) : 0; ?>%">
                    </div>
                </div>
                <p class="text-xs text-gray-500 mt-2 text-right">
                    <?php echo ($schedule['max_capacity'] > 0) ? round($current_allocated / $schedule['max_capacity'] * 100) : 0; ?>% Filled
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-lg h-fit">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2">Add Class to Schedule</h2>
                    
                    <?php if ($remaining_capacity > 0): ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <div class="mb-4">
                                <label class="block text-gray-700 font-bold mb-2">Select Class</label>
                                <select name="class_id" class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:border-blue-600" required>
                                    <?php 
                                    if ($all_classes && $all_classes->num_rows > 0) {
                                        while($c = $all_classes->fetch_assoc()) {
                                            echo '<option value="' . $c['id'] . '">' . htmlspecialchars($c['class_name']) . '</option>';
                                        }
                                        $all_classes->data_seek(0);
                                    } else {
                                        echo '<option value="">No classes defined</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label class="block text-gray-700 font-bold mb-2">Seats to Assign</label>
                                <input type="number" name="available_seats" 
                                       class="w-full border border-gray-300 p-2 rounded-lg focus:outline-none focus:border-blue-600" 
                                       placeholder="Max: <?php echo $remaining_capacity; ?>" 
                                       max="<?php echo $remaining_capacity; ?>" 
                                       min="1" required>
                                <p class="text-xs text-gray-500 mt-1">Maximum available: <?php echo $remaining_capacity; ?></p>
                            </div>
                            <button type="submit" name="add_class" class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition">
                                Add Allocation
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="bg-red-50 text-red-600 p-4 rounded-lg text-center">
                            <span class="material-icons text-3xl mb-2">block</span>
                            <p class="font-bold">No Seats Remaining</p>
                            <p class="text-sm">This ferry is fully allocated. Remove a class to add a new one.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2">Current Allocations</h2>
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 text-left">Class</th>
                                <th class="p-3 text-center">Seats</th>
                                <th class="p-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($allocations && $allocations->num_rows > 0): ?>
                                <?php while($row = $allocations->fetch_assoc()): ?>
                                    <tr class="border-b">
                                        <td class="p-3 font-bold"><?php echo htmlspecialchars($row['class_name']); ?></td>
                                        <td class="p-3 text-center"><?php echo $row['available_seats']; ?></td>
                                        <td class="p-3 text-right">
                                            <form method="POST" onsubmit="return confirm('Remove this class?');">
                                                <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                                <button class="text-red-500 hover:text-red-700 font-bold text-xs uppercase bg-red-50 px-3 py-1 rounded">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="p-6 text-center text-gray-500 italic">No classes assigned yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>