<?php
require_once 'php/config.php';

// Admin account details
$username = 'admin';
$email = 'admin@gmail.com';
$password = 'admin'; // This will be hashed
$full_name = 'Administrator';
$phone = '';
$role = 'admin';

global $conn;

// Check if admin already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    die('✗ Admin account already exists with this email!');
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// Insert the admin account
$stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $username, $email, $hashed_password, $full_name, $phone, $role);

if ($stmt->execute()) {
    echo '<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Account Created</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    </head>
    <body class="bg-gradient-to-br from-green-100 to-green-200 min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl p-8 max-w-md">
            <div class="text-center">
                <p class="text-6xl mb-4">✅</p>
                <h1 class="text-3xl font-bold text-green-600 mb-4">Admin Account Created!</h1>
                
                <div class="bg-green-50 border-l-4 border-green-600 p-6 mb-6 text-left">
                    <h2 class="font-bold text-green-900 mb-3">Account Details:</h2>
                    <p class="text-green-800 text-sm mb-2"><strong>Email:</strong> admin@gmail.com</p>
                    <p class="text-green-800 text-sm mb-2"><strong>Password:</strong> admin</p>
                    <p class="text-green-800 text-sm mb-2"><strong>Role:</strong> Administrator</p>
                    <p class="text-green-800 text-sm"><strong>Username:</strong> admin</p>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-600 p-4 mb-6 text-left">
                    <p class="text-yellow-900 text-sm font-semibold">⚠️ Important:</p>
                    <p class="text-yellow-800 text-xs mt-2">This account is now ready to use. You can login at:</p>
                    <p class="text-yellow-800 text-xs font-mono bg-yellow-100 p-2 rounded mt-2">http://localhost/ferry_system/pages/admin/login.php</p>
                </div>

                <div class="space-y-3">
                    <a href="pages/admin/login.php" class="w-full block bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-lg font-bold hover:shadow-lg transition duration-300 flex items-center justify-center gap-2">
                        <span class="material-icons text-lg">admin_panel_settings</span> Go to Admin Login
                    </a>
                    <a href="index.php" class="w-full block bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition duration-300 flex items-center justify-center gap-2">
                        <span class="material-icons text-lg">home</span> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </body>
    </html>';
} else {
    die('✗ Error creating admin account: ' . $conn->error);
}

$conn->close();
?>
