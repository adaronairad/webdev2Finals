<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

if (!is_logged_in()) {
    header('Location: auth.php?tab=login');
    exit;
}

if (!isset($_GET['booking_id'])) {
    header('Location: my_bookings.php');
    exit;
}

$booking_id = intval($_GET['booking_id']);
$booking = get_booking_details($booking_id);

if (!$booking || $booking['user_id'] != $_SESSION['user_id']) {
    header('Location: my_bookings.php?error=Booking not found');
    exit;
}

// =========================================================================
// FETCH PASSENGERS
// =========================================================================
$passengers = [];
global $conn;

// Try fetching from 'passengers' table directly
if ($stmt_pax = $conn->prepare("SELECT * FROM passengers WHERE booking_id = ?")) {
    $stmt_pax->bind_param("i", $booking_id);
    $stmt_pax->execute();
    $res_pax = $stmt_pax->get_result();
    while ($row = $res_pax->fetch_assoc()) {
        $passengers[] = $row;
    }
    $stmt_pax->close();
} 
// Fallback logic
if (empty($passengers)) {
    $passengers_data = get_booking_passengers($booking_id);
    if ($passengers_data instanceof mysqli_result) {
        $passengers_data->data_seek(0);
        while ($row = $passengers_data->fetch_assoc()) {
            $passengers[] = $row;
        }
    } elseif (is_array($passengers_data)) {
        $passengers = $passengers_data;
    }
}
// =========================================================================

$transaction_id = isset($_GET['transaction_id']) ? htmlspecialchars($_GET['transaction_id']) : '';

// ============================================
// VERIFY PAYMONGO PAYMENT
// ============================================
$session_key = 'paymongo_session_' . $booking_id;
$paymongo_session_id = isset($_SESSION[$session_key]) ? $_SESSION[$session_key] : null;

