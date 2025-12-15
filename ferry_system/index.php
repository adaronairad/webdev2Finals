<?php
require_once 'php/config.php';
require_once 'php/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ByahIsla - Book Ferries Across Mindanao</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-white">
    <?php include 'includes/user_navbar.php'; ?>

    <!-- Hero Section with Search -->
    <section class="bg-gradient-to-br from-blue-600 via-blue-700 to-teal-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-24">
            <div class="mb-12">
                <h1 class="text-4xl md:text-5xl font-bold mb-3">Ferry Booking Made Easy</h1>
                <p class="text-xl text-blue-100">Book ferries across Mindanao with confidence</p>
            </div>

            <!-- Search Form -->
            <div class="bg-white text-gray-800 rounded-lg shadow-2xl p-8">
                <form method="POST" action="pages/booking.php">
                    <!-- Trip Type Selection -->
                    <div class="mb-6">
                        <label class="block font-bold mb-3">Trip Type</label>
                        <div class="flex gap-4">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="trip_type" value="one-way" checked class="w-4 h-4 text-blue-600">
                                <span class="ml-2 font-semibold">One-Way</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="trip_type" value="round-trip" class="w-4 h-4 text-blue-600">
                                <span class="ml-2 font-semibold">Round Trip</span>
                            </label>
                        </div>
                    </div>

                    <!-- Search Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-bold mb-2">From</label>
                            <input type="text" name="origin" placeholder="Departure port" value="<?php echo isset($_POST['origin']) ? htmlspecialchars($_POST['origin']) : ''; ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold mb-2">To</label>
                            <input type="text" name="destination" placeholder="Destination port" value="<?php echo isset($_POST['destination']) ? htmlspecialchars($_POST['destination']) : ''; ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold mb-2">Departure</label>
                            <input type="date" name="travel_date" value="<?php echo isset($_POST['travel_date']) ? htmlspecialchars($_POST['travel_date']) : ''; ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>

                        <!-- Return date field (hidden by default) -->
                        <div id="returnDateField" class="hidden">
                            <label class="block text-sm font-bold mb-2">Return</label>
                            <input type="date" name="return_date" value="<?php echo isset($_POST['return_date']) ? htmlspecialchars($_POST['return_date']) : ''; ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-600">
                        </div>
                        
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white px-6 py-3 rounded-lg font-bold hover:shadow-lg transition duration-300">
                                Search Ferries
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Toggle Script -->
                <script>
                    const tripTypeRadios = document.querySelectorAll('input[name="trip_type"]');
                    const returnDateField = document.getElementById('returnDateField');
                    const returnDateInput = document.querySelector('input[name="return_date"]');
                    
                    tripTypeRadios.forEach(radio => {
                        radio.addEventListener('change', function() {
                            if (this.value === 'round-trip') {
                                returnDateField.classList.remove('hidden');
                                returnDateInput.required = true;
                            } else {
                                returnDateField.classList.add('hidden');
                                returnDateInput.required = false;
                                returnDateInput.value = '';
                            }
                        });
                    });
                </script>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-3xl font-bold text-blue-600">50+</div>
                    <p class="text-gray-600 mt-2">Available Routes</p>
                </div>
                <div>
                    <div class="text-3xl font-bold text-teal-600">1000+</div>
                    <p class="text-gray-600 mt-2">Daily Sailings</p>
                </div>
                <div>
                    <div class="text-3xl font-bold text-blue-600">100K+</div>
                    <p class="text-gray-600 mt-2">Happy Passengers</p>
                </div>
                <div>
                    <div class="text-3xl font-bold text-teal-600">24/7</div>
                    <p class="text-gray-600 mt-2">Customer Support</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold text-center mb-12">Why Book With Us</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-lg border-l-4 border-blue-600">
                <div class="text-4xl mb-4"><span class="material-icons text-5xl">directions_boat</span></div>
                <h3 class="text-xl font-bold mb-2">Modern Fleet</h3>
                <p class="text-gray-700">Safe, comfortable, and well-maintained ferries for all your journeys.</p>
            </div>
            <div class="bg-gradient-to-br from-teal-50 to-teal-100 p-8 rounded-lg border-l-4 border-teal-600">
                <div class="text-4xl mb-4"><span class="material-icons text-5xl">schedule</span></div>
                <h3 class="text-xl font-bold mb-2">Reliable Schedule</h3>
                <p class="text-gray-700">Consistent on-time departures and arrivals you can depend on.</p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-lg border-l-4 border-blue-600">
                <div class="text-4xl mb-4"><span class="material-icons text-5xl">payment</span></div>
                <h3 class="text-xl font-bold mb-2">Easy Payment</h3>
                <p class="text-gray-700">Multiple payment options for your convenience and security.</p>
            </div>
        </div>
    </section>

    <!-- Popular Routes Section -->
    <section class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-12">Popular Routes in Mindanao</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $routes = get_all_routes();
                if ($routes && $routes->num_rows > 0) {
                    while($route = $routes->fetch_assoc()) {
                        echo '
                        <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition duration-300">
                            <h3 class="text-lg font-bold text-blue-600 mb-3">' . htmlspecialchars($route['route_name']) . '</h3>
                            <div class="space-y-2 text-sm text-gray-600 mb-4">
                                <p><strong>📍 From:</strong> ' . htmlspecialchars($route['origin']) . '</p>
                                <p><strong>📍 To:</strong> ' . htmlspecialchars($route['destination']) . '</p>
                                <p><strong>⛵ Distance:</strong> ' . $route['distance_km'] . ' km</p>
                                <p><strong>⏱️ Duration:</strong> ' . intval($route['estimated_duration_minutes'] / 60) . 'h ' . ($route['estimated_duration_minutes'] % 60) . 'm</p>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-teal-600">₱' . number_format($route['price_per_passenger'], 0) . '</span>
                                <a href="pages/booking.php?route_id=' . $route['id'] . '" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 transition duration-300">Book</a>
                            </div>
                        </div>
                        ';
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Admin Access Section (Only visible to admins) -->
    <?php if (is_logged_in() && is_admin()): ?>
    <section class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold mb-2">Admin Panel</h2>
                    <p class="text-lg text-purple-100">Manage your ferry operations and view analytics</p>
                </div>
                <a href="pages/admin/dashboard.php" class="bg-white text-purple-600 px-8 py-3 rounded-lg font-bold hover:bg-purple-100 transition duration-300 inline-block">
                    Go to Dashboard
                </a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- CTA Section -->
    <section class="bg-gradient-to-r from-blue-600 to-teal-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-4">Ready to Book Your Ferry?</h2>
            <p class="text-xl mb-8 text-blue-100">Start your journey across Mindanao today</p>
            <a href="pages/booking.php" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition duration-300 inline-block">
                Book Now
            </a>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
