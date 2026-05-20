<?php
session_start();
require_once '../connect.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and retrieve the form data
    $eventType = htmlspecialchars(trim($_POST['event_type']));
    $eventDate = htmlspecialchars(trim($_POST['event_date']));
    $eventTime = htmlspecialchars(trim($_POST['event_time']));
    $attendees = htmlspecialchars(trim($_POST['attendees']));
    $notes = htmlspecialchars(trim($_POST['notes']));

    // Validate required fields
    if (empty($eventType) || empty($eventDate) || empty($eventTime) || empty($attendees)) {
        echo "All fields except 'Additional Notes' are required.";
        exit();
    }

    // Validate attendees - ensure it's a number and greater than 0
    if (!is_numeric($attendees) || $attendees <= 0) {
        echo "Please enter a valid number of attendees.";
        exit();
    }

    // Convert event_date and event_time to a consistent format (if necessary)
    $eventDate = date('Y-m-d', strtotime($eventDate)); // Normalize date
    $eventTime = date('H:i', strtotime($eventTime)); // Normalize time to 24-hour format

    // Store the reservation data in session variables
    $_SESSION['event_id'] = $eventType;
    $_SESSION['event_date'] = $eventDate;
    $_SESSION['event_time'] = $eventTime;
    $_SESSION['attendees'] = $attendees;
    $_SESSION['notes'] = $notes;

    // Fetch the downpayment amount based on the event type
    $dp = 0;  // Default if no downpayment is found
    if (isset($_SESSION['event_id'])) {
        $sql = "SELECT downpayment_amount FROM event WHERE eventID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $eventType);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $dp = $user['downpayment_amount'];
            $_SESSION['dp_amount'] = $dp;  // Store downpayment amount in session
        }
        $stmt->close();
    }

    // Fetch event name based on event type
    if (isset($_SESSION['event_id'])) {
        $sql = "SELECT eventName FROM event WHERE eventID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $eventType);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $eventName = $user['eventName'];
            $_SESSION['event_name'] = $eventName;  // Store event name in session
        }
        $stmt->close();
    }

    // Fetch user full name if logged in
    $fullName = "Guest";  // Default if no user is logged in
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $sql = "SELECT CONCAT(userFirstName, ' ', userLastName) AS fullName FROM users WHERE userID = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $fullName = $user['fullName'];
            $_SESSION['fullName'] = $fullName;  // Store full name in session
        }
        $stmt->close();
    }

    // Optionally, redirect to a confirmation page or display a success message
    header("Location: ../payment/payment-page.php");  // Redirect to payment page
    exit();
} else {
    echo "Invalid request method.";
    exit();
}
?>
