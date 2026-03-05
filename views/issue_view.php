<?php
$page_title = 'Issue Progress - SABAY Organization';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="content">
    <h4 class="mb-4"><i class="bi bi-megaphone me-2 text-warning"></i>Issue Progress Tracker</h4>

    <!-- Issue Details -->
    <div class="card bg-dark border-warning mb-4">
        <div class="card-body">
            <h5 class="text-warning mb-3"><?php echo htmlspecialchars($post['user_name']); ?>'s Concern</h5>
            <p class="text-white"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
            <?php if (!empty($post['image'])): ?>
                <div class="text-center mt-3">
                    <img src="<?php echo BASE_URL; ?>uploads/<?php echo $post['image']; ?>" 
                         class="img-fluid rounded" alt="Issue Image" style="max-height: 300px;">
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Current Status -->
    <div class="card bg-dark border-warning mb-4">
        <div class="card-body">
            <h5 class="text-warning mb-3">Current Status</h5>
            <?php if ($status): ?>
                <?php
                $badgeClass = 'bg-danger';
                if ($status['status'] === 'In Progress') $badgeClass = 'bg-warning text-dark';
                elseif ($status['status'] === 'Resolved') $badgeClass = 'bg-success';
                ?>
                <p class="text-white">
                    <strong>Status:</strong> 
                    <span class="badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($status['status']); ?></span>
                </p>
                <p class="text-white"><strong>Last Update:</strong> <?php echo date('M d, Y h:i A', strtotime($status['updated_at'])); ?></p>
                <p class="text-white"><strong>Progress Note:</strong><br><?php echo nl2br(htmlspecialchars($status['progress_note'])); ?></p>
                <p class="text-white"><strong>Updated By:</strong> <?php echo htmlspecialchars($status['updated_by_name']); ?></p>
            <?php else: ?>
                <p class="text-light">No progress updates yet.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status History -->
    <?php if (!empty($history) && count($history) > 1): ?>
    <div class="card bg-dark border-warning mb-4">
        <div class="card-body">
            <h5 class="text-warning mb-3">Status History</h5>
            <div class="timeline">
                <?php foreach ($history as $entry): ?>
                    <?php if ($entry['issue_status_id'] != ($status['issue_status_id'] ?? 0)): ?>
                        <div class="mb-3 pb-3 border-bottom border-secondary">
                            <p class="text-white">
                                <strong><?php echo date('M d, Y h:i A', strtotime($entry['updated_at'])); ?></strong><br>
                                Status: <span class="badge bg-secondary"><?php echo $entry['status']; ?></span><br>
                                Note: <?php echo nl2br(htmlspecialchars($entry['progress_note'])); ?><br>
                                By: <?php echo htmlspecialchars($entry['updated_by_name']); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Update Form (for admin/officers) -->
    <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'officer'])): ?>
    <div class="card bg-dark border-warning">
        <div class="card-body">
            <h5 class="text-warning mb-3"><i class="bi bi-pencil-square"></i> Update Issue Progress</h5>
            <form action="<?php echo BASE_URL; ?>index.php?controller=issue&action=updateStatus" method="post">
                <input type="hidden" name="post_id" value="<?php echo $post['post_id']; ?>">
                
                <div class="mb-3">
                    <label class="form-label text-white">Status</label>
                    <select name="status" class="form-control bg-dark text-white border-warning" required>
                        <option value="Pending" <?php echo ($status && $status['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="In Progress" <?php echo ($status && $status['status'] == 'In Progress') ? 'selected' : ''; ?>>In Progress</option>
                        <option value="Resolved" <?php echo ($status && $status['status'] == 'Resolved') ? 'selected' : ''; ?>>Resolved</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-white">Progress Note</label>
                    <textarea name="progress_note" class="form-control bg-dark text-white border-warning" rows="4" required><?php echo $status ? htmlspecialchars($status['progress_note']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-warning w-100">Update Status</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="<?php echo BASE_URL; ?>index.php?controller=post&action=index" class="btn btn-outline-warning">
            <i class="bi bi-arrow-left"></i> Back to Announcements
        </a>
    </div>
</div>

<?php
require_once __DIR__ . '/layouts/footer.php';
?>