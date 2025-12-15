<?php
// Admin Sidebar Component
// Include this in admin pages with: <?php include '../../includes/admin_sidebar.php'; ?>
?>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<aside class="fixed left-0 top-16 w-64 h-[calc(100vh-64px)] bg-gradient-to-b from-slate-900 to-slate-800 text-white shadow-lg overflow-y-auto">
    <div class="p-6">
        <h2 class="text-lg font-bold mb-8 text-purple-300">Admin Menu</h2>
        
        <nav class="space-y-2">
            <!-- Dashboard -->
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">dashboard</span>
                <span class="font-semibold">Dashboard</span>
            </a>

            <!-- Ferries Management -->
            <a href="manage_ferries.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'manage_ferries.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">directions_boat</span>
                <span class="font-semibold">Manage Ferries</span>
            </a>

            <!-- Routes Management -->
            <a href="manage_routes.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'manage_routes.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">map</span>
                <span class="font-semibold">Manage Routes</span>
            </a>

            <!-- Schedules Management -->
            <a href="manage_schedules.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'manage_schedules.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">schedule</span>
                <span class="font-semibold">Manage Schedules</span>
            </a>

            <!-- Bookings Management -->
            <a href="manage_reservations.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'manage_reservations.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">assignment</span>
                <span class="font-semibold">Manage Bookings</span>
            </a>

            <!-- Users Management -->
            <a href="manage_users.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'manage_users.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">group</span>
                <span class="font-semibold">Manage Users</span>
            </a>

            <!-- Create Admin -->
            <a href="create_admin.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'create_admin.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">admin_panel_settings</span>
                <span class="font-semibold">Create Admin</span>
            </a>

            <!-- Reports -->
            <a href="reports.php" class="flex items-center gap-3 px-4 py-3 rounded-lg <?php echo basename($_SERVER['PHP_SELF']) === 'reports.php' ? 'bg-purple-600' : 'hover:bg-slate-700'; ?> transition duration-300">
                <span class="material-icons text-xl">trending_up</span>
                <span class="font-semibold">Reports</span>
            </a>
        </nav>

        <!-- Divider -->
        <hr class="border-slate-700 my-6">

        <!-- Quick Actions -->
        <div class="space-y-2">
            <p class="text-xs uppercase text-slate-400 font-semibold px-4 py-2">Quick Actions</p>
            <a href="../../index.php" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700 transition duration-300">
                <span class="material-icons text-xl">home</span>
                <span class="font-semibold">Home</span>
            </a>
            <a href="../logout.php" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-700 transition duration-300 text-red-300">
                <span class="material-icons text-xl">logout</span>
                <span class="font-semibold">Logout</span>
            </a>
        </div>
    </div>
</aside>

<!-- Main content wrapper that accounts for sidebar -->
<style>
    .admin-main {
        margin-left: 256px; /* 64*4 = 256px (sidebar width) */
    }
    
    @media (max-width: 768px) {
        aside {
            transform: translateX(-100%);
            transition: transform 0.3s;
            z-index: 40;
        }
        aside.active {
            transform: translateX(0);
        }
        .admin-main {
            margin-left: 0;
        }
    }
</style>
