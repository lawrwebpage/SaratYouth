<?php
require_once __DIR__ . '/../models/userModel.php';
require_once __DIR__ . '/../models/officerModel.php';
require_once __DIR__ . '/../models/mailModel.php';

class AuthController {
    private $userModel;
    private $officerModel;
    private $mailModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->officerModel = new OfficerModel();
        $this->mailModel = new MailModel();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $full_name = $_POST['full_name'] ?? '';
            $password = $_POST['password'] ?? '';
            
            // Admin login
            if ($full_name === "Lawrence" && $password === "oraingwapo") {
                $_SESSION['user_id'] = 0;  // Admin gets user_id = 0
                $_SESSION['full_name'] = $full_name;
                $_SESSION['role'] = 'admin';
                $_SESSION['message'] = 'Login successful! Welcome Admin';
                $_SESSION['message_type'] = 'success';
                header('Location: ' . BASE_URL . 'index.php?controller=post&action=index');
                exit;
            }
            
            // Regular user login - Check in database
            $user = $this->userModel->getUserByNamePassword($full_name, $password);
            
            if ($user) {
                // Check if account is activated
                if (!$user['is_activated']) {
                    $_SESSION['message'] = 'Account not activated. Please check your email.';
                    $_SESSION['message_type'] = 'error';
                    header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
                    exit;
                }
                
                // Set session with ACTUAL user_id from database
                $_SESSION['user_id'] = $user['user_id'];  // This should be the real ID from database
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['image'] = $user['image'];
                
                // If officer, get position details
                if ($user['role'] === 'officer') {
                    $officer = $this->officerModel->getOfficerDetails($user['user_id']);
                    if ($officer) {
                        $_SESSION['position'] = $officer['position_title'];
                    }
                }
                
                $_SESSION['message'] = 'Login successful! Welcome ' . $user['full_name'];
                $_SESSION['message_type'] = 'success';
                header('Location: ' . BASE_URL . 'index.php?controller=post&action=index');
                exit;
            } else {
                $_SESSION['message'] = 'Invalid name or password.';
                $_SESSION['message_type'] = 'error';
                header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
                exit;
            }
        } else {
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }
    
    public function logout() {
        session_destroy();
        $_SESSION['message'] = 'You have been logged out successfully.';
        $_SESSION['message_type'] = 'success';
        header('Location: index.php?controller=auth&action=login');
        exit;
    }
    
    public function activate() {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $_SESSION['message'] = 'Invalid activation link.';
            $_SESSION['message_type'] = 'error';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        
        $user = $this->userModel->getUserByToken($token);
        
        if (!$user) {
            $_SESSION['message'] = 'Invalid or expired activation link.';
            $_SESSION['message_type'] = 'error';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        
        if ($user['is_activated']) {
            $_SESSION['message'] = 'Account is already activated. You can login.';
            $_SESSION['message_type'] = 'info';
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        
        $_SESSION['activation_token'] = $token;
        $_SESSION['activation_user_id'] = $user['user_id'];
        
        require_once __DIR__ . '/../views/auth/set_password.php';
    }
    
    public function setPassword() {
        if (!isset($_SESSION['activation_token']) || !isset($_SESSION['activation_user_id'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            
            $errors = [];
            
            if (strlen($password) < 6) {
                $errors[] = 'Password must be at least 6 characters.';
            }
            
            if ($password !== $confirm_password) {
                $errors[] = 'Passwords do not match.';
            }
            
            if (empty($errors)) {
                $user_id = $_SESSION['activation_user_id'];
                
                if ($this->userModel->updateUser($user_id, ['password' => $password, 'is_activated' => 1, 'activation_token' => null])) {
                    unset($_SESSION['activation_token']);
                    unset($_SESSION['activation_user_id']);
                    
                    $_SESSION['message'] = 'Password set successfully! Your account is now activated.';
                    $_SESSION['message_type'] = 'success';
                    header('Location: index.php?controller=auth&action=login');
                    exit;
                } else {
                    $_SESSION['message'] = 'Failed to set password. Please try again.';
                    $_SESSION['message_type'] = 'error';
                }
            } else {
                $_SESSION['errors'] = $errors;
            }
        }
        
        require_once __DIR__ . '/../views/auth/set_password.php';
    }
}
?>