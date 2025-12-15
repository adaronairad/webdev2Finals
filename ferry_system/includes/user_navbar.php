<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<nav class="fixed top-0 left-0 right-0 z-40 bg-gradient-to-r from-blue-600 to-teal-600 text-white shadow-lg h-16">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="font-bold text-xl flex items-center gap-2">
                <span class="material-icons">directions_boat</span>
                <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? '../index.php' : 'index.php'; ?>" class="hover:text-blue-100 transition">ByahIsla</a>
            </div>
            
            <div class="flex items-center gap-6">
                <?php if (is_logged_in() && !is_admin()): ?>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'booking.php' : 'pages/booking.php'; ?>" class="hover:text-blue-100 flex items-center gap-1 transition">
                        <span class="material-icons text-lg">confirmation_number</span> 
                        <span class="hidden sm:inline">Book Ticket</span>
                    </a>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'my_bookings.php' : 'pages/my_bookings.php'; ?>" class="hover:text-blue-100 flex items-center gap-1 transition">
                        <span class="material-icons text-lg">assignment</span> 
                        <span class="hidden sm:inline">My Bookings</span>
                    </a>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'policies.php' : 'pages/policies.php'; ?>" class="hover:text-blue-100 flex items-center gap-1 transition">
                        <span class="material-icons text-lg">info</span> 
                        <span class="hidden sm:inline">Info</span>
                    </a>
                    
                    <div class="relative group">
                        <button class="hover:text-blue-100 flex items-center gap-1 transition px-3 py-2 rounded-lg hover:bg-blue-500">
                            <span class="material-icons text-lg">account_circle</span> 
                            <span class="hidden sm:inline text-sm"><?php echo htmlspecialchars(substr($_SESSION['full_name'], 0, 10)); ?></span>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-lg shadow-lg hidden group-hover:block z-50">
                            <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'profile.php' : 'pages/profile.php'; ?>" class="block px-4 py-2 hover:bg-blue-50 flex items-center gap-2 border-b transition">
                                <span class="material-icons text-base">settings</span> My Profile
                            </a>
                            <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'logout.php' : 'pages/logout.php'; ?>" class="block px-4 py-2 hover:bg-red-50 text-red-600 flex items-center gap-2">
                                <span class="material-icons text-base">logout</span> Logout
                            </a>
                        </div>
                    </div>

                <?php elseif (is_logged_in() && is_admin()): ?>
                    <div class="flex items-center gap-4">
                        <span class="text-blue-100 text-sm italic hidden sm:inline">Logged in as Admin</span>
                        
                        <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? '../admin/index.php' : 'admin/index.php'; ?>" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-bold transition flex items-center gap-1 shadow-md">
                            <span class="material-icons text-base">dashboard</span>
                            <span class="hidden sm:inline">Admin Panel</span>
                        </a>

                        <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'logout.php' : 'pages/logout.php'; ?>" class="hover:text-red-200 transition flex items-center" title="Logout">
                            <span class="material-icons">logout</span>
                        </a>
                    </div>

                <?php else: ?>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'auth.php?tab=login' : 'pages/auth.php?tab=login'; ?>" class="hover:text-blue-100 font-semibold flex items-center gap-1 transition px-3 py-2">
                        <span class="material-icons text-lg">confirmation_number</span> 
                        <span class="hidden sm:inline">Login</span>
                    </a>
                    <a href="<?php echo (strpos($_SERVER['REQUEST_URI'], '/pages/') !== false) ? 'auth.php?tab=register' : 'pages/auth.php?tab=register'; ?>" class="bg-white text-blue-600 px-4 py-2 rounded-lg font-bold hover:bg-gray-100 transition duration-300 flex items-center gap-1">
                        <span class="material-icons text-base">person_add</span> 
                        <span class="hidden sm:inline">Register</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>