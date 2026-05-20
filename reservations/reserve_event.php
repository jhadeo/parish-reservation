<?php
session_start();
require_once '../connect.php';
require_once '../payment/reservation-mailer.php'; // Add this line to include the mailer class

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve data from session
$userID = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$dp = isset($_SESSION['dp_amount']) ? (float)$_SESSION['dp_amount'] : 0.0;
$eventName = isset($_SESSION['event_name']) ? $_SESSION['event_name'] : 'N/A';
$eventDate = isset($_SESSION['event_date']) ? $_SESSION['event_date'] : null;
$eventTime = isset($_SESSION['event_time']) ? $_SESSION['event_time'] : null;
$attendees = isset($_SESSION['attendees']) ? (int)$_SESSION['attendees'] : 0;
$notes = isset($_SESSION['notes']) ? $_SESSION['notes'] : 'No notes provided';
$eventID = isset($_SESSION['event_id']) ? $_SESSION['event_id'] : null;
$referenceNumber = isset($_GET['reference']) ? $_GET['reference'] : null;
$paymentType = isset($_GET['type']) ? $_GET['type'] : null;
$fullName = isset($_SESSION['fullName']) ? $_SESSION['fullName'] : 'N/A';

// Check required data
if (!$userID || !$referenceNumber) {
    die("Required data missing.");
}

// Get user's email from database
$userEmail = $_SESSION['userEmail'];

// Use a transaction for multiple related queries
$conn->begin_transaction();

try {
    // Insert payment data
    $sql = "INSERT INTO payments (paymentType, amount, reference_number, userID) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sdsi", $paymentType, $dp, $referenceNumber, $userID);
    if (!$stmt->execute()) {
        throw new Exception("Error inserting data into payments table: " . $stmt->error);
    }

    // Get the inserted payment ID
    $paymentID = $conn->insert_id;

    // Insert reservation data
    $sql = "INSERT INTO reservations (eventID, reserveuserID, number_of_attendees, additional_notes, paymentID, eventDate, eventTime)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiissss", $eventID, $userID, $attendees, $notes, $paymentID, $eventDate, $eventTime);
    if (!$stmt->execute()) {
        throw new Exception("Error inserting data into reservations table: " . $stmt->error);
    }

    // Prepare reservation data for email
    $reservationData = [
        'fullname' => $fullName,
        'event_name' => $eventName,
        'event_date' => $eventDate,
        'event_time' => $eventTime,
        'attendees' => $attendees,
        'notes' => $notes,
        'dp' => $dp,
        'reference_number' => $referenceNumber,
        'payment_method' => $paymentType
    ];

    // Send confirmation email if we have the user's email
    if ($userEmail) {
        $mailer = new ReservationMailer();
        $emailSent = $mailer->sendConfirmation($userEmail, $reservationData);

        if (!$emailSent) {
            $conn->rollback();
            echo $e->getMessage();
            die('
                <html lang="en">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                    <title>Error!</title>
                    <meta http-equiv="refresh" content="5;url=reservation_page_url_here">
                </head>
                <body>
                    <p>Failed to send confirmation email to: ' . $userEmail . '</p>
                    <p>You will be redirected back to the reservation page in 5 seconds.</p>
                </body>
                </html>
            ');
        }
    }

    // Commit the transaction
    $conn->commit();
    echo '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reservation Success</title>
        <!-- Redirect to the dashboard after 5 seconds -->
        <meta http-equiv="refresh" content="3;url=../user/dashboard.php">
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <style>
            body {
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                background: linear-gradient(135deg, #6a11cb, #2575fc);
                font-family: Arial, sans-serif;
                color: #fff;
                text-align: center;
            }
            .message-box {
                padding: 2rem;
                border-radius: 12px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                animation: fadeIn 0.5s ease-out;
            }
            .message-box h1 {
                font-size: 2rem;
                margin: 0.5rem 0;
            }
            .message-box .icon {
                font-size: 3rem;
                color: #34eb98;
                margin-bottom: 0.5rem;
            }
            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: scale(0.9);
                }
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }
        </style>
    </head>
    <body>
        <div class="message-box">
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Reservation Successfully Created!</h1>
            <p>You will be redirected to your dashboard in 5 seconds...</p>
        </div>
    </body>
    </html>
    ';
} catch (Exception $e) {
    // Roll back the transaction on error
    $conn->rollback();
    echo $e->getMessage();
} finally {
    // Close the statement and connection
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
