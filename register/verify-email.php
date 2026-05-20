<?php 
session_start();
require_once "../connect.php";

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $verify_query = "SELECT verify_token FROM users WHERE verify_token = ? LIMIT 1";
    $stmt = $conn->prepare($verify_query);
    $stmt->bind_param("s", $token);  // "s" for string
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Token exists, update the isVerified column
        $update_query = "UPDATE users SET isVerified = 1 WHERE verify_token = ? AND isVerified = 0";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("s", $token);
        
        if ($update_stmt->execute()) {
            // Successfully updated
            header("Location: ../login.php?success=verified");
        } else {
            // Failed to update
            header("Location: ../login.php?error=update_failed");
        }
    } else {
        header("Location: ../login.php?error=invalid_link");
    }
} else {
    header("Location: ../login.php?error=missing_token");
}

// Close connection and statement
$stmt->close();
$conn->close();
?>
