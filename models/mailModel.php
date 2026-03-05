<?php
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/Exception.php';
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailModel {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        $this->setupMailer();
    }
    
    private function setupMailer() {
        $this->mail->isSMTP();
        $this->mail->Host = SMTP_HOST;
        $this->mail->SMTPAuth = true;
        $this->mail->Username = SMTP_USER;
        $this->mail->Password = SMTP_PASS;
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $this->mail->Port = SMTP_PORT;
        $this->mail->setFrom(SMTP_USER, 'SABAY Organization');
        $this->mail->isHTML(true);
    }
    
    public function sendActivationEmail($to_email, $full_name, $activation_token, $temp_password) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($to_email);
            $this->mail->Subject = 'Activate Your Account - SABAY Organization';
            
            $activation_link = BASE_URL . "index.php?controller=auth&action=activate&token=" . $activation_token;
            
            $this->mail->Body = $this->getActivationEmailTemplate($full_name, $activation_link, $temp_password, $to_email);
            $this->mail->AltBody = "Welcome $full_name!\n\nTemporary Password: $temp_password\nActivation Link: $activation_link";
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Mail error: " . $e->getMessage());
            return false;
        }
    }
    
    public function sendCustomEmail($to_email, $subject, $message, $attachments = []) {
        try {
            $this->mail->clearAddresses();
            $this->mail->clearAttachments();
            $this->mail->addAddress($to_email);
            $this->mail->Subject = $subject;
            $this->mail->Body = $message;
            
            foreach ($attachments as $attachment) {
                if (isset($attachment['tmp_name']) && file_exists($attachment['tmp_name'])) {
                    $this->mail->addAttachment($attachment['tmp_name'], $attachment['name']);
                }
            }
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Mail error: " . $e->getMessage());
            return false;
        }
    }
    
    private function getActivationEmailTemplate($full_name, $activation_link, $temp_password, $to_email) {
        return '
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #cc0000; color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                    .content { background: #f9f9f9; padding: 20px; border-radius: 0 0 10px 10px; }
                    .button { display: inline-block; background: #cc0000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
                    .password-box { background: #e9e9e9; padding: 10px; border-radius: 5px; font-family: monospace; }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <h2>SABAY Organization</h2>
                    </div>
                    <div class="content">
                        <h3>Welcome to SABAY Organization, ' . $full_name . '!</h3>
                        <p>Your account has been created by the administrator.</p>
                        <p><strong>Temporary Login Credentials:</strong></p>
                        <div class="password-box">
                            Email: ' . $to_email . '<br>
                            Temporary Password: ' . $temp_password . '
                        </div>
                        <p><strong>Important:</strong> You must activate your account before logging in.</p>
                        <p>Click the button below to activate your account and set your own password:</p>
                        <p>
                            <a href="' . $activation_link . '" class="button">Activate Account</a>
                        </p>
                        <p>Or copy and paste this link in your browser:<br>
                        <small>' . $activation_link . '</small></p>
                        <p>This link will expire in 24 hours.</p>
                        <p>Best regards,<br>SABAY Organization Admin Team</p>
                    </div>
                </div>
            </body>
            </html>
        ';
    }
}
?>