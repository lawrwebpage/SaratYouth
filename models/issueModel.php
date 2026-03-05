<?php
require_once __DIR__ . '/../config/database.php';

class IssueModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    public function getLatestStatus($post_id) {
        $stmt = $this->conn->prepare("
            SELECT ish.*, u.full_name as updated_by_name
            FROM issue_status_history ish
            INNER JOIN users u ON ish.updated_by = u.user_id
            WHERE ish.post_id = ?
            ORDER BY ish.updated_at DESC
            LIMIT 1
        ");
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getStatusHistory($post_id) {
        $stmt = $this->conn->prepare("
            SELECT ish.*, u.full_name as updated_by_name
            FROM issue_status_history ish
            INNER JOIN users u ON ish.updated_by = u.user_id
            WHERE ish.post_id = ?
            ORDER BY ish.updated_at DESC
        ");
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function updateStatus($post_id, $status, $progress_note, $updated_by) {
        $stmt = $this->conn->prepare("
            INSERT INTO issue_status_history (post_id, status, progress_note, updated_by) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("issi", $post_id, $status, $progress_note, $updated_by);
        return $stmt->execute();
    }
    
    public function getStatusStats($period = 'all', $start_date = null, $end_date = null, $status = null) {
        $sql = "
            SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status = 'Resolved' THEN 1 ELSE 0 END) as resolved
            FROM issue_status_history
            WHERE 1=1
        ";
        
        $params = [];
        $types = "";
        
        if ($period !== 'all') {
            if ($period === 'week') {
                $sql .= " AND YEARWEEK(updated_at, 1) = YEARWEEK(CURDATE(), 1)";
            } elseif ($period === 'month') {
                $sql .= " AND MONTH(updated_at) = MONTH(CURDATE()) AND YEAR(updated_at) = YEAR(CURDATE())";
            } elseif ($period === 'year') {
                $sql .= " AND YEAR(updated_at) = YEAR(CURDATE())";
            }
        }
        
        if ($start_date) {
            $sql .= " AND DATE(updated_at) >= ?";
            $params[] = $start_date;
            $types .= "s";
        }
        
        if ($end_date) {
            $sql .= " AND DATE(updated_at) <= ?";
            $params[] = $end_date;
            $types .= "s";
        }
        
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
            $types .= "s";
        }
        
        $sql .= " ORDER BY updated_at DESC LIMIT 1";
        
        if (empty($params)) {
            $result = $this->conn->query($sql);
            return $result->fetch_assoc();
        } else {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_assoc();
        }
    }
    
    public function getFrequentIssues($period = 'all', $start_date = null, $end_date = null, $status = null) {
        $sql = "
            SELECT p.tag, COUNT(*) as count
            FROM posts p
            INNER JOIN issue_status_history ish ON p.post_id = ish.post_id
            WHERE p.tag IS NOT NULL AND p.tag != ''
        ";
        
        $params = [];
        $types = "";
        
        if ($period !== 'all') {
            if ($period === 'week') {
                $sql .= " AND YEARWEEK(p.created_at, 1) = YEARWEEK(CURDATE(), 1)";
            } elseif ($period === 'month') {
                $sql .= " AND MONTH(p.created_at) = MONTH(CURDATE()) AND YEAR(p.created_at) = YEAR(CURDATE())";
            } elseif ($period === 'year') {
                $sql .= " AND YEAR(p.created_at) = YEAR(CURDATE())";
            }
        }
        
        if ($start_date) {
            $sql .= " AND DATE(p.created_at) >= ?";
            $params[] = $start_date;
            $types .= "s";
        }
        
        if ($end_date) {
            $sql .= " AND DATE(p.created_at) <= ?";
            $params[] = $end_date;
            $types .= "s";
        }
        
        if ($status) {
            $sql .= " AND ish.status = ?";
            $params[] = $status;
            $types .= "s";
        }
        
        $sql .= " GROUP BY p.tag ORDER BY count DESC LIMIT 10";
        
        if (empty($params)) {
            $result = $this->conn->query($sql);
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }
    
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>