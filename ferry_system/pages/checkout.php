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

$message = '';
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'];

    // OPTION A: CASH / MANUAL PAYMENT
    if ($payment_method === 'cash') {
        // [Security] Verify CSRF Token (Ensure you added the hidden input in HTML!)
        if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
             $error = 'Security check failed. Please refresh.';
        } else {
            // [LOGIC FIX] Use reservation function instead of full payment
            $result = confirm_cash_reservation($booking_id);
            
            if ($result['success']) {
                header('Location: payment_success.php?booking_id=' . $booking_id . '&transaction_id=' . $result['transaction_id']);
                exit;
            } else {
                $error = 'Processing failed. Please try again.';
            }
        }
    }
    // OPTION B: ONLINE PAYMENT (PayMongo)
    else {
        // Create a description for the checkout session
        $desc = "Trip: " . $booking['origin'] . " to " . $booking['destination'] . " (" . $booking['booking_reference'] . ")";
        
        // This function now works because we fixed the SSL/URL issues in functions.php
        $result = create_paymongo_session($booking, $desc);
        
        if ($result['success']) {
            // Redirect user to PayMongo's hosted page (GCash/Card)
            header('Location: ' . $result['checkout_url']);
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .main-content { flex: 1; }
        .payment-radio:checked + div {
            border-color: #2563eb;
            background-color: #eff6ff;
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.1), 0 2px 4px -1px rgba(37, 99, 235, 0.06);
        }
        .payment-radio:checked + div .check-icon {
            opacity: 1;
            transform: scale(1);
        }
        .check-icon {
            transform: scale(0.5);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <?php include '../includes/user_navbar.php'; ?>

    <div class="main-content max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Secure Checkout</h1>
            <p class="text-gray-500 mt-1">Complete your payment to finalize your booking</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-center shadow-sm">
                <span class="material-icons mr-2 text-red-500">error</span>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 flex gap-4">
                    <div class="bg-white p-2 rounded-full h-fit text-blue-600 shadow-sm">
                        <span class="material-icons text-xl">info</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-blue-900 text-sm uppercase mb-1">Cancellation Policy</h3>
                        <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                            <li>Free cancellation up to 24 hours before departure</li>
                            <li>50% refund for cancellations within 24 hours</li>
                            <li>No refund for no-shows</li>
                        </ul>
                    </div>
                </div>

                <form method="POST" action="" id="paymentForm">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <div class="bg-white rounded-xl shadow-md border border-gray-100 overflow-hidden mb-6">
                        <div class="border-b border-gray-100 bg-gray-50 px-6 py-4 flex items-center gap-2">
                            <span class="material-icons text-blue-600">payments</span>
                            <h3 class="text-lg font-bold text-gray-800">Select Payment Method</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                
                                <label class="cursor-pointer relative group">
                                    <input type="radio" name="payment_method" value="paymongo" class="payment-radio sr-only" checked>
                                    <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-blue-300 transition duration-200 h-full">
                                        <div class="flex items-center justify-between mb-3">
                                            <div class="flex gap-2">
                                                <span class="material-icons text-3xl text-gray-600 group-hover:text-blue-600 transition">smartphone</span>
                                                <span class="material-icons text-3xl text-gray-600 group-hover:text-blue-600 transition">credit_card</span>
                                            </div>
                                            <span class="material-icons text-blue-600 opacity-0 check-icon">check_circle</span>
                                        </div>
                                        <p class="font-bold text-gray-900">Online Payment</p>
                                        <p class="text-xs text-gray-500 mt-1">GCash, Maya, GrabPay, Cards</p>
                                    </div>
                                </label>

                                <label class="cursor-pointer relative group">
                                    <input type="radio" name="payment_method" value="cash" class="payment-radio sr-only">
                                    <div class="border-2 border-gray-200 rounded-xl p-5 hover:border-blue-300 transition duration-200 h-full">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="material-icons text-3xl text-gray-600 group-hover:text-blue-600 transition">storefront</span>
                                            <span class="material-icons text-blue-600 opacity-0 check-icon">check_circle</span>
                                        </div>
                                        <p class="font-bold text-gray-900">Pay at Terminal</p>
                                        <p class="text-xs text-gray-500 mt-1">Pay cash at the ticket booth.</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 text-xs text-gray-500 flex items-center justify-center gap-1">
                            <span class="material-icons text-sm text-green-500">lock</span> 
                            Secure payment processing powered by PayMongo.
                        </div>
                    </div>

                    <div class="mb-8">
                        <label class="flex items-start gap-3 cursor-pointer group p-4 border border-transparent rounded-lg hover:bg-gray-50 transition">
                            <div class="flex items-center h-5">
                                <input type="checkbox" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" required>
                            </div>
                            <span class="text-sm text-gray-600 group-hover:text-gray-800">
                                I verify that the information provided is correct and I agree to the <a href="policies.php" class="text-blue-600 font-bold hover:underline">Terms & Conditions</a>.
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-teal-600 hover:from-blue-700 hover:to-teal-700 text-white text-lg font-bold py-4 px-6 rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 flex items-center justify-center gap-3">
                        <span class="material-icons">lock</span>
                        <span>Pay ₱<?php echo number_format($booking['total_amount'], 2); ?></span>
                    </button>
                    
                    <div class="mt-6 text-center">
                        <a href="confirmation.php?booking_id=<?php echo $booking_id; ?>" class="text-sm font-bold text-gray-500 hover:text-gray-800 flex items-center justify-center gap-1 transition">
                            <span class="material-icons text-sm">arrow_back</span> Return to Details
                        </a>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100 sticky top-24 overflow-hidden">
                    <div class="bg-gray-900 px-6 py-5 flex justify-between items-center">
                        <h3 class="text-white font-bold text-lg">Order Summary</h3>
                        <span class="bg-white/10 text-white text-xs px-2 py-1 rounded border border-white/20">#<?php echo htmlspecialchars($booking['booking_reference']); ?></span>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 bg-blue-50 p-1.5 rounded text-blue-600">
                                <span class="material-icons text-sm">place</span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold">Route</p>
                                <p class="font-bold text-gray-800 leading-tight text-lg">
                                    <?php echo htmlspecialchars($booking['origin']); ?> 
                                    <span class="text-gray-400 text-sm px-1">to</span> 
                                    <?php echo htmlspecialchars($booking['destination']); ?>
                                </p>
                            </div>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        <div class="grid grid-cols-2 gap-y-4 gap-x-2">
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold mb-0.5">Date</p>
                                <p class="font-semibold text-sm text-gray-700"><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold mb-0.5">Time</p>
                                <p class="font-semibold text-sm text-gray-700"><?php echo date('H:i', strtotime($booking['departure_time'])); ?></p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold mb-0.5">Class</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-blue-50 text-blue-700">
                                    <?php echo htmlspecialchars($booking['class_name']); ?>
                                </span>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold mb-0.5">Passengers</p>
                                <p class="font-semibold text-sm text-gray-700"><?php echo $booking['number_of_passengers']; ?> Pax</p>
                            </div>
                        </div>
                        
                        <div class="border-t border-dashed border-gray-200 my-4"></div>
                        
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Subtotal</span>
                                <span>₱<?php echo number_format($booking['total_amount'], 2); ?></span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>Taxes & Fees</span>
                                <span>₱0.00</span>
                            </div>
                            <div class="flex justify-between items-end pt-2">
                                <span class="text-gray-800 font-bold">Total to Pay</span>
                                <span class="text-3xl font-extrabold text-blue-600">₱<?php echo number_format($booking['total_amount'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>