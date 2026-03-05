<?php
$page_title = 'Admin Dashboard - SABAY Organization';
require_once __DIR__ . '/../layouts/header.php';

$available_positions = $available_positions ?? [];
$user_count = $user_count ?? 0;
$officer_count = $officer_count ?? 0;
$members = $members ?? [];
?>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<style>
    /* DataTables search and show entries styling */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        color: var(--text-color) !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        background-color: var(--card-bg) !important;
        color: var(--text-color) !important;
        border: 1px solid var(--border-color) !important;
        border-radius: 4px;
        padding: 4px 8px;
    }

    .dataTables_wrapper .dataTables_length select option {
        background-color: var(--bg-color) !important;
        color: var(--text-color) !important;
    }
</style>

<div class="content">
    <h4 class="mb-4"><i class="bi bi-shield-lock-fill me-2 text-warning"></i>Admin Dashboard</h4>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3><?php echo count($members); ?></h3>
                    <p class="mb-0">Total Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3><?php echo $officer_count; ?></h3>
                    <p class="mb-0">Officers</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h3><?php echo $user_count; ?></h3>
                    <p class="mb-0">Regular Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3>1</h3>
                    <p class="mb-0">Admin</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-dark border-warning mb-3">
                <div class="card-body">
                    <h5 class="text-warning"><i class="bi bi-upload me-2"></i>Import Users</h5>
                    <form action="<?php echo BASE_URL; ?>index.php?controller=admin&action=import" method="POST" enctype="multipart/form-data">
                        <div class="row g-3 align-items-center">
                            <div class="col-auto">
                                <input type="file" name="importer" class="form-control bg-dark text-white border-warning" required>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="btn btn-warning">Import</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-dark border-warning mb-3 h-100">
                <div class="card-body d-flex flex-column">
                    <h5 class="text-warning"><i class="bi bi-speedometer2 me-2"></i>Quick Actions</h5>
                    <div class="mt-auto">
                        <a href="<?php echo BASE_URL; ?>index.php?controller=issue&action=analytics" class="btn btn-warning btn-sm me-2"><i class="bi bi-graph-up"></i> View Analytics</a>
                        <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#registerUserModal"><i class="bi bi-person-plus me-2"></i> Register Users</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card bg-dark border-warning">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>User Management</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="usersTable" class="table table-dark table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Age</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Register User Modal -->
<div class="modal fade" id="registerUserModal" tabindex="-1" aria-labelledby="registerUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-warning"><i class="bi bi-person-plus-fill me-2"></i>Register New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?php echo BASE_URL; ?>index.php?controller=admin&action=registerUserAjax" data-ajax="true" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" name="age" class="form-control" min="1" max="120" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" id="modalRoleSelect" required>
                            <option value="">Select Role</option>
                            <option value="user">User</option>
                            <option value="officer">Officer</option>
                        </select>
                    </div>
                    <div class="mb-3" id="modalPositionGroup" style="display: none;">
                        <label class="form-label">Position</label>
                        <select name="position" class="form-control">
                            <option value="">Select Position</option>
                            <?php foreach ($available_positions as $position): ?>
                                <option value="<?php echo htmlspecialchars($position['title']); ?>"><?php echo htmlspecialchars($position['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill me-2"></i>A temporary password will be generated and sent to the user's email.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Register User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-warning"><i class="bi bi-pencil-square me-2"></i>Edit User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Content loaded via AJAX -->
                <div class="text-center">
                    <div class="spinner-border text-warning"></div> Loading...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title text-warning">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-white">Are you sure you want to delete this user?</p>
                <p class="text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show/hide position field based on role in register modal
    $('#modalRoleSelect').on('change', function() {
        if ($(this).val() === 'officer') {
            $('#modalPositionGroup').slideDown();
        } else {
            $('#modalPositionGroup').slideUp();
        }
    });
});
</script>

<?php
require_once __DIR__ . '/../layouts/footer.php';
?>