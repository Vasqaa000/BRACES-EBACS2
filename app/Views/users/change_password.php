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

    .data-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        background-color: rgba(255, 255, 255, 0.98);
    }

    .data-card .card-body {
        padding: 20px 22px;
    }

    .users-page .form-control {
        border-radius: 12px;
    }

    .users-page .btn-primary,
    .users-page .btn-secondary {
        border-radius: 999px;
        font-weight: 600;
    }
</style>

<div class="inner-white users-page">

    <div class="mb-4 users-page-header">
        <div>
            <h2 class="users-page-title">Change Password</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin' && $user['id'] != $_SESSION['user_id']): ?>
                        <li class="breadcrumb-item"><a href="/users">Users</a></li>
                        <li class="breadcrumb-item"><a href="/users/<?= $user['id'] ?>"><?= htmlspecialchars($user['display_name']) ?></a></li>
                    <?php else: ?>
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                    <?php endif; ?>
                    <li class="breadcrumb-item active">Change Password</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card data-card">
                <div class="card-body">
                <form method="POST" action="/users/<?= $user['id'] ?>/change-password">
                    <?php if ($user['id'] == $_SESSION['user_id']): ?>
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleCurrentPassword">
                                    <i class="bi bi-eye" id="currentPasswordIcon"></i>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleNewPassword">
                                <i class="bi bi-eye" id="newPasswordIcon"></i>
                            </button>
                        </div>
                        <small class="text-muted">Minimum 6 characters</small>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                <i class="bi bi-eye" id="confirmPasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-key"></i> Change Password
                        </button>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin' && $user['id'] != $_SESSION['user_id']): ?>
                            <a href="/users/<?= $user['id'] ?>" class="btn btn-secondary">Cancel</a>
                        <?php else: ?>
                            <a href="/" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card data-card bg-light">
            <div class="card-body">
                <h5 class="card-title">Password Requirements</h5>
                <ul class="small mb-0">
                    <li>Minimum 6 characters</li>
                    <li>Use a strong, unique password</li>
                    <li>Don't share your password with others</li>
                </ul>
            </div>
        </div>
    </div>

</div>

<script>
    // Password visibility toggles
    const togglePassword = (inputId, iconId) => {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    };

    <?php if ($user['id'] == $_SESSION['user_id']): ?>
    document.getElementById('toggleCurrentPassword')?.addEventListener('click', () => togglePassword('current_password', 'currentPasswordIcon'));
    <?php endif; ?>
    
    document.getElementById('toggleNewPassword')?.addEventListener('click', () => togglePassword('new_password', 'newPasswordIcon'));
    document.getElementById('toggleConfirmPassword')?.addEventListener('click', () => togglePassword('confirm_password', 'confirmPasswordIcon'));
</script>
