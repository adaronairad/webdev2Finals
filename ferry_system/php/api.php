<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    $action = $_GET['action'];
    
    switch ($action) {
        case 'get_schedules':
            $route_id = intval($_POST['route_id']);
            $schedules = $conn->query("
                SELECT s.*, f.name as ferry_name 
                FROM schedules s 
                JOIN ferries f ON s.ferry_id = f.id 
                WHERE s.route_id = $route_id AND s.status = 'active'
                ORDER BY s.day_of_week, s.departure_time
            ");
            
            $result = [];
            if ($schedules && $schedules->num_rows > 0) {
                while ($schedule = $schedules->fetch_assoc()) {
                    $result[] = $schedule;
                }
            }
            echo json_encode($result);
            break;
            
        case 'check_availability':
            $schedule_id = intval($_POST['schedule_id']);
            $travel_date = $conn->real_escape_string($_POST['travel_date']);
            $num_passengers = intval($_POST['num_passengers']);
            
            // Get ferry capacity
            $schedule = $conn->query("
                SELECT s.ferry_id, f.capacity 
                FROM schedules s 
                JOIN ferries f ON s.ferry_id = f.id 
                WHERE s.id = $schedule_id
            ")->fetch_assoc();
            
            // Get booked passengers for this date
            $booked = $conn->query("
                SELECT SUM(b.number_of_passengers) as total 
                FROM bookings b 
                WHERE b.schedule_id = $schedule_id 
                AND b.travel_date = '$travel_date' 
                AND b.booking_status != 'cancelled'
            ")->fetch_assoc();
            
            $available = $schedule['capacity'] - ($booked['total'] ?? 0);
            
            echo json_encode([
                'available' => $available,
                'requested' => $num_passengers,
                'can_book' => $available >= $num_passengers
            ]);
            break;
    }
}
?>
