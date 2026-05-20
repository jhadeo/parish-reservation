<?php
session_start();
require_once '../connect.php';

// First verify if valid token is provided in URL
$token = isset($_GET['token']) ? $_GET['token'] : '';
if(empty($token)) {
    $_SESSION['error'] = "No token provided";
    header("Location: ../login.php");
    exit();
}

// Verify token exists in database before showing the form
$check_token = "SELECT * FROM users WHERE verify_token=? LIMIT 1";
$check_token_run = $conn->prepare($check_token);
$check_token_run->bind_param("s", $token);
$check_token_run->execute();
$result = $check_token_run->get_result();

if($result->num_rows == 0) {
    $_SESSION['error'] = "Invalid token";
    header("Location: ../login.php");
    exit();
}

// Handle form submission
if(isset($_POST['change_password'])) {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $token = $_POST['token']; // Get token from hidden input

    // Validation
    if(empty($new_password) || empty($confirm_password)) {
        $_SESSION['error'] = "All fields are required";
        header("Location: reset-password.php?token=$token");
        exit();
    }

    if($new_password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match";
        header("Location: reset-password.php?token=$token");
        exit();
    }

    if(strlen($new_password) < 8) {
        $_SESSION['error'] = "Password must be at least 8 characters long";
        header("Location: reset-password.php?token=$token");
        exit();
    }

    // Update password in database
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $update_password = "UPDATE users SET userPass=?, verify_token=NULL WHERE verify_token=?";
    $update_password_run = $conn->prepare($update_password);
    $update_password_run->bind_param("ss", $hashed_password, $token);
    
    if($update_password_run->execute()) {
        $_SESSION['success'] = "Password successfully updated. You can now login with your new password.";
        header("Location: ../login.php?success=password_reset");
        exit();
    } else {
        $_SESSION['error'] = "Failed to update password";
        header("Location: reset-password.php?token=$token");
        exit();
    }
}

$check_token_run->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="forgot-style.css">
</head>
<body>
    <div class="container">
        <h2 class="form-title">Reset Password</h2>
        
        <?php
        if(isset($_SESSION['error'])) {
            echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']);
        } ?>
        <form action="" method="POST">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            
            <div class="form-group">
                <label for="new-password">New Password</label>
                <input type="password" id="new-password" name="new_password" required>
            </div>

            <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm_password" required>
            </div>
            
            <button type="submit" name="change_password" class="submit-btn">Reset Password</button>
        </form>
    </div>
</body>
</html>