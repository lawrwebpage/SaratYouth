<?php
$page_title = 'Home - SABAY Organization';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="content">
    <h4 class="mb-3"><i class="bi bi-megaphone me-2"></i>Community Announcements</h4>

    <!-- Tag Filter -->
    <div class="mb-4">
        <span class="text-warning me-2"><i class="bi bi-tags"></i> Filter by tag:</span>
        <div class="btn-group flex-wrap" role="group" aria-label="Tag filters">
            <button type="button" class="btn btn-outline-warning filter-tag active" data-tag="">All</button>
            <button type="button" class="btn btn-outline-warning filter-tag" data-tag="Drainage">Drainage</button>
            <button type="button" class="btn btn-outline-warning filter-tag" data-tag="Waste">Waste</button>
            <button type="button" class="btn btn-outline-warning filter-tag" data-tag="Road Issue">Road Issue</button>
            <button type="button" class="btn btn-outline-warning filter-tag" data-tag="Street Light">Street Light</button>
            <button type="button" class="btn btn-outline-warning filter-tag" data-tag="Other">Other</button>
        </div>
    </div>

    <!-- Post Form (AJAX) -->
    <?php if (isset($_SESSION['user_id'])): ?>
    <form action="<?php echo BASE_URL; ?>index.php?controller=post&action=addPostAjax" method="post" enctype="multipart/form-data" data-ajax="true" class="mb-4 p-4 rounded" style="background: var(--card-bg);">
        <div class="mb-3">
            <label for="tag" class="form-label text-warning"><i class="bi bi-tag me-1"></i>Concern Type</label>
            <select name="tag" id="tag" class="form-control">
                <option value="">Auto Detect</option>
                <option value="Drainage">Drainage</option>
                <option value="Waste">Waste / Garbage</option>
                <option value="Road Issue">Road Issue</option>
                <option value="Street Light">Street Light</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="mb-3">
            <textarea name="content" class="form-control" placeholder="Share something with the community..." rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label text-warning"><i class="bi bi-image me-1"></i>Upload Image (Optional)</label>
            <input type="file" name="image" accept="image/*" class="form-control">
        </div>
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-send me-1"></i> Post Announcement
        </button>
    </form>
    <?php endif; ?>

    <!-- Posts Container -->
    <div id="postsContainer"></div>

    <!-- Load More Button -->
    <div class="text-center mt-4">
        <button id="loadMoreBtn" class="btn btn-outline-warning" data-page="1">Load More</button>
    </div>

    <!-- Hidden input for current tag -->
    <input type="hidden" id="currentTag" value="<?php echo htmlspecialchars($_GET['tag'] ?? ''); ?>">
</div>

<!-- Update Status Modal (for admin/officer) -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-warning"><i class="bi bi-pencil-square me-2"></i>Update Issue Status</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="updateStatusForm">
                    <input type="hidden" name="post_id" id="status_post_id">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="status_select" class="form-control" required>
                            <option value="Pending">Pending</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Resolved">Resolved</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Progress Note</label>
                        <textarea name="progress_note" id="progress_note" class="form-control" rows="4" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="saveStatusBtn">Update Status</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Post Modal -->
<div class="modal fade" id="editPostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-warning"><i class="bi bi-pencil-square me-2"></i>Edit Post</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editPostForm" enctype="multipart/form-data">
                    <input type="hidden" name="post_id" id="edit_post_id">
                    <div class="mb-3">
                        <label class="form-label">Concern Type</label>
                        <select name="tag" id="edit_tag" class="form-control">
                            <option value="">Auto Detect</option>
                            <option value="Drainage">Drainage</option>
                            <option value="Waste">Waste / Garbage</option>
                            <option value="Road Issue">Road Issue</option>
                            <option value="Street Light">Street Light</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea name="content" id="edit_content" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image (optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="saveEditPostBtn">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<script>
// Pass user role and current user ID to JavaScript
window.role = '<?php echo $_SESSION['role'] ?? ''; ?>';
window.currentUserId = <?php echo json_encode($_SESSION['user_id'] ?? 0); ?>;
</script>

<?php
require_once __DIR__ . '/layouts/footer.php';
?>