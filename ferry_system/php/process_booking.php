<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

if (!is_logged_in()) {
    header('Location: auth.php?tab=login');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $schedule_id = intval($_POST['schedule_id']);
    $num_passengers = intval($_POST['num_passengers']);
    $travel_date = $conn->real_escape_string($_POST['travel_date']);
    
    // Create booking
    $booking = create_booking($user_id, $schedule_id, $num_passengers, $travel_date);
    
    if ($booking['success']) {
        // Redirect to passenger details page
        header('Location: passenger_details.php?booking_id=' . $booking['booking_id']);
        exit;
    } else {
        $error = 'Failed to create booking. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Error</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <?php include '../includes/user_navbar.php'; ?>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg">
            <p><?php echo isset($error) ? htmlspecialchars($error) : 'An error occurred'; ?></p>
        </div>
        <a href="booking.php" class="mt-6 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">Back to Booking</a>
    </div>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
