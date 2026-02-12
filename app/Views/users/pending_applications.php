<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Pending Account Applications</h2>
    <a href="/users" class="btn btn-secondary">
        <i class="bi bi-people"></i> View All Users
    </a>
</div>

<?php if (empty($pendingUsers)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
            <h4 class="mt-3">No Pending Applications</h4>
            <p class="text-muted">All account applications have been processed.</p>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle-fill me-2"></i>
        <strong>Review Required:</strong> You have <?= count($pendingUsers) ?> pending account application(s) waiting for your review.
    </div>

    <div class="row">
        <?php foreach ($pendingUsers as $user): ?>
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-person-circle me-2"></i>
                            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-3">
                            <tr>
                                <th width="35%">Email:</th>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                            </tr>
                            <tr>
                                <th>Applied On:</th>
                                <td><?= date('F d, Y h:i A', strtotime($user['applied_at'])) ?></td>
                            </tr>
                            <tr>
                                <th>Requested Role:</th>
                                <td><span class="badge bg-secondary">Staff</span></td>
                            </tr>
                        </table>

                        <hr>

                        <div class="d-grid gap-2">
                            <!-- Approve Button -->
                            <form method="POST" action="/users/<?= $user['id'] ?>/approve" style="display: inline;">
                                <button type="submit" class="btn btn-success w-100" 
                                        onclick="return confirm('Are you sure you want to APPROVE this application?\n\nUser: <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>\nEmail: <?= htmlspecialchars($user['email']) ?>');">
                                    <i class="bi bi-check-circle me-2"></i>Approve Application
                                </button>
                            </form>

                            <!-- Deny Button with Modal Trigger -->
                            <button type="button" class="btn btn-danger w-100" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#denyModal<?= $user['id'] ?>">
                                <i class="bi bi-x-circle me-2"></i>Deny Application
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Denial Reason Modal -->
                <div class="modal fade" id="denyModal<?= $user['id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title">Deny Application</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST" action="/users/<?= $user['id'] ?>/deny">
                                <div class="modal-body">
                                    <p><strong>Applicant:</strong> <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></p>
                                    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                                    
                                    <hr>

                                    <div class="mb-3">
                                        <label for="denial_reason<?= $user['id'] ?>" class="form-label">
                                            Reason for Denial <span class="text-danger">*</span>
                                        </label>
                                        <textarea class="form-control" id="denial_reason<?= $user['id'] ?>" 
                                                  name="denial_reason" rows="4" required 
                                                  placeholder="Provide a reason that will be sent to the applicant..."></textarea>
                                        <small class="text-muted">This reason will be included in the denial email.</small>
                                    </div>

                                    <div class="alert alert-warning small">
                                        <i class="bi bi-exclamation-triangle me-2"></i>
                                        The applicant will receive an email notification with your denial reason.
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-x-circle me-2"></i>Confirm Denial
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
