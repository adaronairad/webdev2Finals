<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit;
}

$message = '';
$users = get_all_users();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - ByahIsla</title>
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-2 text-gray-900">Manage Users</h1>
            <p class="text-gray-600 mb-8">View and manage all system users</p>

            <?php if ($message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-left">Username</th>
                            <th class="px-4 py-2 text-left">Full Name</th>
                            <th class="px-4 py-2 text-left">Email</th>
                            <th class="px-4 py-2 text-left">Phone</th>
                            <th class="px-4 py-2 text-left">Role</th>
                            <th class="px-4 py-2 text-left">Joined</th>
                            <th class="px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($users && $users->num_rows > 0) {
                            while($user = $users->fetch_assoc()) {
                                echo '
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 font-bold">' . htmlspecialchars($user['username']) . '</td>
                                    <td class="px-4 py-2">' . htmlspecialchars($user['full_name']) . '</td>
                                    <td class="px-4 py-2">' . htmlspecialchars($user['email']) . '</td>
                                    <td class="px-4 py-2">' . htmlspecialchars($user['phone'] ?? 'N/A') . '</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 rounded text-white text-xs font-bold ' . 
                                        ($user['role'] === 'admin' ? 'bg-red-500' : 'bg-blue-500') . '">
                                            ' . ucfirst($user['role']) . '
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">' . date('M d, Y', strtotime($user['created_at'])) . '</td>
                                    <td class="px-4 py-2">
                                        <a href="user_detail.php?id=' . $user['id'] . '" class="text-blue-600 hover:underline">View</a>
                                    </td>
                                </tr>
                                ';
                            }
                        } else {
                            echo '<tr><td colspan="7" class="px-4 py-2 text-center text-gray-600">No users found</td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
