<?php

// Check if there's an error query parameter in the URL
$error_message = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'email_exists') {
        $error_message = 'The email address already exists. Please use a different one.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parish Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="logo-container">
        <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
            <img src="../assets/parishlogo.png" alt="logo">
        </div>
        <div class="form-container">
            <h2>Registration Form</h2>
            
            <?php if ($error_message): ?>
                <div class="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success']) && $_GET['success'] == 'email_sent') { ?>
                <div class="success-message">
                    <p>Check your email to verify your account.</p>
                    <br>
                    <p>Can't see the email? Check your spams folder.</p>
                </div>
            <?php } ?>
            
            <form action="registration.php" method="post">
                <div class="form-group">
                    <label class="required" for="firstName">First Name</label>
                    <input type="text" id="firstName" name="firstName" required>
                </div>
                <div class="form-group">
                    <label class="required" for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lastName" required>
                </div>
                <div class="form-group">
                    <label class="required" for="email">E-Mail</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label class="required" for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label class="required" for="age">Age</label>
                    <input type="number" id="age" name="age" min="1" max="120" required>
                </div>
                <div class="form-group">
                    <label class="required" for="Address">Address</label>
                    <input type="text" id="Address" name = "address" required>
                <div class="form-group">
                    <label class="required" for="contact">Contact Number</label>
                    <input type="tel" id="contact" name="contact" required>
                </div>
                <button type="submit">Register</button>
            </form>

            <div class="login-link">
             <a href="../login.php">Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>
