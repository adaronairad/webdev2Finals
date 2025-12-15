<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Adjust these paths if your folder structure is different
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';
require_once __DIR__ . '/functions.php';

function send_booking_confirmation($booking_id) {
    // Get booking details
    $booking = get_booking_details($booking_id);
    
    if (!$booking) {
        error_log("Email Error: Booking ID $booking_id not found.");
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        // =================================================
        // GMAIL SMTP SETTINGS
        // =================================================
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'adaronairad@gmail.com';
        $mail->Password   = 'tcqm azfx mqbi ktfo';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Standard encryption for Gmail
        $mail->Port       = 587;

        // Sender Info
        $mail->setFrom('no-reply@byahisla.com', 'ByahIsla Ferry Booking');
        $mail->addAddress($booking['user_email'], $booking['user_name']);

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = 'Booking Confirmed: #' . $booking['booking_reference'];
        
        // Professional HTML Template
        $template = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;'>
            <div style='background-color: #2563eb; padding: 20px; text-align: center; color: white;'>
                <h2 style='margin:0;'>Booking Confirmed</h2>
                <p style='margin: 5px 0 0 0;'>Ref: {$booking['booking_reference']}</p>
            </div>
            <div style='padding: 20px; background-color: #ffffff;'>
                <p>Hi <strong>{$booking['user_name']}</strong>,</p>
                <p>Your trip is confirmed! Here are your travel details:</p>
                
                <table style='width: 100%; border-collapse: collapse; margin-top: 20px;'>
                    <tr style='background-color: #f3f4f6;'>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'><strong>Route</strong></td>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'>{$booking['origin']} &rarr; {$booking['destination']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'><strong>Date</strong></td>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'>" . date('F d, Y', strtotime($booking['travel_date'])) . "</td>
                    </tr>
                    <tr style='background-color: #f3f4f6;'>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'><strong>Time</strong></td>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'>" . date('h:i A', strtotime($booking['departure_time'])) . "</td>
                    </tr>
                    <tr>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'><strong>Vessel</strong></td>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'>{$booking['ferry_name']} ({$booking['class_name']})</td>
                    </tr>
                    <tr style='background-color: #f3f4f6;'>
                        <td style='padding: 10px; border: 1px solid #e5e7eb;'><strong>Total Paid</strong></td>
                        <td style='padding: 10px; border: 1px solid #e5e7eb; color: #16a34a; font-weight: bold;'>₱" . number_format($booking['total_amount'], 2) . "</td>
                    </tr>
                </table>

                <div style='text-align: center; margin-top: 30px;'>
                    <a href='http://localhost/ferry_system/pages/my_bookings.php' style='background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; font-weight: bold;'>View Booking</a>
                </div>
            </div>
        </div>";

        $mail->Body = $template;
        $mail->AltBody = "Booking Confirmed. Ref: {$booking['booking_reference']}. Route: {$booking['origin']} to {$booking['destination']}.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Log the error to your PHP error log so you can debug it if it fails
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}
?>