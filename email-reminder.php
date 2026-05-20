<?php
// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Include necessary files
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'connect.php'; // This gives us $conn from your connection file
require_once __DIR__ . '/config.php';

// Add error logging
$logFile = __DIR__ . '/reminder_log.txt';
function logMessage($message)
{
    global $logFile;
    file_put_contents($logFile, date('Y-m-d H:i:s') . " - $message\n", FILE_APPEND);
}

try {
    logMessage("Script started");

    // Get today's reservations with user and event details
    $query = "SELECT r.*, u.userEmail, u.userFirstName, u.userLastName, e.eventName 
              FROM reservations r
              INNER JOIN users u ON r.reserveUserID = u.userID
              INNER JOIN event e ON r.eventID = e.eventID
              WHERE DATE(r.eventDate) = CURDATE()
              AND (r.reservationstatus = 'reserved' OR r.reservationstatus = 'ongoing')";

    logMessage("Executing query");
    $result = $conn->query($query);

    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $reservations = $result->fetch_all(MYSQLI_ASSOC);
    logMessage("Found " . count($reservations) . " reservations for today");

    // Configure PHPMailer
    $mail = new PHPMailer(true);

    // Server settings
    $mail->isSMTP();
    $mail->Host       = $mailConfig['host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $mailConfig['username'];
    $mail->Password   = $mailConfig['password'];
    $mail->SMTPSecure = $mailConfig['encryption'];
    $mail->Port       = $mailConfig['port'];
    $mail->setFrom($mailConfig['from_address'], $mailConfig['from_name']);

    // Send reminder for each reservation
    foreach ($reservations as $reservation) {
        try {
            logMessage("Preparing email for: " . $reservation['userEmail']);

            $mail->addAddress($reservation['userEmail']);

            // Email subject
            $mail->Subject = "Reminder: {$reservation['eventName']} Today";

            // Email body
            $body = "Dear {$reservation['userFirstName']} {$reservation['userLastName']},\n\n";
            $body .= "This is a friendly reminder of your scheduled event at our parish:\n\n";
            $body .= "Event Details:\n";
            $body .= "------------------------------\n";
            $body .= "🌟 Event: {$reservation['eventName']}\n";
            $body .= "📅 Date: " . date('F d, Y', strtotime($reservation['eventDate'])) . "\n";
            $body .= "⏰ Time: " . date('h:i A', strtotime($reservation['eventTime'])) . "\n";
            $body .= "👥 Number of Attendees: {$reservation['number_of_attendees']}\n";

            if (!empty($reservation['additional_notes'])) {
                $body .= "📝 Additional Notes: {$reservation['additional_notes']}\n";
            }

            $body .= "------------------------------\n\n";
            $body .= "Please arrive at least 15 minutes before your scheduled time.\n\n";
            $body .= "If you need to make any changes to your reservation, please contact us as soon as possible.\n\n";
            $body .= "We look forward to welcoming you!\n\n";
            $body .= "Best regards,\n";
            $body .= "Inang Laging Saklolo Parish";


            $mail->Body = $body;

            // Send email
            $mail->send();
            logMessage("Email sent successfully to: " . $reservation['userEmail']);
            echo("Email sent, use cron job next time!");
            // Clear recipient for next iteration
            $mail->clearAddresses();
        } catch (Exception $e) {
            logMessage("Failed to send email to {$reservation['userEmail']}: " . $mail->ErrorInfo);
        }
    }
    echo("No emails to send, going back to home!");
    echo('<meta http-equiv="refresh" content="1;url=index.html">');
    logMessage("Script completed successfully");
} catch (Exception $e) {
    logMessage("Error: " . $e->getMessage());
    echo "Error: " . $e->getMessage() . "\n";
}
