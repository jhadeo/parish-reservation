<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="../assets/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="forgot-style.css">
</head>
<body>
    <div class="container">
    <?php if (isset($_GET['success']) && $_GET['success'] == 'email_sent') { ?>
                <div class="success-message">
                    <p>Check your email to verify your account.</p>
                    <br>
                    <p>Can't see the email? Check your spams folder.</p>
                </div>
            <?php } ?>
            
        <h2 class="form-title">Forgot Password</h2>
        <p class="form-description">Enter your email address and we'll send you a link to reset your password.</p>
        
        <form action="forgot.php" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email">
            </div>
            
            <button type="submit" class="submit-btn" name = "reset">Reset Password</button>
        </form>
        
        <div class="login-link">
            <a href="../login.php">Back to Login</a>
        </div>
    </div>
</body>
</html>