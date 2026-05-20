<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['isAdmin'] != 1) {
    // Redirect to login or access denied page
    header("Location: ../../login.php");
    exit;
}

require_once('../../connect.php'); // Adjust path as needed

// Function to get payment statistics
function getPaymentStats($conn)
{
    $stats = array(
        'total' => 0,
        'fully_paid' => 0,
        'with_downpayment' => 0,
        'pending' => 0
    );

    $sql = "SELECT 
                COUNT(DISTINCT r.reservationID) as total,
                SUM(CASE WHEN p.paymentFull = 1 THEN 1 ELSE 0 END) as fully_paid,
                SUM(CASE WHEN p.paymentFull = 0 THEN 1 ELSE 0 END) as with_downpayment,
                SUM(CASE WHEN p.paymentID IS NULL THEN 1 ELSE 0 END) as pending
            FROM reservations r
            LEFT JOIN payments p ON r.paymentID = p.paymentID";

    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        $stats['total'] = $row['total'];
        $stats['fully_paid'] = $row['fully_paid'];
        $stats['with_downpayment'] = $row['with_downpayment'];
        $stats['pending'] = $row['pending'];
    }

    return $stats;
}

// Function to get reservation details with payments
function getReservations($conn, $search = '', $eventType = 'All Events', $paymentStatus = 'All Payment Status')
{
    $sql = "SELECT 
                CONCAT(u.userFirstName, ' ', u.userLastName) as customer_name,
                e.eventName,
                r.eventDate,
                e.price as total_amount,
                COALESCE(p.amount, 0) as amount_paid,
                CASE 
                    WHEN p.paymentFull = 1 THEN 'Fully Paid'
                    WHEN p.paymentFull = 0 THEN 'With Downpayment'
                    ELSE 'Pending Payment'
                END as payment_status
            FROM reservations r
            JOIN users u ON r.reserveUserID = u.userID
            JOIN event e ON r.eventID = e.eventID
            LEFT JOIN payments p ON r.paymentID = p.paymentID
            WHERE 1=1";

    // Add search condition
    if (!empty($search)) {
        $search = mysqli_real_escape_string($conn, $search);
        $sql .= " AND (u.userFirstName LIKE '%$search%' OR u.userLastName LIKE '%$search%')";
    }

    // Add event type filter
    if ($eventType != 'All Events') {
        $eventType = mysqli_real_escape_string($conn, $eventType);
        $sql .= " AND e.eventName = '$eventType'";
    }

    // Add payment status filter
    if ($paymentStatus != 'All Payment Status') {
        switch ($paymentStatus) {
            case 'Fully Paid':
                $sql .= " AND p.paymentFull = 1";
                break;
            case 'With Downpayment':
                $sql .= " AND p.paymentFull = 0";
                break;
            case 'Pending Payment':
                $sql .= " AND p.paymentID IS NULL";
                break;
        }
    }

    $sql .= " ORDER BY r.eventDate DESC";
    $result = mysqli_query($conn, $sql);
    $reservations = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $reservations[] = $row;
    }

    return $reservations;
}

// Handle AJAX requests
if (isset($_GET['action'])) {
    header('Content-Type: application/json');

    switch ($_GET['action']) {
        case 'search':
            $search = $_GET['search'] ?? '';
            $eventType = $_GET['eventType'] ?? 'All Events';
            $paymentStatus = $_GET['paymentStatus'] ?? 'All Payment Status';
            echo json_encode(getReservations($conn, $search, $eventType, $paymentStatus));
            exit;

        case 'stats':
            echo json_encode(getPaymentStats($conn));
            exit;
    }
}

// Get initial data
$stats = getPaymentStats($conn);
$reservations = getReservations($conn);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Reports</title>
    <link rel="icon" type="image/x-icon" href="../../assets/favicon.ico">
    <link rel="stylesheet" href="reports.css">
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
                <a href="../admin-manage.php" class="menu-item">
                    <i class="fas fa-calendar"></i>
                    <span>Manage Reservations</span>
                </a>
                <a href="../reports/reports.php" class="menu-item">
                    <i class="fas fa-dollar-sign"></i>
                    <span>Reports</span>
                </a>
                <a href="../profile/profile.php" class="menu-item">
                    <i class="fas fa-user"></i>
                    <span>Profile</span>
                </a>
                <a href="../announcements/announcements.php" class="menu-item">
                    <i class="fas fa-bullhorn"></i>
                    <span>Manage Announcements</span>
                </a>
            </nav>
            <a href="../../accounts/logout.php" class="menu-item logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Log out</span>
            </a>
    </div>

    <main class="main-content">
        <h1 class="dashboard-title">Payment Reports</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Events</h3>
                <div class="value"><?php echo $stats['total']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Fully Paid</h3>
                <div class="value"><?php echo $stats['fully_paid']; ?></div>
            </div>
            <div class="stat-card">
                <h3>With Downpayment</h3>
                <div class="value"><?php echo $stats['with_downpayment']; ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending Payment</h3>
                <div class="value"><?php echo $stats['pending']; ?></div>
            </div>
        </div>

        <div class="filters">
            <input type="text" id="searchInput" placeholder="Search customers..." class="search-bar">
            <select id="eventTypeFilter" class="filter-select">
                <option>All Events</option>
                <?php
                $eventQuery = "SELECT DISTINCT eventName FROM event ORDER BY eventName";
                $eventResult = mysqli_query($conn, $eventQuery);
                while ($event = mysqli_fetch_assoc($eventResult)) {
                    echo "<option>{$event['eventName']}</option>";
                }
                ?>
            </select>
            <select id="paymentStatusFilter" class="filter-select">
                <option>All Payment Status</option>
                <option>Fully Paid</option>
                <option>With Downpayment</option>
                <option>Pending Payment</option>
            </select>
            <button class="download-btn" onclick="downloadReport()">Download Report</button>
        </div>

        <div class="customer-list">
            <table class="customer-table">
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Event Type</th>
                        <th>Event Date</th>
                        <th>Total Amount</th>
                        <th>Amount Paid</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>
                <tbody id="customerTableBody">
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reservation['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($reservation['eventName']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($reservation['eventDate'])); ?></td>
                            <td>₱<?php echo number_format($reservation['total_amount'], 2); ?></td>
                            <td>₱<?php echo number_format($reservation['amount_paid'], 2); ?></td>
                            <td>
                                <span class="payment-status status-<?php echo strtolower(str_replace(' ', '-', $reservation['payment_status'])); ?>">
                                    <?php echo $reservation['payment_status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="reports.js"></script>
</body>

</html>