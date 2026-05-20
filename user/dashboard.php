<?php
session_start();  // Start the session to access session variables

if (!isset($_SESSION['user_id'])) {
    // Redirect to the login page if not logged in
    header("Location: ../login.php");
    exit;
}
require_once('../connect.php');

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
    <title>User Dashboard</title>
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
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
            <a href ="../reservations/bookservice.php" class="menu-item">
                <i class="fas fa-calendar"></i>
                <span>Book a Reservation</span>
            </a>
            <a href="view-reservations/view-reservations.php" class="menu-item">
                <i class="fas fa-dollar-sign"></i>
                <span>View Reservations</span>
            </a>
            <a href="profile/profile.php" class="menu-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
        </nav>
        <a href="../accounts/logout.php" class="menu-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Log out</span>
        </a>
    </div>

    <div class="main-content">
        <h1 class="dashboard-title">My Dashboard</h1>
        <div class="action-card-container">
            <a href="../reservations/bookservice.php" class="quick-actions">
                <div class="action-card">
                    <i class="fas fa-calendar"></i>
                    <span>Book a service</span>
                </div>
            </a>

            <a href="view-reservations/view-reservations.php" class="quick-actions">
                <div class="action-card">
                    <i class="fa fa-eye"></i>
                    <span>View my reservations</span>
                </div>
            </a>

            <a href="profile/profile.php" class="quick-actions">
                <div class="action-card">
                    <i class="fas fa-user"></i>
                    <span>Check your profile</span>
                </div>
            </a>
        </div>
        <div class="reservations-section">
            <h2>My Upcoming Reservations</h2>
            <?php if ($result->num_rows > 0): ?>
                <div class="reservation-cards">
                    <?php while ($row = $result->fetch_assoc()):
                        // Convert the time to a timestamp for easier formatting
                        $eventTime = strtotime($row['eventTime']);
                        // Format the time in 12-hour format with AM/PM
                        $formattedTime = date('g:i A', $eventTime);
                    ?>
                        <div class="reservation-card">
                            <div class="event-type">
                                <i class="fas fa-calendar-alt"></i>
                                <h3><?php echo htmlspecialchars($row['eventName']); ?></h3>
                            </div>
                            <div class="event-details">
                                <p>
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('F j, Y', strtotime($row['eventDate'])); ?> at
                                    <?php echo $formattedTime; ?>
                                </p>
                                <p>
                                    <i class="fas fa-users"></i>
                                    Attendees: <?php echo htmlspecialchars($row['number_of_attendees']); ?>
                                </p>
                                <p>
                                    <i class="fas fa-money-bill-wave"></i>
                                    Payment Status: <?php echo $row['paymentFull'] ? 'Fully Paid' : 'Partially Paid'; ?>
                                </p>
                                <p>
                                    <i class="fas fa-info-circle"></i>
                                    Status: <span class="status-<?php echo strtolower($row['reservationstatus']); ?>">
                                        <?php echo ucfirst(htmlspecialchars($row['reservationstatus'])); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-reservations">
                    <i class="fas fa-calendar-times"></i>
                    <p>You have no upcoming reservations</p>
                    <a href="../reservations/bookservice.php" class="book-now-btn">Book a Service Now</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>