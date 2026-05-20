<?php
session_start();
require_once '../connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Prepare SQL statement to prevent SQL injection
    $sql = "SELECT * FROM users WHERE userEmail = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check if the account is verified
        if ($user['isVerified'] == 0) {
            // Account is not verified
            echo "<script>alert('Your account is not verified. Please check your email for verification instructions.');</script>";
            header("Refresh: 2; url=../login.php");
            exit();
        }

        // Verify password
        if (password_verify($password, $user['userPass'])) {
            // Successful login
            $_SESSION['user_id'] = $user['userID'];
            $_SESSION['userEmail'] = $user['userEmail'];
            $_SESSION['isAdmin'] = ($user['isAdmin'] == 1);

            if ($user['isAdmin'] == 1) {
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                header("Location: ../user/dashboard.php");
                exit();
            }
        } else {
            // Incorrect password
            echo "<script>alert('Incorrect username or password.');</script>";
            header("Refresh: 2; url=../login.php?error=invalid");
            exit();
        }
    } else {
        // User not found
        echo "<script>alert('Incorrect username or password.');</script>";
        header("Refresh: 2; url=../login.php?error=invalid");
        exit();
    }
}
?>
