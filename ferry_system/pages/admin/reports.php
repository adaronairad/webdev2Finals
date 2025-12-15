<?php
require_once __DIR__ . '/../../php/config.php';
require_once __DIR__ . '/../../php/functions.php';

// Check admin access
if (!is_logged_in() || !is_admin()) {
    header('Location: login.php');
    exit;
}

$report_type = isset($_GET['type']) ? $_GET['type'] : 'daily';
$report_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$report_month = isset($_GET['month']) ? $_GET['month'] : date('m');
$report_year = isset($_GET['year']) ? $_GET['year'] : date('Y');

$report_data = null;

if ($report_type === 'daily') {
    $report_data = get_daily_report($report_date);
} elseif ($report_type === 'monthly') {
    $report_data = get_monthly_report($report_year, $report_month);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - ByahIsla</title>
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
            <h1 class="text-4xl font-bold mb-2 text-gray-900">Reports & Analytics</h1>
            <p class="text-gray-600 mb-8">View system reports and detailed analytics</p>

            <!-- Report Type Selection -->
            <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
                <h3 class="text-lg font-bold mb-4">Select Report Type</h3>
                <div class="flex gap-4">
                    <a href="?type=daily<?php echo '&date=' . $report_date; ?>" 
                       class="px-6 py-2 rounded-lg font-bold <?php echo $report_type === 'daily' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                        Daily Report
                    </a>
                <a href="?type=monthly<?php echo '&year=' . $report_year . '&month=' . $report_month; ?>" 
                   class="px-6 py-2 rounded-lg font-bold <?php echo $report_type === 'monthly' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'; ?>">
                    Monthly Report
                </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white p-6 rounded-lg shadow-lg mb-6">
            <h3 class="text-lg font-bold mb-4">Filters</h3>
            <form method="GET" action="" class="flex gap-4">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($report_type); ?>">
                
                <?php if ($report_type === 'daily'): ?>
                    <input type="date" name="date" value="<?php echo htmlspecialchars($report_date); ?>" 
                           class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                <?php else: ?>
                    <select name="month" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                        <?php for ($m = 1; $m <= 12; $m++): ?>
                            <option value="<?php echo str_pad($m, 2, '0', STR_PAD_LEFT); ?>" 
                                    <?php echo $m == $report_month ? 'selected' : ''; ?>>
                                <?php echo date('F', mktime(0, 0, 0, $m, 1)); ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    
                    <input type="number" name="year" value="<?php echo htmlspecialchars($report_year); ?>" min="2020" max="<?php echo date('Y'); ?>"
                           class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" style="width: 120px;">
                <?php endif; ?>
                
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-blue-700 transition duration-300">
                    Generate Report
                </button>
            </form>
        </div>

        <!-- Report Results -->
        <?php if ($report_data): ?>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <p class="text-gray-600 text-sm">Total Bookings</p>
                    <p class="text-3xl font-bold text-blue-600"><?php echo $report_data['total_bookings']; ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <p class="text-gray-600 text-sm">Total Passengers</p>
                    <p class="text-3xl font-bold text-green-600"><?php echo $report_data['total_passengers'] ?? 0; ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <p class="text-gray-600 text-sm">Total Revenue</p>
                    <p class="text-3xl font-bold text-purple-600">$<?php echo number_format($report_data['total_revenue'] ?? 0, 2); ?></p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <p class="text-gray-600 text-sm">Confirmed Bookings</p>
                    <p class="text-3xl font-bold text-orange-600"><?php echo $report_data['confirmed_bookings'] ?? 0; ?></p>
                </div>
            </div>
            
            <?php if ($report_type === 'monthly' && isset($report_data['avg_booking_value'])): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div class="bg-white p-6 rounded-lg shadow-lg">
                        <p class="text-gray-600 text-sm">Average Booking Value</p>
                        <p class="text-3xl font-bold text-pink-600">$<?php echo number_format($report_data['avg_booking_value'], 2); ?></p>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        </div>
    </main>
</body>
</html>
