<?php
session_start();  // Start the session to access session variables


require_once('../../connect.php');
// Check if the user is logged in (i.e., the session variable 'user_id' is set)
if (!isset($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header('Location: ../login.php');
    exit();
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get current user's upcoming reservations
$userId = $_SESSION['user_id'];
$query = "SELECT r.*, e.eventName, p.amount, p.paymentType, p.paymentFull 
          FROM reservations r
          JOIN event e ON r.eventID = e.eventID 
          JOIN payments p ON r.paymentID = p.paymentID
          WHERE r.reserveUserID = ? 
          AND r.eventDate >= CURDATE()
          ORDER BY r.eventDate ASC, r.eventTime ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Upcoming Reservations</title>
    <link rel="icon" type="image/x-icon" href="../../assets/favicon.ico">
    <link rel="stylesheet" href="view.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>

<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="../../assets/parishlogo.png" alt="Church Logo" class="logo">
        </div>
        <nav>
            <a href="../dashboard.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href ="../../reservations/bookservice.php" class="menu-item">
                <i class="fas fa-calendar"></i>
                <span>Book a Reservation</span>
            </a>
            <a href="../view-reservations/view-reservations.php" class="menu-item">
                <i class="fas fa-dollar-sign"></i>
                <span>View Reservations</span>
            </a>
            <a href="../profile/profile.php" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </nav>
        <a href="../../accounts/logout.php" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log out</span>
        </a>
    </div>

    <main class="main-content">
        <h1 class="dashboard-title">View Upcoming Reservations</h1>

        <div class="reservation-list">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $reservationID = htmlspecialchars($row['reservationID']);
                    $eventName = htmlspecialchars($row['eventName']);
                    $eventDateRaw = htmlspecialchars($row['eventDate']); // Original date
                    $eventDateFormatted = date("F d, Y", strtotime($eventDateRaw)); // Format to Month, dd, yyyy
                    $eventTime24 = htmlspecialchars($row['eventTime']); // Original 24-hour time
                    $eventTime12 = date("h:i A", strtotime($eventTime24)); // Convert to 12-hour format
                    $attendees = htmlspecialchars($row['number_of_attendees']);
                    $note = htmlspecialchars($row['additional_notes']);
                    $eventStatus = htmlspecialchars($row['reservationstatus']);
                    $paymentType = htmlspecialchars($row['paymentType']);
                    $paymentStatus = htmlspecialchars($row['paymentFull']);

                    if ($paymentStatus == '0') $paymentStatus = 'Paid Downpayment';
                    if ($paymentStatus == '1') $paymentStatus = 'Paid in Full';

                    echo "
        <section class='reservation-card'>
            <div class='reservation-info'>
                <h3>$eventName</h3>
                <p><strong>Date:</strong> $eventDateFormatted</p>
                <p><strong>Time:</strong> $eventTime12</p>
                <p><strong>Attendees:</strong> $attendees Attendees</p>
                <p><strong>Note:</strong> $note</p>
                <p><strong>Payment Method:</strong> $paymentType</p>
            </div>

            <div class='status-section'>
                <p><strong>Event Status:</strong> <span id='event-status-$reservationID'>$eventStatus</span></p>
            </div>

            <div class='status-section'>
                <p><strong>Payment Status:</strong> <span id='payment-status-$reservationID'>$paymentStatus</span></p>
            </div>
        </section>
        ";
                }
            } else {
                echo "<p>No upcoming reservations found.</p>";
            }
            ?>

        </div>
    </main>


</body>

</html>