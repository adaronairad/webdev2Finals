<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

if (!is_logged_in()) {
    header('Location: auth.php?tab=login');
    exit;
}

$user_id = $_SESSION['user_id'];
$user = get_user_by_id($user_id);
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'update_profile') {
        $full_name = to_title_case($_POST['full_name']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        
        if (empty($full_name) || empty($email)) {
            $error = 'Full name and email are required';
        } else {
            if (update_user_profile($user_id, $full_name, $phone, $email)) {
                $_SESSION['full_name'] = $full_name;
                $user = get_user_by_id($user_id);
                $message = 'Profile updated successfully';
            } else {
                $error = 'Failed to update profile';
            }
        }
    } elseif ($action === 'change_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        if (!password_verify($current_password, $user['password'])) {
            $error = 'Current password is incorrect';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match';
        } elseif (strlen($new_password) < 6) {
            $error = 'Password must be at least 6 characters';
        } else {
            if (change_user_password($user_id, $new_password)) {
                $message = 'Password changed successfully';
            } else {
                $error = 'Failed to change password';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .main-content { flex: 1; }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <?php include '../includes/user_navbar.php'; ?>

    <div class="main-content max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Account Settings</h1>
            <p class="text-gray-500 mt-1">Manage your personal information and security preferences</p>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg mb-6 flex items-center shadow-sm">
                <span class="material-icons mr-2">check_circle</span>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-center shadow-sm">
                <span class="material-icons mr-2">error</span>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                        <span class="material-icons text-blue-600">person</span>
                        <h2 class="text-lg font-bold text-gray-800">Personal Details</h2>
                    </div>
                    
                    <div class="p-6">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name</label>
                                    <div class="relative">
                                        <span class="material-icons absolute left-3 top-2.5 text-gray-400 text-sm">badge</span>
                                        <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" 
                                               class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition" required>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Email Address</label>
                                    <div class="relative">
                                        <span class="material-icons absolute left-3 top-2.5 text-gray-400 text-sm">email</span>
                                        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                                               class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition" required>
                                    </div>
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Phone Number</label>
                                    <div class="relative">
                                        <span class="material-icons absolute left-3 top-2.5 text-gray-400 text-sm">phone</span>
                                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="+63 9xx xxx xxxx"
                                               class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-blue-700 transition shadow-md flex items-center gap-2">
                                    <span class="material-icons text-sm">save</span> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                        <span class="material-icons text-teal-600">lock</span>
                        <h2 class="text-lg font-bold text-gray-800">Security & Password</h2>
                    </div>
                    
                    <div class="p-6">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div class="space-y-4 mb-6">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Current Password</label>
                                    <input type="password" name="current_password" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white transition" required>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">New Password</label>
                                        <input type="password" name="new_password" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white transition" required>
                                        <p class="text-xs text-gray-400 mt-1">Min. 6 characters</p>
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-teal-500 focus:bg-white transition" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-white border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg font-bold hover:bg-gray-50 hover:text-red-600 transition shadow-sm flex items-center gap-2">
                                    <span class="material-icons text-sm">key</span> Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    
                    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-teal-600 px-6 py-8 text-center">
                            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg text-blue-600 font-bold text-3xl">
                                <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                            </div>
                            <h3 class="text-white font-bold text-lg"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                            <p class="text-blue-100 text-sm">@<?php echo htmlspecialchars($user['username']); ?></p>
                        </div>
                        
                        <div class="p-6">
                            <div class="space-y-4 mb-6">
                                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                    <span class="text-gray-500 text-sm">Account Type</span>
                                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded uppercase"><?php echo ucfirst($user['role']); ?></span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                    <span class="text-gray-500 text-sm">Member Since</span>
                                    <span class="font-semibold text-gray-800 text-sm"><?php echo date('M Y', strtotime($user['created_at'])); ?></span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-50">
                                    <span class="text-gray-500 text-sm">Status</span>
                                    <span class="text-green-600 font-bold text-sm flex items-center gap-1"><span class="w-2 h-2 bg-green-500 rounded-full"></span> Active</span>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <a href="my_bookings.php" class="block w-full bg-gray-50 hover:bg-gray-100 text-gray-700 border border-gray-200 px-4 py-3 rounded-lg text-center font-bold transition flex items-center justify-center gap-2">
                                    <span class="material-icons text-sm">confirmation_number</span> View My Bookings
                                </a>
                                <a href="../logout.php" class="block w-full bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 px-4 py-3 rounded-lg text-center font-bold transition flex items-center justify-center gap-2">
                                    <span class="material-icons text-sm">logout</span> Sign Out
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 rounded-xl p-6 border border-blue-100">
                        <h4 class="font-bold text-blue-800 mb-2 flex items-center gap-2">
                            <span class="material-icons text-sm">support_agent</span> Need Help?
                        </h4>
                        <p class="text-sm text-blue-700 mb-4">
                            Can't update your profile? Contact our support team for assistance.
                        </p>
                        <a href="mailto:support@byahisla.com" class="text-sm font-bold text-blue-600 hover:text-blue-800 underline">
                            Contact Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>