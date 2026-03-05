<?php
require_once __DIR__ . '/../models/postModel.php';
require_once __DIR__ . '/../models/commentModel.php';
require_once __DIR__ . '/../models/issueModel.php';

class PostController {
    private $postModel;
    private $commentModel;
    private $issueModel;
    
    public function __construct() {
        $this->postModel = new PostModel();
        $this->commentModel = new CommentModel();
        $this->issueModel = new IssueModel();
    }
    
    public function index() {
        $tag = $_GET['tag'] ?? null;
        require_once __DIR__ . '/../views/homepage.php';
    }
    
    // ========== AJAX: Get paginated posts for homepage ==========
    public function getPostsAjax() {
        $page = $_GET['page'] ?? 1;
        $limit = $_GET['limit'] ?? 5;
        $tag = $_GET['tag'] ?? null;
        $start = ($page - 1) * $limit;

        $posts = $this->postModel->getPostsPaginated($start, $limit, $tag);
        $total = $this->postModel->countPosts($tag);

        foreach ($posts as &$post) {
            $post['comments'] = $this->commentModel->getCommentsByPost($post['post_id']);
            $post['latest_status'] = $this->issueModel->getLatestStatus($post['post_id']);
            $post['formatted_date'] = date('M d, Y h:i A', strtotime($post['created_at']));
            $post['comment_count'] = count($post['comments']);
        }

        echo json_encode([
            'posts' => $posts,
            'current_page' => (int)$page,
            'total_pages' => ceil($total / $limit),
            'total' => (int)$total
        ]);
        exit;
    }
    
    // ========== AJAX: Get single post for editing ==========
    public function getPostAjax() {
        $post_id = $_GET['post_id'] ?? 0;
        $post = $this->postModel->getPostById($post_id);
        if (!$post) {
            echo json_encode(['success' => false, 'message' => 'Post not found']);
            exit;
        }
        // Optional ownership check (only owner/admin/officer can edit, but viewing is fine)
        echo json_encode(['success' => true, 'post' => $post]);
        exit;
    }

    // ========== AJAX: Update post ==========
    public function updatePostAjax() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Please login']);
            exit;
        }
        $post_id = $_POST['post_id'] ?? 0;
        $post = $this->postModel->getPostById($post_id);
        if (!$post) {
            echo json_encode(['success' => false, 'message' => 'Post not found']);
            exit;
        }
        // Check ownership or admin/officer
        if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'officer') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }

        $content = $_POST['content'] ?? '';
        $tag = $_POST['tag'] ?? '';
        $image_name = $post['image']; // keep old image by default

        // Handle new image upload
        if (!empty($_FILES['image']['name'])) {
            $upload_path = UPLOAD_PATH;
            if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);
            $file_name = time() . '_' . basename($_FILES['image']['name']);
            $target_file = $upload_path . $file_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Delete old image if exists
                if (!empty($post['image']) && file_exists($upload_path . $post['image'])) {
                    unlink($upload_path . $post['image']);
                }
                $image_name = $file_name;
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
                exit;
            }
        }

        if ($this->postModel->updatePost($post_id, $content, $tag, $image_name)) {
            echo json_encode(['success' => true, 'message' => 'Post updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Update failed']);
        }
        exit;
    }

    // ========== AJAX: Delete post ==========
    public function deletePostAjax() {
        $post_id = $_POST['post_id'] ?? 0;
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Please login']);
            exit;
        }
        $post = $this->postModel->getPostById($post_id);
        if (!$post) {
            echo json_encode(['success' => false, 'message' => 'Post not found']);
            exit;
        }
        // Allow owner, admin, officer
        if ($post['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'officer') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        if ($post && !empty($post['image'])) {
            $image_path = UPLOAD_PATH . $post['image'];
            if (file_exists($image_path)) unlink($image_path);
        }
        if ($this->postModel->deletePost($post_id)) {
            echo json_encode(['success' => true, 'message' => 'Post deleted successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete post.']);
        }
        exit;
    }

    // ========== AJAX: Add comment ==========
    public function addCommentAjax() {
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Please login to comment']);
            exit;
        }
        $post_id = $_POST['post_id'] ?? 0;
        $content = $_POST['comment'] ?? '';
        $user_id = $_SESSION['user_id'];

        if (empty($content)) {
            echo json_encode(['success' => false, 'message' => 'Comment cannot be empty']);
            exit;
        }

        $comment_id = $this->commentModel->addComment($post_id, $user_id, $content);
        if ($comment_id) {
            $comment = $this->commentModel->getCommentById($comment_id);
            echo json_encode(['success' => true, 'message' => 'Comment added', 'comment' => $comment]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add comment']);
        }
        exit;
    }

    // Original non-AJAX methods (kept for fallback)
    public function addPost() { /* unchanged */ }
    public function addComment() { /* unchanged */ }
    public function deletePost() { /* unchanged */ }
}
?>