<?php
// Navbar component
$current_page = basename($_SERVER['PHP_SELF']);
?>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<nav class="fixed top-0 left-0 right-0 z-40 bg-gradient-to-r from-blue-600 to-teal-600 text-white shadow-lg h-16">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="font-bold text-xl flex items-center gap-2">
                <span class="material-icons">directions_boat</span>
                <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? '../../index.php' : 'index.php'; ?>" class="hover:text-blue-100">ByahIsla</a>
            </div>
            
            <div class="flex items-center gap-6">
                <?php if (is_logged_in()): ?>
                    <?php if (is_admin()): ?>
                        <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? '../admin/dashboard.php' : 'pages/admin/dashboard.php'; ?>" class="hover:text-blue-100 font-semibold flex items-center gap-1"><span class="material-icons text-lg">dashboard</span> Admin Panel</a>
                    <?php else: ?>
                        <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'booking.php' : 'pages/booking.php'; ?>" class="hover:text-blue-100 flex items-center gap-1"><span class="material-icons text-lg">confirmation_number</span> Book Ticket</a>
                        <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'my_bookings.php' : 'pages/my_bookings.php'; ?>" class="hover:text-blue-100 flex items-center gap-1"><span class="material-icons text-lg">assignment</span> My Bookings</a>
                    <?php endif; ?>
                    <div class="relative group">
                        <button class="hover:text-blue-100 flex items-center gap-1"><span class="material-icons text-lg">account_circle</span> <?php echo htmlspecialchars(substr($_SESSION['full_name'], 0, 12)); ?></button>
                        <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-lg shadow-lg hidden group-hover:block z-50">
                            <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'profile.php' : 'pages/profile.php'; ?>" class="block px-4 py-2 hover:bg-gray-100 flex items-center gap-2"><span class="material-icons text-base">settings</span> My Profile</a>
                            <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'logout.php' : 'pages/logout.php'; ?>" class="block px-4 py-2 hover:bg-red-100 text-red-600 flex items-center gap-2"><span class="material-icons text-base">logout</span> Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'login.php' : 'pages/login.php'; ?>" class="hover:text-blue-100 font-semibold flex items-center gap-1"><span class="material-icons text-lg">confirmation_number</span> Customer Login</a>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'register.php' : 'pages/register.php'; ?>" class="bg-white text-blue-600 px-4 py-2 rounded-lg font-bold hover:bg-gray-100 transition duration-300">Register</a>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'admin/login.php' : 'pages/admin/login.php'; ?>" class="hover:text-blue-100 font-semibold flex items-center gap-1"><span class="material-icons text-lg">admin_panel_settings</span> Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
