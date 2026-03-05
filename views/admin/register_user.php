<?php
$page_title = 'Register User - SABAY Organization';
require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0"><i class="bi bi-person-plus"></i> Register New User</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo BASE_URL; ?>index.php?controller=admin&action=registerUser">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-warning">Full Name</label>
                                <input type="text" name="name" class="form-control bg-dark text-white border-warning" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-warning">Email</label>
                                <input type="email" name="email" class="form-control bg-dark text-white border-warning" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-warning">Gender</label>
                                <select name="gender" class="form-control bg-dark text-white border-warning" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-warning">Age</label>
                                <input type="number" name="age" class="form-control bg-dark text-white border-warning" min="1" max="120" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-warning">Password</label>
                                <div class="input-group">
                                    <input type="text" class="form-control bg-dark text-white border-warning" id="password" name="password" readonly required>
                                    <button type="button" class="btn btn-warning" onclick="generatePassword()">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Temporary password will be auto-generated</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-warning">Role</label>
                                <select name="role" class="form-control bg-dark text-white border-warning" id="role" onchange="togglePosition()" required>
                                    <option value="">Select Role</option>
                                    <option value="user">Regular User</option>
                                    <option value="officer">Officer</option>
                                </select>
                            </div>
                        </div>

                        <div class="row" id="positionSection" style="display: none;">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-warning">Position</label>
                                <select name="position" class="form-control bg-dark text-white border-warning" id="position">
                                    <option value="">Select Position</option>
                                    <?php foreach ($available_positions as $pos): ?>
                                        <option value="<?php echo $pos['title']; ?>"><?php echo $pos['title']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-warning me-2">Register User</button>
                            <button type="reset" class="btn btn-outline-warning" onclick="resetForm()">Reset</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Users Table -->
            <div class="card bg-dark border-warning mt-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-people"></i> Existing Users</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-dark table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($members)): ?>
                                    <?php foreach ($members as $member): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($member['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($member['email']); ?></td>
                                            <td>
                                                <?php if ($member['full_name'] === 'Lawrence'): ?>
                                                    <span class="badge bg-danger">Admin</span>
                                                <?php else: ?>
                                                    <span class="badge bg-<?php echo $member['role'] == 'officer' ? 'warning' : 'secondary'; ?>">
                                                        <?php echo ucfirst($member['role']); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($member['is_activated']): ?>
                                                    <span class="badge bg-success">Activated</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center">No users found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generatePassword() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789!@#$%^&*';
    let password = '';
    for (let i = 0; i < 10; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('password').value = password;
}

function togglePosition() {
    const role = document.getElementById('role').value;
    const positionSection = document.getElementById('positionSection');
    const positionSelect = document.getElementById('position');
    
    if (role === 'officer') {
        positionSection.style.display = 'block';
        positionSelect.required = true;
    } else {
        positionSection.style.display = 'none';
        positionSelect.required = false;
        positionSelect.value = '';
    }
}

function resetForm() {
    generatePassword();
    document.getElementById('role').value = '';
    togglePosition();
}

// Generate password on page load
document.addEventListener('DOMContentLoaded', function() {
    generatePassword();
});
</script>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>