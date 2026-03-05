<?php
require_once __DIR__ . '/../config/database.php';

class UserModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    // ========== NEW METHOD ==========
    public function getAllUsers() {
        $result = $this->conn->query("SELECT * FROM users ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getUserById($user_id) {
        if ($user_id == 0) return null;
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    public function getUserByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    public function getUserByNamePassword($full_name, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE full_name = ? AND password = ?");
        $stmt->bind_param("ss", $full_name, $password);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    // For DataTables server-side pagination
    public function getUsersPaginated($start, $length, $search = '') {
        $sql = "SELECT u.*, p.title as position_title 
                FROM users u 
                LEFT JOIN officer_details od ON u.user_id = od.user_id
                LEFT JOIN positions p ON od.position_id = p.position_id";
        if (!empty($search)) {
            $sql .= " WHERE u.full_name LIKE '%$search%' OR u.email LIKE '%$search%'";
        }
        $sql .= " ORDER BY u.user_id DESC LIMIT $start, $length";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function countUsers($search = '') {
        $sql = "SELECT COUNT(*) as total FROM users";
        if (!empty($search)) {
            $sql .= " WHERE full_name LIKE '%$search%' OR email LIKE '%$search%'";
        }
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    public function createUser($data) {
        $sql = "INSERT INTO users (image, full_name, email, gender, other_info, birth_date, password, role, activation_token, is_activated) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssssi", 
            $data['image'], $data['full_name'], $data['email'], $data['gender'], 
            $data['other_info'], $data['birth_date'], $data['password'], 
            $data['role'], $data['activation_token'], $data['is_activated']
        );
        if ($stmt->execute()) {
            $insert_id = $this->conn->insert_id;
            $stmt->close();
            return $insert_id;
        } else {
            error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
            $stmt->close();
            return false;
        }
    }
    
    public function updateUser($user_id, $data) {
        if ($user_id == 0) return false;
        $sets = [];
        $types = "";
        $values = [];
        foreach ($data as $key => $value) {
            $sets[] = "$key = ?";
            $types .= is_int($value) ? "i" : (is_float($value) ? "d" : "s");
            $values[] = $value;
        }
        if (empty($sets)) return true;
        $sql = "UPDATE users SET " . implode(", ", $sets) . " WHERE user_id = ?";
        $values[] = $user_id;
        $types .= "i";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
            $stmt->close();
            return false;
        }
    }
    
    public function deleteUser($user_id) {
        if ($user_id == 0) return false;
        $stmt = $this->conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        if ($stmt->execute()) {
            $stmt->close();
            return true;
        } else {
            error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
            $stmt->close();
            return false;
        }
    }
    
    public function getUserByToken($token) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE activation_token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }
    
    public function activateUser($user_id) {
        $stmt = $this->conn->prepare("UPDATE users SET is_activated = 1, activation_token = NULL WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        return $stmt->execute();
    }
    
    public function getGenderStats() {
        $result = $this->conn->query("SELECT gender, COUNT(*) as count FROM users WHERE gender IS NOT NULL GROUP BY gender");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getAgeStats() {
        $result = $this->conn->query("SELECT TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) as age, COUNT(*) as count FROM users WHERE birth_date IS NOT NULL GROUP BY age ORDER BY age");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getRoleStats() {
        $result = $this->conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function __destruct() {
        if ($this->conn) $this->conn->close();
    }
}
?>