<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['booking_id'])) {
    header('Location: booking.php');
    exit;
}

$booking_id = intval($_GET['booking_id']);
$booking = get_booking_details($booking_id);

if (!$booking || $booking['user_id'] != $_SESSION['user_id']) {
    header('Location: my_bookings.php?error=Booking not found');
    exit;
}

// === FIX: Ensure $passengers is an array, not a mysqli_result ===
$passengers_data = get_booking_passengers($booking_id);
$passengers = [];

// If the function returns a raw MySQLi result, fetch the rows
if ($passengers_data instanceof mysqli_result) {
    while ($row = $passengers_data->fetch_assoc()) {
        $passengers[] = $row;
    }
} elseif (is_array($passengers_data)) {
    // If it's already an array, use it directly
    $passengers = $passengers_data;
}
// ================================================================

// === LOGIC: Redirect to E-Ticket View if Paid ===
$is_paid = ($booking['payment_status'] === 'paid' && $booking['booking_status'] === 'confirmed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_paid ? 'E-Ticket' : 'Booking Confirmation'; ?> - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .main-content { flex: 1; }
        
        /* Ticket Styles for Printing */
        .ticket-dashed {
            border-bottom: 2px dashed #e5e7eb;
            position: relative;
        }
        .ticket-dashed::before, .ticket-dashed::after {
            content: '';
            position: absolute;
            bottom: -10px;
            width: 20px;
            height: 20px;
            background-color: #f9fafb; /* bg-gray-50 to match body */
            border-radius: 50%;
        }
        .ticket-dashed::before { left: -34px; }
        .ticket-dashed::after { right: -34px; }

        @media print {
            @page { margin: 0.5cm; size: auto; }
            .print\:hidden { display: none !important; }
            body { background-color: white !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            .max-w-5xl { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
            .shadow-md, .shadow-lg { box-shadow: none !important; border: 2px solid #000 !important; }
            /* Force background colors for the header */
            .bg-blue-600 { background-color: #2563eb !important; color: white !important; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <div class="print:hidden">
        <?php include '../includes/user_navbar.php'; ?>
    </div>

    <div class="main-content max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <?php if ($is_paid): ?>
            
            <div class="mb-6 print:hidden">
                <a href="my_bookings.php" class="inline-flex items-center text-gray-500 hover:text-blue-600 transition-colors font-medium">
                    <span class="material-icons text-xl mr-1">arrow_back</span>
                    Back to My Bookings
                </a>
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 gap-4 print:hidden">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900">Your E-Ticket</h1>
                    <p class="text-gray-500 mt-1">Ready for departure. Please present this at the terminal.</p>
                </div>
                <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md inline-flex items-center transition-all">
                    <span class="material-icons text-xl mr-2">print</span>
                    Print Ticket
                </button>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden break-inside-avoid mb-8 print:shadow-none print:border-black">
                
                <div class="bg-blue-600 px-8 py-5 flex justify-between items-center text-white print:bg-blue-600">
                    <div class="flex items-center gap-3">
                        <span class="material-icons text-3xl">confirmation_number</span>
                        <div>
                            <span class="font-bold text-xl block leading-none">E-Ticket</span>
                            <span class="text-blue-100 text-xs uppercase tracking-wider">Official Boarding Pass</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-blue-200 uppercase mb-1">Booking Reference</p>
                        <span class="font-mono bg-white/20 px-3 py-1 rounded text-lg font-bold tracking-wide">
                            <?php echo htmlspecialchars($booking['booking_reference']); ?>
                        </span>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8 ticket-dashed pb-8">
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase mb-2">Route</p>
                            <div class="flex items-center gap-4 text-2xl font-bold text-gray-900">
                                <?php echo htmlspecialchars($booking['origin']); ?>
                                <span class="material-icons text-gray-300">arrow_forward</span>
                                <?php echo htmlspecialchars($booking['destination']); ?>
                            </div>
                        </div>
                        <div class="md:text-right">
                            <p class="text-xs text-gray-400 font-bold uppercase mb-2">Schedule</p>
                            <p class="font-bold text-gray-900 text-lg"><?php echo date('D, M d, Y', strtotime($booking['travel_date'])); ?></p>
                            <p class="text-blue-600 font-bold text-xl"><?php echo date('h:i A', strtotime($booking['departure_time'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase mb-1">Ferry</p>
                            <p class="font-bold text-gray-800"><?php echo htmlspecialchars($booking['ferry_name']); ?></p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase mb-1">Class</p>
                            <span class="bg-blue-50 text-blue-700 text-xs px-2 py-0.5 rounded font-bold border border-blue-100 uppercase">
                                <?php echo htmlspecialchars($booking['class_name']); ?>
                            </span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase mb-1">Status</p>
                            <span class="text-green-600 font-bold text-sm uppercase flex items-center gap-1">
                                <span class="material-icons text-sm">check_circle</span> Confirmed
                            </span>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-bold uppercase mb-1">Gate</p>
                            <p class="font-bold text-gray-800">TBA</p>
                        </div>
                    </div>

                    <div class="border-t border-gray-100 pt-6">
                        <div class="flex justify-between items-end mb-4">
                            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-wider">Passenger Manifest</h3>
                            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full"><?php echo count($passengers); ?> Passenger(s)</span>
                        </div>
                        
                        <div class="bg-gray-50 rounded-lg border border-gray-100 overflow-hidden">
                            <table class="w-full text-sm text-left">
                                <thead class="bg-gray-100 text-gray-500 uppercase text-xs">
                                    <tr>
                                        <th class="px-4 py-3 font-semibold">Name</th>
                                        <th class="px-4 py-3 font-semibold">Details</th>
                                        <th class="px-4 py-3 font-semibold text-right">Seat</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    <?php if (!empty($passengers)): ?>
                                        <?php foreach ($passengers as $p): ?>
                                        <tr>
                                            <td class="px-4 py-3 font-bold text-gray-800">
                                                <div class="flex items-center gap-2">
                                                    <span class="material-icons text-gray-400 text-lg">person</span>
                                                    <?php echo htmlspecialchars($p['full_name']); ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">
                                                <?php 
                                                    $details = [];
                                                    if (isset($p['age'])) $details[] = $p['age'] . ' y/o';
                                                    if (isset($p['gender'])) $details[] = ucfirst($p['gender']);
                                                    echo !empty($details) ? implode(' • ', $details) : 'Standard';
                                                ?>
                                            </td>
                                            <td class="px-4 py-3 text-right text-gray-500 font-mono">
                                                --
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="px-4 py-3 text-center text-gray-500">No passenger details found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    </div>
                
                <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 text-center">
                    <p class="text-xs text-gray-500">
                        Please arrive at least 30 minutes before departure. Present this E-Ticket along with a valid ID.
                    </p>
                </div>
            </div>
            <?php else: ?>
            <div class="bg-gradient-to-r from-green-600 to-teal-600 text-white rounded-xl shadow-lg p-6 mb-8 flex items-center gap-4 animate-fade-in-down">
                <div class="bg-white/20 p-3 rounded-full backdrop-blur-sm">
                    <span class="material-icons text-3xl">check_circle</span>
                </div>
                <div>
                    <h1 class="text-2xl font-bold">Booking Created!</h1>
                    <p class="text-green-100">Your reservation is held. Please complete payment to confirm.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                        <div class="p-6">
                            <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Booking Reference</h3>
                            <div class="bg-blue-50 border-2 border-blue-100 border-dashed rounded-lg p-6 text-center">
                                <p class="text-gray-500 text-sm mb-1">Your Confirmation Number</p>
                                <p class="text-4xl font-black text-blue-600 tracking-tight select-all">
                                    <?php echo htmlspecialchars($booking['booking_reference']); ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden">
                        <div class="border-b border-gray-100 bg-gray-50 p-4">
                            <h3 class="text-sm font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2">
                                <span class="material-icons text-blue-500 text-sm">map</span> Trip Details
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Route</p>
                                    <p class="font-bold text-gray-800">
                                        <?php echo htmlspecialchars($booking['origin']); ?> → <?php echo htmlspecialchars($booking['destination']); ?>
                                    </p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Date</p>
                                    <p class="font-bold text-gray-800"><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></p>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-bold uppercase mb-1">Time</p>
                                    <p class="font-bold text-gray-800"><?php echo date('H:i', strtotime($booking['departure_time'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="sticky top-32 space-y-6">
                        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-gray-800 mb-6">Payment Summary</h3>
                                <div class="flex justify-between items-end mb-4">
                                    <span class="font-bold text-gray-800">Total Amount</span>
                                    <span class="text-3xl font-bold text-green-600">₱<?php echo number_format($booking['total_amount'], 2); ?></span>
                                </div>

                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-bold text-yellow-800 uppercase">Payment Status</span>
                                        <span class="bg-yellow-400 text-white text-xs font-bold px-2 py-0.5 rounded shadow-sm">PENDING</span>
                                    </div>
                                    <p class="text-xs text-yellow-700 leading-tight">Please complete payment to finalize booking.</p>
                                </div>

                                <a href="checkout.php?booking_id=<?php echo $booking_id; ?>" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-3 px-4 rounded-lg shadow-md transition flex items-center justify-center gap-2">
                                    <span>Proceed to Payment</span>
                                    <span class="material-icons text-sm">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="print:hidden">
        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>