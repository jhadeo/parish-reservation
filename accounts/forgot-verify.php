<?php
session_start();
require_once '../connect.php';

// First check if token exists in URL
if(isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Check if token is valid in database
    $check_token = "SELECT * FROM users WHERE verify_token=? LIMIT 1";
    $check_token_run = $conn->prepare($check_token);
    $check_token_run->bind_param("s", $token);
    $check_token_run->execute();
    $result = $check_token_run->get_result();

    if($result->num_rows > 0) {
        if(isset($_POST['change_password'])) {
            $new_password = $_POST['new_password'];
            $confirm_password = $_POST['confirm_password'];
            $token = $_GET['token'];

            // Password validation
            if(empty($new_password) || empty($confirm_password)) {
                $_SESSION['error'] = "All fields are required";
                header("Location: reset-password.php?token=$token");
                exit();
            }
            
            // Check password length
            if(strlen($new_password) < 8) {
                $_SESSION['error'] = "Password must be at least 8 characters long";
                header("Location: reset-password.php?token=$token");
                exit();
            }

            // Check if passwords match
            if($new_password !== $confirm_password) {
                $_SESSION['error'] = "Passwords do not match";
                header("Location: reset-password.php?token=$token");
                exit();
            }

            // Hash the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update password and clear token
            $update_password = "UPDATE users SET userPass=?, verify_token=NULL WHERE verify_token=?";
            $update_password_run = $conn->prepare($update_password);
            $update_password_run->bind_param("ss", $hashed_password, $token);
            
            if($update_password_run->execute()) {
                $_SESSION['success'] = "Password successfully updated. You can now login with your new password.";
                header("Location: ../login.php");
                exit();
            } else {
                $_SESSION['error'] = "Failed to update password";
                header("Location: reset-password.php?token=$token");
                exit();
            }

        }
    } else {
        $_SESSION['error'] = "Invalid or expired token";
        header("Location: ../login.php");
        exit();
    }
    $check_token_run->close();
} else {
    $_SESSION['error'] = "No token provided";
    header("Location: ../login.php");
    exit();
}

$conn->close();
?>
