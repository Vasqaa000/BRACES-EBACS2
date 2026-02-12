<style>
    .users-page {
        max-width: 1200px;
        margin: 0 auto;
    }

    .users-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .users-page-title {
        font-size: 1.7rem;
        font-weight: 600;
    }

    .add-user-btn {
        border-radius: 999px;
        font-weight: 600;
        padding-inline: 20px;
    }

    .users-page .nav-tabs {
        border-bottom: none;
        margin-bottom: 12px;
        gap: 6px;
    }

    .users-page .nav-tabs .nav-link {
        border: none;
        border-radius: 999px;
        padding: 8px 16px;
        color: #64748b;
        background-color: transparent;
        display: inline-flex;
        align-items: center;
    }

    .users-page .nav-tabs .nav-link.active {
        background-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.35);
    }

    .users-page .nav-tabs .badge {
        margin-left: 6px;
    }

    .users-page .data-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .users-page .data-card .card-body {
        padding: 16px 20px;
    }

    .users-page table thead {
        background-color: rgba(248, 250, 252, 0.95);
        border-bottom: 1px solid rgba(148, 163, 184, 0.4);
    }

    .users-page table th {
        font-size: 0.9rem;
        font-weight: 600;
        color: #475569;
    }

    .users-page table tbody tr:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }

    .users-page .data-card .btn,
    .users-page .data-card .btn-sm,
    .users-page .data-card .btn-group .btn {
        border-radius: 999px;
        font-weight: 500;
        padding-inline: 12px;
    }

    @media (max-width: 768px) {
        .users-page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .users-page-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="inner-white users-page">

<div class="users-page-header">
    <h2 class="users-page-title">User Management</h2>
    <a href="/users/create" class="btn btn-primary add-user-btn">
        <i class="bi bi-plus-circle"></i> Add New User
    </a>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-3" id="userTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="active-users-tab" data-bs-toggle="tab" data-bs-target="#active-users" type="button" role="tab">
            <i class="bi bi-people me-2"></i>Active Users
            <span class="badge bg-primary ms-2"><?= count($users) ?></span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
            <i class="bi bi-clock-history me-2"></i>Pending Applications
            <?php if (!empty($pendingUsers)): ?>
                <span class="badge bg-warning text-dark ms-2"><?= count($pendingUsers) ?></span>
            <?php endif; ?>
        </button>
    </li>
</ul>

<div class="tab-content" id="userTabsContent">
    <!-- Active Users Tab -->
    <div class="tab-pane fade show active" id="active-users" role="tabpanel">
        <div class="card data-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No users found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                                <span class="badge bg-info text-dark">You</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'secondary' ?>">
                                                <?= ucfirst(htmlspecialchars($user['role'])) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $user['is_active'] ? 'success' : 'warning' ?>">
                                                <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                                            </span>
                                        </td>
                                        <td><?= $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never' ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="/users/<?= $user['id'] ?>" class="btn btn-outline-primary" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="/users/<?= $user['id'] ?>/edit" class="btn btn-outline-secondary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                    <form method="POST" action="/users/<?= $user['id'] ?>/toggle-status" style="display: inline;">
                                                        <button type="submit" class="btn btn-outline-<?= $user['is_active'] ? 'warning' : 'success' ?>" 
                                                                title="<?= $user['is_active'] ? 'Deactivate' : 'Activate' ?>"
                                                                onclick="return confirm('Are you sure you want to <?= $user['is_active'] ? 'deactivate' : 'activate' ?> this user?');">
                                                            <i class="bi bi-<?= $user['is_active'] ? 'x-circle' : 'check-circle' ?>"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Applications Tab -->
    <div class="tab-pane fade" id="pending" role="tabpanel">
        <div class="card data-card">
            <div class="card-body">
                <?php if (empty($pendingUsers)): ?>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        No pending applications at this time.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Applied Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pendingUsers as $user): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                        </td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td>
                                            <i class="bi bi-calendar me-1"></i>
                                            <?= date('M d, Y H:i', strtotime($user['applied_at'])) ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <form method="POST" action="/users/<?= $user['id'] ?>/approve" style="display: inline;">
                                                    <button type="submit" class="btn btn-success" title="Approve Application"
                                                            onclick="return confirm('Approve this application? The user will be able to login.');">
                                                        <i class="bi bi-check-circle me-1"></i>Approve
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-danger" title="Deny Application"
                                                        data-bs-toggle="modal" data-bs-target="#denyModal<?= $user['id'] ?>">
                                                    <i class="bi bi-x-circle me-1"></i>Deny
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Deny Modal -->
                                    <div class="modal fade" id="denyModal<?= $user['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Deny Application</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST" action="/users/<?= $user['id'] ?>/deny">
                                                    <div class="modal-body">
                                                        <p>You are about to deny the application for:</p>
                                                        <p><strong><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></strong></p>
                                                        <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                                                        
                                                        <div class="mb-3">
                                                            <label for="reason<?= $user['id'] ?>" class="form-label">Reason for Denial <span class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="reason<?= $user['id'] ?>" name="reason" rows="3" required 
                                                                      placeholder="Provide a reason for denying this application..."></textarea>
                                                            <small class="text-muted">This reason will be sent to the applicant via email.</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">
                                                            <i class="bi bi-x-circle me-1"></i>Deny Application
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
