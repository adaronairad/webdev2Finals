<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    header('Location: auth.php?tab=login');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin Account - ByahIsla</title>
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
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="mb-8">
                <a href="dashboard.php" class="text-blue-600 hover:underline mb-4 inline-block">← Back to Dashboard</a>
                <h1 class="text-4xl font-bold text-gray-900">Create Admin Account</h1>
                <p class="text-gray-600 mt-2">Add a new administrator to manage the ferry system</p>
            </div>

            <!-- Content Area -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    // [Security] Verify CSRF Token
                    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
                        die("Security Check Failed: Invalid Token. Please refresh the page.");
                    }


                    $username = trim($_POST['username'] ?? '');
                    $email = trim($_POST['email'] ?? '');
                $password = trim($_POST['password'] ?? '');
                $confirm_password = trim($_POST['confirm_password'] ?? '');
                $full_name = to_title_case($_POST['full_name'] ?? '');
                $phone = trim($_POST['phone'] ?? '');
                
                // Validation
                $errors = [];
                
                if (empty($username)) {
                    $errors[] = 'Username is required';
                } elseif (strlen($username) < 3) {
                    $errors[] = 'Username must be at least 3 characters';
                }
                
                if (empty($email)) {
                    $errors[] = 'Email is required';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Invalid email format';
                }
                
                if (empty($password)) {
                    $errors[] = 'Password is required';
                } elseif (strlen($password) < 6) {
                    $errors[] = 'Password must be at least 6 characters';
                }
                
                if ($password !== $confirm_password) {
                    $errors[] = 'Passwords do not match';
                }
                
                if (empty($full_name)) {
                    $errors[] = 'Full name is required';
                }
                
                if (empty($errors)) {
                    // Check if user already exists
                    global $conn;
                    $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
                    $check->bind_param("ss", $email, $username);
                    $check->execute();
                    $result = $check->get_result();
                    
                    if ($result->num_rows > 0) {
                        $errors[] = 'Email or username already exists';
                    } else {
                        // Create admin account
                        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                        $role = 'admin';
                        $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmt->bind_param("ssssss", $username, $email, $hashed_password, $full_name, $phone, $role);
                        
                        if ($stmt->execute()) {
                            echo '<div class="bg-green-100 border-l-4 border-green-600 text-green-700 p-4 mb-6">';
                            echo '<h3 class="font-bold">Admin Account Created Successfully</h3>';
                            echo '<p class="mt-2">Admin account for <strong>' . htmlspecialchars($full_name) . '</strong> has been created.</p>';
                            echo '<p class="mt-2 text-sm">Email: <code class="bg-green-200 px-2 py-1 rounded">' . htmlspecialchars($email) . '</code></p>';
                            echo '<a href="manage_users.php" class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-700">View All Users</a>';
                            echo '</div>';
                        } else {
                            $errors[] = 'Failed to create admin account. Please try again.';
                        }
                    }
                }
                
                if (!empty($errors)) {
                    echo '<div class="bg-red-100 border-l-4 border-red-600 text-red-700 p-4 mb-6">';
                    foreach ($errors as $error) {
                        echo '<p class="mb-2">❌ ' . htmlspecialchars($error) . '</p>';
                    }
                    echo '</div>';
                }
            }
            ?>

            <!-- Form -->
            <form method="POST" action="">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2">Full Name <span class="text-red-600">*</span></label>
                        <input type="text" name="full_name" value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100" required>
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Username <span class="text-red-600">*</span></label>
                        <input type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100" required>
                        <p class="text-sm text-gray-500 mt-1">Minimum 3 characters</p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Email <span class="text-red-600">*</span></label>
                        <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100" required>
                    </div>

                    <!-- Phone -->
                    <div class="md:col-span-2">
                        <label class="block text-gray-700 font-bold mb-2">Phone Number</label>
                        <input type="tel" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Password <span class="text-red-600">*</span></label>
                        <input type="password" name="password" value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100" required>
                        <p class="text-sm text-gray-500 mt-1">Minimum 6 characters</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Confirm Password <span class="text-red-600">*</span></label>
                        <input type="password" name="confirm_password" value="<?php echo isset($_POST['confirm_password']) ? htmlspecialchars($_POST['confirm_password']) : ''; ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 focus:ring-2 focus:ring-purple-100" required>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex gap-4 mt-8">
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-8 py-3 rounded-lg font-bold hover:shadow-lg transition duration-300">
                        ✅ Create Admin Account
                    </button>
                    <a href="dashboard.php" class="bg-gray-300 text-gray-800 px-8 py-3 rounded-lg font-bold hover:bg-gray-400 transition duration-300">
                        Cancel
                    </a>
                </div>
            </form>

            <!-- Information Box -->
            <div class="mt-8 bg-purple-50 border border-purple-200 rounded-lg p-6">
                <h3 class="font-bold text-purple-900 mb-3">ℹ️ Important Information</h3>
                <ul class="text-purple-800 space-y-2 text-sm">
                    <li>✓ New admin accounts will have full access to all administrative features</li>
                    <li>✓ Passwords must be at least 6 characters long</li>
                    <li>✓ Email addresses and usernames must be unique</li>
                    <li>✓ Admin accounts can be managed from the "Manage Users" page</li>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>
