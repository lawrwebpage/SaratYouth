<?php
$page_title = 'Officials - SABAY Organization';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="content">
    <h4 class="mb-4"><i class="bi bi-people-fill me-2 text-warning"></i>Zone Officials</h4>
    
    <div class="row">
        <?php if (!empty($officers)): ?>
            <?php foreach ($officers as $officer): ?>
                <div class="col-md-6 mb-4">
                    <!-- Removed bg-dark and let CSS handle background via .card -->
                    <div class="card border-warning h-100">
                        <div class="card-body d-flex align-items-center">
                            <div class="me-3">
                                <img src="<?php 
                                    if (!empty($officer['image'])) {
                                        echo BASE_URL . 'PFP/' . $officer['image'];
                                    } else {
                                        echo BASE_URL . 'assets/images/default.png';
                                    }
                                ?>" class="rounded-circle" alt="<?php echo htmlspecialchars($officer['full_name']); ?>" 
                                     style="width: 100px; height: 100px; object-fit: cover; border: 3px solid var(--secondary-color);">
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="text-warning mb-1"><?php echo htmlspecialchars($officer['full_name']); ?></h5>
                                <!-- Removed text-white, now inherits card text color (var(--text-color)) -->
                                <p class="mb-2"><strong><?php echo htmlspecialchars($officer['position_title']); ?></strong></p>
                                <?php 
                                $age = '';
                                if (!empty($officer['birth_date'])) {
                                    $birth = new DateTime($officer['birth_date']);
                                    $now = new DateTime();
                                    $age = $now->diff($birth)->y;
                                }
                                ?>
                                <small class="text-muted">Age: <?php echo $age; ?> | Gender: <?php echo ucfirst($officer['gender']); ?></small>
                                <br>
                                <small class="text-muted">
                                    Term: <?php echo date('M d, Y', strtotime($officer['term_start'])); ?> - 
                                    <?php echo $officer['term_end'] ? date('M d, Y', strtotime($officer['term_end'])) : 'Present'; ?>
                                </small>
                            </div>
                            <div>
                                <button class="btn btn-outline-warning btn-sm email-btn" data-email="<?php echo $officer['email']; ?>">
                                    <i class="bi bi-envelope"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-people display-4 text-warning mb-3"></i>
                    <h5 class="text-white">No officers registered yet</h5>
                    <p class="text-muted">Check back later for updates</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Email Modal (theme‑aware) -->
<div class="modal fade" id="emailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <!-- Removed bg-dark, let CSS handle modal background -->
        <div class="modal-content">
            <div class="modal-header border-warning">
                <h5 class="modal-title text-warning"><i class="bi bi-envelope-fill me-2"></i>Send Email</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="emailForm" method="post" enctype="multipart/form-data" action="<?php echo BASE_URL; ?>index.php?controller=mail&action=sendMail">
                    <div class="mb-3">
                        <label class="form-label">To</label>
                        <input type="email" class="form-control" id="emailTo" name="receiver" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" name="message" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Attachments</label>
                        <input type="file" class="form-control" name="attachment[]" multiple>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Send Email</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    const emailModal = new bootstrap.Modal(document.getElementById('emailModal'));
    
    $('.email-btn').click(function() {
        $('#emailTo').val($(this).data('email'));
        emailModal.show();
    });
});
</script>

<?php
require_once __DIR__ . '/layouts/footer.php';
?>