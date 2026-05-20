<?php
// Check if there's an error query parameter in the URL
$error_message = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] == 'no_token') {
        $error_message = 'Invalid token, please try again.';
    } else if ($_GET['error'] == 'invalid_link') {
        $error_message = 'Link not valid, please try again.';
    } else if ($_GET['error'] == 'invalid') {
        $error_message = 'Username or password is invalid, please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="/assets/favicon.ico">
    <title>Ina ng Laging Saklolo Parish</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>  
        <div class="login-container">
            <?php if ($error_message): ?>
                <div class="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success']) && $_GET['success'] == 'verified') { ?>
                <div class="success-message">
                    <p>Account Verifiied! You can now log in.</p>

                </div>
            <?php } ?>
            <?php if (isset($_GET['success']) && $_GET['success'] == 'password_reset') { ?>
                <div class="success-message">
                    <p>Password successfully updated. You can now login with your new password.</p>

                </div>
            <?php } ?>

            <img src="assets/parishlogo.png" alt="Parish Logo" class="logo">
            <div class="login-header">
                <h1>Login</h1>
            </div>
            <form action ="accounts/login.php" method="post">
                <div class="form-group">
                    <label for="username">Email</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="Enter your username"
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Enter your password"
                        required
                    >
                </div>
                <a href="accounts/forgot-password.php" class="forgot">Forgot password?</a>
                <button type="submit" class="login-button">Log in</button>
            </form>
            
            
            <a href="register/register.php" class="register">Register an Account</a>
        </div>
</body>