<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['isAdmin'] != 1) {
    // Redirect to login or access denied page
    header("Location: ../login.php");
    exit;
}

require_once('../connect.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch reservations
$query = "
SELECT r.*, r.reservationID, r.number_of_attendees, r.additional_notes, r.reservationstatus,
       e.eventName, p.paymentFull, p.paymentType,
       CONCAT(u.userFirstName, ' ', u.userLastName) AS fullName,
       u.phoneNo
FROM reservations r
JOIN event e ON r.eventID = e.eventID
JOIN payments p ON r.paymentID = p.paymentID
JOIN users u ON r.reserveUserID = u.userID
WHERE 
    (r.reservationstatus = 'finished' AND p.paymentFull = 0)
    OR
    (
        (r.reservationstatus = 'reserved' OR r.reservationstatus = 'ongoing')
        AND p.paymentFull = 1
    )
        OR
        (
        (r.reservationstatus = 'reserved' OR r.reservationstatus = 'ongoing')
        AND p.paymentFull = 0
    )
ORDER BY r.eventDate ASC, r.eventTime ASC;
";

$stmt = $conn->prepare($query);

if (!$stmt->execute()) {
    die("Query failed: " . $stmt->error);
}

$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Upcoming Reservations</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
    <link rel="stylesheet" href="admin-manage.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

</head>

<body>
    <div class="sidebar">
        <div class="logo-container">
            <img src="../assets/parishlogo.png" alt="Church Logo" class="logo">
        </div>
        <nav>
            <a href="dashboard.php" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="admin-manage.php" class="menu-item">
                <i class="fas fa-calendar"></i>
                <span>Manage Reservations</span>
            </a>
            <a href="reports/reports.php" class="menu-item">
                <i class="fas fa-dollar-sign"></i>
                <span>Reports</span>
            </a>
            <a href="PALINK NALANGS" class="menu-item">
                <i class="fas fa-bullhorn"></i>
                <span>Create Announcement</span>
            </a>
            <a href="profile/profile.php" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
            <a href="announcements/announcements.php" class="menu-item">
                <i class="fas fa-bullhorn"></i>
                <span>Manage Announcements</span>
            </a>
        </nav>
        <a href="../accounts/logout.php" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log out</span>
        </a>
    </div>

    <main class="main-content">
        <h1 class="dashboard-title">Manage Upcoming Reservations</h1>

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
                    $phoneNo = htmlspecialchars($row['phoneNo']);
                    $fullName = htmlspecialchars($row['fullName']);
                    if ($paymentStatus == '0') $paymentStatus = 'Paid Downpayment';
                    if ($paymentStatus == '1') $paymentStatus = 'Paid in Full';

                    echo "
        <section class='reservation-card'>
            <div class='reservation-info'>
                <h3>$eventName</h3>
                <p><strong>Contact Person:</strong> $fullName</p>
                <p><strong>Contact Person's Number:</strong> $phoneNo</p>
                <p><strong>Date:</strong> $eventDateFormatted</p>
                <p><strong>Time:</strong> $eventTime12</p>
                <p><strong>Attendees:</strong> $attendees Attendees</p>
                <p><strong>Note:</strong> $note</p>
                <p><strong>Payment Method:</strong> $paymentType</p>
            </div>

            <div class='status-section'>
                <p><strong>Event Status:</strong> <span id='event-status-$reservationID'>$eventStatus</span></p>
                <button class='edit-status-btn' onclick='openEventStatusModal($reservationID)'>Edit Event Status</button>
            </div>

            <div class='status-section'>
                <p><strong>Payment Status:</strong> <span id='payment-status-$reservationID'>$paymentStatus</span></p>
                <button class='edit-status-btn' onclick='openPaymentStatusModal($reservationID)'>Edit Payment Status</button>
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

    <div id="event-status-modal" class="modal">
        <div class="modal-content">
            <h2>Edit Event Status</h2>
            <form id="event-status-form">
                <label><input type="radio" name="event-status" value="reserved"> Scheduled</label><br>
                <label><input type="radio" name="event-status" value="ongoing"> Ongoing</label><br>
                <label><input type="radio" name="event-status" value="finished"> Finished</label><br>
                <label><input type="radio" name="event-status" value="cancelled"> Cancelled</label><br>
                <button type="button" onclick="updateEventStatus()">Submit</button>
            </form>
            <button class="close-btn" onclick="closeEventStatusModal()">Close</button>
        </div>
    </div>

    <div id="payment-status-modal" class="modal">
        <div class="modal-content">
            <h2>Edit Payment Status</h2>
            <form id="payment-status-form">
                <label><input type="radio" name="payment-status" value="Not Paid"> Not Paid</label><br>
                <label><input type="radio" name="payment-status" value="Downpayment"> Downpayment</label><br>
                <label><input type="radio" name="payment-status" value="Fully Paid"> Fully Paid</label><br>
                <button type="button" onclick="updatePaymentStatus()">Submit</button>
            </form>
            <button class="close-btn" onclick="closePaymentStatusModal()">Close</button>
        </div>
    </div>


    <script src="admin-manage.js"></script>
</body>

</html>