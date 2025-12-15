<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

if (!is_logged_in()) {
    header('Location: auth.php?tab=login');
    exit;
}

if (!isset($_GET['schedule_id']) || !isset($_GET['class_id'])) {
    header('Location: booking.php');
    exit;
}

$schedule_id = intval($_GET['schedule_id']);
$class_id = intval($_GET['class_id']);

$trip = get_schedule_with_classes($schedule_id);
$class_info = null;

if (!$trip) {
    header('Location: booking.php?error=Trip not found');
    exit;
}

foreach ($trip['classes'] as $c) {
    if ($c['class_id'] == $class_id) {
        $class_info = $c;
        break;
    }
}

if (!$class_info) {
    header('Location: trip_details.php?schedule_id=' . $schedule_id . '&error=Class not found');
    exit;
}

$error = '';
$success = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num_passengers = intval($_POST['num_passengers']);
    $travel_date = $conn->real_escape_string($_POST['travel_date']);
    
    if ($num_passengers < 1 || $num_passengers > $class_info['available_seats']) {
        $error = 'Invalid number of passengers selected';
    } else {
        // 1. Create the Booking
        $booking = create_booking_with_class($_SESSION['user_id'], $schedule_id, $class_id, $num_passengers, $travel_date);
        
        if ($booking['success']) {
            $new_booking_id = $booking['booking_id'];
            
            // 2. SAVE PASSENGERS (The Loop)
            for ($i = 1; $i <= $num_passengers; $i++) {
                // Retrieve inputs
                $p_name = isset($_POST['passenger_' . $i . '_name']) ? $_POST['passenger_' . $i . '_name'] : 'Guest';
                $p_age = isset($_POST['passenger_' . $i . '_age']) ? intval($_POST['passenger_' . $i . '_age']) : 0;
                
                // Call the FIXED function
                add_passenger($new_booking_id, $p_name, $p_age);
            }

            // 3. Redirect
            header('Location: confirmation.php?booking_id=' . $new_booking_id);
            exit;
        } else {
            $error = $booking['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ticket - ByahIsla</title>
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
        
        <a href="trip_details.php?schedule_id=<?php echo $schedule_id; ?>" class="inline-flex items-center text-gray-500 hover:text-blue-600 font-semibold mb-6 transition">
            <span class="material-icons text-sm mr-1">arrow_back</span> Back to Trip Details
        </a>

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Complete Your Booking</h1>

        <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-md shadow-sm mb-6 flex items-start">
                <span class="material-icons mr-2 text-red-500">error</span>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-r from-blue-600 to-teal-600 px-6 py-4">
                        <h2 class="text-white text-lg font-bold flex items-center gap-2">
                            <span class="material-icons text-white/80">directions_boat</span> Trip Summary
                        </h2>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-6">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Route</p>
                                <div class="flex items-center gap-2 text-xl font-bold text-gray-800">
                                    <?php echo htmlspecialchars($trip['origin']); ?>
                                    <span class="material-icons text-gray-400 text-sm">arrow_forward</span>
                                    <?php echo htmlspecialchars($trip['destination']); ?>
                                </div>
                            </div>
                            <div class="text-left md:text-right">
                                <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-1">Date & Time</p>
                                <p class="font-bold text-gray-800"><?php echo date('D, M d, Y', strtotime($trip['departure_date'])); ?></p>
                                <p class="text-blue-600 font-bold text-lg"><?php echo date('H:i', strtotime($trip['departure_time'])); ?></p>
                            </div>
                        </div>

                        <div class="border-t border-gray-100 pt-4 grid grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-bold mb-1">Ferry</p>
                                <p class="font-semibold text-gray-700"><?php echo htmlspecialchars($trip['ferry_name']); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-bold mb-1">Selected Class</p>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <?php echo htmlspecialchars($class_info['class_name']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST" action="" id="bookingForm" class="space-y-6">
                    <input type="hidden" name="travel_date" value="<?php echo $trip['departure_date']; ?>">
                    
                    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Passenger Information</h3>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">How many passengers?</label>
                            <div class="relative">
                                <select name="num_passengers" id="numPassengers" class="block appearance-none w-full bg-gray-50 border border-gray-300 text-gray-700 py-3 px-4 pr-8 rounded-lg leading-tight focus:outline-none focus:bg-white focus:border-blue-500 transition shadow-sm" required>
                                    <option value="" disabled selected>Select count</option>
                                    <?php for ($i = 1; $i <= min(10, $class_info['available_seats']); $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?> Passenger<?php echo $i > 1 ? 's' : ''; ?></option>
                                    <?php endfor; ?>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 mt-2 flex items-center gap-1">
                                <span class="material-icons text-xs text-green-500">check_circle</span>
                                <?php echo $class_info['available_seats']; ?> seats available for this class
                            </p>
                        </div>
                    </div>

                    <div id="passengerContainer" class="space-y-4">
                        <div class="bg-blue-50 border border-blue-100 p-6 rounded-xl text-center text-gray-500">
                            <span class="material-icons text-4xl text-blue-300 mb-2">group_add</span>
                            <p>Select the number of passengers above to enter their details.</p>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-teal-600 text-white text-lg font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 flex items-center justify-center gap-2">
                        <span>Continue to Payment</span>
                        <span class="material-icons">arrow_forward</span>
                    </button>
                </form>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 sticky top-24 p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Payment Summary</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-gray-600">
                            <span>Base Price (<?php echo htmlspecialchars($class_info['class_name']); ?>)</span>
                            <span class="font-medium" id="pricePerPersonDisplay">₱<?php echo number_format($trip['price_per_passenger'] * $class_info['price_multiplier'], 2); ?></span>
                        </div>
                        
                        <div class="flex justify-between items-center text-gray-600">
                            <span>Passengers</span>
                            <span class="font-medium">x <span id="passengerCountSummary">0</span></span>
                        </div>
                        
                        <div class="border-t border-dashed border-gray-300 my-4"></div>
                        
                        <div class="flex justify-between items-end">
                            <span class="text-gray-800 font-bold">Total Amount</span>
                            <span class="text-3xl font-extrabold text-blue-600" id="totalAmount">₱0.00</span>
                        </div>
                    </div>

                    <div class="mt-6 bg-blue-50 rounded-lg p-4 border border-blue-100">
                        <h4 class="font-bold text-blue-800 text-sm mb-2 flex items-center gap-1">
                            <span class="material-icons text-sm">info</span> Class Amenities
                        </h4>
                        <p class="text-sm text-blue-700 leading-relaxed">
                            <?php echo htmlspecialchars($class_info['amenities'] ?? 'Standard amenities included.'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        const pricePerPerson = <?php echo $trip['price_per_passenger'] * $class_info['price_multiplier']; ?>;
        
        document.getElementById('numPassengers').addEventListener('change', function() {
            const numPassengers = parseInt(this.value) || 0;
            const totalAmount = pricePerPerson * numPassengers;
            
            // Update Summary
            document.getElementById('passengerCountSummary').textContent = numPassengers;
            document.getElementById('totalAmount').textContent = '₱' + totalAmount.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
            
            // Generate Form Fields
            generatePassengerForms(numPassengers);
        });
        
        function generatePassengerForms(count) {
            const container = document.getElementById('passengerContainer');
            
            if (count === 0) {
                container.innerHTML = `
                    <div class="bg-blue-50 border border-blue-100 p-6 rounded-xl text-center text-gray-500">
                        <span class="material-icons text-4xl text-blue-300 mb-2">group_add</span>
                        <p>Select the number of passengers above to enter their details.</p>
                    </div>`;
                return;
            }
            
            let html = '';
            
            for (let i = 1; i <= count; i++) {
                html += `
                    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 animate-fade-in-up">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <span class="bg-blue-100 text-blue-700 w-6 h-6 rounded-full flex items-center justify-center text-xs">${i}</span>
                            Passenger Details
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Full Name</label>
                                <input type="text" name="passenger_${i}_name" placeholder="First Last" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition passenger-name-input" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Age</label>
                                <input type="number" name="passenger_${i}_age" placeholder="Age" class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:bg-white transition" min="0" max="120" required>
                            </div>
                        </div>
                    </div>
                `;
            }
            
            container.innerHTML = html;
            
            // Re-apply title case logic
            document.querySelectorAll('.passenger-name-input').forEach(input => {
                input.addEventListener('blur', function() {
                    this.value = this.value.toLowerCase().replace(/\b\w/g, s => s.toUpperCase());
                });
            });
        }

        // Add simple animation style
        const style = document.createElement('style');
        style.innerHTML = `
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in-up {
                animation: fadeInUp 0.3s ease-out forwards;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>