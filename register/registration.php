<?php
session_start();
require_once '../connect.php';
require_once __DIR__ . '/../config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/Exception.php';  // Ensure path is correct
require '../PHPMailer/src/PHPMailer.php';   // Ensure path is correct
require '../PHPMailer/src/SMTP.php';        // Ensure path is correct

function send_verify($email, $verify_token)
{
    try {
        global $mailConfig;
        $verify_url = BASE_URL . "register/verify-email.php?token=$verify_token";

        $mail = new PHPMailer(true);  // Initialize PHPMailer
        $mail->SMTPDebug = 0;  // Enable SMTP debug output
        $mail->isSMTP();       // Set mailer to use SMTP
        $mail->Host = $mailConfig['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $mailConfig['username'];
        $mail->Password = $mailConfig['password'];
        $mail->SMTPSecure = $mailConfig['encryption'];
        $mail->Port = $mailConfig['port'];

        $mail->setFrom($mailConfig['from_address'], $mailConfig['from_name']);
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Verify Your Account';
        $mail->Subject = 'Verify Your Account';
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h1 style='color: #4CAF50; text-align: center;'>Email Verification</h1>
                <p style='font-size: 16px;'>Hello,</p>
                <p style='font-size: 16px;'>
                    Thank you for signing up! Please confirm your email address to activate your account.
                </p>
                <div style='text-align: center; margin: 20px 0;'>
                    <a href='$verify_url' 
                    style='display: inline-block; background-color: #4CAF50; color: white; text-decoration: none; 
                            font-size: 18px; padding: 12px 24px; border-radius: 5px;'>
                        Verify Your Account
                    </a>
                </div>
                <p style='font-size: 14px; color: #555;'>
                    If the button above doesn't work, click the link below or copy and paste it into your browser:
                </p>
                <p style='font-size: 14px; word-wrap: break-word;'>
                    <a href='$verify_url' style='color: #4CAF50;'>$verify_url</a>
                </p>
                <hr style='margin: 30px 0; border: none; border-top: 1px solid #ddd;'>
                <p style='font-size: 12px; text-align: center; color: #777;'>
                    If you did not request this email, you can safely ignore it.
                </p>
            </div>
        ";
        $mail->AltBody = "Hello,\n\nThank you for signing up! Please verify your account using the link below:\n\n$verify_url\n\nIf you did not request this email, you can safely ignore it.";


        if (!$mail->send()) {
            echo "Mailer Error: " . $mail->ErrorInfo;
        } else {
            $_SESSION['status'] = "Check your e-mail to verify your account.";
            header("Location: register.php?success=email_sent");
            exit(); // Stop further execution
        }
    } catch (Exception $e) {
        echo "Mailer Error: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $verify_token = md5(rand());
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $password = $_POST['password'];
    $phone = $_POST['contact'];
    $address = $_POST['address'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email is empty
    if (empty($email)) {
        header("Location: register.php?error=email_empty");
        exit();
    }

    // Check if email already exists
    $check_email_exist = "SELECT userEmail FROM users WHERE userEmail = ? LIMIT 1";
    $stmt = $conn->prepare($check_email_exist);
    $stmt->bind_param("s", $email);  // "s" for string
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        header("Location: register.php?error=email_exists");
        $stmt->close();
        $conn->close();
        exit();
    }

    // If no errors, proceed to insert data
    $insert_user_query = "INSERT INTO users (userEmail, userPass, userFirstName, userLastName, userAge, phoneNo, verify_token,address) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($insert_user_query);
    $stmt->bind_param("ssssisss", $email, $hashedPassword, $firstName, $lastName, $age, $phone, $verify_token, $address);

    if ($stmt->execute()) {
        send_verify($email, $verify_token);
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
