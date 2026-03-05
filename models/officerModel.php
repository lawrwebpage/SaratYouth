<?php
require_once __DIR__ . '/../config/database.php';

class OfficerModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    public function getOfficerDetails($user_id) {
        $stmt = $this->conn->prepare("
            SELECT od.*, p.title as position_title, u.full_name, u.email, u.image, u.gender, u.birth_date
            FROM officer_details od
            INNER JOIN users u ON od.user_id = u.user_id
            INNER JOIN positions p ON od.position_id = p.position_id
            WHERE od.user_id = ?
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getAllOfficers() {
        $result = $this->conn->query("
            SELECT u.*, p.title as position_title, od.term_start, od.term_end
            FROM users u
            INNER JOIN officer_details od ON u.user_id = od.user_id
            INNER JOIN positions p ON od.position_id = p.position_id
            WHERE u.role = 'officer'
            ORDER BY p.title
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function createOfficerDetails($user_id, $position_id, $term_start, $term_end = null) {
        $stmt = $this->conn->prepare("
            INSERT INTO officer_details (user_id, position_id, term_start, term_end) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiss", $user_id, $position_id, $term_start, $term_end);
        return $stmt->execute();
    }
    
    public function updateOfficerDetails($user_id, $position_id, $term_start = null, $term_end = null) {
        // Check if officer details exist
        $check_sql = "SELECT * FROM officer_details WHERE user_id = ?";
        $check_stmt = $this->conn->prepare($check_sql);
        $check_stmt->bind_param("i", $user_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing
            $sets = [];
            $types = "";
            $values = [];
            
            if ($position_id) {
                $sets[] = "position_id = ?";
                $types .= "i";
                $values[] = $position_id;
            }
            if ($term_start) {
                $sets[] = "term_start = ?";
                $types .= "s";
                $values[] = $term_start;
            }
            if ($term_end !== null) {
                $sets[] = "term_end = ?";
                $types .= "s";
                $values[] = $term_end;
            }
            
            if (empty($sets)) return true;
            
            $sql = "UPDATE officer_details SET " . implode(", ", $sets) . " WHERE user_id = ?";
            $values[] = $user_id;
            $types .= "i";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$values);
            return $stmt->execute();
        } else {
            // Insert new
            return $this->createOfficerDetails($user_id, $position_id, $term_start ?: date('Y-m-d'), $term_end);
        }
    }
    
    public function isPositionTaken($position_id) {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) as count 
            FROM officer_details 
            WHERE position_id = ? AND (term_end IS NULL OR term_end > CURDATE())
        ");
        $stmt->bind_param("i", $position_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }

    public function removeOfficerByUserId($user_id) {
        $stmt = $this->conn->prepare("DELETE FROM officer_details WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        return $stmt->execute();
    }
    
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>