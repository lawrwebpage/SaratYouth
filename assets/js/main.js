$(document).ready(function() {
    // ========== GLOBAL AJAX SETUP ==========
    $.ajaxSetup({
        dataType: 'json',
        beforeSend: function() {
            // Optional: show global loading overlay
        }
    });

    // ========== ADMIN DASHBOARD ==========
    if ($('#usersTable').length) {
        window.userTable = $('#usersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: BASE_URL + 'index.php?controller=admin&action=getUsersAjax',
                type: 'GET'
            },
            columns: [
                { data: 'user_id' },
                { data: 'full_name' },
                { data: 'gender' },
                { data: 'email' },
                { data: 'age' },
                { data: 'role' },
                { data: 'status' },
                { data: 'actions', orderable: false }
            ],
            order: [[0, 'desc']],
            language: {
                processing: '<div class="spinner-border text-warning"></div>'
            }
        });

        setInterval(function() {
            window.userTable.ajax.reload(null, false);
        }, 30000);
    }

    // ========== EVENT DELEGATION ==========
    $(document).on('click', '.edit-user', function() {
        var userId = $(this).data('id');
        $('#editUserModal').modal('show');
        $('#editUserModal .modal-body').html('<div class="text-center"><div class="spinner-border text-warning"></div> Loading...</div>');
        
        $.ajax({
            url: BASE_URL + 'index.php?controller=admin&action=getUserAjax',
            data: { user_id: userId },
            success: function(user) {
                var html = generateEditForm(user);
                $('#editUserModal .modal-body').html(html);
            },
            error: function(xhr, status, error) {
                console.error('Error loading user:', error);
                alertify.error('Could not load user data');
                $('#editUserModal').modal('hide');
            }
        });
    });

    $(document).on('click', '.delete-user', function() {
        var userId = $(this).data('id');
        $('#deleteConfirmModal').data('id', userId).modal('show');
    });

    $('#confirmDeleteBtn').click(function() {
        var userId = $('#deleteConfirmModal').data('id');
        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Deleting...');

        $.ajax({
            url: BASE_URL + 'index.php?controller=admin&action=deleteUserAjax',
            type: 'POST',
            data: { user_id: userId },
            success: function(res) {
                if (res.success) {
                    alertify.success(res.message);
                    window.userTable.ajax.reload(null, false);
                } else {
                    alertify.error(res.message);
                }
                $('#deleteConfirmModal').modal('hide');
            },
            error: function(xhr, status, error) {
                console.error('Delete error:', error);
                alertify.error('Server error');
            },
            complete: function() {
                btn.prop('disabled', false).html('Delete');
            }
        });
    });

    // ========== AJAX FORM HANDLER ==========
    $(document).on('submit', 'form[data-ajax="true"]', function(e) {
        e.preventDefault();
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        var originalText = btn.html();

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Processing...');

        $.ajax({
            url: form.attr('action'),
            type: form.attr('method') || 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alertify.success(response.message);
                    form[0].reset();
                    if (form.closest('.modal').length) {
                        form.closest('.modal').modal('hide');
                    }
                    if (window.userTable) {
                        window.userTable.ajax.reload();
                    }
                    // If on homepage, reload posts
                    if ($('#postsContainer').length) {
                        loadPosts(1);
                    }
                } else {
                    alertify.error(response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX form error:', error);
                alertify.error('An error occurred. Please try again.');
            },
            complete: function() {
                btn.prop('disabled', false).html(originalText);
            }
        });
    });

    // ========== HOMEPAGE POSTS ==========
    if ($('#postsContainer').length) {
        loadPosts(1);
    }

    $('#loadMoreBtn').click(function() {
        var nextPage = $(this).data('page') || 2;
        loadPosts(nextPage);
    });

    function loadPosts(page) {
        var tag = $('#currentTag').val() || '';
        var limit = 5;
        var btn = $('#loadMoreBtn');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Loading...');

        $.ajax({
            url: BASE_URL + 'index.php?controller=post&action=getPostsAjax',
            type: 'GET',
            data: { page: page, limit: limit, tag: tag },
            success: function(res) {
                console.log('Posts loaded:', res);
                if (page === 1) {
                    $('#postsContainer').empty();
                }
                if (res.posts && res.posts.length > 0) {
                    res.posts.forEach(function(post) {
                        var postHtml = createPostHtml(post);
                        $('#postsContainer').append(postHtml);
                    });
                } else {
                    if (page === 1) {
                        $('#postsContainer').html('<div class="text-center py-5"><i class="bi bi-inbox display-4 text-warning"></i><h5 class="mt-3">No posts yet</h5></div>');
                    }
                }
                if (res.current_page >= res.total_pages) {
                    $('#loadMoreBtn').hide();
                } else {
                    $('#loadMoreBtn').data('page', page + 1).show().prop('disabled', false).html('Load More');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading posts:', error);
                alertify.error('Failed to load posts');
                btn.prop('disabled', false).html('Load More');
            }
        });
    }

    // ========== TAG FILTER ==========
    // Initialize active filter from hidden input
    var initialTag = $('#currentTag').val();
    $('.filter-tag').removeClass('active');
    $('.filter-tag[data-tag="'+initialTag+'"]').addClass('active');
    if (initialTag === '') {
        $('.filter-tag[data-tag=""]').addClass('active');
    }

    // Tag filter click handler
    $('.filter-tag').click(function() {
        $('.filter-tag').removeClass('active');
        $(this).addClass('active');
        var tag = $(this).data('tag');
        $('#currentTag').val(tag);
        loadPosts(1); // reload from page 1
    });

    // Edit post button click
    $(document).on('click', '.edit-post', function() {
        var postId = $(this).data('id');
        var modal = $('#editPostModal');

        modal.modal('show');
        modal.find('.modal-body').html('<div class="text-center"><div class="spinner-border text-warning"></div> Loading...</div>');

        $.ajax({
            url: BASE_URL + 'index.php?controller=post&action=getPostAjax',
            data: { post_id: postId },
            success: function(res) {
                if (res.success) {
                    var formHtml = generateEditPostForm(res.post);
                    modal.find('.modal-body').html(formHtml);
                    // Force reflow to ensure CSS is applied
                    setTimeout(function() {
                        modal.find('input, select, textarea').css('pointer-events', 'auto');
                    }, 100);
                } else {
                    alertify.error(res.message);
                    modal.modal('hide');
                }
            },
            error: function() {
                alertify.error('Failed to load post');
                modal.modal('hide');
            }
        });
    });

    // Save edited post
    $(document).on('click', '#saveEditPostBtn', function() {
        var form = $('#editPostForm')[0];
        var formData = new FormData(form);
        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');

        $.ajax({
            url: BASE_URL + 'index.php?controller=post&action=updatePostAjax',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    alertify.success(res.message);
                    $('#editPostModal').modal('hide');
                    loadPosts(1);
                } else {
                    alertify.error(res.message);
                }
            },
            error: function() {
                alertify.error('Server error');
            },
            complete: function() {
                btn.prop('disabled', false).html('Save Changes');
            }
        });
    });

    // Delete post via AJAX
    $(document).on('click', '.delete-post', function() {
        var postId = $(this).data('id');
        var row = $(this).closest('.post-card');
        alertify.confirm("Delete Post", "Are you sure you want to delete this post?",
            function() {
                $.ajax({
                    url: BASE_URL + 'index.php?controller=post&action=deletePostAjax',
                    type: 'POST',
                    data: { post_id: postId },
                    success: function(res) {
                        if (res.success) {
                            alertify.success(res.message);
                            row.fadeOut(400, function() { $(this).remove(); });
                        } else {
                            alertify.error(res.message);
                        }
                    },
                    error: function() {
                        alertify.error('Server error');
                    }
                });
            },
            function() {
                alertify.message('Delete cancelled');
            }
        ).set({labels: {ok: 'Yes', cancel: 'No'}});
    });

    // Add comment
    $(document).on('submit', '.comment-form', function(e) {
        e.preventDefault();
        var form = $(this);
        var postId = form.data('post-id');
        var commentInput = form.find('input[name="comment"]');
        var commentText = commentInput.val();
        if (!commentText.trim()) return;

        var btn = form.find('button[type="submit"]');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

        $.ajax({
            url: BASE_URL + 'index.php?controller=post&action=addCommentAjax',
            type: 'POST',
            data: { post_id: postId, comment: commentText },
            success: function(res) {
                if (res.success) {
                    var commentHtml = createCommentHtml(res.comment);
                    form.closest('.post-card').find('.comments-list').append(commentHtml);
                    commentInput.val('');
                    alertify.success('Comment added');
                } else {
                    alertify.error(res.message);
                }
            },
            error: function() {
                alertify.error('Failed to add comment');
            },
            complete: function() {
                btn.prop('disabled', false).html('<i class="bi bi-send"></i>');
            }
        });
    });

    // ========== HELPER FUNCTIONS ==========
    function generateEditForm(user) {
        var age = '';
        if (user.birth_date) {
            var birth = new Date(user.birth_date);
            var today = new Date();
            age = today.getFullYear() - birth.getFullYear();
        }
        return `
            <form method="post" action="${BASE_URL}index.php?controller=admin&action=updateUserAjax" data-ajax="true" enctype="multipart/form-data">
                <input type="hidden" name="user_id" value="${user.user_id}">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="${user.full_name}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="${user.email}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control" required>
                        <option value="male" ${user.gender === 'male' ? 'selected' : ''}>Male</option>
                        <option value="female" ${user.gender === 'female' ? 'selected' : ''}>Female</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control" value="${age}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-control" id="editRoleSelect">
                        <option value="user" ${user.role === 'user' ? 'selected' : ''}>User</option>
                        <option value="officer" ${user.role === 'officer' ? 'selected' : ''}>Officer</option>
                    </select>
                </div>
                <div class="mb-3" id="editPositionGroup" style="${user.role === 'officer' ? '' : 'display:none;'}">
                    <label class="form-label">Position</label>
                    <select name="position" class="form-control">
                        <option value="">Select Position</option>
                        <!-- Options would need to be populated; you can pass them from PHP or fetch via AJAX -->
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Account Status</label>
                    <select name="is_activated" class="form-control">
                        <option value="1" ${user.is_activated == 1 ? 'selected' : ''}>Activated</option>
                        <option value="0" ${user.is_activated == 0 ? 'selected' : ''}>Pending</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Profile Image</label>
                    <input type="file" name="profile_image" class="form-control" accept="image/*">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Save Changes</button>
                </div>
            </form>
        `;
    }

    function generateEditPostForm(post) {
        return `
            <form id="editPostForm" enctype="multipart/form-data">
                <input type="hidden" name="post_id" value="${post.post_id}">
                <div class="mb-3">
                    <label class="form-label">Concern Type</label>
                    <select name="tag" class="form-control">
                        <option value="">Auto Detect</option>
                        <option value="Drainage" ${post.tag === 'Drainage' ? 'selected' : ''}>Drainage</option>
                        <option value="Waste" ${post.tag === 'Waste' ? 'selected' : ''}>Waste / Garbage</option>
                        <option value="Road Issue" ${post.tag === 'Road Issue' ? 'selected' : ''}>Road Issue</option>
                        <option value="Street Light" ${post.tag === 'Street Light' ? 'selected' : ''}>Street Light</option>
                        <option value="Other" ${post.tag === 'Other' ? 'selected' : ''}>Other</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="3" required>${post.content}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image (optional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current image</small>
                </div>
            </form>
        `;
    }

    function createCommentHtml(comment) {
        var date = new Date(comment.created_at).toLocaleString();
        return `
            <div class="mb-2 pb-2 border-bottom border-secondary">
                <strong>${comment.user_name}:</strong> ${comment.content}
                <br><small class="text-muted">${date}</small>
            </div>
        `;
    }

    function createPostHtml(post) {
        var deleteBtn = '';
        var editBtn = '';
        var commentForm = '';
        var statusBadge = '<div class="status-badge-container"></div>';
        var statusUpdateBtn = '';
        var viewProgressBtn = '';

        // Status badge (visible to all)
        if (post.latest_status) {
            var status = post.latest_status.status;
            var badgeClass = 'bg-danger';
            if (status === 'In Progress') badgeClass = 'bg-warning text-dark';
            else if (status === 'Resolved') badgeClass = 'bg-success';
            statusBadge = `<div class="status-badge-container"><span class="badge ${badgeClass} mb-2"><i class="bi bi-info-circle me-1"></i>${status}</span></div>`;
        }

        // "View Progress" button – visible to everyone, now using warning color
        viewProgressBtn = `<a href="${BASE_URL}index.php?controller=issue&action=view&post_id=${post.post_id}" class="btn btn-sm btn-outline-warning ms-2"><i class="bi bi-graph-up-arrow"></i> View Progress</a>`;

        // Update Status button – admin/officer only
        if (window.role === 'admin' || window.role === 'officer') {
            var currentStatus = post.latest_status ? post.latest_status.status : 'Pending';
            var currentNote = post.latest_status ? post.latest_status.progress_note : '';
            var escapedNote = currentNote.replace(/"/g, '&quot;');
            statusUpdateBtn = `<button class="btn btn-sm btn-outline-primary update-status ms-2" data-id="${post.post_id}" data-status="${currentStatus}" data-note="${escapedNote}"><i class="bi bi-pencil-square"></i> Status</button>`;
        }

        // Edit/Delete – owner or admin/officer
        if (window.role === 'admin' || window.role === 'officer' || post.user_id == window.currentUserId) {
            deleteBtn = `<button class="btn btn-sm btn-outline-danger delete-post" data-id="${post.post_id}"><i class="bi bi-trash"></i></button>`;
            editBtn = `<button class="btn btn-sm btn-outline-warning edit-post" data-id="${post.post_id}"><i class="bi bi-pencil"></i></button>`;
        }

        // Comment form – logged-in users only
        if (window.currentUserId) {
            commentForm = `
                <form class="comment-form mt-3" data-post-id="${post.post_id}">
                    <div class="input-group">
                        <input type="text" name="comment" class="form-control" placeholder="Write a comment...">
                        <button class="btn btn-danger" type="submit"><i class="bi bi-send"></i></button>
                    </div>
                </form>
            `;
        }

        var commentsHtml = '';
        if (post.comments && post.comments.length) {
            post.comments.forEach(function(c) {
                commentsHtml += createCommentHtml(c);
            });
        } else {
            commentsHtml = '<p class="text-muted">No comments yet.</p>';
        }

        return `
            <div class="card mb-4 post-card" data-post-id="${post.post_id}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 class="card-title">${post.user_name}</h5>
                            <small class="text-muted">${post.formatted_date}</small>
                        </div>
                        <div>
                            ${editBtn}
                            ${deleteBtn}
                        </div>
                    </div>
                    <p class="card-text mt-3">${post.content}</p>
                    ${post.image ? `<img src="${BASE_URL}uploads/${post.image}" class="img-fluid rounded mt-2" style="max-height:200px;">` : ''}
                    <div class="mt-2 d-flex align-items-center flex-wrap gap-2">
                        <span class="badge bg-danger">${post.tag || 'General'}</span>
                        ${statusBadge}
                        ${viewProgressBtn}
                        ${statusUpdateBtn}
                    </div>
                    <hr>
                    <div class="comments-section">
                        <h6 class="text-warning">Comments (${post.comment_count})</h6>
                        <div class="comments-list">
                            ${commentsHtml}
                        </div>
                        ${commentForm}
                    </div>
                </div>
            </div>
        `;
    }


    // Open update status modal
    $(document).on('click', '.update-status', function() {
        var postId = $(this).data('id');
        var currentStatus = $(this).data('status');
        var currentNote = $(this).data('note');
        $('#status_post_id').val(postId);
        $('#status_select').val(currentStatus);
        $('#progress_note').val(currentNote);
        $('#updateStatusModal').modal('show');
    });

    // Save status update
    $('#saveStatusBtn').click(function() {
        var form = $('#updateStatusForm')[0];
        var formData = new FormData(form);
        var btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Updating...');

        $.ajax({
            url: BASE_URL + 'index.php?controller=issue&action=updateStatusAjax',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    alertify.success(res.message);
                    $('#updateStatusModal').modal('hide');
                    // Update the status badge dynamically
                    var postCard = $('.post-card[data-post-id="' + res.post_id + '"]');
                    var newBadgeClass = 'bg-danger';
                    if (res.status === 'In Progress') newBadgeClass = 'bg-warning text-dark';
                    else if (res.status === 'Resolved') newBadgeClass = 'bg-success';
                    var newBadge = `<span class="badge ${newBadgeClass} mb-2"><i class="bi bi-info-circle me-1"></i>${res.status}</span>`;
                    postCard.find('.status-badge-container').html(newBadge);
                    // Update the button's data attributes for next time
                    postCard.find('.update-status').data('status', res.status);
                } else {
                    alertify.error(res.message);
                }
            },
            error: function() {
                alertify.error('Server error');
            },
            complete: function() {
                btn.prop('disabled', false).html('Update Status');
            }
        });
    });
});