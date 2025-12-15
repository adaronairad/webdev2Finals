<?php
require_once 'config.php';
require_once 'mail_sender.php';

// ===== Helper Functions =====
function to_title_case($text) {
    return ucwords(strtolower(trim($text)));
}

// ===== User Functions =====
function register_user($username, $email, $password, $full_name, $phone = '') {
    global $conn;
    
    // Check if user already exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email' OR username = '$username'");
    if ($check->num_rows > 0) {
        return ['success' => false, 'message' => 'Email or username already exists'];
    }
    
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $email, $hashed_password, $full_name, $phone);
    
    if ($stmt->execute()) {
        return ['success' => true, 'message' => 'Registration successful'];
    }
    return ['success' => false, 'message' => 'Registration failed'];
}

function login_user($email, $password) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            return ['success' => true, 'message' => 'Login successful'];
        }
    }
    return ['success' => false, 'message' => 'Invalid email or password'];
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function get_user_by_id($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function update_user_profile($user_id, $full_name, $phone, $email) {
    global $conn;
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, email = ? WHERE id = ?");
    $stmt->bind_param("sssi", $full_name, $phone, $email, $user_id);
    return $stmt->execute();
}

function change_user_password($user_id, $new_password) {
    global $conn;
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed_password, $user_id);
    return $stmt->execute();
}

// ===== Ferry Functions =====
function add_ferry($name, $capacity, $registration_number, $manufactured_year) {
    global $conn;
    $status = 'active';
    $stmt = $conn->prepare("INSERT INTO ferries (name, capacity, registration_number, status, manufactured_year) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sissi", $name, $capacity, $registration_number, $status, $manufactured_year);
    return $stmt->execute();
}

function get_all_ferries() {
    global $conn;
    return $conn->query("SELECT * FROM ferries WHERE status = 'active' ORDER BY name");
}

