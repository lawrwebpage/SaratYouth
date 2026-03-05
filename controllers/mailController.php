<?php
require_once __DIR__ . '/../models/mailModel.php';

class MailController {
    private $mailModel;
    
    public function __construct() {
        $this->mailModel = new MailModel();
    }
    
    public function sendMail() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'index.php?controller=post&action=index');
            exit;
        }
        
        $to_email = $_POST['receiver'] ?? '';
        $subject = $_POST['subject'] ?? '';
        $message = $_POST['message'] ?? '';
        $attachments = $_FILES['attachment'] ?? [];
        
        $attachments_array = [];
        if (!empty($attachments['name'][0])) {
            for ($i = 0; $i < count($attachments['name']); $i++) {
                $attachments_array[] = [
                    'name' => $attachments['name'][$i],
                    'type' => $attachments['type'][$i],
                    'tmp_name' => $attachments['tmp_name'][$i],
                    'error' => $attachments['error'][$i],
                    'size' => $attachments['size'][$i]
                ];
            }
        }
        
        if ($this->mailModel->sendCustomEmail($to_email, $subject, $message, $attachments_array)) {
            $_SESSION['message'] = 'Email sent successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to send email.';
            $_SESSION['message_type'] = 'error';
        }
        
        header('Location: ' . BASE_URL . 'index.php?controller=post&action=index');
        exit;
    }
}