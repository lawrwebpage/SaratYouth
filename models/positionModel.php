<?php
require_once __DIR__ . '/../config/database.php';

class PositionModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    public function getAllPositions() {
        $result = $this->conn->query("SELECT * FROM positions ORDER BY title");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getPositionById($position_id) {
        $stmt = $this->conn->prepare("SELECT * FROM positions WHERE position_id = ?");
        $stmt->bind_param("i", $position_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getPositionByTitle($title) {
        $stmt = $this->conn->prepare("SELECT * FROM positions WHERE title = ?");
        $stmt->bind_param("s", $title);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getTakenPositions() {
        $result = $this->conn->query("
            SELECT p.* FROM positions p 
            INNER JOIN officer_details od ON p.position_id = od.position_id
            WHERE od.term_end IS NULL OR od.term_end > CURDATE()
        ");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getAvailablePositions() {
        $taken = $this->getTakenPositions();
        $taken_ids = array_column($taken, 'position_id');
        
        if (empty($taken_ids)) {
            $result = $this->conn->query("SELECT * FROM positions");
        } else {
            $placeholders = implode(',', array_fill(0, count($taken_ids), '?'));
            $stmt = $this->conn->prepare("SELECT * FROM positions WHERE position_id NOT IN ($placeholders)");
            $stmt->bind_param(str_repeat('i', count($taken_ids)), ...$taken_ids);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>