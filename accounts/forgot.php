<?php
session_start();
require_once '../connect.php';
require_once __DIR__ . '/../config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

function send_verify($email, $verify_token) {
    try {
        global $mailConfig;
        $verify_url = BASE_URL . "accounts/reset-password.php?token=$verify_token";
        $mail = new PHPMailer(true);
        $mail->SMTPDebug = 0;
        $mail->isSMTP();
        $mail->Host = $mailConfig['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $mailConfig['username'];
        $mail->Password = $mailConfig['password'];
        $mail->SMTPSecure = $mailConfig['encryption'];
        $mail->Port = $mailConfig['port'];
        $mail->setFrom($mailConfig['from_address'], $mailConfig['from_name']);
        $mail->addAddress($email);
        $mail->isHTML(true);
        $mail->Subject = 'Reset Password';
        $mail->Subject = 'Reset Your Account Password';
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h1 style='color: #FF6F61; text-align: center;'>Reset Your Password</h1>
                <p style='font-size: 16px;'>Hello,</p>
                <p style='font-size: 16px;'>
                    We received a request to reset your account password. Click the button below to proceed:
                </p>
                <div style='text-align: center; margin: 20px 0;'>
                    <a href='$verify_url' 
                       style='display: inline-block; background-color: #FF6F61; color: white; text-decoration: none; 
                              font-size: 18px; padding: 12px 24px; border-radius: 5px;'>
                        Reset Your Password
                    </a>
                </div>
                <p style='font-size: 14px; color: #555;'>
                    If the button above doesn’t work, click the link below or copy and paste it into your browser:
                </p>
                <p style='font-size: 14px; word-wrap: break-word;'>
                    <a href='$verify_url' style='color: #FF6F61;'>$verify_url</a>
                </p>
                <hr style='margin: 30px 0; border: none; border-top: 1px solid #ddd;'>
                <p style='font-size: 12px; text-align: center; color: #777;'>
                    If you didn’t request this, you can safely ignore this email.
                </p>
            </div>
        ";
        $mail->AltBody = "Hello,\n\nWe received a request to reset your account password. Use the link below to proceed:\n\n$verify_url\n\nIf you didn’t request this, you can safely ignore this email.";
        
        
        if (!$mail->send()) {
            echo "Mailer Error: " . $mail->ErrorInfo;
        } else {
            $_SESSION['status'] = "Check your e-mail to verify your account.";
            header("Location: forgot-password.php?success=email_sent");
            exit();
        }
    } catch (Exception $e) {
        echo "Mailer Error: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $verify_token = md5(rand());
    $email = $_POST['email'];
    
    // Check if email is empty
    if (empty($email)) {
        header("Location: ../register/register.php?error=email_empty");
        exit();
    }
    
    // Check if email exists and update the token
    $check_email_query = "SELECT userEmail FROM users WHERE userEmail = ? LIMIT 1";
    $stmt = $conn->prepare($check_email_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        // Update the verify_token in the database
        $update_token_query = "UPDATE users SET verify_token = ? WHERE userEmail = ?";
        $update_stmt = $conn->prepare($update_token_query);
        $update_stmt->bind_param("ss", $verify_token, $email);
        
        if ($update_stmt->execute()) {
            send_verify($email, $verify_token);
            $update_stmt->close();
        } else {
            echo "Error updating token: " . $update_stmt->error;
            $update_stmt->close();
        }
    } else {
        header("Location: ../login.php?error=invalid_link");
        $stmt->close();
        $conn->close();
        exit();
    }
    
    $stmt->close();
}

$conn->close();
?>