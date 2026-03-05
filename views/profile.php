<?php
$page_title = 'Profile - SABAY Organization';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="content">
    <div class="profile-container" style="max-width: 650px; margin: 0 auto; background: var(--card-bg); padding: 30px 40px; border-radius: 20px; border: 1px solid var(--border-color);">
        <div class="profile-header d-flex align-items-center mb-4 pb-3 border-bottom" style="border-color: var(--border-color) !important;">
            <i class="bi bi-person-circle fs-2 text-warning"></i>
            <h3 class="ms-3 text-warning mb-0">Your Profile</h3>
        </div>

        <?php if ($user['user_id'] == 0): ?>
        <div class="alert alert-info mb-4">
            <i class="bi bi-info-circle me-2"></i>
            You are logged in as the system administrator. Profile editing is disabled for admin accounts.
        </div>
        <?php endif; ?>

        <div class="text-center mb-4">
            <?php 
            $image_path = '';
            if (!empty($user['image'])) {
                // Image is in database
                $image_path = BASE_URL . 'PFP/' . $user['image'];
            } elseif (!empty($_SESSION['image'])) {
                // Fallback to session image
                $image_path = BASE_URL . 'PFP/' . $_SESSION['image'];
            } else {
                // Default image
                $image_path = BASE_URL . 'assets/images/default.png';
            }
            ?>
            <img src="<?php echo $image_path; ?>" class="rounded-circle" alt="Profile Picture" 
                style="width: 150px; height: 150px; object-fit: cover; border: 4px solid var(--secondary-color); box-shadow: 0 8px 20px rgba(0,0,0,0.3);"
                onerror="this.onerror=null; this.src='<?php echo BASE_URL; ?>assets/images/default.png';">
        </div>

        <form action="<?php echo BASE_URL; ?>index.php?controller=user&action=updateProfile" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label text-warning">Profile Picture</label>
                <input type="file" name="profile_image" class="form-control" accept="image/*">
                <small class="text-muted">Leave empty to keep current picture</small>
            </div>

            <div class="mb-3">
                <label class="form-label text-warning">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-warning">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label text-warning">Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?php echo ($user['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?php echo ($user['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label text-warning">Age</label>
                <?php 
                $age = '';
                if (!empty($user['birth_date'])) {
                    $birth = new DateTime($user['birth_date']);
                    $now = new DateTime();
                    $age = $now->diff($birth)->y;
                }
                ?>
                <input type="number" name="age" class="form-control" value="<?php echo $age; ?>" required min="1" max="120">
            </div>

            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'officer'): ?>
            <div class="mb-3">
                <label class="form-label text-warning">Position</label>
                <select name="position" class="form-control" required>
                    <option value="President" <?php echo ($user['position_title'] ?? '') == 'President' ? 'selected' : ''; ?>>President</option>
                    <option value="Vice President" <?php echo ($user['position_title'] ?? '') == 'Vice President' ? 'selected' : ''; ?>>Vice President</option>
                    <option value="Secretary" <?php echo ($user['position_title'] ?? '') == 'Secretary' ? 'selected' : ''; ?>>Secretary</option>
                    <option value="Treasurer" <?php echo ($user['position_title'] ?? '') == 'Treasurer' ? 'selected' : ''; ?>>Treasurer</option>
                </select>
            </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-warning w-100 mt-3">
                <i class="bi bi-arrow-clockwise me-1"></i> Update Profile
            </button>
        </form>
    </div>
</div>


<?php
require_once __DIR__ . '/layouts/footer.php';
?>