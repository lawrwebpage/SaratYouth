<?php
require_once __DIR__ . '/../models/userModel.php';
require_once __DIR__ . '/../models/officerModel.php';

class UserController {
    private $userModel;
    private $officerModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->officerModel = new OfficerModel();
    }
    
    public function profile() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=auth&action=login');
            exit;
        }
        
        $user_id = $_SESSION['user_id'];
        
        // Handle admin user (user_id = 0)
        if ($user_id == 0) {
            // Create mock admin user for display
            $user = [
                'user_id' => 0,
                'full_name' => $_SESSION['full_name'] ?? 'Admin',
                'email' => 'admin@sabay.org',
                'gender' => 'Male',
                'birth_date' => null,
                'image' => null,
                'role' => 'admin'
            ];
        } else {
            // Regular user - get from database
            $user = $this->userModel->getUserById($user_id);
            
            if (!$user) {
                $_SESSION['message'] = 'User not found.';
                $_SESSION['message_type'] = 'error';
                header('Location: index.php?controller=post&action=index');
                exit;
            }
            
            // If officer, get officer details
            if ($user['role'] === 'officer') {
                $officer_details = $this->officerModel->getOfficerDetails($user_id);
                if ($officer_details) {
                    $user = array_merge($user, $officer_details);
                }
            }
        }
        
        require_once __DIR__ . '/../views/profile.php';
    }
    
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
            exit;
        }
        
        $user_id = $_SESSION['user_id'];
        
        // Check if this is the admin user
        if ($user_id == 0) {
            $_SESSION['message'] = 'Admin profile cannot be edited through this interface.';
            $_SESSION['message_type'] = 'error';
            header('Location: ' . BASE_URL . 'index.php?controller=user&action=profile');
            exit;
        }
        
        $data = [
            'full_name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'gender' => $_POST['gender'] ?? '',
        ];
        
        // Handle birth date from age
        if (!empty($_POST['age'])) {
            $data['birth_date'] = date('Y-m-d', strtotime('-' . $_POST['age'] . ' years'));
        }
        
        // Handle file upload
        if (!empty($_FILES['profile_image']['name'])) {
            $upload_path = PFP_PATH;
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            
            $file_name = time() . '_' . basename($_FILES['profile_image']['name']);
            $target_file = $upload_path . $file_name;
            
            // Validate image
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = $_FILES['profile_image']['type'];
            
            if (!in_array($file_type, $allowed_types)) {
                $_SESSION['message'] = 'Only JPG, PNG, and GIF images are allowed.';
                $_SESSION['message_type'] = 'error';
                header('Location: ' . BASE_URL . 'index.php?controller=user&action=profile');
                exit;
            }
            
            // Check file size (max 2MB)
            if ($_FILES['profile_image']['size'] > 2097152) {
                $_SESSION['message'] = 'File size must be less than 2MB.';
                $_SESSION['message_type'] = 'error';
                header('Location: ' . BASE_URL . 'index.php?controller=user&action=profile');
                exit;
            }
            
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                $data['image'] = $file_name;
                $_SESSION['image'] = $file_name;

                error_log("FILE UPLOAD SUCCESS: " . $target_file);
                error_log("File exists? " . (file_exists($target_file) ? 'YES' : 'NO'));
            } else {
                $_SESSION['message'] = 'Failed to upload image.';
                $_SESSION['message_type'] = 'error';
                header('Location: ' . BASE_URL . 'index.php?controller=user&action=profile');
                exit;
            }
        }
        
        if (!empty($data) && $this->userModel->updateUser($user_id, $data)) {
            // Update session
            if (isset($data['full_name'])) {
                $_SESSION['full_name'] = $data['full_name'];
            }
            if (isset($data['email'])) {
                $_SESSION['email'] = $data['email'];
            }
            
            $_SESSION['message'] = 'Profile updated successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to update profile.';
            $_SESSION['message_type'] = 'error';
        }
        
        header('Location: ' . BASE_URL . 'index.php?controller=user&action=profile');
        exit;
    }
    
    public function debugSession() {
    echo "<h3>Session Debug</h3>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    
    if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {
        $user = $this->userModel->getUserById($_SESSION['user_id']);
        echo "<h3>User from Database:</h3>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";
    } else {
        echo "<p>No valid user ID in session or user_id = 0 (admin)</p>";
    }
    exit;
}

    public function officials() {
        $officers = $this->officerModel->getAllOfficers();
        require_once __DIR__ . '/../views/officials.php';
    }
    
    public function events() {
        require_once __DIR__ . '/../views/events.php';
    }
}
?>