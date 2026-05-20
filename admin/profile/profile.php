<?php 
session_start();
require_once '../../connect.php'; // Adjust path as needed

// Check if user is logged in
if (!isset($_SESSION['user_id'])|| $_SESSION['isAdmin'] != 1) {
    header("Location: ../../login.php");
    exit();
}

// Fetch user data
$userID = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT userFirstName, userLastName, userAge, userEmail, phoneNo, address FROM users WHERE userID = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();

if (!$userData) {
    // Handle error - user not found
    die("Error: User data not found");
}

// Combine first and last name for display
$fullName = $userData['userFirstName'] . ' ' . $userData['userLastName'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="icon" type="image/x-icon" href="../../assets/favicon.ico">
    <link rel="stylesheet" href="profile.css">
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
            <a href="profile.php" class="menu-item">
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

    <main class="main-content profile-page">
        <h1 class="dashboard-title">User Profile</h1>

        <div class="profile-container">
            <div class="profile-header">
                <h2 class="profile-name"><?php echo htmlspecialchars($fullName); ?></h2>
            </div>

            <div class="profile-details">
                <div class="profile-section">
                    <h3>Personal Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Age:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($userData['userAge']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($userData['userEmail']); ?></span>
                    </div>
                </div>

                <div class="profile-section">
                    <h3>Contact Information</h3>
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($userData['phoneNo']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Address:</span>
                        <span class="detail-value"><?php echo htmlspecialchars($userData['address']); ?></span>
                    </div>
                </div>

                <div class="profile-actions">
                    <button class="edit-profile-btn" onclick="location.href='edit-profile.php'">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>
            </div>
        </div>
    </main>
</body>
</html>