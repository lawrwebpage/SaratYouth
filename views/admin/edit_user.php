<?php
$page_title = 'Edit User - SABAY Organization';
require_once __DIR__ . '/../layouts/header.php';

// Ensure user data is set
$user = $user ?? [];
$available_positions = $available_positions ?? [];
?>

<style>
/* Theme-aware styles */
.edit-container {
    max-width: 800px;
    margin: 0 auto;
}

.theme-card {
    background: var(--bg-color);
    backdrop-filter: blur(10px);
    border: 1px solid var(--border-color);
    border-radius: 15px;
    color: var(--text-color);
    transition: all 0.5s ease;
}

.theme-card .card-header {
    background: var(--primary-gradient);
    color: white;
    border-bottom: 1px solid var(--border-color);
    border-radius: 15px 15px 0 0 !important;
    padding: 1rem 1.5rem;
}

.theme-card .card-header h5 {
    margin: 0;
    font-weight: 600;
}

.theme-card .card-body {
    padding: 2rem;
}

/* Form styles */
.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    color: var(--text-color);
    font-weight: 500;
    margin-bottom: 0.5rem;
    display: block;
}

.form-label i {
    color: var(--secondary-color);
    margin-right: 8px;
}

.theme-input {
    background: var(--card-bg) !important;
    border: 2px solid var(--border-color) !important;
    border-radius: 10px !important;
    color: var(--text-color) !important;
    padding: 12px 15px !important;
    width: 100%;
    transition: all 0.3s ease;
}

.theme-input:focus {
    border-color: var(--secondary-color) !important;
    box-shadow: 0 0 0 3px rgba(255, 193, 7, 0.2) !important;
    outline: none;
}

.theme-input::placeholder {
    color: var(--text-color);
    opacity: 0.5;
}

.theme-select {
    background: var(--card-bg) !important;
    border: 2px solid var(--border-color) !important;
    border-radius: 10px !important;
    color: var(--text-color) !important;
    padding: 12px 15px !important;
    width: 100%;
    cursor: pointer;
}

.theme-select option {
    background: var(--bg-color) !important;
    color: var(--text-color) !important;
}

