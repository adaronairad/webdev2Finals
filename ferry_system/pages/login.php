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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ByahIsla Ferry Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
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
        <div class="w-full max-w-md">
            
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="bg-gray-50 px-8 py-6 border-b border-gray-100 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-4 shadow-sm">
                        <span class="material-icons text-3xl">login</span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Welcome Back</h1>
                    <p class="text-gray-500 text-sm mt-1">Sign in to book your next ferry trip</p>
                </div>
                
                <div class="p-8">
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
                            echo '<div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6">Security check failed. Please refresh.</div>';
                     } else {
                            $email = trim($_POST['email']);
                            $password = trim($_POST['password']);
                            
                            $result = login_user($email, $password);
                            if ($result['success']) {
                                if (is_admin()) {
                                    echo '
                                    <div class="bg-orange-50 border-l-4 border-orange-500 text-orange-800 px-4 py-3 rounded-r-lg mb-6 flex items-start shadow-sm">
                                        <span class="material-icons mr-2 text-orange-500 mt-0.5">admin_panel_settings</span>
                                        <div class="text-sm">
                                            <p class="font-bold">Admin Account Detected</p>
                                            <p class="mt-1">Please use the <a href="admin/login.php" class="underline font-bold hover:text-orange-900">Admin Portal</a> to login.</p>
                                        </div>
                                    </div>';
                                    session_destroy();
                                } else {
                                    header('Location: booking.php');
                                    exit;
                                }
                            } else {
                                echo '
                                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-center shadow-sm">
                                    <span class="material-icons mr-2 text-red-500">error</span>
                                    <span>' . htmlspecialchars($result['message']) . '</span>
                                </div>';
                            }
                        }
                    }
                    ?>
                    <form method="POST" action="" class="space-y-5">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email Address</label>
                            <div class="relative">
                                <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">email</span>
                                <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                       class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="name@email.com" required>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-bold text-gray-500 uppercase">Password</label>
                                </div>
                            <div class="relative">
                                <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">lock</span>
                                <input type="password" name="password" 
                                       class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="••••••••" required>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white text-lg font-bold py-3 rounded-xl shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-teal-700 transform hover:-translate-y-0.5 transition duration-200 mt-2">
                            Sign In
                        </button>
                    </form>

                    <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                        <p class="text-sm text-gray-600 mb-4">
                            Don't have an account yet? 
                            <a href="auth.php?tab=register" class="text-blue-600 font-bold hover:underline hover:text-blue-800 transition">Create Account</a>
                        </p>
                        
                        <a href="admin/login.php" class="inline-flex items-center gap-1 text-xs font-bold text-gray-400 hover:text-gray-600 transition">
                            <span class="material-icons text-sm">admin_panel_settings</span> Admin Login
                        </a>
                    </div>
                </div>
                
                <div class="bg-blue-50 p-4 border-t border-blue-100 text-center">
                    <p class="text-xs text-blue-600 flex items-center justify-center gap-1">
                        <span class="material-icons text-sm">lock</span> 
                        Your data is encrypted and secure.
                    </p>
                </div>
            </div>
            
            <p class="text-center text-blue-200 text-xs mt-8">
                &copy; <?php echo date('Y'); ?> ByahIsla Ferry Booking System. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>