function get_ferry_by_id($ferry_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM ferries WHERE id = ?");
    $stmt->bind_param("i", $ferry_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ===== Route Functions =====
function add_route($route_name, $origin, $destination, $distance_km, $estimated_duration, $price) {
    global $conn;
    $status = 'active';
    $stmt = $conn->prepare("INSERT INTO routes (route_name, origin, destination, distance_km, estimated_duration_minutes, price_per_passenger, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddis", $route_name, $origin, $destination, $distance_km, $estimated_duration, $price, $status);
    return $stmt->execute();
}

function get_all_routes() {
    global $conn;
    return $conn->query("SELECT * FROM routes WHERE status = 'active' ORDER BY route_name");
}

function get_route_by_id($route_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM routes WHERE id = ?");
    $stmt->bind_param("i", $route_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ===== Schedule Functions (UPDATED to Specific Dates) =====
function add_schedule($ferry_id, $route_id, $departure_date, $departure_time, $arrival_time) {
    global $conn;
    $status = 'active';
    // Ensure your DB table 'schedules' has a 'departure_date' column
    $stmt = $conn->prepare("INSERT INTO schedules (ferry_id, route_id, departure_date, departure_time, arrival_time, status) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iissss", $ferry_id, $route_id, $departure_date, $departure_time, $arrival_time, $status);
    return $stmt->execute();
}

function get_all_schedules() {
    global $conn;
    // Updated query to join required tables and order by DATE, then TIME
    $query = "SELECT s.*, f.name as ferry_name, r.route_name, r.origin, r.destination 
              FROM schedules s 
              JOIN ferries f ON s.ferry_id = f.id 
              JOIN routes r ON s.route_id = r.id 
              WHERE s.status = 'active' 
              ORDER BY s.departure_date, s.departure_time";
    return $conn->query($query);
}

function get_schedule_by_id($schedule_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM schedules WHERE id = ?");
    $stmt->bind_param("i", $schedule_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ===== Booking Functions =====
function generate_booking_reference() {
    return 'BK' . date('YmdHis') . rand(1000, 9999);
}

function create_booking($user_id, $schedule_id, $num_passengers, $travel_date) {
    global $conn;
    
    $schedule = get_schedule_by_id($schedule_id);
    $route = get_route_by_id($schedule['route_id']);
    
    $total_amount = $route['price_per_passenger'] * $num_passengers;
    $booking_reference = generate_booking_reference();
    $booking_status = 'pending';
    $payment_status = 'unpaid';
    
    $stmt = $conn->prepare("INSERT INTO bookings (booking_reference, user_id, schedule_id, number_of_passengers, total_amount, booking_status, payment_status, travel_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siiiidss", $booking_reference, $user_id, $schedule_id, $num_passengers, $total_amount, $booking_status, $payment_status, $travel_date);
    
    if ($stmt->execute()) {
        return ['success' => true, 'booking_id' => $conn->insert_id, 'booking_reference' => $booking_reference];
    }
    return ['success' => false];
}

function get_user_bookings($user_id) {
    global $conn;
    $query = "SELECT b.*, r.origin, r.destination, r.route_name, s.departure_time, s.arrival_time, f.name as ferry_name
              FROM bookings b 
              JOIN schedules s ON b.schedule_id = s.id 
              JOIN routes r ON s.route_id = r.id 
              JOIN ferries f ON s.ferry_id = f.id 
              WHERE b.user_id = ? 
              ORDER BY b.travel_date DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

function get_booking_by_id($booking_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}


// ===== Passenger Functions =====
function add_passenger($booking_id, $full_name, $age) {
    global $conn;
    
    $email = '';
    $phone = '';
    $id_type = 'N/A';
    $id_number = 'N/A';
    $seat_number = 'TBA';
    
    $stmt = $conn->prepare("INSERT INTO passengers (booking_id, full_name, age, email, phone, id_type, id_number, seat_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Types: i = integer, s = string
    $stmt->bind_param("isisssss", $booking_id, $full_name, $age, $email, $phone, $id_type, $id_number, $seat_number);
    
    return $stmt->execute();
}

function get_booking_passengers($booking_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM passengers WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    return $stmt->get_result();
}

// ===== Payment Functions =====
function process_payment($booking_id, $amount, $payment_method) {
    global $conn;
    
    $transaction_id = 'TXN' . time();
    $status = 'success';
    
    $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("idsss", $booking_id, $amount, $payment_method, $transaction_id, $status);
    
    if ($stmt->execute()) {
        // Update booking payment status
        $payment_status = 'paid';
        $booking_status = 'confirmed';
        $update = $conn->prepare("UPDATE bookings SET payment_status = ?, booking_status = ? WHERE id = ?");
        $update->bind_param("ssi", $payment_status, $booking_status, $booking_id);
        $update->execute();

        send_booking_confirmation($booking_id);
        
        return ['success' => true, 'transaction_id' => $transaction_id];
    }
    return ['success' => false];
}

// ===== Dashboard Functions =====
function get_dashboard_stats() {
    global $conn;
    
    $total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
    $total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
    $total_revenue = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'success'")->fetch_assoc()['total'] ?? 0;
    $active_ferries = $conn->query("SELECT COUNT(*) as count FROM ferries WHERE status = 'active'")->fetch_assoc()['count'];
    
    return [
        'total_users' => $total_users,
        'total_bookings' => $total_bookings,
        'total_revenue' => $total_revenue,
        'active_ferries' => $active_ferries
    ];
}

// ===== Ticket Class Functions =====
function get_all_ticket_classes() {
    global $conn;
    return $conn->query("SELECT * FROM ticket_classes ORDER BY id");
}

function get_ticket_class_by_id($class_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM ticket_classes WHERE id = ?");
    $stmt->bind_param("i", $class_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ===== Search & Filter Functions (UPDATED) =====
function search_trips($origin, $destination, $travel_date) {
    global $conn;
    
    // FIX: Added r.estimated_duration_minutes and r.distance_km to the SELECT list
    $query = "SELECT s.*, f.name as ferry_name, r.origin, r.destination, r.route_name, r.price_per_passenger,
              r.estimated_duration_minutes, r.distance_km,
              GROUP_CONCAT(CONCAT(tc.class_name, ':', sc.available_seats) SEPARATOR '|') as seat_availability
              FROM schedules s 
              JOIN ferries f ON s.ferry_id = f.id 
              JOIN routes r ON s.route_id = r.id 
              LEFT JOIN schedule_classes sc ON s.id = sc.schedule_id
              LEFT JOIN ticket_classes tc ON sc.class_id = tc.id
              WHERE r.origin LIKE ? AND r.destination LIKE ? 
              AND s.departure_date = ? 
              AND s.status = 'active'
              GROUP BY s.id
              ORDER BY s.departure_time";
    
    $stmt = $conn->prepare($query);
    $origin_like = "%$origin%";
    $dest_like = "%$destination%";
    $stmt->bind_param("sss", $origin_like, $dest_like, $travel_date);
    $stmt->execute();
    return $stmt->get_result();
}

function get_schedule_with_classes($schedule_id) {
    global $conn;
    
    // 1. Get the main schedule details (Added route & ferry details)
    $query = "SELECT s.*, f.name as ferry_name, f.capacity, r.origin, r.destination, r.route_name, r.price_per_passenger,
              r.estimated_duration_minutes, r.distance_km
              FROM schedules s 
              JOIN ferries f ON s.ferry_id = f.id 
              JOIN routes r ON s.route_id = r.id 
              WHERE s.id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $schedule_id);
    $stmt->execute();
    $schedule = $stmt->get_result()->fetch_assoc();
    
    // 2. Get available classes for this schedule
    if ($schedule) {
        // --- FIX IS HERE: Added 'tc.price_multiplier' to the SELECT list ---
        $class_query = "SELECT sc.*, tc.class_name, tc.class_code, tc.description, tc.amenities, tc.price_multiplier 
                        FROM schedule_classes sc 
                        JOIN ticket_classes tc ON sc.class_id = tc.id 
                        WHERE sc.schedule_id = ? 
                        ORDER BY sc.class_id";
        
        $class_stmt = $conn->prepare($class_query);
        $class_stmt->bind_param("i", $schedule_id);
        $class_stmt->execute();
        $schedule['classes'] = $class_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    return $schedule;
}

// ===== Enhanced Booking Functions =====
// [CRITICAL FIX] Added FOR UPDATE lock to prevent overbooking race conditions
function create_booking_with_class($user_id, $schedule_id, $class_id, $num_passengers, $travel_date) {
    global $conn;
    
    // Start the transaction FIRST
    $conn->begin_transaction();
    
    try {
        // 1. LOCK THE ROW: Fetch current seats and lock them so no one else can read/write
        // We also fetch the price_multiplier here to ensure the price is accurate
        $stmt_lock = $conn->prepare("
            SELECT sc.available_seats, tc.price_multiplier, r.price_per_passenger 
            FROM schedule_classes sc
            JOIN ticket_classes tc ON sc.class_id = tc.id
            JOIN schedules s ON sc.schedule_id = s.id
            JOIN routes r ON s.route_id = r.id
            WHERE sc.schedule_id = ? AND sc.class_id = ? 
            FOR UPDATE
        ");
        $stmt_lock->bind_param("ii", $schedule_id, $class_id);
        $stmt_lock->execute();
        $res_lock = $stmt_lock->get_result();
        $data = $res_lock->fetch_assoc();
        $stmt_lock->close();

        if (!$data) {
            throw new Exception("Class or Schedule not found.");
        }

        // 2. Validate availability inside the lock
        if ($data['available_seats'] < $num_passengers) {
            throw new Exception("Not enough seats available. Only " . $data['available_seats'] . " left.");
        }

        // 3. Calculate exact amount
        $total_amount = $data['price_per_passenger'] * $data['price_multiplier'] * $num_passengers;
        $booking_reference = generate_booking_reference();
        $booking_status = 'pending';
        $payment_status = 'unpaid';
        
        // 4. Create the Booking
        $stmt_insert = $conn->prepare("INSERT INTO bookings (booking_reference, user_id, schedule_id, class_id, number_of_passengers, total_amount, booking_status, payment_status, travel_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("siiiidsss", $booking_reference, $user_id, $schedule_id, $class_id, $num_passengers, $total_amount, $booking_status, $payment_status, $travel_date);
        
        if (!$stmt_insert->execute()) {
            throw new Exception("Failed to create booking record: " . $stmt_insert->error);
        }
        $booking_id = $conn->insert_id;
        $stmt_insert->close();
        
        // 5. Deduct the Seats
        $update = $conn->prepare("UPDATE schedule_classes SET available_seats = available_seats - ? WHERE schedule_id = ? AND class_id = ?");
        $update->bind_param("iii", $num_passengers, $schedule_id, $class_id);
        
        if (!$update->execute()) {
            throw new Exception("Failed to update seat availability.");
        }
        $update->close();
        
        // 6. Commit the transaction (Release the lock)
        $conn->commit();
        
        return ['success' => true, 'booking_id' => $booking_id, 'booking_reference' => $booking_reference];
        
    } catch (Exception $e) {
        // Something went wrong, revert everything
        $conn->rollback();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

// [SECURITY UPDATE] Added $user_id parameter to verify ownership
function cancel_booking($booking_id, $user_id) {
    global $conn;
    
    $booking = get_booking_by_id($booking_id);
    
    // 1. Check if booking exists
    if (!$booking) {
        return ['success' => false, 'message' => 'Booking not found'];
    }

    // 2. [SECURITY CRITICAL] Verify the booking belongs to the requesting user
    if ($booking['user_id'] != $user_id) {
        // Log this attempt for security auditing
        error_log("Security Warning: User ID $user_id tried to cancel Booking ID $booking_id owned by User ID " . $booking['user_id']);
        return ['success' => false, 'message' => 'Unauthorized action. You do not own this booking.'];
    }
    
    // 3. Check status
    if ($booking['booking_status'] === 'cancelled') {
        return ['success' => false, 'message' => 'Booking is already cancelled'];
    }
    
    $conn->begin_transaction();
    
    try {
        // Update booking status
        $status = 'cancelled';
        $update = $conn->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?");
        $update->bind_param("si", $status, $booking_id);
        
        if (!$update->execute()) {
            throw new Exception("Failed to update booking status");
        }
        
        // Restore seats
        $restore = $conn->prepare("UPDATE schedule_classes SET available_seats = available_seats + ? WHERE schedule_id = ? AND class_id = ?");
        $restore->bind_param("iii", $booking['number_of_passengers'], $booking['schedule_id'], $booking['class_id']);
        
        if (!$restore->execute()) {
            throw new Exception("Failed to restore seats");
        }
        
        $conn->commit();
        return ['success' => true, 'message' => 'Booking cancelled and seats restored'];
        
    } catch (Exception $e) {
        $conn->rollback();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function get_booking_details($booking_id) {
    global $conn;
    
    // FIX: Added s.departure_time and s.arrival_time to the SELECT list
    $query = "SELECT b.*, f.name as ferry_name, r.origin, r.destination, r.route_name, tc.class_name, tc.description,
              s.departure_time, s.arrival_time,
              u.full_name as user_name, u.email as user_email, u.phone as user_phone
              FROM bookings b 
              JOIN schedules s ON b.schedule_id = s.id 
              JOIN ferries f ON s.ferry_id = f.id 
              JOIN routes r ON s.route_id = r.id 
              JOIN ticket_classes tc ON b.class_id = tc.id 
              JOIN users u ON b.user_id = u.id 
              WHERE b.id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ===== Reports Functions =====
function get_daily_report($date) {
    global $conn;
    
    $query = "SELECT 
              DATE(b.travel_date) as travel_date,
              COUNT(b.id) as total_bookings,
              SUM(b.number_of_passengers) as total_passengers,
              SUM(p.amount) as total_revenue,
              SUM(CASE WHEN b.booking_status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings
              FROM bookings b 
              LEFT JOIN payments p ON b.id = p.booking_id AND p.status = 'success'
              WHERE DATE(b.travel_date) = ?
              GROUP BY DATE(b.travel_date)";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_weekly_report($start_date, $end_date) {
    global $conn;
    
    $query = "SELECT 
              WEEK(b.travel_date) as week,
              COUNT(b.id) as total_bookings,
              SUM(b.number_of_passengers) as total_passengers,
              SUM(p.amount) as total_revenue
              FROM bookings b 
              LEFT JOIN payments p ON b.id = p.booking_id AND p.status = 'success'
              WHERE b.travel_date BETWEEN ? AND ?
              GROUP BY WEEK(b.travel_date)
              ORDER BY week";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $start_date, $end_date);
    $stmt->execute();
    return $stmt->get_result();
}

function get_monthly_report($year, $month) {
    global $conn;
    
    $query = "SELECT 
              DATE_FORMAT(b.travel_date, '%Y-%m') as month,
              COUNT(b.id) as total_bookings,
              SUM(b.number_of_passengers) as total_passengers,
              SUM(p.amount) as total_revenue,
              AVG(b.total_amount) as avg_booking_value
              FROM bookings b 
              LEFT JOIN payments p ON b.id = p.booking_id AND p.status = 'success'
              WHERE YEAR(b.travel_date) = ? AND MONTH(b.travel_date) = ?
              GROUP BY DATE_FORMAT(b.travel_date, '%Y-%m')";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $year, $month);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// ===== User Management Functions =====
function get_all_users() {
    global $conn;
    return $conn->query("SELECT id, username, email, full_name, phone, role, created_at FROM users ORDER BY created_at DESC");
}

function deactivate_user($user_id) {
    global $conn;
    $status = 'inactive';
    $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $user_id);
    return $stmt->execute();
}

function activate_user($user_id) {
    global $conn;
    $status = 'active';
    $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $user_id);
    return $stmt->execute();
}

// ===== UPDATE & DELETE FERRY FUNCTIONS =====
function update_ferry($id, $name, $capacity, $registration_number, $manufactured_year) {
    global $conn;
    $stmt = $conn->prepare("UPDATE ferries SET name = ?, capacity = ?, registration_number = ?, manufactured_year = ? WHERE id = ?");
    $stmt->bind_param("sisii", $name, $capacity, $registration_number, $manufactured_year, $id);
    return $stmt->execute();
}

function delete_ferry($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM ferries WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

// ===== UPDATE & DELETE ROUTE FUNCTIONS =====
function update_route($id, $route_name, $origin, $destination, $distance_km, $estimated_duration, $price) {
    global $conn;
    $stmt = $conn->prepare("UPDATE routes SET route_name = ?, origin = ?, destination = ?, distance_km = ?, estimated_duration_minutes = ?, price_per_passenger = ? WHERE id = ?");
    $stmt->bind_param("sssdddi", $route_name, $origin, $destination, $distance_km, $estimated_duration, $price, $id);
    return $stmt->execute();
}

function delete_route($id) {
    global $conn;
    $status = 'inactive';
    $stmt = $conn->prepare("UPDATE routes SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    return $stmt->execute();
}

// ===== UPDATE & DELETE SCHEDULE FUNCTIONS (UPDATED to Specific Dates) =====
function update_schedule($id, $ferry_id, $route_id, $departure_date, $departure_time, $arrival_time) {
    global $conn;
    $stmt = $conn->prepare("UPDATE schedules SET ferry_id = ?, route_id = ?, departure_date = ?, departure_time = ?, arrival_time = ? WHERE id = ?");
    $stmt->bind_param("iisssi", $ferry_id, $route_id, $departure_date, $departure_time, $arrival_time, $id);
    return $stmt->execute();
}

function delete_schedule($id) {
    global $conn;
    // Check for future bookings before deleting
    $check = $conn->query("SELECT id FROM bookings WHERE schedule_id = $id AND travel_date >= CURDATE() AND booking_status != 'cancelled'");
    if ($check->num_rows > 0) {
        return false; // Cannot delete, has bookings
    }
    
    // Soft delete
    $status = 'inactive';
    $stmt = $conn->prepare("UPDATE schedules SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    return $stmt->execute();
}

// ===== PAYMONGO INTEGRATION FUNCTIONS =====

function get_paymongo_keys() {
    return [
        'secret_key' => 'sk_test_tC4b48KpH8us5ER8bkLte1Az', 
        'public_key' => 'pk_test_2oLQ4V1ukhNJH6QFdjFhmmW8'
    ];
}

function create_paymongo_session($booking, $description) {
    $keys = get_paymongo_keys();
    $url = 'https://api.paymongo.com/v1/checkout_sessions';
    
    $amount_in_centavos = intval($booking['total_amount'] * 100);
    
    // URL Structure
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $base_url = "$protocol://$host/ferry_system/pages"; 
    
    // FIX 1: Removed {CHECKOUT_SESSION_ID} from the URL.
    // We will retrieve the ID from the server session instead.
    $success_url = "$base_url/payment_success.php?booking_id=" . $booking['id'];
    $cancel_url = "$base_url/checkout.php?booking_id=" . $booking['id'] . "&error=Payment cancelled";

    $data = [
        'data' => [
            'attributes' => [
                'billing' => [
                    'name' => $booking['user_name'],
                    'email' => $booking['user_email'],
                    'phone' => $booking['user_phone']
                ],
                'line_items' => [
                    [
                        'currency' => 'PHP',
                        'amount' => $amount_in_centavos,
                        'description' => $description,
                        'name' => 'Ferry Ticket (' . $booking['booking_reference'] . ')',
                        'quantity' => 1
                    ]
                ],
                'payment_method_types' => ['gcash', 'card', 'grab_pay', 'paymaya'],
                'success_url' => $success_url,
                'cancel_url' => $cancel_url,
                'description' => $description
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($keys['secret_key'])
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $result = json_decode($response, true);

    if ($http_code === 200 && isset($result['data']['attributes']['checkout_url'])) {
        // FIX 2: Save the PayMongo Session ID to your PHP Session
        // We key it by booking_id to ensure we verify the right transaction
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['paymongo_session_' . $booking['id']] = $result['data']['id'];

        return [
            'success' => true,
            'checkout_url' => $result['data']['attributes']['checkout_url']
        ];
    }

    error_log('PayMongo Error: ' . $response);
    return ['success' => false, 'message' => 'Failed to connect to payment gateway.'];
}

function verify_paymongo_payment($session_id, $booking_id) {
    global $conn;
    $keys = get_paymongo_keys();
    $url = 'https://api.paymongo.com/v1/checkout_sessions/' . $session_id;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($keys['secret_key'])
    ]);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['success' => false, 'message' => 'cURL Error: ' . $error];
    }
    
    $result = json_decode($response, true);
    
    // Check for API errors
    if (isset($result['errors'])) {
        $api_error = $result['errors'][0]['detail'] ?? 'Unknown API Error';
        return ['success' => false, 'message' => "PayMongo Error: $api_error"];
    }

    // === FIX START: Look inside the 'payments' array ===
    $payments = $result['data']['attributes']['payments'] ?? [];
    $is_paid = false;
    $payment_id = '';

    // Loop through payments to find a successful one
    foreach ($payments as $payment) {
        if (isset($payment['attributes']['status']) && $payment['attributes']['status'] === 'paid') {
            $is_paid = true;
            $payment_id = $payment['id'];
            break;
        }
    }

    if ($is_paid) {
        $amount = ($result['data']['attributes']['line_items'][0]['amount'] ?? 0) / 100;
        $method = 'paymongo_checkout'; // You can also grab this from $payment['attributes']['source']['type']
        
        // Prevent duplicate entries
        $check = $conn->query("SELECT id FROM payments WHERE transaction_id = '$payment_id'");
        if ($check->num_rows == 0) {
            $status = 'success';
            $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("idsss", $booking_id, $amount, $method, $payment_id, $status);
            $stmt->execute();
            
            // Update booking status
            $update = $conn->prepare("UPDATE bookings SET payment_status = 'paid', booking_status = 'confirmed' WHERE id = ?");
            $update->bind_param("i", $booking_id);
            $update->execute();

            send_booking_confirmation($booking_id);
        }
        
        return ['success' => true, 'transaction_id' => $payment_id];
    }
    // === FIX END ===
    
    return ['success' => false, 'message' => 'Payment not found or not completed yet.'];
}
function get_active_ports() {
    global $conn;
    $ports = [];
    
    // Get unique origins
    $q1 = $conn->query("SELECT DISTINCT origin FROM routes WHERE status = 'active'");
    while($r = $q1->fetch_assoc()) {
        $ports[] = $r['origin'];
    }
    
    // Get unique destinations
    $q2 = $conn->query("SELECT DISTINCT destination FROM routes WHERE status = 'active'");
    while($r = $q2->fetch_assoc()) {
        $ports[] = $r['destination'];
    }
    
    // Remove duplicates and sort alphabetically
    $ports = array_unique($ports);
    sort($ports);
    
    return $ports;
}

// ===== CSRF Security Functions =====

function generate_csrf_token() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// [LOGIC FIX] Handle Cash Reservations (Pending Payment)
function confirm_cash_reservation($booking_id) {
    global $conn;
    
    $txn_ref = 'CASH-' . strtoupper(bin2hex(random_bytes(4)));

    // We do NOT create a record in the 'payments' table yet because no money was exchanged.
    $stmt = $conn->prepare("UPDATE bookings SET booking_status = 'pending', payment_status = 'unpaid' WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    
    if ($stmt->execute()) {
        // send_reservation_email($booking_id); 
        return ['success' => true, 'transaction_id' => $txn_ref];
    }
    
    return ['success' => false, 'message' => 'Database error'];
}
?>