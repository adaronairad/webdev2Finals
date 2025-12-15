<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

if (!is_logged_in()) {
    header('Location: auth.php?tab=login');
    exit;
}

if (!isset($_GET['schedule_id'])) {
    header('Location: booking.php');
    exit;
}

$schedule_id = intval($_GET['schedule_id']);
$trip = get_schedule_with_classes($schedule_id);

if (!$trip) {
    header('Location: booking.php?error=Trip not found');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Details - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1;
        }
    </style>
</head>
<body class="bg-gray-50">
    <?php include '../includes/user_navbar.php'; ?>

    <div class="main-content max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <a href="booking.php" class="inline-flex items-center text-gray-500 hover:text-blue-600 font-bold mb-6 transition">
            <span class="material-icons text-sm mr-1">arrow_back</span> Back to Search
        </a>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200 mb-8">
            <div class="bg-gradient-to-r from-blue-600 to-teal-600 p-6 text-white">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h1 class="text-2xl font-bold flex items-center gap-2">
                            <?php echo htmlspecialchars($trip['origin']); ?> 
                            <span class="material-icons text-blue-200">arrow_forward</span> 
                            <?php echo htmlspecialchars($trip['destination']); ?>
                        </h1>
                        <p class="text-blue-100 text-sm mt-1 flex items-center gap-1">
                            <span class="material-icons text-xs">calendar_today</span>
                            <?php echo date('l, F j, Y', strtotime($trip['departure_date'])); ?>
                        </p>
                    </div>
                    <div class="bg-white/20 backdrop-blur-sm rounded-lg px-4 py-2 text-center min-w-[100px]">
                        <p class="text-xs text-blue-100 uppercase font-bold">Departure</p>
                        <p class="text-2xl font-bold"><?php echo date('H:i', strtotime($trip['departure_time'])); ?></p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-gray-100 border-b border-gray-100">
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Duration</p>
                    <p class="text-gray-800 font-bold flex items-center justify-center gap-1">
                        <span class="material-icons text-blue-500 text-sm">schedule</span>
                        <?php echo intval($trip['estimated_duration_minutes'] / 60); ?>h <?php echo $trip['estimated_duration_minutes'] % 60; ?>m
                    </p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Distance</p>
                    <p class="text-gray-800 font-bold flex items-center justify-center gap-1">
                        <span class="material-icons text-teal-500 text-sm">straighten</span>
                        <?php echo $trip['distance_km']; ?> km
                    </p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Vessel</p>
                    <p class="text-gray-800 font-bold flex items-center justify-center gap-1">
                        <span class="material-icons text-purple-500 text-sm">directions_boat</span>
                        <?php echo htmlspecialchars($trip['ferry_name']); ?>
                    </p>
                </div>
                <div class="p-4 text-center">
                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Capacity</p>
                    <p class="text-gray-800 font-bold flex items-center justify-center gap-1">
                        <span class="material-icons text-orange-500 text-sm">group</span>
                        <?php echo $trip['capacity']; ?> seats
                    </p>
                </div>
            </div>

            <div class="p-6 bg-gray-50">
                <div class="flex items-start gap-3">
                    <span class="material-icons text-gray-400 mt-1">info</span>
                    <div>
                        <h3 class="text-sm font-bold text-gray-700">Trip Information</h3>
                        <p class="text-xs text-gray-500 mt-1">
                            Please arrive at the terminal at least 30 minutes before departure. 
                            Baggage allowance depends on the ticket class selected below.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="text-xl font-bold text-gray-800 mb-6 border-l-4 border-blue-600 pl-3">Select Your Class</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if (!empty($trip['classes'])): ?>
                <?php foreach ($trip['classes'] as $class): ?>
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col border border-gray-200 group">
                        
                        <div class="p-5 border-b border-gray-100 bg-gray-50 group-hover:bg-blue-50 transition">
                            <h3 class="text-lg font-bold text-gray-800 group-hover:text-blue-700"><?php echo htmlspecialchars($class['class_name']); ?></h3>
                            <p class="text-xs text-gray-500 mt-1 line-clamp-2" title="<?php echo htmlspecialchars($class['description']); ?>">
                                <?php echo htmlspecialchars($class['description']); ?>
                            </p>
                        </div>
                        
                        <div class="p-5 flex-1">
                            <p class="text-xs font-bold text-gray-400 uppercase mb-3">Amenities</p>
                            <ul class="text-sm text-gray-600 space-y-2">
                                <?php 
                                $amenities = explode(',', $class['amenities']); 
                                foreach($amenities as $amenity):
                                ?>
                                    <li class="flex items-center gap-2">
                                        <span class="material-icons text-green-500 text-xs">check_circle</span>
                                        <?php echo trim($amenity); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="p-5 bg-gray-50 mt-auto border-t border-gray-100">
                            <div class="flex justify-between items-end mb-4">
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Price per person</p>
                                    <p class="text-2xl font-bold text-blue-700">
                                        ₱<?php echo number_format($trip['price_per_passenger'] * $class['price_multiplier'], 0); ?>
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold <?php echo $class['available_seats'] < 10 ? 'text-red-500' : 'text-green-600'; ?>">
                                        <?php echo $class['available_seats']; ?>
                                    </p>
                                    <p class="text-[10px] text-gray-500 uppercase font-bold">Seats Left</p>
                                </div>
                            </div>
                            
                            <?php if ($class['available_seats'] > 0): ?>
                                <a href="passenger_form.php?schedule_id=<?php echo $schedule_id; ?>&class_id=<?php echo $class['class_id']; ?>" 
                                   class="block w-full py-3 bg-blue-600 hover:bg-blue-700 text-white text-center font-bold rounded-lg transition shadow-md">
                                    Select This Class
                                </a>
                            <?php else: ?>
                                <button disabled class="block w-full py-3 bg-gray-300 text-gray-500 font-bold rounded-lg cursor-not-allowed">
                                    Sold Out
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-3 p-8 bg-yellow-50 rounded-xl text-center border border-yellow-200 text-yellow-800">
                    <span class="material-icons text-4xl mb-2">warning</span>
                    <p>No ticket classes have been configured for this ferry yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>