/* Radio and checkbox styles */
.radio-group {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.radio-option {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.radio-option input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: var(--secondary-color);
}

.radio-option span {
    color: var(--text-color);
}

/* Button styles */
.btn-save {
    background: var(--primary-gradient);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px 30px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(204, 0, 0, 0.4);
}

.btn-cancel {
    background: transparent;
    color: var(--text-color);
    border: 2px solid var(--border-color);
    border-radius: 10px;
    padding: 12px 30px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-cancel:hover {
    background: var(--card-bg);
    color: var(--text-color);
    border-color: var(--secondary-color);
}

/* Info alert */
.info-alert {
    background: rgba(255, 193, 7, 0.1);
    border-left: 4px solid var(--secondary-color);
    color: var(--text-color);
    padding: 1rem;
    border-radius: 10px;
    margin-bottom: 2rem;
}

.info-alert i {
    color: var(--secondary-color);
    margin-right: 10px;
}

/* Readonly field */
.theme-input[readonly] {
    background: var(--card-bg) !important;
    opacity: 0.7;
    cursor: not-allowed;
}

/* Image preview */
.image-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 3px solid var(--border-color);
    overflow: hidden;
    margin-bottom: 1rem;
    position: relative;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-upload-btn {
    background: var(--primary-gradient);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 8px 15px;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.image-upload-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(204, 0, 0, 0.3);
}

#imageInput {
    display: none;
}
</style>

<div class="content">
    <div class="d-flex align-items-center mb-4">
        <a href="<?php echo BASE_URL; ?>index.php?controller=admin&action=dashboard" class="btn-cancel me-3">
            <i class="bi bi-arrow-left"></i> Back
        </a>
        <h4 class="mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit User</h4>
    </div>

    <div class="edit-container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type'] === 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <i class="bi bi-<?php echo $_SESSION['message_type'] === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>-fill me-2"></i>
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
        <?php endif; ?>

        <?php if (empty($user)): ?>
            <div class="theme-card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">User not found</h5>
                    <p class="mb-4">The user you're trying to edit doesn't exist or has been deleted.</p>
                    <a href="<?php echo BASE_URL; ?>index.php?controller=admin&action=dashboard" class="btn-save">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="theme-card">
                <div class="card-header">
                    <h5><i class="bi bi-person-circle me-2"></i>Editing: <?php echo htmlspecialchars($user['full_name'] ?? ''); ?></h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>index.php?controller=admin&action=updateUser" enctype="multipart/form-data" id="editUserForm">
                        <input type="hidden" name="user_id" value="<?php echo $user['user_id'] ?? 0; ?>">
                        
                        <!-- Profile Image -->
                        <div class="text-center mb-4">
                            <div class="image-preview mx-auto">
                                <img src="<?php 
                                    if (!empty($user['image'])) {
                                        echo BASE_URL . 'assets/uploads/pfp/' . $user['image'];
                                    } else {
                                        echo BASE_URL . 'assets/images/default-avatar.png';
                                    }
                                ?>" alt="Profile" id="imagePreview">
                            </div>
                            <label for="imageInput" class="image-upload-btn">
                                <i class="bi bi-camera me-2"></i>Change Photo
                            </label>
                            <input type="file" id="imageInput" name="profile_image" accept="image/*">
                            <small class="d-block text-muted mt-2">Leave empty to keep current photo</small>
                        </div>

                        <!-- Full Name -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-person-fill"></i>Full Name
                            </label>
                            <input type="text" name="full_name" class="theme-input" 
                                   value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" 
                                   placeholder="Enter full name" required>
                        </div>

                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-envelope-fill"></i>Email Address
                            </label>
                            <input type="email" name="email" class="theme-input" 
                                   value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" 
                                   placeholder="Enter email address" required>
                        </div>

                        <!-- Gender -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-gender-ambiguous"></i>Gender
                            </label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="male" 
                                           <?php echo ($user['gender'] ?? '') === 'male' ? 'checked' : ''; ?> required>
                                    <span>Male</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="female" 
                                           <?php echo ($user['gender'] ?? '') === 'female' ? 'checked' : ''; ?> required>
                                    <span>Female</span>
                                </label>
                            </div>
                        </div>

                        <!-- Age/Birth Date -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-calendar-fill"></i>Age
                            </label>
                            <?php 
                                $age = '';
                                if (!empty($user['birth_date'])) {
                                    $birth = new DateTime($user['birth_date']);
                                    $now = new DateTime();
                                    $age = $now->diff($birth)->y;
                                }
                            ?>
                            <input type="number" name="age" class="theme-input" 
                                   value="<?php echo $age; ?>" 
                                   placeholder="Enter age" min="1" max="120" required>
                            <small class="text-muted">Age will be converted to birth date</small>
                        </div>

                        <!-- Role -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-shield-fill"></i>Role
                            </label>
                            <?php if (($user['full_name'] ?? '') === 'Lawrence'): ?>
                                <input type="text" class="theme-input" value="Admin" readonly>
                                <input type="hidden" name="role" value="admin">
                                <small class="text-warning d-block mt-2">
                                    <i class="bi bi-info-circle-fill me-1"></i>Admin role cannot be changed
                                </small>
                            <?php else: ?>
                                <select name="role" class="theme-select" id="roleSelect">
                                    <option value="user" <?php echo ($user['role'] ?? '') === 'user' ? 'selected' : ''; ?>>User</option>
                                    <option value="officer" <?php echo ($user['role'] ?? '') === 'officer' ? 'selected' : ''; ?>>Officer</option>
                                </select>
                            <?php endif; ?>
                        </div>

                        <!-- Position (for officers) -->
                        <div class="form-group" id="positionGroup" style="<?php echo ($user['role'] ?? '') === 'officer' ? '' : 'display: none;'; ?>">
                            <label class="form-label">
                                <i class="bi bi-briefcase-fill"></i>Position
                            </label>
                            <select name="position" class="theme-select" id="positionSelect">
                                <option value="">Select Position</option>
                                <?php foreach ($available_positions as $position): ?>
                                    <option value="<?php echo $position['title']; ?>" 
                                        <?php echo (isset($user['position_title']) && $user['position_title'] === $position['title']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($position['title']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Select position if user is an officer</small>
                        </div>

                        <!-- Account Status -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="bi bi-check-circle-fill"></i>Account Status
                            </label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="is_activated" value="1" 
                                           <?php echo (isset($user['is_activated']) && $user['is_activated'] == 1) ? 'checked' : ''; ?>>
                                    <span>Activated</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="is_activated" value="0" 
                                           <?php echo (!isset($user['is_activated']) || $user['is_activated'] == 0) ? 'checked' : ''; ?>>
                                    <span>Pending</span>
                                </label>
                            </div>
                        </div>

                        <!-- Info Alert -->
                        <div class="info-alert">
                            <i class="bi bi-info-circle-fill"></i>
                            <strong>Note:</strong> Changes made here will take effect immediately. The user will be notified of any changes to their account.
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex gap-3 justify-content-end">
                            <a href="<?php echo BASE_URL; ?>index.php?controller=admin&action=dashboard" class="btn-cancel">
                                <i class="bi bi-x-lg"></i> Cancel
                            </a>
                            <button type="submit" class="btn-save">
                                <i class="bi bi-check-lg"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show/hide position field based on role selection
    $('#roleSelect').on('change', function() {
        if ($(this).val() === 'officer') {
            $('#positionGroup').slideDown();
            $('#positionSelect').prop('required', true);
        } else {
            $('#positionGroup').slideUp();
            $('#positionSelect').prop('required', false);
        }
    });

    // Image preview
    $('#imageInput').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').attr('src', e.target.result);
            }
            reader.readAsDataURL(file);
        }
    });

    // Form validation
    $('#editUserForm').on('submit', function(e) {
        const role = $('#roleSelect').val();
        const position = $('#positionSelect').val();
        
        if (role === 'officer' && !position) {
            e.preventDefault();
            alertify.error('Please select a position for officer');
        }
    });
});

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?')) {
        window.location.href = '<?php echo BASE_URL; ?>index.php?controller=admin&action=deleteUser&user_id=' + userId;
    }
}
</script>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>