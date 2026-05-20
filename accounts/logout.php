<?php
session_start(); // Start the session

// Destroy all session data
session_unset();  // Remove all session variables
session_destroy(); // Destroy the session

// Redirect to the login page or home page
header("Location: ../index.php");
exit(); // Ensure no further script execution
?>