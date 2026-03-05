<?php
require_once __DIR__ . '/../config/database.php';

class CommentModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    public function getCommentsByPost($post_id) {
        $stmt = $this->conn->prepare("
            SELECT c.*, u.full_name as user_name, u.image as user_image
            FROM comments c
            INNER JOIN users u ON c.user_id = u.user_id
            WHERE c.post_id = ?
            ORDER BY c.created_at ASC
        ");
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function addComment($post_id, $user_id, $content) {
        $stmt = $this->conn->prepare("
            INSERT INTO comments (post_id, user_id, content) 
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("iis", $post_id, $user_id, $content);
        $stmt->execute();
        return $this->conn->insert_id;
    }
    
    public function updateComment($comment_id, $content) {
        $stmt = $this->conn->prepare("UPDATE comments SET content = ? WHERE comment_id = ?");
        $stmt->bind_param("si", $content, $comment_id);
        return $stmt->execute();
    }
    
    public function deleteComment($comment_id) {
        $stmt = $this->conn->prepare("DELETE FROM comments WHERE comment_id = ?");
        $stmt->bind_param("i", $comment_id);
        return $stmt->execute();
    }
    
    public function deleteCommentsByPost($post_id) {
        $stmt = $this->conn->prepare("DELETE FROM comments WHERE post_id = ?");
        $stmt->bind_param("i", $post_id);
        return $stmt->execute();
    }
    
    public function getCommentCount($post_id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as count FROM comments WHERE post_id = ?");
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc()['count'];
    }

    public function getCommentById($comment_id) {
        $stmt = $this->conn->prepare("
            SELECT c.*, u.full_name as user_name, u.image as user_image
            FROM comments c
            INNER JOIN users u ON c.user_id = u.user_id
            WHERE c.comment_id = ?
        ");
        $stmt->bind_param("i", $comment_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>