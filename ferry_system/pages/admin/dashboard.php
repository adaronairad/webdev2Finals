<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Redirect to login if not logged in or not admin
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit;
}
$stats = get_dashboard_stats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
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
    </style>
</head>
<body class="bg-gray-100">
    <?php include '../../includes/admin_navbar.php'; ?>
    <?php include '../../includes/admin_sidebar.php'; ?>

    <!-- Main Content -->
    <main class="admin-main pt-8 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Dashboard</h1>
                <p class="text-gray-600">Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>! Here's your system overview.</p>
            </div>

            <!-- Key Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Users Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-600 hover:shadow-xl transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-semibold uppercase">Total Users</p>
                            <p class="text-4xl font-bold text-blue-600 mt-2"><?php echo $stats['total_users']; ?></p>
                            <p class="text-gray-600 text-xs mt-2"><span class="material-icons text-sm align-middle">group</span> Active accounts</p>
                        </div>
                        <span class="material-icons text-5xl text-blue-600">group</span>
                    </div>
                </div>

                <!-- Total Bookings Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-600 hover:shadow-xl transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-semibold uppercase">Total Bookings</p>
                            <p class="text-4xl font-bold text-green-600 mt-2"><?php echo $stats['total_bookings']; ?></p>
                            <p class="text-gray-600 text-xs mt-2"><span class="material-icons text-sm align-middle">assignment</span> All time</p>
                        </div>
                        <span class="material-icons text-5xl text-green-600">assignment</span>
                    </div>
                </div>

                <!-- Revenue Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-purple-600 hover:shadow-xl transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-semibold uppercase">Total Revenue</p>
                            <p class="text-4xl font-bold text-purple-600 mt-2">₱<?php echo number_format($stats['total_revenue'], 0); ?></p>
                            <p class="text-gray-600 text-xs mt-2"><span class="material-icons text-sm align-middle">paid</span> Generated</p>
                        </div>
                        <span class="material-icons text-5xl text-purple-600">paid</span>
                    </div>
                </div>

                <!-- Active Ferries Card -->
                <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-orange-600 hover:shadow-xl transition">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-500 text-sm font-semibold uppercase">Active Ferries</p>
                            <p class="text-4xl font-bold text-orange-600 mt-2"><?php echo $stats['active_ferries']; ?></p>
                            <p class="text-gray-600 text-xs mt-2"><span class="material-icons text-sm align-middle">directions_boat</span> In service</p>
                        </div>
                        <span class="material-icons text-5xl text-orange-600">directions_boat</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Section -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Quick Actions</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Add Ferry -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-center mb-4">
                            <span class="material-icons text-3xl mr-3">directions_boat</span>
                            <h3 class="text-lg font-bold text-gray-900">Add Ferry</h3>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Register a new ferry to the fleet</p>
                        <a href="manage_ferries.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Manage Ferries
                        </a>
                    </div>

                    <!-- Create Route -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-center mb-4">
                            <span class="material-icons text-3xl mr-3">map</span>
                            <h3 class="text-lg font-bold text-gray-900">Create Route</h3>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Add new ferry routes</p>
                        <a href="manage_routes.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Manage Routes
                        </a>
                    </div>

                    <!-- Set Schedule -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-center mb-4">
                            <span class="material-icons text-3xl mr-3">schedule</span>
                            <h3 class="text-lg font-bold text-gray-900">Set Schedule</h3>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Configure ferry schedules</p>
                        <a href="manage_schedules.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Manage Schedules
                        </a>
                    </div>

                    <!-- View Bookings -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-center mb-4">
                            <span class="material-icons text-3xl mr-3">assignment</span>
                            <h3 class="text-lg font-bold text-gray-900">View Bookings</h3>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Manage customer bookings</p>
                        <a href="manage_reservations.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            Manage Bookings
                        </a>
                    </div>

                    <!-- Manage Users -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-center mb-4">
                            <span class="material-icons text-3xl mr-3">group</span>
                            <h3 class="text-lg font-bold text-gray-900">Manage Users</h3>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">View and manage system users</p>
                        <a href="manage_users.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            View Users
                        </a>
                    </div>

                    <!-- View Reports -->
                    <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-center mb-4">
                            <span class="material-icons text-3xl mr-3">trending_up</span>
                            <h3 class="text-lg font-bold text-gray-900">View Reports</h3>
                        </div>
                        <p class="text-gray-600 text-sm mb-4">Analytics and system reports</p>
                        <a href="reports.php" class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            View Reports
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- System Info -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">System Information</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b">
                            <span class="text-gray-600">System Name:</span>
                            <span class="font-semibold">ByahIsla Ferry Booking</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b">
                            <span class="text-gray-600">Current Date/Time:</span>
                            <span id="live-clock" class="font-semibold"><?php echo date('M d, Y H:i:s'); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b">
                            <span class="text-gray-600">Admin User:</span>
                            <span class="font-semibold"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600">Database:</span>
                            <span class="font-semibold text-green-600">✓ Connected</span>
                        </div>
                    </div>
                </div>

                <!-- Admin Actions -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Admin Actions</h3>
                    <div class="space-y-3">
                        <a href="create_admin.php" class="flex items-center justify-between p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition">
                            <span class="font-semibold text-purple-900">Create New Admin Account</span>
                            <span>→</span>
                        </a>
                        <a href="../profile.php" class="flex items-center justify-between p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                            <span class="font-semibold text-blue-900">Edit My Profile</span>
                            <span>→</span>
                        </a>
                        <a href="../logout.php" class="flex items-center justify-between p-3 bg-red-50 hover:bg-red-100 rounded-lg transition">
                            <span class="font-semibold text-red-900">Logout</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        function updateClock() {
            const now = new Date();
            
            // Format options to match PHP 'M d, Y H:i:s'
            const options = { 
                month: 'short', 
                day: '2-digit', 
                year: 'numeric', 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: false // Set to true if you want AM/PM
            };

            // Create the formatted string
            const timeString = now.toLocaleTimeString('en-US', options);
            
            // Update the HTML element
            document.getElementById('live-clock').textContent = timeString;
        }

        // Update immediately, then every second
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>
</html>
</body>
</html>