if ($paymongo_session_id && $booking['payment_status'] !== 'paid') {
    $verification = verify_paymongo_payment($paymongo_session_id, $booking_id);
    
    if ($verification['success']) {
        // Refresh booking details after update
        $booking = get_booking_details($booking_id); 
        $transaction_id = $verification['transaction_id'];
        unset($_SESSION[$session_key]);
    } else {
        header('Location: checkout.php?booking_id=' . $booking_id . '&error=' . urlencode($verification['message']));
        exit;
    }
} 
else if (empty($transaction_id)) {
    // Check if transaction exists in DB
    $stmt = $conn->prepare("SELECT transaction_id FROM payments WHERE booking_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $transaction_id = $res['transaction_id'] ?? 'PENDING';
    $stmt->close();
}

// Helper to determine display styles
$is_paid = ($booking['payment_status'] === 'paid');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Status - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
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
            background-color: #f9fafb; /* bg-gray-50 */
            border-radius: 50%;
        }
        .ticket-dashed::before { left: -34px; }
        .ticket-dashed::after { right: -34px; }

        /* PRINT STYLES */
        @media print {
            @page { margin: 0.5cm; size: auto; }
            .print\:hidden { display: none !important; }
            
            body { 
                background-color: white !important; 
                -webkit-print-color-adjust: exact !important; 
                print-color-adjust: exact !important; 
            }
            
            .max-w-5xl { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
            .grid { display: block !important; }
            .lg\:col-span-2 { width: 100% !important; margin-bottom: 0 !important; }
            .shadow-lg, .shadow-md { box-shadow: none !important; border: 2px solid #000 !important; }
            
            /* Backgrounds */
            .bg-blue-600 { background-color: #2563eb !important; color: white !important; }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <div class="print:hidden">
        <?php include '../includes/user_navbar.php'; ?>
    </div>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <?php if ($is_paid): ?>
            <div class="print:hidden bg-gradient-to-r from-green-600 to-emerald-600 rounded-2xl shadow-lg p-8 mb-8 text-center text-white relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                        <span class="material-icons text-5xl text-white">check</span>
                    </div>
                    <h1 class="text-3xl font-extrabold tracking-tight mb-2">Payment Successful!</h1>
                    <p class="text-green-100 text-lg">Your booking has been confirmed and your seat is reserved.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="print:hidden bg-gradient-to-r from-yellow-500 to-orange-500 rounded-2xl shadow-lg p-8 mb-8 text-center text-white relative overflow-hidden">
                <div class="relative z-10">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4 shadow-inner">
                        <span class="material-icons text-5xl text-white">hourglass_empty</span>
                    </div>
                    <h1 class="text-3xl font-extrabold tracking-tight mb-2">Reservation Held!</h1>
                    <p class="text-yellow-50 text-lg">Please pay at the terminal to finalize your booking.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                
                <div class="print:hidden bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden break-inside-avoid">
                    <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="material-icons text-gray-400">receipt_long</span>
                            <h3 class="font-bold text-gray-700">Transaction Details</h3>
                        </div>
                        <span class="text-xs font-mono text-gray-400">#<?php echo htmlspecialchars($transaction_id); ?></span>
                    </div>
                    
                    <div class="p-6">
                        <div class="grid grid-cols-2 gap-6 mb-6">
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase mb-1">Date</p>
                                <p class="font-semibold text-gray-800"><?php echo date('M d, Y • H:i'); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase mb-1">Payment Method</p>
                                <p class="font-semibold text-gray-800 flex items-center gap-1">
                                    <?php if(strpos($transaction_id, 'CASH-') === 0): ?>
                                        <span class="material-icons text-sm text-gray-500">storefront</span> Pay at Terminal
                                    <?php else: ?>
                                        <span class="material-icons text-sm text-blue-500">credit_card</span> Online Payment
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase mb-1">Status</p>
                                <?php if ($is_paid): ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-100 text-green-700 border border-green-200">
                                        COMPLETED
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-yellow-100 text-yellow-700 border border-yellow-200">
                                        PAY AT TERMINAL
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 font-bold uppercase mb-1">Amount</p>
                                <p class="font-bold text-green-600 text-lg">₱<?php echo number_format($booking['total_amount'], 2); ?></p>
                            </div>
                        </div>
                    </div>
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
                                <?php if ($booking['booking_status'] === 'confirmed'): ?>
                                    <span class="text-green-600 font-bold text-sm uppercase flex items-center gap-1">
                                        <span class="material-icons text-sm">check_circle</span> Confirmed
                                    </span>
                                <?php else: ?>
                                    <span class="text-yellow-600 font-bold text-sm uppercase flex items-center gap-1">
                                        <span class="material-icons text-sm">hourglass_empty</span> Pending
                                    </span>
                                <?php endif; ?>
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
                                                <td colspan="3" class="px-4 py-3 text-center text-gray-500">
                                                    No passenger details found.
                                                </td>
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

                <div class="print:hidden bg-blue-50 rounded-xl p-6 border border-blue-100">
                    <h3 class="font-bold text-blue-900 mb-4 flex items-center gap-2">
                        <span class="material-icons">help_outline</span> What Happens Next?
                    </h3>
                    <div class="space-y-4">
                        <?php if (!$is_paid): ?>
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-8 h-8 bg-yellow-100 text-yellow-700 rounded-full flex items-center justify-center font-bold text-sm">1</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Pay at Terminal</p>
                                    <p class="text-xs text-gray-600 mt-0.5">Present your Booking Reference at the cashier to settle payment.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm">1</div>
                                <div>
                                    <p class="text-sm font-bold text-gray-800">Check your email</p>
                                    <p class="text-xs text-gray-600 mt-0.5">We've sent the confirmation and receipt to your email.</p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm">2</div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Prepare your ID</p>
                                <p class="text-xs text-gray-600 mt-0.5">Bring a valid government ID for all passengers.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-sm">3</div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Arrive Early</p>
                                <p class="text-xs text-gray-600 mt-0.5">Please be at the terminal 30-45 minutes before departure.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 print:hidden">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 sticky top-24 p-6 text-center">
                    <div class="w-16 h-16 <?php echo $is_paid ? 'bg-green-50 text-green-500' : 'bg-yellow-50 text-yellow-500'; ?> rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="material-icons text-3xl">print</span>
                    </div>
                    
                    <h3 class="font-bold text-gray-900 mb-1">
                        <?php echo $is_paid ? 'Booking Confirmed' : 'Reservation Saved'; ?>
                    </h3>
                    <p class="text-xs text-gray-500 mb-6">Your travel is all set!</p>
                    
                    <div class="space-y-3">
                        <button onclick="window.print()" class="w-full bg-white border border-gray-300 text-gray-700 font-bold py-3 px-4 rounded-lg hover:bg-gray-50 hover:text-blue-600 transition flex items-center justify-center gap-2 shadow-sm">
                            <span class="material-icons text-sm">print</span> Print Ticket
                        </button>
                        
                        <a href="my_bookings.php" class="block w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition shadow-md flex items-center justify-center gap-2">
                            <span class="material-icons text-sm">confirmation_number</span> View Bookings
                        </a>
                        
                        <a href="../index.php" class="block w-full text-sm text-gray-500 hover:text-gray-800 font-semibold py-2">
                            Return to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="print:hidden">
        <?php include '../includes/footer.php'; ?>
    </div>
</body>
</html>