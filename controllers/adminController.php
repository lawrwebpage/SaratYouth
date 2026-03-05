<?php
require_once __DIR__ . '/../models/userModel.php';
require_once __DIR__ . '/../models/positionModel.php';
require_once __DIR__ . '/../models/officerModel.php';
require_once __DIR__ . '/../models/mailModel.php';

class AdminController {
    private $userModel;
    private $positionModel;
    private $officerModel;
    private $mailModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
        $this->positionModel = new PositionModel();
        $this->officerModel = new OfficerModel();
        $this->mailModel = new MailModel();
    }
    
    public function dashboard() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['message'] = 'Unauthorized access.';
            $_SESSION['message_type'] = 'error';
            header('Location: ' . BASE_URL . 'index.php?controller=post&action=index');
            exit;
        }
        
        // Get all users for stats
        $users = $this->userModel->getAllUsers();
        $user_count = 0;
        $officer_count = 0;
        foreach ($users as $user) {
            if ($user['role'] === 'user') $user_count++;
            elseif ($user['role'] === 'officer') $officer_count++;
        }
        $members = $users;
        $available_positions = $this->positionModel->getAvailablePositions() ?: [];
        
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
    
    // AJAX endpoint for DataTables
    public function getUsersAjax() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        $draw = $_GET['draw'] ?? 1;
        $start = $_GET['start'] ?? 0;
        $length = $_GET['length'] ?? 10;
        $search = $_GET['search']['value'] ?? '';

        $users = $this->userModel->getUsersPaginated($start, $length, $search);
        $total = $this->userModel->countUsers('');
        $filtered = $this->userModel->countUsers($search);

        $data = [];
        foreach ($users as $user) {
            $age = '';
            if (!empty($user['birth_date'])) {
                $birth = new DateTime($user['birth_date']);
                $now = new DateTime();
                $age = $now->diff($birth)->y;
            }
            // Build action buttons (no inline onclick)
            $actions = '<button class="btn btn-warning btn-sm edit-user" data-id="'.$user['user_id'].'"><i class="bi bi-pencil"></i></button>';
            $actions .= '<button class="btn btn-danger btn-sm delete-user" data-id="'.$user['user_id'].'"><i class="bi bi-trash"></i></button>';
            
            $status = $user['is_activated'] ? '<span class="badge bg-success">Activated</span>' : '<span class="badge bg-warning">Pending</span>';
            
            $data[] = [
                'user_id' => $user['user_id'],
                'full_name' => $user['full_name'],
                'gender' => $user['gender'],
                'email' => $user['email'],
                'age' => $age,
                'role' => $user['role'],
                'status' => $status,
                'actions' => $actions
            ];
        }
        echo json_encode([
            'draw' => intval($draw),
            'recordsTotal' => intval($total),
            'recordsFiltered' => intval($filtered),
            'data' => $data
        ]);
        exit;
    }
    
    // AJAX get single user for edit modal
    public function getUserAjax() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Unauthorized']);
            exit;
        }
        $user_id = $_GET['user_id'] ?? 0;
        $user = $this->userModel->getUserById($user_id);
        if (!$user) {
            echo json_encode(['error' => 'User not found']);
            exit;
        }
        if ($user['role'] === 'officer') {
            $officer = $this->officerModel->getOfficerDetails($user_id);
            $user['position_title'] = $officer['position_title'] ?? '';
        }
        echo json_encode($user);
        exit;
    }
    
    // AJAX register user
    public function registerUserAjax() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        $errors = $this->validateRegistration($_POST);
        if (!empty($errors)) {
            echo json_encode(['success' => false, 'message' => implode('<br>', $errors)]);
            exit;
        }
        $temp_password = $this->generatePassword();
        $activation_token = bin2hex(random_bytes(32));
        $birth_date = date('Y-m-d', strtotime('-' . $_POST['age'] . ' years'));
        
        $user_data = [
            'image' => null,
            'full_name' => $_POST['name'],
            'email' => $_POST['email'],
            'gender' => $_POST['gender'],
            'other_info' => null,
            'birth_date' => $birth_date,
            'password' => $temp_password,
            'role' => $_POST['role'],
            'activation_token' => $activation_token,
            'is_activated' => 0
        ];
        
        $user_id = $this->userModel->createUser($user_data);
        if ($user_id) {
            if ($_POST['role'] === 'officer') {
                $position = $this->positionModel->getPositionByTitle($_POST['position']);
                if ($position) {
                    $this->officerModel->createOfficerDetails($user_id, $position['position_id'], date('Y-m-d'));
                }
            }
            $email_sent = $this->mailModel->sendActivationEmail($_POST['email'], $_POST['name'], $activation_token, $temp_password);
            $message = $email_sent ? 'User registered successfully! Activation email sent.' : 'User registered but failed to send activation email.';
            echo json_encode(['success' => true, 'message' => $message]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to register user.']);
        }
        exit;
    }
    
    // AJAX update user
    public function updateUserAjax() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        $user_id = $_POST['user_id'] ?? 0;
        $user = $this->userModel->getUserById($user_id);
        if ($user && $user['full_name'] === 'Lawrence') {
            echo json_encode(['success' => false, 'message' => 'Admin user cannot be edited.']);
            exit;
        }
        $update_data = [
            'full_name' => $_POST['full_name'],
            'email' => $_POST['email'],
            'gender' => $_POST['gender'],
            'role' => $_POST['role'],
            'is_activated' => $_POST['is_activated']
        ];
        if (!empty($_POST['age'])) {
            $update_data['birth_date'] = date('Y-m-d', strtotime('-' . $_POST['age'] . ' years'));
        }
        // Handle file upload
        if (!empty($_FILES['profile_image']['name'])) {
            $upload_path = __DIR__ . '/../assets/uploads/pfp/';
            if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);
            $file_name = time() . '_' . basename($_FILES['profile_image']['name']);
            $target_file = $upload_path . $file_name;
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $file_type = $_FILES['profile_image']['type'];
            if (in_array($file_type, $allowed_types) && $_FILES['profile_image']['size'] <= 2097152) {
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
                    $update_data['image'] = $file_name;
                }
            }
        }
        if ($this->userModel->updateUser($user_id, $update_data)) {
            if ($_POST['role'] === 'officer' && !empty($_POST['position'])) {
                $position = $this->positionModel->getPositionByTitle($_POST['position']);
                if ($position) {
                    $existing = $this->officerModel->getOfficerDetails($user_id);
                    if ($existing) {
                        $this->officerModel->updateOfficerDetails($user_id, $position['position_id']);
                    } else {
                        $this->officerModel->createOfficerDetails($user_id, $position['position_id'], date('Y-m-d'));
                    }
                }
            } elseif ($_POST['role'] === 'user') {
                $this->officerModel->removeOfficerByUserId($user_id);
            }
            echo json_encode(['success' => true, 'message' => 'User updated successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update user.']);
        }
        exit;
    }
    
    // AJAX delete user
    public function deleteUserAjax() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        $user_id = $_POST['user_id'] ?? 0;
        if ($this->userModel->deleteUser($user_id)) {
            echo json_encode(['success' => true, 'message' => 'User deleted successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Cannot delete user. They may have related records.']);
        }
        exit;
    }
    
    // Original methods 
    public function registerUser() { /* unchanged */ }
    public function editUser() { /* unchanged */ }
    public function updateUser() { /* unchanged */ }
    public function deleteUser() { /* unchanged */ }
    public function updateRole() { /* unchanged */ }
    
    private function validateRegistration($data) {
        $errors = [];
        if (empty($data['name'])) $errors[] = 'Name is required.';
        if (empty($data['email'])) $errors[] = 'Email is required.';
        elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
        elseif ($this->userModel->getUserByEmail($data['email'])) $errors[] = 'Email already exists.';
        if (empty($data['gender'])) $errors[] = 'Gender is required.';
        if (empty($data['age']) || $data['age'] < 1 || $data['age'] > 120) $errors[] = 'Valid age is required.';
        if (empty($data['role'])) $errors[] = 'Role is required.';
        elseif ($data['role'] === 'officer') {
            if (empty($data['position'])) $errors[] = 'Position is required for officers.';
            else {
                $position = $this->positionModel->getPositionByTitle($data['position']);
                if ($position && $this->officerModel->isPositionTaken($position['position_id'])) {
                    $errors[] = 'Position is already taken.';
                }
            }
        }
        return $errors;
    }
    
    private function generatePassword($length = 10) {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $password;
    }
}
?>