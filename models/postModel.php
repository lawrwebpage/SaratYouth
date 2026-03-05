<?php
require_once __DIR__ . '/../config/database.php';

class PostModel {
    private $conn;
    
    public function __construct() {
        $this->conn = getDBConnection();
    }
    
    public function getAllPosts($tag = null) {
        $sql = "SELECT p.*, u.full_name as user_name, u.image as user_image,
                       (SELECT COUNT(*) FROM comments WHERE post_id = p.post_id) as comment_count
                FROM posts p
                INNER JOIN users u ON p.user_id = u.user_id";
        if ($tag && $tag !== 'All') {
            $sql .= " WHERE p.tag = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $tag);
        } else {
            $stmt = $this->conn->prepare($sql);
        }
        $sql .= " ORDER BY p.created_at DESC";
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // For AJAX pagination
    public function getPostsPaginated($start, $limit, $tag = null) {
        $sql = "SELECT p.*, u.full_name as user_name, u.image as user_image,
                    (SELECT COUNT(*) FROM comments WHERE post_id = p.post_id) as comment_count
                FROM posts p
                INNER JOIN users u ON p.user_id = u.user_id";
        if ($tag && $tag !== 'All') {
            $sql .= " WHERE p.tag = ?";
            $stmt = $this->conn->prepare($sql . " ORDER BY p.created_at DESC LIMIT ?, ?");
            $stmt->bind_param("sii", $tag, $start, $limit);
        } else {
            $stmt = $this->conn->prepare($sql . " ORDER BY p.created_at DESC LIMIT ?, ?");
            $stmt->bind_param("ii", $start, $limit);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function countPosts($tag = null) {
        $sql = "SELECT COUNT(*) as total FROM posts";
        if ($tag && $tag !== 'All') {
            $sql .= " WHERE tag = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $tag);
        } else {
            $stmt = $this->conn->prepare($sql);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    public function getPostById($post_id) {
        $stmt = $this->conn->prepare("
            SELECT p.*, u.full_name as user_name, u.image as user_image
            FROM posts p
            INNER JOIN users u ON p.user_id = u.user_id
            WHERE p.post_id = ?
        ");

        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function createPost($user_id, $content, $tag = null, $image = null) {
        $stmt = $this->conn->prepare("
            INSERT INTO posts (user_id, content, tag, image) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("isss", $user_id, $content, $tag, $image);
        $stmt->execute();
        return $this->conn->insert_id;
    }
    
    public function updatePost($post_id, $content, $tag = null, $image = null) {
        $sql = "UPDATE posts SET content = ?, tag = ?";
        $params = [$content, $tag];
        $types = "ss";

        if ($image !== null) {
            $sql .= ", image = ?";
            $params[] = $image;
            $types .= "s";
        }

        $sql .= " WHERE post_id = ?";
        $params[] = $post_id;
        $types .= "i";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        return $stmt->execute();
    }
        
    public function deletePost($post_id) {
        $stmt = $this->conn->prepare("DELETE FROM posts WHERE post_id = ?");
        $stmt->bind_param("i", $post_id);
        return $stmt->execute();
    }
    
    public function getPostsByTag($tag) {
        return $this->getAllPosts($tag);
    }
    
    public function getPostsByUser($user_id) {
        $stmt = $this->conn->prepare("
            SELECT * FROM posts 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");

        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function getPostCount() {
        $result = $this->conn->query("SELECT COUNT(*) as count FROM posts");
        return $result->fetch_assoc()['count'];
    }
    
    public function __destruct() {
        if ($this->conn) $this->conn->close();
    }
}
?>