<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

// Redirect to login if not logged in
if (!is_logged_in()) {
    header('Location: auth.php?tab=login');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle cancellation
// Handle cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
    // [Security] Verify CSRF Token
    if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
        $error = 'Security check failed. Please refresh the page.';
    } else {
        $booking_id = intval($_POST['booking_id']);
        $user_id = $_SESSION['user_id']; // Get the logged-in user's ID
        
        // Pass both IDs to the function
        $result = cancel_booking($booking_id, $user_id);
        
        if ($result['success']) {
            $message = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

$bookings = get_user_bookings($user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - ByahIsla</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .main-content { flex: 1; }
        .modal-enter { opacity: 0; transform: scale(0.95); }
        .modal-enter-active { opacity: 1; transform: scale(1); transition: opacity 0.3s ease, transform 0.3s ease; }
    </style>
</head>
<body class="bg-gray-50 font-sans text-gray-800">
    <?php include '../includes/user_navbar.php'; ?>

    <div class="main-content max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pt-24">
        
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">My Bookings</h1>
                <p class="text-gray-500 mt-1">Manage your upcoming and past ferry trips</p>
            </div>
            <a href="booking.php" class="hidden md:flex bg-blue-600 text-white px-6 py-2.5 rounded-lg font-bold hover:bg-blue-700 transition items-center gap-2 shadow-md">
                <span class="material-icons text-sm">add</span> Book New Trip
            </a>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded-r-lg mb-6 flex items-center shadow-sm">
                <span class="material-icons mr-2">check_circle</span>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded-r-lg mb-6 flex items-center shadow-sm">
                <span class="material-icons mr-2">error</span>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($bookings && $bookings->num_rows > 0): ?>
            <div class="grid grid-cols-1 gap-6">
                <?php while($booking = $bookings->fetch_assoc()): ?>
                    <?php 
                        $is_cancelled = $booking['booking_status'] === 'cancelled';
                        $status_color = $booking['booking_status'] === 'confirmed' ? 'green' : ($is_cancelled ? 'gray' : 'yellow');
                        $payment_color = $booking['payment_status'] === 'paid' ? 'green' : ($booking['payment_status'] === 'refunded' ? 'blue' : 'orange');
                    ?>
                    
                    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition-all duration-300 <?php echo $is_cancelled ? 'opacity-75 grayscale' : ''; ?>">
                        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-2 rounded-lg border border-gray-200 shadow-sm">
                                    <span class="material-icons text-blue-600">confirmation_number</span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Reference ID</p>
                                    <p class="font-mono font-bold text-gray-800 text-lg"><?php echo htmlspecialchars($booking['booking_reference']); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-<?php echo $payment_color; ?>-100 text-<?php echo $payment_color; ?>-700 uppercase tracking-wide">
                                    <span class="w-2 h-2 rounded-full bg-<?php echo $payment_color; ?>-500 mr-2"></span>
                                    <?php echo $booking['payment_status']; ?>
                                </span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-<?php echo $status_color; ?>-100 text-<?php echo $status_color; ?>-700 uppercase tracking-wide">
                                    <?php echo $booking['booking_status']; ?>
                                </span>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                                <div class="lg:col-span-2 space-y-4">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 text-xl font-bold text-gray-800">
                                        <span class="text-blue-700"><?php echo htmlspecialchars($booking['origin']); ?></span>
                                        <span class="material-icons text-gray-300 transform rotate-90 sm:rotate-0">arrow_forward</span>
                                        <span class="text-teal-700"><?php echo htmlspecialchars($booking['destination']); ?></span>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                                        <div class="flex items-start gap-3">
                                            <span class="material-icons text-gray-400 text-sm mt-1">event</span>
                                            <div>
                                                <p class="text-xs text-gray-500 font-bold uppercase">Travel Date</p>
                                                <p class="font-semibold text-gray-800"><?php echo date('M d, Y', strtotime($booking['travel_date'])); ?></p>
                                            </div>
                                        </div>
                                        <div class="flex items-start gap-3">
                                            <span class="material-icons text-gray-400 text-sm mt-1">schedule</span>
                                            <div>
                                                <p class="text-xs text-gray-500 font-bold uppercase">Time</p>
                                                <p class="font-semibold text-gray-800">
                                                    <?php echo date('H:i', strtotime($booking['departure_time'])); ?>
                                                    <span class="text-gray-400 text-xs font-normal">to</span>
                                                    <?php echo date('H:i', strtotime($booking['arrival_time'])); ?>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-start gap-3">
                                            <span class="material-icons text-gray-400 text-sm mt-1">directions_boat</span>
                                            <div>
                                                <p class="text-xs text-gray-500 font-bold uppercase">Ferry</p>
                                                <p class="font-semibold text-gray-800"><?php echo htmlspecialchars($booking['ferry_name']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-between border-t lg:border-t-0 lg:border-l border-gray-100 pt-6 lg:pt-0 lg:pl-8">
                                    <div class="mb-4">
                                        <p class="text-xs text-gray-500 font-bold uppercase text-right">Total Amount</p>
                                        <p class="text-3xl font-extrabold text-gray-900 text-right">
                                            <span class="text-lg text-gray-400 font-medium">₱</span><?php echo number_format($booking['total_amount'], 2); ?>
                                        </p>
                                        <p class="text-xs text-gray-400 text-right mt-1"><?php echo $booking['number_of_passengers']; ?> Passenger(s)</p>
                                    </div>

                                    <div class="flex flex-col gap-2">
                                        <?php if ($booking['payment_status'] === 'unpaid' && !$is_cancelled): ?>
                                            <a href="checkout.php?booking_id=<?php echo $booking['id']; ?>" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white px-4 py-2 rounded-lg hover:from-green-700 hover:to-emerald-700 transition text-sm font-bold text-center shadow-md flex justify-center items-center gap-2">
                                                <span class="material-icons text-sm">payment</span> Pay Now
                                            </a>
                                        <?php endif; ?>

                                        <div class="flex gap-2">
                                            <a href="confirmation.php?booking_id=<?php echo $booking['id']; ?>" class="flex-1 bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition text-sm font-bold text-center">
                                                Details
                                            </a>
                                            
                                            <?php if (($booking['booking_status'] === 'pending' || $booking['booking_status'] === 'confirmed') && !$is_cancelled): ?>
                                                <button onclick="openCancelModal(<?php echo $booking['id']; ?>)" class="flex-1 bg-white border border-red-200 text-red-600 px-4 py-2 rounded-lg hover:bg-red-50 transition text-sm font-bold text-center">
                                                    Cancel
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-12 text-center">
                <div class="bg-blue-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="material-icons text-blue-500 text-4xl">confirmation_number</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No Bookings Found</h3>
                <p class="text-gray-500 max-w-sm mx-auto mb-8">You haven't made any ferry bookings yet. Start your journey by searching for available trips.</p>
                <a href="booking.php" class="inline-flex bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg items-center gap-2">
                    <span class="material-icons">search</span> Find a Trip
                </a>
            </div>
        <?php endif; ?>
    </div>

    <div id="cancelModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity backdrop-blur-sm" onclick="closeCancelModal()"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-200">
                    <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <span class="material-icons text-red-600">warning</span>
                            </div>
                            <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                                <h3 class="text-lg font-bold leading-6 text-gray-900" id="modal-title">Cancel Booking</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Are you sure you want to cancel this booking? This action cannot be undone.
                                    </p>
                                    <div class="mt-3 bg-red-50 p-3 rounded-lg border border-red-100">
                                        <p class="text-xs text-red-700 flex items-center gap-1">
                                            <span class="material-icons text-xs">info</span> 
                                            Refunds are subject to our <a href="policies.php" class="underline font-bold">cancellation policy</a>.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2">
                        <form method="POST" action="my_bookings.php" class="w-full sm:w-auto">
                            <input type="hidden" name="action" value="cancel">
                            <input type="hidden" name="booking_id" id="modalBookingId" value="">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 sm:w-auto transition">
                                Yes, Cancel Booking
                            </button>
                        </form>
                        <button type="button" onclick="closeCancelModal()" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-bold text-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition">
                            Keep Booking
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>

    <script>
        function openCancelModal(bookingId) {
            document.getElementById('modalBookingId').value = bookingId;
            document.getElementById('cancelModal').classList.remove('hidden');
        }

        function closeCancelModal() {
            document.getElementById('cancelModal').classList.add('hidden');
        }
        
        document.onkeydown = function(evt) {
            evt = evt || window.event;
            if (evt.keyCode == 27) {
                closeCancelModal();
            }
        };
    </script>
</body>
</html>