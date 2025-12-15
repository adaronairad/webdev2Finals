<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    if (is_admin()) {
        header('Location: dashboard.php');
    } else {
        header('Location: ../booking.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - ByahIsla Ferry Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            padding-top: 0;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-600 to-indigo-800 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-lg shadow-2xl p-8">
            <!-- Admin Header -->
            <div class="text-center mb-8">
                <p class="text-4xl mb-2"><span class="material-icons text-5xl text-purple-600">admin_panel_settings</span></p>
                <h1 class="text-3xl font-bold text-purple-600 mb-2">Admin Login</h1>
                <p class="text-gray-600 text-sm">Management Portal for ByahIsla</p>
            </div>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $email = trim($_POST['email']);
                $password = trim($_POST['password']);
                
                $result = login_user($email, $password);
                if ($result['success']) {
                    if (is_admin()) {
                        header('Location: dashboard.php');
                    } else {
                        echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">Access denied. This is the admin portal. Please use the customer login instead.</div>';
                        // Clear the session
                        session_destroy();
                    }
                } else {
                    echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">' . $result['message'] . '</div>';
                }
            }
            ?>
            
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Email Address</label>
                    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100" placeholder="admin@byahisla.com" required>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-3 rounded-lg font-bold hover:shadow-lg transition duration-300 mb-4">
                    Sign In to Admin Panel
                </button>
            </form>

            <!-- Divider -->
            <div class="relative mb-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">Not an admin?</span>
                </div>
            </div>

            <!-- Customer Login Link -->
            <a href="../login.php" class="w-full block text-center bg-blue-600 text-white px-4 py-3 rounded-lg font-bold hover:bg-blue-700 transition duration-300 mb-4 flex items-center justify-center gap-2">
                <span class="material-icons text-lg">confirmation_number</span> Customer Login
            </a>

            <!-- Information Box -->
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 mt-6">
                <p class="text-purple-900 text-sm font-semibold mb-2 flex items-center gap-1"><span class="material-icons text-base">waving_hand</span> Admin Portal</p>
                <p class="text-purple-800 text-xs">This portal is restricted to administrators only. If you don't have admin credentials, please use the customer login instead.</p>
            </div>

            <!-- Footer -->
            <div class="text-center mt-6 text-gray-600 text-sm">
                <p>Need help? <a href="mailto:support@byahisla.com" class="text-purple-600 font-bold hover:underline">Contact Support</a></p>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-4">
            <a href="../../index.php" class="text-white hover:text-purple-200 font-semibold">← Back to ByahIsla</a>
        </div>
    </div>
</body>
</html>
