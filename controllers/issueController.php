<?php
require_once __DIR__ . '/../models/postModel.php';
require_once __DIR__ . '/../models/issueModel.php';
require_once __DIR__ . '/../models/userModel.php';

error_log("===== SESSION DEBUG =====");
error_log("User ID: " . ($_SESSION['user_id'] ?? 'NOT SET'));
error_log("Role: " . ($_SESSION['role'] ?? 'NOT SET'));
error_log("=========================");  

class IssueController {
    private $postModel;
    private $issueModel;
    private $userModel;
    
    public function __construct() {
        $this->postModel = new PostModel();
        $this->issueModel = new IssueModel();
        $this->userModel = new UserModel();
    }
    
    public function view() {
        $post_id = $_GET['post_id'] ?? 0;
        
        $post = $this->postModel->getPostById($post_id);
        $status = $this->issueModel->getLatestStatus($post_id);
        $history = $this->issueModel->getStatusHistory($post_id);
        
        require_once __DIR__ . '/../views/issue_view.php';
    }
    
    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=issue&action=view&post_id=' . ($_POST['post_id'] ?? 0));
            exit;
        }
        
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'officer')) {
            $_SESSION['message'] = 'Unauthorized access.';
            $_SESSION['message_type'] = 'error';
            header('Location: index.php?controller=post&action=index');
            exit;
        }
        
        $post_id = $_POST['post_id'] ?? 0;
        $status = $_POST['status'] ?? '';
        $progress_note = $_POST['progress_note'] ?? '';
        $updated_by = $_SESSION['user_id'];
        
        if (empty($status) || empty($progress_note)) {
            $_SESSION['message'] = 'Please complete all fields.';
            $_SESSION['message_type'] = 'error';
            header('Location: index.php?controller=issue&action=view&post_id=' . $post_id);
            exit;
        }
        
        if ($this->issueModel->updateStatus($post_id, $status, $progress_note, $updated_by)) {
            $_SESSION['message'] = 'Issue status updated successfully!';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to update issue status.';
            $_SESSION['message_type'] = 'error';
        }
        
        header('Location: index.php?controller=issue&action=view&post_id=' . $post_id);
        exit;
    }
    
    public function analytics() {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'officer')) {
            $_SESSION['message'] = 'You must be logged in as admin or officer to view analytics.';
            $_SESSION['message_type'] = 'error';
            header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
            exit;
        }

        // Get filter parameters
        $filters = [
            'month' => $_GET['month'] ?? '',
            'year' => $_GET['year'] ?? '',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date' => $_GET['end_date'] ?? '',
            'status' => $_GET['status'] ?? ''
        ];
        
        // Get stats
        $total_issues = $this->getTotalIssues($filters);
        $pending_count = $this->getStatusCount('Pending', $filters);
        $in_progress_count = $this->getStatusCount('In Progress', $filters);
        $resolved_count = $this->getStatusCount('Resolved', $filters);
        
        $weekly = $this->issueModel->getStatusStats('week', $filters['start_date'], $filters['end_date'], $filters['status']);
        $monthly = $this->issueModel->getStatusStats('month', $filters['start_date'], $filters['end_date'], $filters['status']);
        $yearly = $this->issueModel->getStatusStats('year', $filters['start_date'], $filters['end_date'], $filters['status']);
        
        $weekly_issues = $this->issueModel->getFrequentIssues('week', $filters['start_date'], $filters['end_date'], $filters['status']);
        $monthly_issues = $this->issueModel->getFrequentIssues('month', $filters['start_date'], $filters['end_date'], $filters['status']);
        $yearly_issues = $this->issueModel->getFrequentIssues('year', $filters['start_date'], $filters['end_date'], $filters['status']);
        
        $data = [
            'filters' => $filters,
            'total_issues' => $total_issues,
            'pending_count' => $pending_count,
            'in_progress_count' => $in_progress_count,
            'resolved_count' => $resolved_count,
            'weekly' => $weekly,
            'monthly' => $monthly,
            'yearly' => $yearly,
            'weekly_issues' => $weekly_issues,
            'monthly_issues' => $monthly_issues,
            'yearly_issues' => $yearly_issues
        ];
        
        require_once __DIR__ . '/../views/issue_analytics.php';
    }
    
    private function getTotalIssues($filters) {
        $stats = $this->issueModel->getStatusStats('all', $filters['start_date'], $filters['end_date'], $filters['status']);
        return $stats['total'] ?? 0;
    }
    
    private function getStatusCount($status, $filters) {
        $stats = $this->issueModel->getStatusStats('all', $filters['start_date'], $filters['end_date'], $status);
        
        switch ($status) {
            case 'Pending':
                return $stats['pending'] ?? 0;
            case 'In Progress':
                return $stats['in_progress'] ?? 0;
            case 'Resolved':
                return $stats['resolved'] ?? 0;
            default:
                return 0;
        }
    }

    public function updateStatusAjax() {
        if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'officer')) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
        $post_id = $_POST['post_id'] ?? 0;
        $status = $_POST['status'] ?? '';
        $progress_note = $_POST['progress_note'] ?? '';
        $updated_by = $_SESSION['user_id'];

        if (empty($status) || empty($progress_note)) {
            echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
            exit;
        }

        if ($this->issueModel->updateStatus($post_id, $status, $progress_note, $updated_by)) {
            echo json_encode([
                'success' => true,
                'message' => 'Status updated successfully',
                'post_id' => $post_id,
                'status' => $status
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update status']);
        }
        exit;
    }
    
    public function export() {
        // Get filter parameters
        $filters = [
            'month' => $_GET['month'] ?? '',
            'year' => $_GET['year'] ?? '',
            'start_date' => $_GET['start_date'] ?? '',
            'end_date' => $_GET['end_date'] ?? '',
            'status' => $_GET['status'] ?? ''
        ];
        
        $weekly = $this->issueModel->getStatusStats('week', $filters['start_date'], $filters['end_date'], $filters['status']);
        $monthly = $this->issueModel->getStatusStats('month', $filters['start_date'], $filters['end_date'], $filters['status']);
        $yearly = $this->issueModel->getStatusStats('year', $filters['start_date'], $filters['end_date'], $filters['status']);
        
        $weekly_issues = $this->issueModel->getFrequentIssues('week', $filters['start_date'], $filters['end_date'], $filters['status']);
        $monthly_issues = $this->issueModel->getFrequentIssues('month', $filters['start_date'], $filters['end_date'], $filters['status']);
        $yearly_issues = $this->issueModel->getFrequentIssues('year', $filters['start_date'], $filters['end_date'], $filters['status']);
        
        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="issue_analytics_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // Write CSV headers
        fputcsv($output, ['Period', 'Pending', 'In Progress', 'Resolved']);
        
        // Write status data
        fputcsv($output, ['Weekly', 
            $weekly['pending'] ?? 0, 
            $weekly['in_progress'] ?? 0, 
            $weekly['resolved'] ?? 0
        ]);
        fputcsv($output, ['Monthly', 
            $monthly['pending'] ?? 0, 
            $monthly['in_progress'] ?? 0, 
            $monthly['resolved'] ?? 0
        ]);
        fputcsv($output, ['Yearly', 
            $yearly['pending'] ?? 0, 
            $yearly['in_progress'] ?? 0, 
            $yearly['resolved'] ?? 0
        ]);
        
        fputcsv($output, []);
        
        // Write frequent issues headers
        fputcsv($output, ['Top Concerns - Weekly']);
        fputcsv($output, ['Issue Type', 'Count']);
        foreach ($weekly_issues as $issue) {
            fputcsv($output, [$issue['tag'] ?? 'Uncategorized', $issue['count']]);
        }
        
        fputcsv($output, []);
        fputcsv($output, ['Top Concerns - Monthly']);
        fputcsv($output, ['Issue Type', 'Count']);
        foreach ($monthly_issues as $issue) {
            fputcsv($output, [$issue['tag'] ?? 'Uncategorized', $issue['count']]);
        }
        
        fputcsv($output, []);
        fputcsv($output, ['Top Concerns - Yearly']);
        fputcsv($output, ['Issue Type', 'Count']);
        foreach ($yearly_issues as $issue) {
            fputcsv($output, [$issue['tag'] ?? 'Uncategorized', $issue['count']]);
        }
        
        fclose($output);
        exit;
    }
}
?>