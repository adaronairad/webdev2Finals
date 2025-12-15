<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

// Redirect to login if not logged in
if (!is_logged_in()) {
    header('Location: auth.php?tab=login');
    exit;
}

$error = '';
$outbound_trips = null;
$return_trips = null;
$trip_type = isset($_POST['trip_type']) ? $_POST['trip_type'] : 'one-way';
$search_performed = false;

// FETCH PORTS FOR DROPDOWN
$ports = get_active_ports(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_performed = true;
    $origin = to_title_case($_POST['origin']);
    $destination = to_title_case($_POST['destination']);
    $travel_date = trim($_POST['travel_date']);
    $return_date = trim($_POST['return_date'] ?? '');
    $passengers = intval($_POST['passengers']);
    
    if (empty($origin) || empty($destination) || empty($travel_date)) {
        $error = 'Please fill in all required fields';
    } elseif ($trip_type === 'round-trip' && empty($return_date)) {
        $error = 'Please select return date for round trip';
    } elseif ($trip_type === 'round-trip' && strtotime($return_date) <= strtotime($travel_date)) {
        $error = 'Return date must be after departure date';
    } elseif ($origin === $destination) {
        $error = 'Origin and Destination cannot be the same';
    } else {
        $outbound_trips = search_trips($origin, $destination, $travel_date);
        
        if ($trip_type === 'round-trip') {
            $return_trips = search_trips($destination, $origin, $return_date);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ferry - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .main-content { flex: 1; }
        
        /* === UNIFIED FORM STYLING === */
        
        /* 1. The Container */
        .form-input-container {
            position: relative; /* Anchor for absolute icon */
            display: flex;
            align-items: center;
            width: 100%;
            height: 50px; 
            background-color: white;
            border: 1px solid #d1d5db; 
            border-radius: 0.5rem; 
            transition: all 0.2s;
        }
        
        /* Focus state */
        .form-input-container:focus-within {
            border-color: #2563eb; 
            box-shadow: 0 0 0 1px #2563eb;
            z-index: 30; 
        }

        /* Floating Icon Styling */
        .form-input-container .material-icons {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; /* gray-400 */
            font-size: 1.25rem; /* text-xl */
            z-index: 10;
            pointer-events: none; 
        }

        /* 2. Standard Input/Select Reset */
        .native-input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #374151;
            padding: 0 0.75rem 0 2.75rem; /* Left padding for icon */
            font-size: 0.875rem; 
        }

        /* 3. TomSelect Overrides */
        .ts-wrapper { 
            width: 100%; 
            height: 100%;
            border: none !important; 
            box-shadow: none !important; 
            padding: 0 !important;
        }
        
        .ts-control {
            height: 100% !important; 
            border: none !important;
            background-color: transparent !important;
            box-shadow: none !important;
            padding: 0 0.75rem 0 2.75rem !important; /* Left padding for icon */
            display: flex;
            align-items: center;
            font-size: 0.875rem !important;
        }
        
        .ts-control input {
            font-size: 0.875rem !important;
            height: 100% !important;
        }

        .ts-dropdown {
            margin-top: 4px;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 50;
            width: calc(100% + 2px) !important;
            left: -1px;
        }
        
        .ts-dropdown .active {
            background-color: #eff6ff; 
            color: #1e40af;
        }
        
        .ts-wrapper.single .ts-control::after { display: none !important; }
        ::placeholder { color: #9ca3af; opacity: 1; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">
    <?php include '../includes/user_navbar.php'; ?>

    <div class="main-content max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <div class="bg-white rounded-xl shadow-lg mb-8 border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-teal-600 px-6 py-5 flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="material-icons text-white">search</span> Search Ferry Trips
                    </h1>
                </div>
            </div>
            
            <div class="p-8">
                <form method="POST" action="">
                    
                    <div class="mb-6 flex items-center gap-6 border-b border-gray-100 pb-6">
                        <label class="inline-flex items-center cursor-pointer group">
                            <input type="radio" name="trip_type" value="one-way" class="w-5 h-5 text-blue-600 focus:ring-blue-500 cursor-pointer" <?php echo $trip_type === 'one-way' ? 'checked' : ''; ?>>
                            <span class="ml-2 text-gray-700 font-bold group-hover:text-blue-600 transition">One-Way</span>
                        </label>
                        
                        <label class="inline-flex items-center cursor-pointer group">
                            <input type="radio" name="trip_type" value="round-trip" class="w-5 h-5 text-teal-600 focus:ring-teal-500 cursor-pointer" <?php echo $trip_type === 'round-trip' ? 'checked' : ''; ?>>
                            <span class="ml-2 text-gray-700 font-bold group-hover:text-teal-600 transition">Round Trip</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        
                        <div class="relative z-20"> <label class="block text-gray-500 text-xs font-bold uppercase mb-2">From</label>
                            <div class="form-input-container">
                                <span class="material-icons select-none">location_on</span>
                                <div class="flex-1 h-full min-w-0">
                                    <select id="origin-select" name="origin" placeholder="Select Origin" autocomplete="off" required>
                                        <option value="">Select Origin</option>
                                        <?php foreach ($ports as $port): ?>
                                            <option value="<?php echo htmlspecialchars($port); ?>" 
                                                <?php echo (isset($_POST['origin']) && $_POST['origin'] === $port) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($port); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="relative z-20"> <label class="block text-gray-500 text-xs font-bold uppercase mb-2">To</label>
                            <div class="form-input-container">
                                <span class="material-icons select-none">flag</span>
                                <div class="flex-1 h-full min-w-0">
                                    <select id="destination-select" name="destination" placeholder="Select Destination" autocomplete="off" required>
                                        <option value="">Select Destination</option>
                                        <?php foreach ($ports as $port): ?>
                                            <option value="<?php echo htmlspecialchars($port); ?>" 
                                                <?php echo (isset($_POST['destination']) && $_POST['destination'] === $port) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($port); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="relative z-10">
                            <label class="block text-gray-500 text-xs font-bold uppercase mb-2">Departure</label>
                            <div class="form-input-container">
                                <span class="material-icons select-none">event</span>
                                <input type="date" name="travel_date" class="native-input" 
                                       value="<?php echo isset($_POST['travel_date']) ? htmlspecialchars($_POST['travel_date']) : ''; ?>" 
                                       min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div id="returnDateContainer" class="relative z-10 <?php echo $trip_type === 'round-trip' ? '' : 'hidden'; ?>">
                            <label class="block text-gray-500 text-xs font-bold uppercase mb-2">Return</label>
                            <div class="form-input-container">
                                <span class="material-icons select-none">event_repeat</span>
                                <input type="date" name="return_date" id="returnDateInput" class="native-input"
                                       value="<?php echo isset($_POST['return_date']) ? htmlspecialchars($_POST['return_date']) : ''; ?>" 
                                       min="<?php echo date('Y-m-d'); ?>">
                            </div>
                        </div>
                        
                        <div class="relative z-10 <?php echo $trip_type === 'one-way' ? '' : 'md:col-span-2'; ?>" id="passengersContainer">
                            <label class="block text-gray-500 text-xs font-bold uppercase mb-2">Passengers</label>
                            <div class="form-input-container">
                                <span class="material-icons select-none">group</span>
                                <select name="passengers" class="native-input cursor-pointer">
                                    <?php for($i=1; $i<=10; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo (isset($_POST['passengers']) && $_POST['passengers'] == $i) ? 'selected' : ''; ?>>
                                            <?php echo $i; ?> Passenger<?php echo $i > 1 ? 's' : ''; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-lg shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 text-lg">
                        Search Available Trips
                    </button>
                </form>
            </div>
        </div>

        <?php if ($error): ?>
            <div id="search-error" class="bg-red-50 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-r-lg mb-8 flex items-center gap-3 shadow-sm animate-fade-in-up">
                <span class="material-icons text-red-500">error_outline</span> 
                <span class="font-medium"><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($search_performed && !$error): ?>
            <div id="search-results" class="mb-12 animate-fade-in-up">
                <div class="flex items-center gap-3 mb-6">
                    <div class="bg-blue-600 w-1.5 h-8 rounded-full"></div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        <?php echo $trip_type === 'round-trip' ? 'Outbound Trips' : 'Available Trips'; ?>
                    </h2>
                </div>
                
                <?php if ($outbound_trips && $outbound_trips->num_rows > 0): ?>
                    <div class="space-y-5">
                        <?php while ($trip = $outbound_trips->fetch_assoc()): ?>
                            <div class="bg-white rounded-xl shadow-md border border-gray-100 hover:shadow-xl transition-all duration-300 overflow-hidden group">
                                <div class="p-6 flex flex-col md:flex-row items-center justify-between gap-6">
                                    <div class="flex items-center gap-8 w-full md:w-auto">
                                        <div class="text-center min-w-[90px]">
                                            <p class="text-3xl font-bold text-gray-800 group-hover:text-blue-600 transition"><?php echo date('H:i', strtotime($trip['departure_time'])); ?></p>
                                            <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mt-1"><?php echo htmlspecialchars($trip['origin']); ?></p>
                                        </div>
                                        
                                        <div class="flex flex-col items-center px-4">
                                            <p class="text-[10px] text-gray-400 font-bold uppercase mb-3"><?php echo intval($trip['estimated_duration_minutes'] / 60); ?>h <?php echo $trip['estimated_duration_minutes'] % 60; ?>m</p>
                                            <div class="w-32 h-0.5 bg-gray-200 relative flex items-center justify-center">
                                                <div class="w-1.5 h-1.5 bg-gray-300 rounded-full absolute left-0"></div>
                                                <span class="material-icons text-gray-300 text-xs bg-white px-2">directions_boat</span>
                                                <div class="w-1.5 h-1.5 bg-gray-300 rounded-full absolute right-0"></div>
                                            </div>
                                        </div>
                                        
                                        <div class="text-center min-w-[90px]">
                                            <p class="text-3xl font-bold text-gray-800 group-hover:text-teal-600 transition"><?php echo date('H:i', strtotime($trip['arrival_time'])); ?></p>
                                            <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mt-1"><?php echo htmlspecialchars($trip['destination']); ?></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3 bg-blue-50 px-4 py-2 rounded-lg border border-blue-100">
                                        <span class="material-icons text-blue-500">directions_boat</span>
                                        <div>
                                            <p class="text-xs font-bold text-blue-800 leading-none"><?php echo htmlspecialchars($trip['ferry_name']); ?></p>
                                            <p class="text-[10px] text-blue-600 leading-none mt-1"><?php echo date('M d, Y', strtotime($trip['departure_date'])); ?></p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between w-full md:w-auto gap-8 border-t md:border-t-0 border-gray-100 pt-4 md:pt-0">
                                        <div class="text-right">
                                            <p class="text-[10px] text-gray-400 uppercase font-bold">Starting from</p>
                                            <p class="text-2xl font-bold text-gray-900">₱<?php echo number_format($trip['price_per_passenger'], 0); ?></p>
                                        </div>
                                        <a href="trip_details.php?schedule_id=<?php echo $trip['id']; ?>" class="bg-gradient-to-r from-blue-600 to-teal-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 flex items-center gap-2">
                                            Select <span class="material-icons text-sm">arrow_forward</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-white p-12 rounded-xl shadow-md text-center border border-gray-100">
                        <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="material-icons text-gray-300 text-5xl">sentiment_dissatisfied</span>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">No trips found</h3>
                        <p class="text-gray-500 mt-2">There are no outbound schedules available for this date.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($trip_type === 'round-trip'): ?>
                <div class="mb-12 animate-fade-in-up">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-teal-600 w-1.5 h-8 rounded-full"></div>
                        <h2 class="text-2xl font-bold text-gray-800">Return Trips</h2>
                    </div>
                    <?php if ($return_trips && $return_trips->num_rows > 0): ?>
                        <div class="space-y-5">
                            <?php while ($trip = $return_trips->fetch_assoc()): ?>
                                <div class="bg-white rounded-xl shadow-md border border-gray-100 hover:shadow-xl transition-all duration-300 overflow-hidden group">
                                    <div class="p-6 flex flex-col md:flex-row items-center justify-between gap-6">
                                        <div class="flex items-center gap-8 w-full md:w-auto">
                                            <div class="text-center min-w-[90px]">
                                                <p class="text-3xl font-bold text-gray-800 group-hover:text-teal-600 transition"><?php echo date('H:i', strtotime($trip['departure_time'])); ?></p>
                                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mt-1"><?php echo htmlspecialchars($trip['origin']); ?></p>
                                            </div>
                                            <div class="flex flex-col items-center px-4">
                                                <p class="text-[10px] text-gray-400 font-bold uppercase mb-3"><?php echo intval($trip['estimated_duration_minutes'] / 60); ?>h <?php echo $trip['estimated_duration_minutes'] % 60; ?>m</p>
                                                <div class="w-32 h-0.5 bg-gray-200 relative flex items-center justify-center">
                                                    <div class="w-1.5 h-1.5 bg-gray-300 rounded-full absolute left-0"></div>
                                                    <span class="material-icons text-gray-300 text-xs bg-white px-2">directions_boat</span>
                                                    <div class="w-1.5 h-1.5 bg-gray-300 rounded-full absolute right-0"></div>
                                                </div>
                                            </div>
                                            <div class="text-center min-w-[90px]">
                                                <p class="text-3xl font-bold text-gray-800 group-hover:text-blue-600 transition"><?php echo date('H:i', strtotime($trip['arrival_time'])); ?></p>
                                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mt-1"><?php echo htmlspecialchars($trip['destination']); ?></p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3 bg-teal-50 px-4 py-2 rounded-lg border border-teal-100">
                                            <span class="material-icons text-teal-500">directions_boat</span>
                                            <div>
                                                <p class="text-xs font-bold text-teal-800 leading-none"><?php echo htmlspecialchars($trip['ferry_name']); ?></p>
                                                <p class="text-[10px] text-teal-600 leading-none mt-1"><?php echo date('M d, Y', strtotime($trip['departure_date'])); ?></p>
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-between w-full md:w-auto gap-8 border-t md:border-t-0 border-gray-100 pt-4 md:pt-0">
                                            <div class="text-right">
                                                <p class="text-[10px] text-gray-400 uppercase font-bold">Starting from</p>
                                                <p class="text-2xl font-bold text-gray-900">₱<?php echo number_format($trip['price_per_passenger'], 0); ?></p>
                                            </div>
                                            <a href="trip_details.php?schedule_id=<?php echo $trip['id']; ?>" class="bg-gradient-to-r from-teal-600 to-blue-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 flex items-center gap-2">
                                                Select <span class="material-icons text-sm">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-white p-12 rounded-xl shadow-md text-center border border-gray-100">
                            <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="material-icons text-gray-300 text-5xl">sentiment_dissatisfied</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800">No return trips found</h3>
                            <p class="text-gray-500 mt-2">There are no return schedules available for this date.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        new TomSelect("#origin-select", {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: "Select Origin",
            onDropdownOpen: function() { this.control.closest('.form-input-container').style.borderColor = '#2563eb'; },
            onDropdownClose: function() { this.control.closest('.form-input-container').style.borderColor = '#d1d5db'; }
        });
        
        new TomSelect("#destination-select", {
            create: false,
            sortField: { field: "text", direction: "asc" },
            placeholder: "Select Destination",
            onDropdownOpen: function() { this.control.closest('.form-input-container').style.borderColor = '#2563eb'; },
            onDropdownClose: function() { this.control.closest('.form-input-container').style.borderColor = '#d1d5db'; }
        });

        const tripTypeRadios = document.querySelectorAll('input[name="trip_type"]');
        const returnDateContainer = document.getElementById('returnDateContainer');
        const returnDateInput = document.getElementById('returnDateInput');
        const passengersContainer = document.getElementById('passengersContainer');
        
        tripTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'round-trip') {
                    returnDateContainer.classList.remove('hidden');
                    returnDateInput.required = true;
                    passengersContainer.classList.remove('md:col-span-2');
                } else {
                    returnDateContainer.classList.add('hidden');
                    returnDateInput.required = false;
                    returnDateInput.value = '';
                    passengersContainer.classList.add('md:col-span-2');
                }
            });
        });

        // NEW: Auto-scroll to results or error message
        document.addEventListener("DOMContentLoaded", function() {
            const searchResults = document.getElementById('search-results');
            const searchError = document.getElementById('search-error');
            
            // Prioritize error if exists, otherwise results
            const target = searchError || searchResults;
            
            if (target) {
                // We add a small offset (120px) to account for your fixed navbar
                const headerOffset = 120; 
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.scrollY - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });
            }
        });
    </script>
</body>
</html>