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
    <title>Register - ByahIsla Ferry Booking</title>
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
        <div class="w-full max-w-lg">
            
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="bg-gray-50 px-8 py-6 border-b border-gray-100 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-4 shadow-sm">
                        <span class="material-icons text-3xl">person_add</span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Create Account</h1>
                    <p class="text-gray-500 text-sm mt-1">Join ByahIsla to manage your ferry trips</p>
                </div>
                
                <div class="p-8">
                    <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $username = trim($_POST['username']);
                        $email = trim($_POST['email']);
                        $password = trim($_POST['password']);
                        $confirm_password = trim($_POST['confirm_password']);
                        $full_name = to_title_case($_POST['full_name']);
                        $phone = trim($_POST['phone']);
                        
                        if ($password !== $confirm_password) {
                            echo '
                            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-center shadow-sm">
                                <span class="material-icons mr-2 text-red-500">error</span>
                                <span>Passwords do not match</span>
                            </div>';
                        } else {
                            $result = register_user($username, $email, $password, $full_name, $phone);
                            if ($result['success']) {
                                echo '
                                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg mb-6 flex items-start shadow-sm">
                                    <span class="material-icons mr-2 text-green-600 mt-0.5">check_circle</span>
                                    <div>
                                        <p class="font-bold">Registration successful!</p>
                                        <p class="text-sm mt-1">You can now <a href="auth.php?tab=login" class="underline font-bold hover:text-green-800">login here</a>.</p>
                                    </div>
                                </div>';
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
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">badge</span>
                                    <input type="text" name="full_name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" 
                                           class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="John Doe" required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Username</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">account_circle</span>
                                    <input type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                           class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="johndoe" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email Address</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">email</span>
                                    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                           class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="name@email.com" required>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone (Optional)</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">phone</span>
                                    <input type="tel" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                                           class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="09xx xxx xxxx">
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 my-2 pt-2"></div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">lock</span>
                                    <input type="password" name="password" class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="••••••••" required>
                                </div>
                                <p class="text-[10px] text-gray-400 mt-1 ml-1">Min. 6 characters</p>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Confirm Password</label>
                                <div class="relative">
                                    <span class="material-icons absolute left-3 top-3 text-gray-400 text-sm">lock_clock</span>
                                    <input type="password" name="confirm_password" class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition" placeholder="••••••••" required>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white text-lg font-bold py-3 rounded-xl shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-teal-700 transform hover:-translate-y-0.5 transition duration-200 mt-6">
                            Create Account
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            Already have an account? 
                            <a href="auth.php?tab=login" class="text-blue-600 font-bold hover:underline hover:text-blue-800 transition">Login here</a>
                        </p>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-6 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 text-center">Why join ByahIsla?</p>
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                        <div class="flex items-center gap-2">
                            <span class="material-icons text-green-500 text-sm">check_circle</span>
                            <span>Fast Booking</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-icons text-green-500 text-sm">check_circle</span>
                            <span>View History</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-icons text-green-500 text-sm">check_circle</span>
                            <span>E-Tickets</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-icons text-green-500 text-sm">check_circle</span>
                            <span>Priority Support</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <p class="text-center text-blue-200 text-xs mt-8">
                &copy; <?php echo date('Y'); ?> ByahIsla Ferry Booking System. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>