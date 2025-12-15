<?php
// Admin Navbar Component
// Used for admin pages only - displays admin-specific navigation
$current_page = basename($_SERVER['PHP_SELF']);
$admin_name = isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : 'Administrator';
?>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<nav class="fixed top-0 left-0 right-0 z-40 bg-gradient-to-r from-slate-900 to-slate-800 text-white shadow-lg h-16 border-b-4 border-purple-600">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo & Title -->
            <div class="font-bold text-xl flex items-center gap-3">
                <div class="bg-purple-600 p-2 rounded-lg">
                    <span class="material-icons text-white">admin_panel_settings</span>
                </div>
                <div>
                    <a href="dashboard.php" class="block hover:text-purple-300 transition text-lg">ByahIsla</a>
                    <p class="text-xs text-gray-400">Admin Panel</p>
                </div>
            </div>
            
            <!-- Admin Navigation -->
            <div class="flex items-center gap-8">
                <!-- Quick Stats (Hidden on Mobile) -->
                <div class="hidden lg:flex items-center gap-6 text-sm">
                    <div class="text-center">
                        <span class="material-icons text-base text-purple-400">group</span>
                        <p class="text-gray-300">Dashboard</p>
                    </div>
                </div>

                <!-- Admin Profile & Actions -->
                <div class="relative group">
                    <button class="hover:text-purple-300 flex items-center gap-2 transition px-3 py-2 rounded-lg hover:bg-slate-700">
                        <span class="material-icons text-lg">admin_panel_settings</span>
                        <span class="hidden sm:inline text-sm"><?php echo substr($admin_name, 0, 12); ?></span>
                        <span class="material-icons text-base">arrow_drop_down</span>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div class="absolute right-0 mt-2 w-56 bg-white text-gray-800 rounded-lg shadow-2xl hidden group-hover:block z-50">
                        <!-- Admin Info -->
                        <div class="px-4 py-3 border-b bg-gray-50">
                            <p class="text-xs text-gray-500 uppercase">Logged in as</p>
                            <p class="font-bold text-gray-900"><?php echo htmlspecialchars($admin_name); ?></p>
                        </div>

                        <!-- Dashboard Link -->
                        <a href="dashboard.php" class="block px-4 py-2 hover:bg-blue-50 flex items-center gap-2 border-b transition">
                            <span class="material-icons text-base text-blue-600">dashboard</span> 
                            <span>Admin Dashboard</span>
                        </a>

                        <!-- View Site -->
                        <a href="../../index.php" class="block px-4 py-2 hover:bg-teal-50 flex items-center gap-2 border-b transition">
                            <span class="material-icons text-base text-teal-600">public</span> 
                            <span>View Website</span>
                        </a>

                        <!-- Settings -->
                        <a href="<?php echo file_exists('../../pages/profile.php') ? '../../pages/profile.php' : '#'; ?>" class="block px-4 py-2 hover:bg-gray-100 flex items-center gap-2 border-b transition">
                            <span class="material-icons text-base text-gray-600">settings</span> 
                            <span>Admin Settings</span>
                        </a>

                        <!-- Logout -->
                        <a href="../logout.php" class="block px-4 py-3 hover:bg-red-50 text-red-600 flex items-center gap-2 transition font-semibold">
                            <span class="material-icons text-base">logout</span> 
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
