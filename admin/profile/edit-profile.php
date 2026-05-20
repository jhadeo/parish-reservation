<?php
session_start();
require_once '../../connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])|| $_SESSION['isAdmin'] != 1) {
    header("Location: ../../login.php");
    exit();
}

$userID = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $firstName = trim($_POST['firstName']);
    $lastName = trim($_POST['lastName']);
    $age = (int)$_POST['age'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    
    // Basic validation
    if (empty($firstName) || empty($lastName) || empty($age) || empty($phone) || empty($address)) {
        $error_message = "All fields are required.";
    } else {
        // Update user information
        $stmt = $conn->prepare("UPDATE users SET userFirstName = ?, userLastName = ?, userAge = ?, phoneNo = ?, address = ? WHERE userID = ?");
        $stmt->bind_param("ssissi", $firstName, $lastName, $age, $phone, $address, $userID);
        
        if ($stmt->execute()) {
            $success_message = "Profile updated successfully!";
            // Redirect back to profile page after successful update
            header("refresh:2;url=profile.php");
        } else {
            $error_message = "Error updating profile. Please try again.";
        }
        $stmt->close();
    }
}

// Fetch current user data
$stmt = $conn->prepare("SELECT userFirstName, userLastName, userAge, userEmail, phoneNo, address FROM users WHERE userID = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="profile.css">
    <link rel="icon" type="image/x-icon" href="../../assets/favicon.ico">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .message {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn-container {
            margin-top: 1rem;
            display: flex;
            gap: 1rem;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
    </style>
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
        <h1 class="dashboard-title">Edit Profile</h1>

        <?php if ($success_message): ?>
            <div class="message success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <div class="profile-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstName" value="<?php echo htmlspecialchars($userData['userFirstName']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lastName" value="<?php echo htmlspecialchars($userData['userLastName']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($userData['userAge']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($userData['phoneNo']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($userData['address']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email (Read Only)</label>
                    <input type="email" id="email" value="<?php echo htmlspecialchars($userData['userEmail']); ?>" readonly>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <button type="button" class="btn btn-secondary" onclick="location.href='profile.php'">Cancel</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>