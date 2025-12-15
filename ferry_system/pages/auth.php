<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    if (is_admin()) {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: booking.php');
    }
    exit;
}

// Determine which tab to show
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'login';
if (!in_array($tab, ['login', 'register'])) {
    $tab = 'login';
}

$login_error = '';
$register_error = '';
$register_success = '';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    // [Security] Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $login_error = 'Security check failed. Please refresh the page.';
    } else {
        // Original Login Logic
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        $result = login_user($email, $password);
        if ($result['success']) {
            if (is_admin()) {
                $login_error = 'Admin account detected. Please use the <a href="admin/login.php" class="underline font-bold">admin login</a> instead.';
                session_destroy();
            } else {
                header('Location: booking.php');
                exit;
            }
        } else {
            $login_error = $result['message'];
        }
    }
}

// Handle Register
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_submit'])) {
    
    // [Security] Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $register_error = 'Security check failed. Please refresh the page.';
    } elseif ($password !== $confirm_password)

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $full_name = to_title_case($_POST['full_name']);
    $phone = trim($_POST['phone']);
    
    if ($password !== $confirm_password) {
        $register_error = 'Passwords do not match';
    } else {
        $result = register_user($username, $email, $password, $full_name, $phone);
        if ($result['success']) {
            $register_success = 'Registration successful! You can now login below.';
            $tab = 'login';
        } else {
            $register_error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - ByahIsla Ferry Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .tab-content {
            display: none;
            animation: fadeIn 0.3s ease-out;
        }
        .tab-content.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-600 to-teal-700 min-h-screen flex flex-col">
    <nav class="w-full p-6">
        <div class="max-w-7xl mx-auto">
            <a href="../index.php" class="text-white hover:text-blue-100 font-bold flex items-center gap-2 transition w-fit">
                <span class="material-icons">arrow_back</span> Back to Home
            </a>
        </div>
    </nav>

    <div class="flex-1 flex items-center justify-center px-4 pb-12">
        <div class="w-full max-w-lg">
            
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                
                <div class="bg-gray-50 p-2 flex gap-2 border-b border-gray-100">
                    <button onclick="switchTab('login')" id="login-tab" class="flex-1 py-3 rounded-xl text-sm font-bold transition-all duration-200 flex items-center justify-center gap-2 <?php echo $tab === 'login' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:bg-gray-100'; ?>">
                        <span class="material-icons text-sm">login</span> Login
                    </button>
                    <button onclick="switchTab('register')" id="register-tab" class="flex-1 py-3 rounded-xl text-sm font-bold transition-all duration-200 flex items-center justify-center gap-2 <?php echo $tab === 'register' ? 'bg-white text-teal-600 shadow-sm' : 'text-gray-500 hover:bg-gray-100'; ?>">
                        <span class="material-icons text-sm">person_add</span> Sign Up
                    </button>
                </div>

                <div class="p-8">
                    
                    <div id="login-content" class="tab-content <?php echo $tab === 'login' ? 'active' : ''; ?>">
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Welcome Back</h2>
                            <p class="text-gray-500 text-sm mt-1">Sign in to manage your bookings</p>
                        </div>

                        <?php if ($login_error): ?>
                            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-start shadow-sm text-sm">
                                <span class="material-icons mr-2 text-red-500 text-sm mt-0.5">error</span>
                                <div><?php echo $login_error; ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if ($register_success): ?>
                            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg mb-6 flex items-start shadow-sm text-sm">
                                <span class="material-icons mr-2 text-green-600 text-sm mt-0.5">check_circle</span>
                                <div><?php echo $register_success; ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="auth.php?tab=login" class="space-y-5">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <input type="hidden" name="login_submit" value="1">
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email Address</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">email</span>
                                    <input type="email" name="email" value="<?php echo isset($_POST['email']) && isset($_POST['login_submit']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                           class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition" placeholder="name@email.com" required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">lock</span>
                                    <input type="password" name="password" 
                                           class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white text-lg font-bold py-3 rounded-xl shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-blue-800 transform hover:-translate-y-0.5 transition duration-200">
                                Sign In
                            </button>
                        </form>
                    </div>

                    <div id="register-content" class="tab-content <?php echo $tab === 'register' ? 'active' : ''; ?>">
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Create Account</h2>
                            <p class="text-gray-500 text-sm mt-1">Join ByahIsla for easier booking</p>
                        </div>

                        <?php if ($register_error): ?>
                            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-start shadow-sm text-sm">
                                <span class="material-icons mr-2 text-red-500 text-sm mt-0.5">error</span>
                                <div><?php echo $register_error; ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="auth.php?tab=register" class="space-y-4">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <input type="hidden" name="register_submit" value="1">
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name</label>
                                    <input type="text" name="full_name" value="<?php echo isset($_POST['full_name']) && isset($_POST['register_submit']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" 
                                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white text-sm" placeholder="John Doe" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Username</label>
                                    <input type="text" name="username" value="<?php echo isset($_POST['username']) && isset($_POST['register_submit']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white text-sm" placeholder="johndoe" required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email Address</label>
                                <input type="email" name="email" value="<?php echo isset($_POST['email']) && isset($_POST['register_submit']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white text-sm" placeholder="name@email.com" required>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone (Optional)</label>
                                <input type="tel" name="phone" value="<?php echo isset($_POST['phone']) && isset($_POST['register_submit']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                                       class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white text-sm" placeholder="09xx xxx xxxx">
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password</label>
                                    <input type="password" name="password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white text-sm" placeholder="••••••" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Confirm</label>
                                    <input type="password" name="confirm_password" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white text-sm" placeholder="••••••" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full bg-gradient-to-r from-teal-600 to-teal-700 text-white text-lg font-bold py-3 rounded-xl shadow-lg hover:shadow-xl hover:from-teal-700 hover:to-teal-800 transform hover:-translate-y-0.5 transition duration-200 mt-2">
                                Create Account
                            </button>
                        </form>
                    </div>

                </div>
                
                <div class="bg-gray-50 p-4 border-t border-gray-100 text-center">
                    <p class="text-xs text-gray-500">
                        By continuing, you agree to ByahIsla's <a href="#" class="underline hover:text-gray-800">Terms of Service</a>.
                    </p>
                </div>
            </div>
            
            <p class="text-center text-blue-200 text-xs mt-8">
                &copy; <?php echo date('Y'); ?> ByahIsla Ferry Booking System. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        function switchTab(tabName) {
            // Update URL without reloading to maintain state if refreshed
            const url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            window.history.pushState({}, '', url);

            // Hide all contents
            document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
            
            // Reset Tab Styles
            const loginTab = document.getElementById('login-tab');
            const regTab = document.getElementById('register-tab');
            
            loginTab.className = 'flex-1 py-3 rounded-xl text-sm font-bold transition-all duration-200 flex items-center justify-center gap-2 text-gray-500 hover:bg-gray-100';
            regTab.className = 'flex-1 py-3 rounded-xl text-sm font-bold transition-all duration-200 flex items-center justify-center gap-2 text-gray-500 hover:bg-gray-100';
            
            // Show Active
            document.getElementById(tabName + '-content').classList.add('active');
            
            // Apply Active Styles
            if (tabName === 'login') {
                loginTab.className = 'flex-1 py-3 rounded-xl text-sm font-bold transition-all duration-200 flex items-center justify-center gap-2 bg-white text-blue-600 shadow-sm';
            } else {
                regTab.className = 'flex-1 py-3 rounded-xl text-sm font-bold transition-all duration-200 flex items-center justify-center gap-2 bg-white text-teal-600 shadow-sm';
            }
        }
    </script>
</body>
</html>