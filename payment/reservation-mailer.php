<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../config.php';

class ReservationMailer {
    private $mailer;
    private $mailConfig;
    
    public function __construct() {
        global $mailConfig;
        $this->mailConfig = $mailConfig;
        $this->mailer = new PHPMailer(true);
        
        // Configure SMTP settings from config
        $this->mailer->isSMTP();
        $this->mailer->Host = $this->mailConfig['host'];
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $this->mailConfig['username'];
        $this->mailer->Password = $this->mailConfig['password'];
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port = $this->mailConfig['port'];
        
        $this->mailer->setFrom($this->mailConfig['from_address'], $this->mailConfig['from_name'] . ' - Reservation');
    }
    
    public function sendConfirmation($recipientEmail, $reservationData) {
        try {
            $this->mailer->clearAddresses(); // Clear any previous addresses
            $this->mailer->addAddress($recipientEmail);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Reservation Confirmation - ' . $reservationData['event_name'];
            $body = $this->createEmailBody($reservationData);
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);
            
            return $this->mailer->send();
            
        } catch (Exception $e) {
            error_log("Email sending failed: " . $e->getMessage());
            return false;
        }
    }
    
    private function createEmailBody($data) {
        $eventDate = date('F j, Y', strtotime($data['event_date']));
        $eventTime = date('g:i A', strtotime($data['event_time']));
        
        return "
        <html>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <h2 style='color: #2c3e50; text-align: center;'>Reservation Confirmation</h2>
                
                <p>Dear {$data['fullname']},</p>
                
                <p>Thank you for your reservation. Here are your booking details:</p>
                
                <div style='background-color: #f8f9fa; padding: 20px; border-radius: 5px; margin: 20px 0;'>
                    <p><strong>Reference Number:</strong> {$data['reference_number']}</p>
                    <p><strong>Event:</strong> {$data['event_name']}</p>
                    <p><strong>Date:</strong> {$eventDate}</p>
                    <p><strong>Time:</strong> {$eventTime}</p>
                    <p><strong>Number of Attendees:</strong> {$data['attendees']}</p>
                    <p><strong>Payment Method:</strong> {$data['payment_method']}</p>
                    <p><strong>Deposit Amount:</strong> ₱{$data['dp']}</p>
                </div>
                
                <p><strong>Additional Notes:</strong><br>
                {$data['notes']}</p>
                
                <p>If you have any questions or need to make changes to your reservation, please contact us.</p>
                
                <div style='text-align: center; margin-top: 30px; color: #666;'>
                    <p>This is an automated message, please do not reply.</p>
                </div>
            </div>
        </body>
        </html>";
    }
}
?>