<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit;
}

$message = '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$filter_date = isset($_GET['date']) ? $_GET['date'] : '';

// Get all bookings with filters
$query = "SELECT b.*, f.name as ferry_name, r.origin, r.destination, r.route_name, u.full_name as user_name, tc.class_name
          FROM bookings b 
          JOIN schedules s ON b.schedule_id = s.id 
          JOIN ferries f ON s.ferry_id = f.id 
          JOIN routes r ON s.route_id = r.id 
          JOIN users u ON b.user_id = u.id 
          JOIN ticket_classes tc ON b.class_id = tc.id 
          WHERE 1=1";

if ($filter_status) {
    $status = $conn->real_escape_string($filter_status);
    $query .= " AND b.booking_status = '$status'";
}

if ($filter_date) {
    $date = $conn->real_escape_string($filter_date);
    $query .= " AND DATE(b.travel_date) = '$date'";
}

$query .= " ORDER BY b.created_at DESC";
$bookings = $conn->query($query);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $booking_id = intval($_POST['booking_id']);
    $new_status = $conn->real_escape_string($_POST['status']);
    
    $update = $conn->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?");
    $update->bind_param("si", $new_status, $booking_id);
    
    if ($update->execute()) {
        $message = 'Booking status updated successfully';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reservations - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>    <style>
        body {
            padding-top: 64px;
        }
        .admin-main {
            margin-left: 256px;
            min-height: calc(100vh - 64px);
        }
        @media (max-width: 768px) {
            .admin-main {
                margin-left: 0;
            }
        }
    </style></head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_navbar.php'; ?>
    <?php include '../../includes/admin_sidebar.php'; ?>

    <!-- Main Content -->
    <main class="admin-main pt-8 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-2 text-gray-900">Manage Reservations</h1>
            <p class="text-gray-600 mb-8">View and manage all customer bookings</p>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

        <!-- Filters -->
        <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
            <h3 class="text-lg font-bold mb-4">Filters</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <form method="GET" action="" class="flex gap-2 col-span-full">
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $filter_status === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="cancelled" <?php echo $filter_status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        <option value="completed" <?php echo $filter_status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>
                    
                    <input type="date" name="date" value="<?php echo htmlspecialchars($filter_date); ?>" 
                           class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                    
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition duration-300">
                        Filter
                    </button>
                </form>
            </div>
        </div>

        <!-- Bookings Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-left">Ref #</th>
                            <th class="px-4 py-2 text-left">Passenger</th>
                            <th class="px-4 py-2 text-left">Route</th>
                            <th class="px-4 py-2 text-left">Date</th>
                            <th class="px-4 py-2 text-left">Class</th>
                            <th class="px-4 py-2 text-left">Pax</th>
                            <th class="px-4 py-2 text-left">Amount</th>
                            <th class="px-4 py-2 text-left">Status</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($bookings && $bookings->num_rows > 0) {
                            while($booking = $bookings->fetch_assoc()) {
                                echo '
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 font-bold">' . htmlspecialchars($booking['booking_reference']) . '</td>
                                    <td class="px-4 py-2">' . htmlspecialchars($booking['user_name']) . '</td>
                                    <td class="px-4 py-2">' . htmlspecialchars($booking['origin'] . ' → ' . $booking['destination']) . '</td>
                                    <td class="px-4 py-2">' . date('M d, Y', strtotime($booking['travel_date'])) . '</td>
                                    <td class="px-4 py-2">' . htmlspecialchars($booking['class_name']) . '</td>
                                    <td class="px-4 py-2">' . $booking['number_of_passengers'] . '</td>
                                    <td class="px-4 py-2 font-bold">₱' . number_format($booking['total_amount'], 2) . '</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 rounded text-white text-xs font-bold ' . 
                                        ($booking['booking_status'] === 'confirmed' ? 'bg-green-500' : 
                                         ($booking['booking_status'] === 'cancelled' ? 'bg-red-500' : 'bg-yellow-500')) . '">
                                            ' . ucfirst($booking['booking_status']) . '
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">
                                        <a href="booking_detail.php?id=' . $booking['id'] . '" class="text-blue-600 hover:underline">View</a>
                                    </td>
                                </tr>
                                ';
                            }
                        } else {
                            echo '<tr><td colspan="9" class="px-4 py-2 text-center text-gray-600">No bookings found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
